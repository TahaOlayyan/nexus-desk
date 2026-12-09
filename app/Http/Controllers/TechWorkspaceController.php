<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use App\Notifications\TicketActivityNotification;
use App\Services\AutoDispatchService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class TechWorkspaceController extends Controller
{
    // 1. Technician Command Center (Live Ops: KPI Bar, Focus Mode Active Dispatch, Open Queue)
    public function index()
    {
        $techId = Auth::id();

        $activeTicket = Ticket::with(['company', 'asset', 'client'])
            ->where('tech_id', $techId)
            ->where('status', 'In Progress')
            ->latest('assigned_at')
            ->first();

        $isBusy = $activeTicket !== null;

        $openQueue = Ticket::with(['company', 'asset'])
            ->where('status', 'Open')
            ->whereNull('tech_id')
            ->get()
            ->sort([Ticket::class, 'compareByEffectiveScore'])
            ->values();

        $resolvedTickets = Ticket::where('tech_id', $techId)
            ->where('status', 'Resolved')
            ->get(['id', 'priority', 'sla_breached', 'assigned_at', 'resolved_at']);

        $activeCount = $isBusy ? 1 : 0;
        $openQueueCount = $openQueue->count();
        $resolvedCount = $resolvedTickets->count();

        $performanceScore = $resolvedTickets->sum(function (Ticket $ticket) {
            $basePoints = match ($ticket->priority) {
                'P1' => 30,
                'P2' => 20,
                default => 10,
            };

            $slaBonus = !$ticket->sla_breached ? 5 : 0;

            return $basePoints + $slaBonus;
        });

        $slaRate = $resolvedCount > 0
            ? (int) round(($resolvedTickets->where('sla_breached', false)->count() / $resolvedCount) * 100)
            : 100;

        $durationsInMinutes = $resolvedTickets
            ->filter(fn (Ticket $ticket) => $ticket->assigned_at && $ticket->resolved_at)
            ->map(fn (Ticket $ticket) => max(0, (int) $ticket->assigned_at->diffInMinutes($ticket->resolved_at, false)));

        $avgResolutionTime = $durationsInMinutes->isNotEmpty()
            ? $this->formatDuration((int) round($durationsInMinutes->avg()))
            : 'N/A';

        $rankTitle = match (true) {
            $performanceScore >= 300 => 'Elite Incident Commander',
            $performanceScore >= 150 => 'Senior Ops Engineer',
            $performanceScore >= 50  => 'Incident Specialist',
            default                  => 'Field Responder',
        };

        return view('tech.workspace', compact(
            'activeTicket',
            'isBusy',
            'openQueue',
            'activeCount',
            'openQueueCount',
            'resolvedCount',
            'performanceScore',
            'slaRate',
            'avgResolutionTime',
            'rankTitle'
        ));
    }

    // 2. Dedicated Resolved History Page
    public function history()
    {
        $resolvedHistory = Ticket::with(['company', 'asset'])
            ->where('tech_id', Auth::id())
            ->where('status', 'Resolved')
            ->orderByDesc('resolved_at')
            ->get();

        return view('tech.history', compact('resolvedHistory'));
    }

    // 3. Claim an Open Ticket (Assign to Me — Strictly Enforces Single-Ticket Lock)
    public function claim(Ticket $ticket)
    {
        $techId = Auth::id();

        $outcome = DB::transaction(function () use ($techId, $ticket): array {
            $tech = User::whereKey($techId)->lockForUpdate()->first();
            $lockedTicket = Ticket::whereKey($ticket->id)->lockForUpdate()->first();

            $activeInProgressCount = Ticket::where('tech_id', $techId)
                ->where('status', 'In Progress')
                ->count();

            if ($activeInProgressCount > 0) {
                return ['status' => 'busy'];
            }

            if (! $lockedTicket || $lockedTicket->status !== 'Open' || $lockedTicket->tech_id !== null) {
                return ['status' => 'unavailable'];
            }

            $lockedTicket->update([
                'tech_id'     => $tech->id,
                'status'      => 'In Progress',
                'assigned_at' => now(),
            ]);

            return [
                'status' => 'claimed',
                'ticket' => $lockedTicket,
                'tech'   => $tech,
            ];
        });

        if ($outcome['status'] === 'busy') {
            $message = 'You already have an active ticket. Resolve or release it before claiming another.';

            return back()
                ->with('error', $message)
                ->withErrors(['error' => $message]);
        }

        if ($outcome['status'] === 'unavailable') {
            $message = 'This ticket has already been claimed by another technician.';

            return back()
                ->with('error', $message)
                ->withErrors(['error' => $message]);
        }

        /** @var Ticket $claimedTicket */
        $claimedTicket = $outcome['ticket'];
        /** @var User $techUser */
        $techUser = $outcome['tech'];

        $ticketCode = 'TCK-' . str_pad((string) $claimedTicket->id, 4, '0', STR_PAD_LEFT);

        if (Schema::hasTable('notifications')) {
            $claimedTicket->loadMissing('client');
            if ($claimedTicket->client) {
                $claimedTicket->client->notify(new TicketActivityNotification(
                    ticketId: $claimedTicket->id,
                    ticketCode: $ticketCode,
                    title: "Ticket {$ticketCode} Claimed",
                    message: $techUser->name . ' has claimed your ticket and started active troubleshooting.',
                    type: 'info',
                    url: route('client.dashboard'),
                ));
            }
        }

        return back()->with('success', 'Ticket ' . $ticketCode . ' claimed and moved to your active dispatch.');
    }

    // 4. Release / Unassign Ticket Back to Global Open Queue (Hands off to another available tech if any)
    public function release(Ticket $ticket, AutoDispatchService $autoDispatch)
    {
        $currentTechId = Auth::id();

        if ($ticket->tech_id !== $currentTechId || $ticket->status !== 'In Progress') {
            abort(403, 'Unauthorized action.');
        }

        $reassignedTech = DB::transaction(function () use ($ticket, $currentTechId, $autoDispatch): ?User {
            $currentTech = User::whereKey($currentTechId)->lockForUpdate()->firstOrFail();
            $lockedTicket = Ticket::whereKey($ticket->id)->lockForUpdate()->firstOrFail();

            if ($lockedTicket->tech_id !== $currentTech->id || $lockedTicket->status !== 'In Progress') {
                abort(403, 'Unauthorized action.');
            }

            $lockedTicket->update([
                'tech_id'     => null,
                'status'      => 'Open',
                'assigned_at' => null,
            ]);

            return $autoDispatch->dispatchTicket($lockedTicket, excludeTechId: $currentTech->id);
        });

        $ticketCode = 'TCK-' . str_pad((string) $ticket->id, 4, '0', STR_PAD_LEFT);

        if ($reassignedTech !== null) {
            return back()->with('success', "Ticket {$ticketCode} released and handed off to {$reassignedTech->name}.");
        }

        return back()->with('success', "Ticket {$ticketCode} released back to the global open queue.");
    }

    // 5. Escalate Ticket with Mandatory Reason
    public function escalate(Request $request, Ticket $ticket)
    {
        if ($ticket->tech_id !== Auth::id() || $ticket->status !== 'In Progress') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'escalation_reason' => 'required|string|min:10|max:500',
        ]);

        $ticket->update([
            'status'        => 'Escalated',
            'worklog_notes' => '[ESCALATED BY ' . Auth::user()->name . ']: ' . $request->escalation_reason,
        ]);

        $ticketCode = 'TCK-' . str_pad((string) $ticket->id, 4, '0', STR_PAD_LEFT);

        if (Schema::hasTable('notifications')) {
            $ticket->loadMissing('company');
            $admins = User::where('role', 'admin')->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new TicketActivityNotification(
                    ticketId: $ticket->id,
                    ticketCode: $ticketCode,
                    title: "Ticket {$ticketCode} Escalated",
                    message: Auth::user()->name . ' escalated ' . $ticketCode . ' (' . ($ticket->company?->name ?? 'Tenant') . '): ' . Str::limit($request->escalation_reason, 75),
                    type: 'warning',
                    url: route('admin.dashboard'),
                ));
            }
        }

        return redirect()->route('tech.workspace')
            ->with('warning', 'Ticket ' . $ticketCode . ' has been escalated for Tier 2 / Management review.');
    }

    // 6. Show Ticket Resolution & Worklog Screen
    public function showResolve(Ticket $ticket)
    {
        if ($ticket->tech_id !== Auth::id() || $ticket->status !== 'In Progress') {
            abort(403, 'Unauthorized access to this ticket.');
        }

        $ticket->load(['company', 'asset', 'client']);

        return view('tech.resolve-ticket', compact('ticket'));
    }

    // 7. Save Technical Resolution, Actions Taken & Mark Ticket as Resolved (+ Trigger B Auto-Dispatch Pull)
    public function resolve(Request $request, Ticket $ticket, AutoDispatchService $autoDispatch)
    {
        $techId = Auth::id();

        if ($ticket->tech_id !== $techId || $ticket->status !== 'In Progress') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'root_cause'      => 'nullable|string|max:255',
            'actions_taken'   => 'nullable|array',
            'actions_taken.*' => 'string|max:100',
            'worklog_notes'   => 'required|string|min:10',
        ]);

        /** @var array{resolved: Ticket, next: ?Ticket, tech: User} $result */
        $result = DB::transaction(function () use ($request, $ticket, $techId, $autoDispatch): array {
            $techUser = User::whereKey($techId)->lockForUpdate()->firstOrFail();
            $lockedTicket = Ticket::whereKey($ticket->id)->lockForUpdate()->firstOrFail();

            if ($lockedTicket->tech_id !== $techUser->id || $lockedTicket->status !== 'In Progress') {
                abort(403, 'Unauthorized action.');
            }

            $lockedTicket->update([
                'root_cause'    => $request->root_cause,
                'actions_taken' => $request->input('actions_taken', []),
                'worklog_notes' => $request->worklog_notes,
                'status'        => 'Resolved',
                'resolved_at'   => now(),
            ]);

            $nextTicket = $autoDispatch->pullNextTicketForTech($techUser);

            return [
                'resolved' => $lockedTicket,
                'next'     => $nextTicket,
                'tech'     => $techUser,
            ];
        });

        $resolvedTicket = $result['resolved'];
        $nextTicket = $result['next'];
        $techUser = $result['tech'];

        $ticketCode = 'TCK-' . str_pad((string) $resolvedTicket->id, 4, '0', STR_PAD_LEFT);

        if (Schema::hasTable('notifications')) {
            $resolvedTicket->loadMissing(['client', 'company', 'asset']);

            if ($resolvedTicket->client) {
                $resolvedTicket->client->notify(new TicketActivityNotification(
                    ticketId: $resolvedTicket->id,
                    ticketCode: $ticketCode,
                    title: "Ticket {$ticketCode} Resolved",
                    message: 'Your incident on ' . ($resolvedTicket->asset?->name ?? 'your asset') . ' was resolved by ' . $techUser->name . '.',
                    type: 'success',
                    url: route('client.dashboard'),
                ));
            }

            $admins = User::where('role', 'admin')->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new TicketActivityNotification(
                    ticketId: $resolvedTicket->id,
                    ticketCode: $ticketCode,
                    title: "Ticket {$ticketCode} Resolved",
                    message: $techUser->name . " resolved {$ticketCode} for " . ($resolvedTicket->company?->name ?? 'Tenant') . '.',
                    type: 'success',
                    url: route('admin.dashboard'),
                ));
            }
        }

        if ($nextTicket !== null) {
            $nextCode = 'TCK-' . str_pad((string) $nextTicket->id, 4, '0', STR_PAD_LEFT);

            return redirect()->route('tech.workspace')
                ->with('success', "Ticket {$ticketCode} resolved! Auto-Dispatch assigned your next priority task: {$nextCode}.");
        }

        return redirect()->route('tech.workspace')
            ->with('success', "Ticket {$ticketCode} marked as resolved and worklog saved!");
    }

    // 8. Technician Settings Page
    public function settings()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        return view('tech.settings', compact('user'));
    }

    // 9. Update Technician Password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password'         => 'required|min:8|confirmed',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password updated successfully!');
    }

    // 10. Update Technician Avatar
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');

            $user->update([
                'avatar' => $path,
            ]);
        }

        return back()->with('success', 'Profile photo updated successfully!');
    }

    private function formatDuration(int $totalMinutes): string
    {
        if ($totalMinutes <= 0) {
            return '< 1m';
        }

        if ($totalMinutes < 60) {
            return "{$totalMinutes}m";
        }

        $hours = intdiv($totalMinutes, 60);
        $minutes = $totalMinutes % 60;

        return $minutes > 0 ? "{$hours}h {$minutes}m" : "{$hours}h";
    }
}
