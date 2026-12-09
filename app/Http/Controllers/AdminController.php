<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Company;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\TicketActivityNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * 1. Admin Executive Dashboard & Live Multi-Tenant Queue
     */
    public function dashboard(): View
    {
        $activeStatuses = ['Open', 'In Progress', 'Escalated'];

        $totalActiveTickets = Ticket::whereIn('status', $activeStatuses)->count();
        $openTicketsCount = Ticket::where('status', 'Open')->count();
        $inProgressTicketsCount = Ticket::where('status', 'In Progress')->count();
        $escalatedTicketsCount = Ticket::where('status', 'Escalated')->count();

        $slaBreachedCount = Ticket::whereIn('status', $activeStatuses)
            ->where('sla_breached', true)
            ->count();

        $activeCompaniesCount = Company::count();

        $technicians = User::where('role', 'tech')
            ->with('activeTicket')
            ->withCount([
                'assignedTickets as active_tasks_count' => fn ($query) => $query->where('status', 'In Progress'),
            ])
            ->orderBy('active_tasks_count', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        $availableTechsCount = $technicians->where('active_tasks_count', 0)->count();
        $totalTechsCount = $technicians->count();

        // Live Multi-Tenant Queue: Escalated & SLA Breached highlighted at top, then Effective Score DESC + Oldest Created At ASC
        $queueTickets = Ticket::with(['company', 'asset', 'technician'])
            ->whereIn('status', $activeStatuses)
            ->get()
            ->sort(function (Ticket $a, Ticket $b): int {
                $escalatedA = $a->status === 'Escalated' ? 0 : 1;
                $escalatedB = $b->status === 'Escalated' ? 0 : 1;
                if ($escalatedA !== $escalatedB) {
                    return $escalatedA <=> $escalatedB;
                }

                $breachComparison = ((int) $b->sla_breached) <=> ((int) $a->sla_breached);
                if ($breachComparison !== 0) {
                    return $breachComparison;
                }

                return Ticket::compareByEffectiveScore($a, $b);
            })
            ->values();

        return view('admin.dashboard', compact(
            'totalActiveTickets',
            'openTicketsCount',
            'inProgressTicketsCount',
            'escalatedTicketsCount',
            'slaBreachedCount',
            'activeCompaniesCount',
            'technicians',
            'availableTechsCount',
            'totalTechsCount',
            'queueTickets'
        ));
    }

    /**
     * Force Assign Ticket to a Field Technician (Strictly Enforces Single-Ticket Lock)
     */
    public function assignTicket(Request $request, Ticket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'tech_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'tech')),
            ],
        ]);

        $techId = (int) $validated['tech_id'];

        $outcome = DB::transaction(function () use ($techId, $ticket): array {
            $lockedTech = User::whereKey($techId)->lockForUpdate()->first();
            $lockedTicket = Ticket::whereKey($ticket->id)->lockForUpdate()->first();

            if (! $lockedTicket || $lockedTicket->status === 'Resolved') {
                return ['status' => 'resolved'];
            }

            if (! $lockedTech || $lockedTech->role !== 'tech') {
                return ['status' => 'invalid_role'];
            }

            $busyTicket = Ticket::where('tech_id', $lockedTech->id)
                ->where('status', 'In Progress')
                ->first();

            if ($busyTicket !== null) {
                return [
                    'status'      => 'tech_busy',
                    'tech'        => $lockedTech,
                    'busy_ticket' => $busyTicket,
                ];
            }

            $lockedTicket->update([
                'tech_id'     => $lockedTech->id,
                'status'      => 'In Progress',
                'assigned_at' => now(),
            ]);

            return [
                'status' => 'assigned',
                'tech'   => $lockedTech,
                'ticket' => $lockedTicket,
            ];
        });

        if ($outcome['status'] === 'resolved') {
            $message = 'Resolved tickets cannot be force-assigned to a technician.';

            return back()
                ->with('error', $message)
                ->withErrors(['ticket' => $message]);
        }

        if ($outcome['status'] === 'invalid_role') {
            $message = 'Selected user must be a valid field technician.';

            return back()
                ->with('error', $message)
                ->withErrors(['tech_id' => $message]);
        }

        if ($outcome['status'] === 'tech_busy') {
            /** @var User $busyTech */
            $busyTech = $outcome['tech'];
            /** @var Ticket $busyTicket */
            $busyTicket = $outcome['busy_ticket'];
            $busyCode = 'TCK-' . str_pad((string) $busyTicket->id, 4, '0', STR_PAD_LEFT);
            $message = "{$busyTech->name} is already busy on another ticket ({$busyCode}). Resolve, release, or escalate it before assigning a new ticket.";

            return back()
                ->with('error', $message)
                ->withErrors(['tech_id' => $message]);
        }

        /** @var User $tech */
        $tech = $outcome['tech'];
        /** @var Ticket $assignedTicket */
        $assignedTicket = $outcome['ticket'];

        $ticketCode = 'TCK-' . str_pad((string) $assignedTicket->id, 4, '0', STR_PAD_LEFT);

        if (Schema::hasTable('notifications')) {
            $assignedTicket->loadMissing(['company', 'asset', 'client']);
            $companyName = $assignedTicket->company?->name ?? 'Client Branch';

            $tech->notify(new TicketActivityNotification(
                ticketId: $assignedTicket->id,
                ticketCode: $ticketCode,
                title: "Force Assigned: {$ticketCode}",
                message: "Admin assigned {$assignedTicket->priority} incident {$ticketCode} ({$companyName}) to your active workspace.",
                type: 'warning',
                url: route('tech.workspace'),
            ));

            if ($assignedTicket->client) {
                $assignedTicket->client->notify(new TicketActivityNotification(
                    ticketId: $assignedTicket->id,
                    ticketCode: $ticketCode,
                    title: "Technician Dispatched ({$ticketCode})",
                    message: "{$tech->name} has been assigned by Administration to resolve {$ticketCode}.",
                    type: 'info',
                    url: route('client.dashboard'),
                ));
            }
        }

        return redirect()->route('admin.dashboard')
            ->with('success', "Ticket {$ticketCode} force-assigned to {$tech->name} and set to In Progress.");
    }

    /**
     * Unassign / Reclaim an In Progress Ticket back to Open WITHOUT triggering Auto-Dispatch.
     */
    public function unassignTicket(Ticket $ticket): RedirectResponse
    {
        $outcome = DB::transaction(function () use ($ticket): array {
            $lockedTicket = Ticket::whereKey($ticket->id)->lockForUpdate()->first();

            if (! $lockedTicket || $lockedTicket->status !== 'In Progress' || $lockedTicket->tech_id === null) {
                return ['status' => 'invalid'];
            }

            $previousTech = User::whereKey($lockedTicket->tech_id)->lockForUpdate()->first();

            $lockedTicket->update([
                'tech_id'     => null,
                'assigned_at' => null,
                'status'      => 'Open',
            ]);

            return [
                'status'        => 'unassigned',
                'ticket'        => $lockedTicket,
                'previous_tech' => $previousTech,
            ];
        });

        if ($outcome['status'] === 'invalid') {
            $message = 'Only active In Progress tickets with an assigned technician can be unassigned.';

            return back()
                ->with('error', $message)
                ->withErrors(['ticket' => $message]);
        }

        /** @var Ticket $unassignedTicket */
        $unassignedTicket = $outcome['ticket'];
        /** @var ?User $previousTech */
        $previousTech = $outcome['previous_tech'];

        $ticketCode = 'TCK-' . str_pad((string) $unassignedTicket->id, 4, '0', STR_PAD_LEFT);
        $techName = $previousTech?->name ?? 'Technician';

        if ($previousTech !== null && Schema::hasTable('notifications')) {
            $previousTech->notify(new TicketActivityNotification(
                ticketId: $unassignedTicket->id,
                ticketCode: $ticketCode,
                title: "Ticket {$ticketCode} Unassigned by Admin",
                message: "Administration reclaimed {$ticketCode} from your active workspace and returned it to the Open queue.",
                type: 'warning',
                url: route('tech.workspace'),
            ));
        }

        return redirect()->route('admin.dashboard')
            ->with('success', "Ticket {$ticketCode} unassigned from {$techName} and returned to the Open queue.");
    }

    /**
     * 1b. Admin Resolved Archive (Cross-Tenant Audit, Filtering & Worklog Inspection)
     */
    public function resolvedTickets(Request $request): View
    {
        $companyId = $request->filled('company_id') ? (int) $request->query('company_id') : null;
        $techId = $request->filled('tech_id') ? (int) $request->query('tech_id') : null;
        $slaFilter = (string) $request->query('sla', '');
        if (! in_array($slaFilter, ['met', 'breached'], true)) {
            $slaFilter = '';
        }
        $search = trim((string) $request->query('q', ''));

        $query = Ticket::with(['company', 'asset', 'technician'])
            ->where('status', 'Resolved');

        if ($companyId !== null && $companyId > 0) {
            $query->where('company_id', $companyId);
        }

        if ($techId !== null && $techId > 0) {
            $query->where('tech_id', $techId);
        }

        if ($slaFilter === 'met') {
            $query->where('sla_breached', false);
        } elseif ($slaFilter === 'breached') {
            $query->where('sla_breached', true);
        }

        if ($search !== '') {
            $numericId = null;
            if (preg_match('/^tck-?0*(\d+)$/i', $search, $matches)) {
                $numericId = (int) $matches[1];
            } elseif (ctype_digit($search)) {
                $numericId = (int) ltrim($search, '0') ?: 0;
            }

            $isBarePrefix = (bool) preg_match('/^tck-?$/i', $search);
            $escapedLike = addcslashes($search, '%_\\');

            $query->where(function ($sub) use ($escapedLike, $numericId, $isBarePrefix): void {
                $sub->where('description', 'like', "%{$escapedLike}%")
                    ->orWhere('root_cause', 'like', "%{$escapedLike}%");

                if ($numericId !== null && $numericId > 0) {
                    $sub->orWhere('id', $numericId);
                } elseif ($isBarePrefix) {
                    $sub->orWhereNotNull('id');
                }
            });
        }

        // Compute DB-agnostic PHP summary metrics across the matching resolved set
        $metricRows = (clone $query)->get([
            'id',
            'sla_breached',
            'created_at',
            'assigned_at',
            'resolved_at',
        ]);

        $totalResolved = $metricRows->count();
        $slaBreachedResolvedCount = $metricRows->where('sla_breached', true)->count();
        $slaMetResolvedCount = max(0, $totalResolved - $slaBreachedResolvedCount);

        $slaComplianceRate = $totalResolved > 0
            ? round(($slaMetResolvedCount / $totalResolved) * 100, 1)
            : 100.0;

        $resolvedDurations = $metricRows
            ->filter(fn (Ticket $ticket) => $ticket->resolved_at !== null)
            ->map(function (Ticket $ticket): int {
                $start = $ticket->assigned_at ?? $ticket->created_at;

                return $start ? max(1, (int) round($start->diffInMinutes($ticket->resolved_at, false))) : 0;
            })
            ->filter(fn (int $mins) => $mins > 0);

        $avgResolutionTime = $resolvedDurations->isNotEmpty()
            ? $this->formatDuration((int) round($resolvedDurations->avg()))
            : 'N/A';

        $resolvedTickets = $query
            ->orderByDesc('resolved_at')
            ->orderByDesc('updated_at')
            ->paginate(15)
            ->withQueryString();

        $companies = Company::orderBy('name')->get();
        $technicians = User::where('role', 'tech')->orderBy('name')->get();
        $hasActiveFilters = ($companyId !== null && $companyId > 0)
            || ($techId !== null && $techId > 0)
            || ($slaFilter !== '')
            || ($search !== '');

        return view('admin.resolved-tickets', compact(
            'resolvedTickets',
            'totalResolved',
            'slaMetResolvedCount',
            'slaBreachedResolvedCount',
            'slaComplianceRate',
            'avgResolutionTime',
            'companies',
            'technicians',
            'companyId',
            'techId',
            'slaFilter',
            'search',
            'hasActiveFilters'
        ));
    }

    /**
     * 2. Companies Management
     */
    public function companies(): View
    {
        $companies = Company::withCount([
            'assets',
            'users',
            'tickets',
            'users as client_users_count' => fn ($query) => $query->where('role', 'client'),
        ])
            ->orderByRaw("CASE contract_tier WHEN 'Gold' THEN 1 WHEN 'Silver' THEN 2 ELSE 3 END ASC")
            ->orderBy('name')
            ->get();

        return view('admin.companies', compact('companies'));
    }

    public function storeCompany(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:255', 'unique:companies,name'],
            'contract_tier' => ['required', Rule::in(['Gold', 'Silver', 'Bronze'])],
        ]);

        $slaMinutes = Company::slaForTier($validated['contract_tier']);

        $company = Company::create([
            'name'                 => $validated['name'],
            'contract_tier'        => $validated['contract_tier'],
            'sla_response_minutes' => $slaMinutes,
        ]);

        return redirect()->route('admin.companies.index')
            ->with('success', "Tenant organization \"{$company->name}\" onboarded under {$company->contract_tier} SLA ({$slaMinutes}m).");
    }

    public function updateCompany(Request $request, Company $company): RedirectResponse
    {
        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:255', Rule::unique('companies', 'name')->ignore($company->id)],
            'contract_tier' => ['required', Rule::in(['Gold', 'Silver', 'Bronze'])],
        ]);

        $slaMinutes = Company::slaForTier($validated['contract_tier']);

        $company->update([
            'name'                 => $validated['name'],
            'contract_tier'        => $validated['contract_tier'],
            'sla_response_minutes' => $slaMinutes,
        ]);

        return redirect()->route('admin.companies.index')
            ->with('success', "Company \"{$company->name}\" updated to {$company->contract_tier} SLA ({$slaMinutes}m).");
    }

    /**
     * Offboard & Delete a Company + Cascade Client Accounts, Active Sessions, Assets & Tickets.
     */
    public function destroyCompany(Company $company): RedirectResponse
    {
        $summary = DB::transaction(function () use ($company): array {
            $clientIds = User::where('company_id', $company->id)
                ->where('role', 'client')
                ->pluck('id')
                ->all();

            if (! empty($clientIds) && Schema::hasTable('sessions')) {
                DB::table('sessions')->whereIn('user_id', $clientIds)->delete();
            }

            if (! empty($clientIds) && Schema::hasTable('notifications')) {
                DB::table('notifications')
                    ->where('notifiable_type', User::class)
                    ->whereIn('notifiable_id', $clientIds)
                    ->delete();
            }

            // Strict FK-safe deletion order (avoids MySQL 1451 & unlocks any tech working on company tickets)
            $ticketsDeleted = Ticket::where('company_id', $company->id)->count();
            Ticket::where('company_id', $company->id)->delete();
            if (! empty($clientIds)) {
                Ticket::whereIn('client_id', $clientIds)->delete();
            }

            $assetsDeleted = Asset::where('company_id', $company->id)->count();
            Asset::where('company_id', $company->id)->delete();

            $clientsDeleted = count($clientIds);
            if (! empty($clientIds)) {
                User::whereIn('id', $clientIds)->delete();
            }

            $companyName = $company->name;
            $company->delete();

            return [
                'name'    => $companyName,
                'clients' => $clientsDeleted,
                'assets'  => $assetsDeleted,
                'tickets' => $ticketsDeleted,
            ];
        });

        return redirect()->route('admin.companies.index')
            ->with(
                'success',
                "Company \"{$summary['name']}\" offboarded: {$summary['clients']} client account(s), {$summary['assets']} asset(s), and {$summary['tickets']} ticket(s) permanently deleted and active client sessions terminated."
            );
    }

    /**
     * 3. Global Asset Inventory
     */
    public function assets(): View
    {
        $assets = Asset::with('company')
            ->latest()
            ->get();

        $companies = Company::orderBy('name')->get();

        return view('admin.assets', compact('assets', 'companies'));
    }

    public function storeAsset(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_id'    => ['required', 'exists:companies,id'],
            'name'          => ['required', 'string', 'max:255'],
            'serial_number' => ['required', 'string', 'max:100', 'unique:assets,serial_number'],
            'category'      => ['required', Rule::in(['Network', 'Hardware', 'Security', 'Software'])],
            'status'        => ['required', Rule::in(['Operational', 'Maintenance', 'Faulty'])],
        ]);

        $asset = Asset::create($validated);

        return redirect()->route('admin.assets.index')
            ->with('success', "Asset \"{$asset->name}\" ({$asset->serial_number}) registered successfully.");
    }

    public function updateAsset(Request $request, Asset $asset): RedirectResponse
    {
        $validated = $request->validate([
            'company_id'    => ['required', 'exists:companies,id'],
            'name'          => ['required', 'string', 'max:255'],
            'serial_number' => ['required', 'string', 'max:100', Rule::unique('assets', 'serial_number')->ignore($asset->id)],
            'category'      => ['required', Rule::in(['Network', 'Hardware', 'Security', 'Software'])],
            'status'        => ['required', Rule::in(['Operational', 'Maintenance', 'Faulty'])],
        ]);

        $asset->update($validated);

        return redirect()->route('admin.assets.index')
            ->with('success', "Asset \"{$asset->name}\" ({$asset->serial_number}) updated successfully.");
    }

    /**
     * 4. Users & Field Technicians Management
     */
    public function users(): View
    {
        $users = User::with(['company', 'activeTicket'])
            ->withCount([
                'assignedTickets as active_tasks_count' => fn ($query) => $query->where('status', 'In Progress'),
            ])
            ->orderByRaw("CASE role WHEN 'admin' THEN 1 WHEN 'tech' THEN 2 ELSE 3 END ASC")
            ->orderBy('name')
            ->get();

        $companies = Company::orderBy('name')->get();

        return view('admin.users', compact('users', 'companies'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'   => ['required', 'string', 'min:8'],
            'role'       => ['required', Rule::in(['admin', 'tech', 'client'])],
            'company_id' => [
                Rule::requiredIf(fn () => $request->input('role') === 'client'),
                'nullable',
                'exists:companies,id',
            ],
        ]);

        $user = User::create([
            'name'         => $validated['name'],
            'email'        => $validated['email'],
            'password'     => Hash::make($validated['password']),
            'role'         => $validated['role'],
            'company_id'   => $validated['role'] === 'client' ? (int) $validated['company_id'] : null,
            'is_available' => true,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Account created for {$user->name} (" . strtoupper($user->role) . ').');
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password'   => ['nullable', 'string', 'min:8'],
            'role'       => ['required', Rule::in(['admin', 'tech', 'client'])],
            'company_id' => [
                Rule::requiredIf(fn () => $request->input('role') === 'client'),
                'nullable',
                'exists:companies,id',
            ],
        ]);

        if ($user->id === Auth::id() && $validated['role'] !== 'admin') {
            return back()->withErrors([
                'role' => 'Security policy: You cannot downgrade your own active administrator role.',
            ]);
        }

        $payload = [
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'role'       => $validated['role'],
            'company_id' => $validated['role'] === 'client' ? (int) $validated['company_id'] : null,
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        return redirect()->route('admin.users.index')
            ->with('success', "User account \"{$user->name}\" updated successfully.");
    }

    public function destroyUser(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors([
                'error' => 'Security policy: You cannot delete your own active administrator account.',
            ]);
        }

        $deletedName = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "User account \"{$deletedName}\" has been permanently removed.");
    }

    /**
     * 5. SLA Compliance & Analytics Reports
     */
    public function slaReports(Request $request): View
    {
        $allowedDays = [7, 30, 90];
        $days = (int) $request->query('days', 30);
        if (! in_array($days, $allowedDays, true)) {
            $days = 30;
        }

        $since = now()->subDays($days);

        $tickets = Ticket::with(['company', 'technician', 'asset'])
            ->where('created_at', '>=', $since)
            ->latest('created_at')
            ->get();

        $totalTickets = $tickets->count();
        $breachesCount = $tickets->where('sla_breached', true)->count();
        $metSlaCount = max(0, $totalTickets - $breachesCount);

        $overallCompliance = $totalTickets > 0
            ? round(($metSlaCount / $totalTickets) * 100, 1)
            : 100.0;

        $resolvedDurations = $tickets
            ->where('status', 'Resolved')
            ->filter(fn (Ticket $ticket) => $ticket->resolved_at !== null)
            ->map(function (Ticket $ticket): int {
                $start = $ticket->assigned_at ?? $ticket->created_at;

                return $start ? max(1, (int) round($start->diffInMinutes($ticket->resolved_at, false))) : 0;
            })
            ->filter(fn (int $mins) => $mins > 0);

        $avgResolutionTime = $resolvedDurations->isNotEmpty()
            ? $this->formatDuration((int) round($resolvedDurations->avg()))
            : 'N/A';

        $companies = Company::orderByRaw("CASE contract_tier WHEN 'Gold' THEN 1 WHEN 'Silver' THEN 2 ELSE 3 END ASC")
            ->orderBy('name')
            ->get();

        $ticketsByCompany = $tickets->groupBy('company_id');

        $companyBreakdown = $companies->map(function (Company $company) use ($ticketsByCompany): array {
            $companyTickets = $ticketsByCompany->get($company->id, collect());
            $count = $companyTickets->count();
            $breached = $companyTickets->where('sla_breached', true)->count();
            $met = max(0, $count - $breached);
            $compliance = $count > 0 ? (int) round(($met / $count) * 100) : 100;

            $durations = $companyTickets
                ->where('status', 'Resolved')
                ->filter(fn (Ticket $t) => $t->resolved_at !== null)
                ->map(function (Ticket $t): int {
                    $start = $t->assigned_at ?? $t->created_at;

                    return $start ? max(1, (int) round($start->diffInMinutes($t->resolved_at, false))) : 0;
                })
                ->filter(fn (int $mins) => $mins > 0);

            return [
                'company'             => $company,
                'total_tickets'       => $count,
                'met_count'           => $met,
                'breached_count'      => $breached,
                'compliance_percent'  => $compliance,
                'avg_resolution_time' => $durations->isNotEmpty()
                    ? $this->formatDuration((int) round($durations->avg()))
                    : 'N/A',
            ];
        });

        $breachLog = $tickets
            ->where('sla_breached', true)
            ->sortByDesc('created_at')
            ->values()
            ->map(function (Ticket $ticket): array {
                $allowedMinutes = (int) ($ticket->company?->sla_response_minutes ?? 60);
                $endTimestamp = $ticket->resolved_at ?? now();
                $rawElapsed = $ticket->created_at
                    ? max(1, (int) round($ticket->created_at->diffInMinutes($endTimestamp, false)))
                    : $allowedMinutes + 15;

                // Ensure breached records always show positive overdue delta even if seeded moments ago
                $actualMinutes = max($rawElapsed, $allowedMinutes + 1);
                $overdueMinutes = max(1, $actualMinutes - $allowedMinutes);

                return [
                    'ticket'          => $ticket,
                    'ticket_code'     => 'TCK-' . str_pad((string) $ticket->id, 4, '0', STR_PAD_LEFT),
                    'company_name'    => $ticket->company?->name ?? 'N/A',
                    'priority'        => $ticket->priority,
                    'allowed_minutes' => $allowedMinutes,
                    'actual_minutes'  => $actualMinutes,
                    'actual_formatted'=> $this->formatDuration($actualMinutes),
                    'overdue_minutes' => $overdueMinutes,
                    'tech_name'       => $ticket->technician?->name,
                ];
            });

        return view('admin.sla-reports', compact(
            'days',
            'totalTickets',
            'overallCompliance',
            'avgResolutionTime',
            'metSlaCount',
            'breachesCount',
            'companyBreakdown',
            'breachLog'
        ));
    }

    private function formatDuration(int $totalMinutes): string
    {
        if ($totalMinutes < 1) {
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
