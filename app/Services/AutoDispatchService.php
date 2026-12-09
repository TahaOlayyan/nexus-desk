<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\User;
use App\Notifications\TicketActivityNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AutoDispatchService
{
    /**
     * Select the least-loaded available field technician under row-level locks.
     *
     * Ranking:
     *  1. Eligible: role = 'tech', id != $excludeTechId, 0 'In Progress' tickets
     *  2. Fewest tickets Resolved today (status = 'Resolved' AND resolved_at >= now()->startOfDay())
     *  3. Oldest last_assigned_at (max assigned_at across tickets; null / never assigned comes first)
     *  4. id ASC
     */
    public function findBestAvailableTech(?int $excludeTechId = null): ?User
    {
        $query = User::where('role', 'tech')->orderBy('id');

        if ($excludeTechId !== null) {
            $query->where('id', '!=', $excludeTechId);
        }

        $candidates = $query->lockForUpdate()->get();

        if ($candidates->isEmpty()) {
            return null;
        }

        $startOfDay = now()->startOfDay();
        $eligible = [];

        foreach ($candidates as $tech) {
            $inProgressCount = Ticket::where('tech_id', $tech->id)
                ->where('status', 'In Progress')
                ->count();

            if ($inProgressCount > 0) {
                continue;
            }

            $resolvedTodayCount = Ticket::where('tech_id', $tech->id)
                ->where('status', 'Resolved')
                ->where('resolved_at', '>=', $startOfDay)
                ->count();

            $latestAssignedTicket = Ticket::where('tech_id', $tech->id)
                ->whereNotNull('assigned_at')
                ->orderByDesc('assigned_at')
                ->first(['id', 'assigned_at']);

            $lastAssignedTimestamp = $latestAssignedTicket?->assigned_at?->getTimestamp();

            $eligible[] = [
                'tech'                    => $tech,
                'resolved_today_count'    => $resolvedTodayCount,
                'has_ever_been_assigned'  => $lastAssignedTimestamp !== null ? 1 : 0,
                'last_assigned_timestamp' => $lastAssignedTimestamp ?? PHP_INT_MIN,
            ];
        }

        if (empty($eligible)) {
            return null;
        }

        usort($eligible, function (array $a, array $b): int {
            if ($a['resolved_today_count'] !== $b['resolved_today_count']) {
                return $a['resolved_today_count'] <=> $b['resolved_today_count'];
            }

            if ($a['has_ever_been_assigned'] !== $b['has_ever_been_assigned']) {
                return $a['has_ever_been_assigned'] <=> $b['has_ever_been_assigned'];
            }

            if ($a['last_assigned_timestamp'] !== $b['last_assigned_timestamp']) {
                return $a['last_assigned_timestamp'] <=> $b['last_assigned_timestamp'];
            }

            return $a['tech']->id <=> $b['tech']->id;
        });

        return $eligible[0]['tech'];
    }

    /**
     * Trigger A / Release Handoff: Dispatch a specific Open unassigned ticket to the best available tech.
     * Escalated tickets are strictly excluded and never touched.
     */
    public function dispatchTicket(Ticket $ticket, ?int $excludeTechId = null): ?User
    {
        $result = DB::transaction(function () use ($ticket, $excludeTechId): ?array {
            $bestTech = $this->findBestAvailableTech($excludeTechId);

            $lockedTicket = Ticket::whereKey($ticket->id)->lockForUpdate()->first();

            if (! $lockedTicket || $lockedTicket->status !== 'Open' || $lockedTicket->tech_id !== null) {
                return null;
            }

            if (! $bestTech) {
                return null;
            }

            // Re-verify single-ticket lock inside transaction
            $stillBusy = Ticket::where('tech_id', $bestTech->id)
                ->where('status', 'In Progress')
                ->exists();

            if ($stillBusy) {
                return null;
            }

            $lockedTicket->update([
                'tech_id'     => $bestTech->id,
                'status'      => 'In Progress',
                'assigned_at' => now(),
            ]);

            return [
                'tech'   => $bestTech,
                'ticket' => $lockedTicket,
            ];
        });

        if ($result === null) {
            return null;
        }

        /** @var User $assignedTech */
        $assignedTech = $result['tech'];
        /** @var Ticket $assignedTicket */
        $assignedTicket = $result['ticket'];

        $ticket->refresh();
        $this->sendDispatchNotifications($assignedTicket, $assignedTech);

        return $assignedTech;
    }

    /**
     * Trigger B: Pull the highest effective_score Open unassigned ticket for a newly freed technician.
     * Strictly excludes Escalated tickets.
     */
    public function pullNextTicketForTech(User $tech): ?Ticket
    {
        $assignedTicket = DB::transaction(function () use ($tech): ?Ticket {
            $lockedTech = User::whereKey($tech->id)->lockForUpdate()->first();

            if (! $lockedTech || $lockedTech->role !== 'tech') {
                return null;
            }

            $hasActiveTicket = Ticket::where('tech_id', $lockedTech->id)
                ->where('status', 'In Progress')
                ->exists();

            if ($hasActiveTicket) {
                return null;
            }

            $openCandidates = Ticket::with('company')
                ->where('status', 'Open')
                ->whereNull('tech_id')
                ->get()
                ->sort([Ticket::class, 'compareByEffectiveScore'])
                ->values();

            foreach ($openCandidates as $candidate) {
                $lockedCandidate = Ticket::whereKey($candidate->id)->lockForUpdate()->first();

                if (! $lockedCandidate || $lockedCandidate->status !== 'Open' || $lockedCandidate->tech_id !== null) {
                    continue;
                }

                $lockedCandidate->update([
                    'tech_id'     => $lockedTech->id,
                    'status'      => 'In Progress',
                    'assigned_at' => now(),
                ]);

                return $lockedCandidate;
            }

            return null;
        });

        if ($assignedTicket !== null) {
            $this->sendDispatchNotifications($assignedTicket, $tech);
        }

        return $assignedTicket;
    }

    private function sendDispatchNotifications(Ticket $ticket, User $tech): void
    {
        if (! Schema::hasTable('notifications')) {
            return;
        }

        $ticket->loadMissing(['company', 'asset', 'client']);
        $ticketCode = 'TCK-' . str_pad((string) $ticket->id, 4, '0', STR_PAD_LEFT);
        $companyName = $ticket->company?->name ?? 'Client Branch';

        $tech->notify(new TicketActivityNotification(
            ticketId: $ticket->id,
            ticketCode: $ticketCode,
            title: "Auto-Dispatch Assigned: {$ticketCode}",
            message: "{$ticket->priority} ({$ticket->priority_score}/27) incident {$ticketCode} for {$companyName} has been dispatched to your active workspace.",
            type: $ticket->priority === 'P1' ? 'danger' : 'info',
            url: route('tech.workspace'),
        ));

        if ($ticket->client) {
            $ticket->client->notify(new TicketActivityNotification(
                ticketId: $ticket->id,
                ticketCode: $ticketCode,
                title: "Technician Dispatched ({$ticketCode})",
                message: "{$tech->name} has been automatically assigned to resolve {$ticketCode}.",
                type: 'info',
                url: route('client.dashboard'),
            ));
        }
    }
}
