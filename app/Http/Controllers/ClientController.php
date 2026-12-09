<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\TicketActivityNotification;
use App\Services\AutoDispatchService;
use App\Services\PriorityScoringService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    // 1. دالة عرض الداشبورد وجلب البيانات
    public function dashboard()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $company = $user->company;

        // حساب الإحصائيات
        $activeTicketsCount = $user->clientTickets()->whereIn('status', ['Open', 'In Progress', 'Escalated'])->count();
        $resolvedTicketsCount = $user->clientTickets()->where('status', 'Resolved')->count();
        $assetsCount = $company->assets()->count();

        // جلب التذاكر والأجهزة للشركة (مع تحميل الفني المسؤول بدون N+1 وحقول آمنة فقط)
        $tickets = $user->clientTickets()
            ->with([
                'asset:id,name,serial_number,category',
                'technician:id,name,email,avatar',
            ])
            ->latest()
            ->get();
        $assets = $company->assets;

        return view('client.dashboard', compact(
            'company',
            'activeTicketsCount',
            'resolvedTicketsCount',
            'assetsCount',
            'tickets',
            'assets'
        ));
    }

    // 2. دالة تخزين التذكرة الجديدة القادمة من الـ Modal (Weighted Priority Engine + Trigger A Auto-Dispatch)
    public function storeTicket(
        Request $request,
        PriorityScoringService $scoringService,
        AutoDispatchService $autoDispatch,
    ): RedirectResponse {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'category' => ['required', 'string', Rule::in(['Hardware', 'Software', 'Network'])],
            'asset_id' => [
                'required',
                Rule::exists('assets', 'id')->where(fn ($query) => $query->where('company_id', $user->company_id)),
            ],
            'impact'      => ['required', 'integer', 'in:1,2,3'],
            'urgency'     => ['required', 'integer', 'in:1,2,3'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        $asset = Asset::where('company_id', $user->company_id)->findOrFail($validated['asset_id']);
        $company = $user->company;

        // Server-side deterministic calculation (ignores any tampered priority/priority_score in request)
        $scoring = $scoringService->calculate(
            impact: (int) $validated['impact'],
            urgency: (int) $validated['urgency'],
            asset: $asset,
            company: $company ?? 'Bronze',
        );

        $ticket = Ticket::create([
            'company_id'     => $user->company_id,
            'asset_id'       => $asset->id,
            'client_id'      => $user->id,
            'tech_id'        => null,
            'category'       => $validated['category'],
            'priority'       => $scoring['priority'],
            'impact'         => $scoring['impact'],
            'urgency'        => $scoring['urgency'],
            'priority_score' => $scoring['priority_score'],
            'status'         => 'Open',
            'description'    => $validated['description'],
            'sla_breached'   => false,
        ]);

        $ticketCode = 'TCK-' . str_pad((string) $ticket->id, 4, '0', STR_PAD_LEFT);

        // Trigger A — Work-Conserving Auto-Dispatch
        $assignedTech = $autoDispatch->dispatchTicket($ticket);

        if ($assignedTech !== null) {
            return redirect()->route('client.dashboard')
                ->with('success', "Ticket {$ticketCode} ({$ticket->priority}) created and auto-dispatched to {$assignedTech->name}!");
        }

        // All techs are busy -> leave Open and notify Admins
        if (Schema::hasTable('notifications')) {
            $companyName = $company?->name ?? 'Client Branch';
            $admins = User::where('role', 'admin')->get();

            if ($admins->isNotEmpty()) {
                Notification::send($admins, new TicketActivityNotification(
                    ticketId: $ticket->id,
                    ticketCode: $ticketCode,
                    title: "New {$ticket->priority} Ticket Opened",
                    message: "{$companyName} submitted {$ticketCode} ({$ticket->category}): " . Str::limit($ticket->description, 65),
                    type: $ticket->priority === 'P1' ? 'danger' : 'info',
                    url: route('admin.dashboard'),
                ));
            }
        }

        return redirect()->route('client.dashboard')
            ->with('success', "Ticket {$ticketCode} ({$ticket->priority}) created successfully!");
    }

    // 3. إلغاء / حذف تذكرة مفتوحة غير معينة لفني (مع فحص IDOR والتزامن)
    public function destroyTicket(Ticket $ticket): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $ticketCode = 'TCK-' . str_pad((string) $ticket->id, 4, '0', STR_PAD_LEFT);

        $outcome = DB::transaction(function () use ($ticket, $user): string {
            $lockedTicket = Ticket::whereKey($ticket->id)->lockForUpdate()->firstOrFail();

            if ((int) $lockedTicket->company_id !== (int) $user->company_id) {
                abort(403, 'Unauthorized access to another organization\'s ticket.');
            }

            if ($lockedTicket->status !== 'Open' || $lockedTicket->tech_id !== null) {
                return 'already_assigned';
            }

            $lockedTicket->delete();

            return 'deleted';
        });

        if ($outcome === 'already_assigned') {
            return redirect()->route('client.dashboard')
                ->with('error', 'Cannot cancel this ticket because a technician has already been assigned.');
        }

        return redirect()->route('client.dashboard')
            ->with('success', "Ticket {$ticketCode} has been cancelled and removed.");
    }

    // صفحة أصول الشركة (الأجهزة)
    public function assets()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $assets = $user->company->assets()->latest()->get();

        return view('client.assets', compact('assets'));
    }

    // صفحة الإعدادات (الملف الشخصي)
    public function settings()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        return view('client.settings', compact('user'));
    }

    // دالة تحديث الباسوورد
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

    // دالة رفع الصورة الشخصية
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
}
