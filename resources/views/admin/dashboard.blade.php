@extends('layouts.admin')

@section('title', 'Executive Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Flash Feedback -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/25 text-emerald-400 text-sm flex items-center justify-between gap-3 shadow-lg">
            <div class="flex items-center gap-2.5">
                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
                <span>{{ session('success') }}</span>
            </div>
            <span class="text-xs text-emerald-500/80 shrink-0">Just now</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/25 text-rose-400 text-sm space-y-1 shadow-lg">
            @foreach($errors->all() as $error)
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                    <span>{{ $error }}</span>
                </div>
            @endforeach
        </div>
    @elseif(session('error'))
        <div class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/25 text-rose-400 text-sm flex items-center gap-2 shadow-lg">
            <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-white">Global Operations Command</h1>
            <p class="text-sm text-slate-400 mt-1">Real-time multi-tenant incident triage, escalations, and SLA enforcement</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.sla.reports') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[#0d1322] hover:bg-slate-800/80 border border-slate-800 text-xs font-semibold text-slate-300 hover:text-white transition">
                <i data-lucide="bar-chart-3" class="w-3.5 h-3.5 text-indigo-400"></i>
                <span>SLA Analytics</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold transition shadow-lg shadow-blue-600/20">
                <i data-lucide="users" class="w-3.5 h-3.5"></i>
                <span>Manage Techs</span>
            </a>
        </div>
    </div>

    <!-- 4 Real KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <!-- KPI 1: Total Active Tickets -->
        <div class="bg-[#0d1322] border border-slate-800 rounded-2xl p-5 shadow-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Active Tickets</span>
                <div class="w-9 h-9 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-400">
                    <i data-lucide="activity" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-bold text-white tracking-tight">{{ $totalActiveTickets }}</div>
                <p class="text-xs text-slate-400 mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1">
                    <span><strong class="text-blue-400">{{ $openTicketsCount }}</strong> Open</span>
                    <span class="text-slate-600">&bull;</span>
                    <span><strong class="text-amber-400">{{ $inProgressTicketsCount }}</strong> Active</span>
                    <span class="text-slate-600">&bull;</span>
                    <span><strong class="text-rose-400">{{ $escalatedTicketsCount }}</strong> Escalated</span>
                </p>
            </div>
        </div>

        <!-- KPI 2: SLA Breached (Highlighted in rose/red when > 0) -->
        <div class="rounded-2xl p-5 shadow-xl flex flex-col justify-between transition {{ $slaBreachedCount > 0 ? 'bg-rose-950/20 border border-rose-500/40 shadow-rose-950/20' : 'bg-[#0d1322] border border-slate-800' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider {{ $slaBreachedCount > 0 ? 'text-rose-300' : 'text-slate-400' }}">
                    SLA Breached
                </span>
                <div class="w-9 h-9 rounded-xl flex items-center justify-center border {{ $slaBreachedCount > 0 ? 'bg-rose-500/15 border-rose-500/30 text-rose-400' : 'bg-emerald-500/10 border-emerald-500/20 text-emerald-400' }}">
                    <i data-lucide="{{ $slaBreachedCount > 0 ? 'flame' : 'shield-check' }}" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center gap-2.5">
                    <span class="text-3xl font-bold tracking-tight {{ $slaBreachedCount > 0 ? 'text-rose-400' : 'text-white' }}">
                        {{ $slaBreachedCount }}
                    </span>
                    @if($slaBreachedCount > 0)
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-semibold bg-rose-500/15 text-rose-300 border border-rose-500/30">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-400 animate-ping"></span>
                            Immediate Action
                        </span>
                    @endif
                </div>
                <p class="text-xs mt-1.5 {{ $slaBreachedCount > 0 ? 'text-rose-300/80' : 'text-slate-400' }}">
                    {{ $slaBreachedCount > 0 ? 'Active tickets exceeding tenant SLA window' : 'All active tickets within SLA targets' }}
                </p>
            </div>
        </div>

        <!-- KPI 3: Active Companies -->
        <div class="bg-[#0d1322] border border-slate-800 rounded-2xl p-5 shadow-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Active Companies</span>
                <div class="w-9 h-9 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400">
                    <i data-lucide="building-2" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-bold text-white tracking-tight">{{ $activeCompaniesCount }}</div>
                <p class="text-xs text-slate-400 mt-1.5">Contracted B2B client organizations</p>
            </div>
        </div>

        <!-- KPI 4: Available Techs -->
        <div class="bg-[#0d1322] border {{ $availableTechsCount > 0 ? 'border-slate-800' : 'border-amber-500/35' }} rounded-2xl p-5 shadow-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Available Techs</span>
                <div class="w-9 h-9 rounded-xl border flex items-center justify-center {{ $availableTechsCount > 0 ? 'bg-emerald-500/10 border-emerald-500/20 text-emerald-400' : 'bg-amber-500/15 border-amber-500/30 text-amber-400' }}">
                    <i data-lucide="{{ $availableTechsCount > 0 ? 'user-check' : 'user-x' }}" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-bold tracking-tight {{ $availableTechsCount > 0 ? 'text-emerald-400' : 'text-amber-400' }}">
                    {{ $availableTechsCount }} / {{ $totalTechsCount }} Available
                </div>
                <p class="text-xs text-slate-400 mt-1.5">Single-ticket lock (0 In Progress = Available)</p>
            </div>
        </div>
    </div>

    <!-- Live Multi-Tenant Queue Table -->
    <section class="bg-[#0d1322] border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="px-6 py-4 border-b border-slate-800 bg-[#0b101d]/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                <div>
                    <h2 class="text-sm font-bold text-white">Live Multi-Tenant Incident Queue</h2>
                    <p class="text-xs text-slate-400">Prioritized automatically by Escalations, SLA Breaches, and P1 Criticality</p>
                </div>
            </div>

            <div class="flex items-center gap-2 text-xs">
                <span class="px-2.5 py-1 rounded-lg bg-slate-900 border border-slate-800 text-slate-300 font-semibold">
                    {{ $queueTickets->count() }} Active Incidents
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#0b101d] text-slate-400 text-xs uppercase tracking-wider border-b border-slate-800">
                    <tr>
                        <th class="px-5 py-3.5">Ticket ID</th>
                        <th class="px-5 py-3.5">Company</th>
                        <th class="px-5 py-3.5">Asset</th>
                        <th class="px-5 py-3.5">Priority</th>
                        <th class="px-5 py-3.5">Status & Alerts</th>
                        <th class="px-5 py-3.5">Assigned Tech</th>
                        <th class="px-5 py-3.5 text-right">Dispatch</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80 text-slate-300">
                    @forelse($queueTickets as $ticket)
                        @php
                            $ticketCode = 'TCK-' . str_pad((string) $ticket->id, 4, '0', STR_PAD_LEFT);
                            $isEscalated = $ticket->status === 'Escalated';
                            $isBreached = (bool) $ticket->sla_breached;

                            $priorityBadge = match ($ticket->priority) {
                                'P1'    => 'bg-rose-500/15 text-rose-400 border-rose-500/30',
                                'P2'    => 'bg-amber-500/15 text-amber-400 border-amber-500/30',
                                default => 'bg-blue-500/15 text-blue-400 border-blue-500/30',
                            };

                            $statusBadge = match ($ticket->status) {
                                'Escalated'   => 'bg-rose-500/15 text-rose-300 border-rose-500/35',
                                'In Progress' => 'bg-amber-500/10 text-amber-300 border-amber-500/25',
                                default       => 'bg-blue-500/10 text-blue-400 border-blue-500/25',
                            };

                            $rowHighlight = ($isEscalated || $isBreached)
                                ? 'bg-rose-950/[0.12] hover:bg-rose-950/[0.22]'
                                : 'hover:bg-slate-800/30';
                        @endphp
                        <tr class="transition align-top {{ $rowHighlight }}">
                            <!-- Ticket ID -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="font-mono font-bold {{ ($isEscalated || $isBreached) ? 'text-rose-400' : 'text-amber-400' }}">
                                    {{ $ticketCode }}
                                </div>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    {{ $ticket->category }} &bull; {{ $ticket->created_at?->diffForHumans() }}
                                </div>
                            </td>

                            <!-- Company -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="font-semibold text-white">
                                    {{ $ticket->company?->name ?? 'N/A' }}
                                </div>
                                @if($ticket->company)
                                    <span class="text-[11px] text-slate-500">
                                        {{ $ticket->company->contract_tier }} Tier ({{ $ticket->company->sla_response_minutes }}m SLA)
                                    </span>
                                @endif
                            </td>

                            <!-- Asset -->
                            <td class="px-5 py-4 min-w-[180px]">
                                <div class="text-slate-200 font-medium truncate max-w-[220px]" title="{{ $ticket->asset?->name }}">
                                    {{ $ticket->asset?->name ?? 'N/A' }}
                                </div>
                                @if($ticket->asset?->serial_number)
                                    <div class="font-mono text-[11px] text-slate-500 mt-0.5">
                                        {{ $ticket->asset->serial_number }}
                                    </div>
                                @endif
                            </td>

                            <!-- Priority -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold border {{ $priorityBadge }}">
                                    {{ $ticket->priority }}
                                </span>
                            </td>

                            <!-- Status & Escalation / SLA Badges -->
                            <td class="px-5 py-4 min-w-[220px] max-w-xs">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-semibold border {{ $statusBadge }}">
                                        @if($isEscalated)
                                            <i data-lucide="alert-octagon" class="w-3.5 h-3.5 text-rose-400"></i>
                                        @endif
                                        <span>{{ $ticket->status }}</span>
                                    </span>

                                    @if($isBreached)
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[11px] font-bold bg-rose-600/20 text-rose-300 border border-rose-500/40">
                                            <i data-lucide="flame" class="w-3 h-3"></i>
                                            SLA Breached
                                        </span>
                                    @endif
                                </div>

                                @if($isEscalated && !empty($ticket->worklog_notes))
                                    <div
                                        title="{{ $ticket->worklog_notes }}"
                                        class="mt-2 p-2 rounded-lg bg-[#070b14] border border-rose-500/25 text-[11px] text-rose-200/90 leading-relaxed line-clamp-2 cursor-help"
                                    >
                                        <strong class="text-rose-400">Escalation Note:</strong>
                                        {{ \Illuminate\Support\Str::limit($ticket->worklog_notes, 110) }}
                                    </div>
                                @endif
                            </td>

                            <!-- Assigned Tech -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if($ticket->technician)
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-lg bg-indigo-500/15 border border-indigo-500/30 text-indigo-300 text-[11px] font-bold flex items-center justify-center uppercase shrink-0">
                                            {{ substr($ticket->technician->name, 0, 2) }}
                                        </div>
                                        <span class="text-xs font-medium text-slate-200">
                                            {{ $ticket->technician->name }}
                                        </span>
                                    </div>
                                @else
                                    <span class="italic text-xs text-slate-500">Not Assigned</span>
                                @endif
                            </td>

                            <!-- Force Assign Action -->
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                @if($ticket->status === 'Resolved')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-900/70 text-slate-500 border border-slate-800 cursor-not-allowed select-none">
                                        <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-500/70"></i>
                                        <span>Resolved</span>
                                    </span>
                                @else
                                    <button
                                        type="button"
                                        onclick="openForceAssignModal(this)"
                                        data-ticket-id="{{ $ticket->id }}"
                                        data-ticket-code="{{ $ticketCode }}"
                                        data-company-name="{{ $ticket->company?->name ?? 'Unknown Company' }}"
                                        data-asset-name="{{ $ticket->asset?->name ?? 'N/A' }}"
                                        data-priority="{{ $ticket->priority }}"
                                        data-tech-id="{{ $ticket->tech_id ?? '' }}"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-indigo-600/15 hover:bg-indigo-600 text-indigo-300 hover:text-white border border-indigo-500/30 transition cursor-pointer shadow-sm"
                                    >
                                        <i data-lucide="zap" class="w-3.5 h-3.5"></i>
                                        <span>Force Assign</span>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="inline-flex flex-col items-center gap-2 text-slate-500">
                                    <i data-lucide="check-circle-2" class="w-8 h-8 text-emerald-500/60"></i>
                                    <p class="text-sm font-semibold text-slate-300">All tenant queues are clear</p>
                                    <p class="text-xs text-slate-500">No active, open, or escalated tickets at the moment.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- Force Assign Modal -->
<div
    id="forceAssignModal"
    onclick="if (event.target === this) closeForceAssignModal()"
    class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-sm items-center justify-center p-4"
>
    <div class="w-full max-w-lg bg-[#0d1322] border border-slate-800 rounded-2xl shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-800 bg-[#0b101d] flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-indigo-500/15 border border-indigo-500/30 flex items-center justify-center text-indigo-400">
                    <i data-lucide="zap" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-white">Force Assign Incident</h3>
                    <p class="text-xs text-slate-400">Override queue &amp; dispatch technician immediately</p>
                </div>
            </div>
            <button type="button" onclick="closeForceAssignModal()" class="text-slate-400 hover:text-white transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="forceAssignForm" method="POST" action="" class="p-6 space-y-5">
            @csrf

            <!-- Target Ticket Summary Box -->
            <div class="p-4 rounded-xl bg-[#070b14] border border-slate-800 space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                    <span id="modalTicketCode" class="font-mono text-xs font-bold text-amber-400">TCK-0000</span>
                    <span id="modalTicketPriority" class="px-2 py-0.5 rounded text-[11px] font-bold bg-indigo-500/15 text-indigo-300 border border-indigo-500/30">P1</span>
                </div>
                <div id="modalCompanyName" class="text-sm font-semibold text-white">—</div>
                <div id="modalAssetName" class="text-xs text-slate-400">—</div>
            </div>

            <!-- Technician Selector -->
            <div>
                <label for="assignTechSelect" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                    Select Field Technician <span class="text-rose-400">*</span>
                </label>
                <select
                    id="assignTechSelect"
                    name="tech_id"
                    required
                    class="w-full bg-[#070b14] border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-blue-500"
                >
                    <option value="" disabled selected>Choose an available technician...</option>
                    @foreach($technicians as $tech)
                        @if($tech->activeTicket)
                            @php
                                $activeCode = 'TCK-' . str_pad((string) $tech->activeTicket->id, 4, '0', STR_PAD_LEFT);
                            @endphp
                            <option value="{{ $tech->id }}" disabled>
                                {{ $tech->name }} (Busy — {{ $activeCode }})
                            </option>
                        @else
                            <option value="{{ $tech->id }}">
                                {{ $tech->name }} (Available)
                            </option>
                        @endif
                    @endforeach
                </select>
                @if($availableTechsCount === 0)
                    <div class="mt-2.5 p-3 rounded-xl bg-amber-500/10 border border-amber-500/25 text-xs text-amber-300 flex items-center gap-2">
                        <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0"></i>
                        <span>All field technicians are currently locked on active dispatches (1 / 1 Busy).</span>
                    </div>
                @else
                    <p class="text-[11px] text-slate-500 mt-2">
                        Available technicians appear first. Busy technicians are locked under the Single-Ticket Dispatch Policy.
                    </p>
                @endif
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-800">
                <button
                    type="button"
                    onclick="closeForceAssignModal()"
                    class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-400 hover:text-white border border-slate-800 hover:bg-slate-800/50 transition cursor-pointer"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    {{ $availableTechsCount === 0 ? 'disabled' : '' }}
                    class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl text-xs font-semibold transition {{ $availableTechsCount === 0 ? 'bg-slate-800 text-slate-500 border border-slate-700 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-500 text-white shadow-lg shadow-blue-600/20 cursor-pointer' }}"
                >
                    <i data-lucide="send" class="w-3.5 h-3.5"></i>
                    <span>Confirm Assignment</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const assignRouteTemplate = @json(route('admin.tickets.assign', ['ticket' => '__TICKET_ID__']));

    function openForceAssignModal(button) {
        const modal = document.getElementById('forceAssignModal');
        const form = document.getElementById('forceAssignForm');
        const ticketId = button.getAttribute('data-ticket-id');
        const ticketCode = button.getAttribute('data-ticket-code');
        const companyName = button.getAttribute('data-company-name');
        const assetName = button.getAttribute('data-asset-name');
        const priority = button.getAttribute('data-priority');
        const currentTechId = button.getAttribute('data-tech-id');

        form.action = assignRouteTemplate.replace('__TICKET_ID__', encodeURIComponent(ticketId));

        document.getElementById('modalTicketCode').textContent = ticketCode;
        document.getElementById('modalCompanyName').textContent = companyName;
        document.getElementById('modalAssetName').textContent = 'Asset: ' + assetName;
        document.getElementById('modalTicketPriority').textContent = priority;

        const select = document.getElementById('assignTechSelect');
        const selectableOption = currentTechId
            ? select.querySelector('option[value="' + currentTechId + '"]:not([disabled])')
            : null;

        if (selectableOption) {
            select.value = currentTechId;
        } else {
            select.selectedIndex = 0;
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeForceAssignModal() {
        const modal = document.getElementById('forceAssignModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeForceAssignModal();
        }
    });
</script>
@endpush
