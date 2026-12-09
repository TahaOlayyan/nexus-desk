@extends('layouts.admin')

@section('title', 'Executive Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Flash Feedback -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-400/12 border border-emerald-400/25 text-emerald-300 text-sm flex items-center justify-between gap-3 shadow-lg backdrop-blur-xl">
            <div class="flex items-center gap-2.5">
                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0 text-emerald-300"></i>
                <span>{{ session('success') }}</span>
            </div>
            <span class="text-xs text-emerald-300/80 shrink-0">Just now</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-400/14 border border-rose-400/30 text-rose-300 text-sm space-y-1 shadow-lg backdrop-blur-xl">
            @foreach($errors->all() as $error)
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                    <span>{{ $error }}</span>
                </div>
            @endforeach
        </div>
    @elseif(session('error'))
        <div class="p-4 rounded-2xl bg-rose-400/14 border border-rose-400/30 text-rose-300 text-sm flex items-center gap-2 shadow-lg backdrop-blur-xl">
            <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]">Global Operations Command</h1>
            <p class="text-sm text-[#94AEB8] mt-1">Real-time multi-tenant incident triage, escalations, and SLA enforcement</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.sla.reports') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 text-xs font-semibold transition-all duration-200">
                <i data-lucide="bar-chart-3" class="w-3.5 h-3.5 text-teal-300"></i>
                <span>SLA Analytics</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] font-semibold shadow-lg shadow-teal-950/30 text-xs transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0">
                <i data-lucide="users" class="w-3.5 h-3.5"></i>
                <span>Manage Techs</span>
            </a>
        </div>
    </div>

    <!-- 4 Real KPI Cards (Total Active & SLA Breached are Interactive Queue Filters) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <!-- KPI 1: Total Active Tickets (Clickable Quick Filter Reset) -->
        <div
            id="kpiTotalActiveCard"
            role="button"
            tabindex="0"
            onclick="filterLiveQueue('all', true)"
            onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); filterLiveQueue('all', true); }"
            class="nx-fade-up nx-stagger-1 cursor-pointer select-none bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-5 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:border-teal-300/40 hover:-translate-y-[2px] transition-all duration-200 flex flex-col justify-between group"
        >
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8] group-hover:text-teal-200 transition-colors">Total Active Tickets</span>
                <div class="w-9 h-9 rounded-xl bg-teal-400/14 border border-teal-400/30 flex items-center justify-center text-teal-200">
                    <i data-lucide="activity" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-baseline justify-between gap-2">
                    <div class="text-3xl font-bold font-mono tabular-nums text-[#F8FAFC] tracking-tight">{{ $totalActiveTickets }}</div>
                    <span class="text-[10px] font-semibold text-teal-300/80 group-hover:text-teal-200 inline-flex items-center gap-1 transition-colors">
                        <i data-lucide="list-filter" class="w-3 h-3"></i>
                        <span>Click to view all</span>
                    </span>
                </div>
                <p class="text-xs text-[#94AEB8] mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1">
                    <span><strong class="font-mono tabular-nums text-sky-300">{{ $openTicketsCount }}</strong> Open</span>
                    <span class="text-white/20">&bull;</span>
                    <span><strong class="font-mono tabular-nums text-teal-200">{{ $inProgressTicketsCount }}</strong> Active</span>
                    <span class="text-white/20">&bull;</span>
                    <span><strong class="font-mono tabular-nums text-amber-300">{{ $escalatedTicketsCount }}</strong> Escalated</span>
                </p>
            </div>
        </div>

        <!-- KPI 2: SLA Breached (Clickable Quick Queue Filter) -->
        <div
            id="kpiSlaBreachedCard"
            role="button"
            tabindex="0"
            onclick="filterLiveQueue('breached', true)"
            onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); filterLiveQueue('breached', true); }"
            class="nx-fade-up nx-stagger-2 cursor-pointer select-none backdrop-blur-xl rounded-2xl p-5 shadow-[0_10px_32px_rgba(4,12,17,0.28)] ring-1 ring-inset ring-white/[0.05] hover:-translate-y-[2px] transition-all duration-200 flex flex-col justify-between group {{ $slaBreachedCount > 0 ? 'bg-rose-950/35 border border-rose-400/35 hover:border-rose-400/60' : 'bg-[#172B35]/78 border border-white/12 hover:border-teal-300/35' }}"
        >
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider {{ $slaBreachedCount > 0 ? 'text-rose-300' : 'text-[#94AEB8]' }}">
                    SLA Breached
                </span>
                <div class="w-9 h-9 rounded-xl flex items-center justify-center border {{ $slaBreachedCount > 0 ? 'bg-rose-400/14 border-rose-400/30 text-rose-300' : 'bg-emerald-400/12 border-emerald-400/25 text-emerald-300' }}">
                    <i data-lucide="{{ $slaBreachedCount > 0 ? 'flame' : 'shield-check' }}" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <span class="text-3xl font-bold font-mono tabular-nums tracking-tight {{ $slaBreachedCount > 0 ? 'text-rose-300' : 'text-[#F8FAFC]' }}">
                            {{ $slaBreachedCount }}
                        </span>
                        @if($slaBreachedCount > 0)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-rose-400/14 text-rose-300 border border-rose-400/30">
                                <span class="nx-pulse-rose w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                                Immediate Action
                            </span>
                        @endif
                    </div>
                    <span class="text-[10px] font-semibold {{ $slaBreachedCount > 0 ? 'text-rose-200/85 group-hover:text-rose-200' : 'text-teal-300/80 group-hover:text-teal-200' }} inline-flex items-center gap-1 transition-colors shrink-0">
                        <i data-lucide="filter" class="w-3 h-3"></i>
                        <span>Click to filter queue</span>
                    </span>
                </div>
                <p class="text-xs mt-1.5 {{ $slaBreachedCount > 0 ? 'text-rose-200/85' : 'text-[#94AEB8]' }}">
                    {{ $slaBreachedCount > 0 ? 'Active tickets exceeding tenant SLA window' : 'All active tickets within SLA targets' }}
                </p>
            </div>
        </div>

        <!-- KPI 3: Active Companies -->
        <div class="nx-fade-up nx-stagger-3 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-5 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:border-teal-300/25 hover:-translate-y-[2px] transition-all duration-200 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8]">Active Companies</span>
                <div class="w-9 h-9 rounded-xl bg-white/[0.07] border border-white/12 flex items-center justify-center text-slate-200">
                    <i data-lucide="building-2" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-bold font-mono tabular-nums text-[#F8FAFC] tracking-tight">{{ $activeCompaniesCount }}</div>
                <p class="text-xs text-[#94AEB8] mt-1.5">Contracted B2B client organizations</p>
            </div>
        </div>

        <!-- KPI 4: Available Techs -->
        <div class="nx-fade-up nx-stagger-4 bg-[#172B35]/78 backdrop-blur-xl border {{ $availableTechsCount > 0 ? 'border-white/12 hover:border-teal-300/25' : 'border-amber-400/35 hover:border-amber-400/50' }} ring-1 ring-inset ring-white/[0.05] rounded-2xl p-5 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:-translate-y-[2px] transition-all duration-200 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8]">Available Techs</span>
                <div class="w-9 h-9 rounded-xl border flex items-center justify-center {{ $availableTechsCount > 0 ? 'bg-emerald-400/12 border-emerald-400/25 text-emerald-300' : 'bg-amber-400/12 border-amber-400/25 text-amber-300' }}">
                    <i data-lucide="{{ $availableTechsCount > 0 ? 'user-check' : 'user-x' }}" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-bold font-mono tabular-nums tracking-tight {{ $availableTechsCount > 0 ? 'text-emerald-300' : 'text-amber-300' }}">
                    {{ $availableTechsCount }} / {{ $totalTechsCount }} Available
                </div>
                <p class="text-xs text-[#94AEB8] mt-1.5">Single-ticket lock (0 In Progress = Available)</p>
            </div>
        </div>
    </div>

    <!-- Live Multi-Tenant Queue Table -->
    <section id="live-incident-queue" class="scroll-mt-20 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl overflow-hidden shadow-[0_10px_32px_rgba(4,12,17,0.28)]">
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/75 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-teal-300 shadow-[0_0_8px_rgba(94,234,212,0.8)]"></span>
                <div>
                    <h2 class="text-sm font-bold text-[#F8FAFC]">Live Multi-Tenant Incident Queue</h2>
                    <p class="text-xs text-[#94AEB8]">Prioritized automatically by Escalations, SLA Breaches, and Weighted Effective Score</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-xs">
                <button
                    id="slaFilterBanner"
                    type="button"
                    onclick="filterLiveQueue('all', false)"
                    class="hidden items-center gap-2 px-3 py-1 rounded-lg bg-rose-400/14 hover:bg-rose-400/22 text-rose-200 border border-rose-400/35 font-semibold transition-all duration-200 cursor-pointer"
                >
                    <span class="nx-pulse-rose w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                    <span>Showing SLA Breached Only &mdash; Clear Filter</span>
                    <i data-lucide="x" class="w-3.5 h-3.5 text-rose-300"></i>
                </button>

                <span id="queueVisibleCountBadge" class="px-2.5 py-1 rounded-lg bg-white/[0.07] border border-white/12 text-slate-200 font-mono tabular-nums font-semibold">
                    {{ $queueTickets->count() }} Active Incidents
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#12232C]/90 text-slate-300/80 text-[11px] font-semibold uppercase tracking-wider border-b border-white/10">
                    <tr>
                        <th class="px-5 py-3.5">Ticket ID</th>
                        <th class="px-5 py-3.5">Company</th>
                        <th class="px-5 py-3.5">Asset</th>
                        <th class="px-5 py-3.5">Priority</th>
                        <th class="px-5 py-3.5">Status &amp; Alerts</th>
                        <th class="px-5 py-3.5">Assigned Tech</th>
                        <th class="px-5 py-3.5 text-right">Dispatch</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.07] text-[#E2ECEF]">
                    @forelse($queueTickets as $ticket)
                        @php
                            $ticketCode = 'TCK-' . str_pad((string) $ticket->id, 4, '0', STR_PAD_LEFT);
                            $isEscalated = $ticket->status === 'Escalated';
                            $isBreached = (bool) $ticket->sla_breached;
                            $priorityWithScore = $ticket->priority . ' · ' . $ticket->priority_score . '/27';

                            $escalatedBy = $ticket->technician?->name ?? 'Field Technician';
                            $cleanEscalationNote = (string) ($ticket->worklog_notes ?? '');
                            if ($isEscalated && preg_match('/^\[ESCALATED BY ([^\]]+)\]:\s*(.*)$/s', $cleanEscalationNote, $matches)) {
                                $escalatedBy = trim($matches[1]);
                                $cleanEscalationNote = trim($matches[2]);
                            } elseif ($isEscalated && $cleanEscalationNote === '') {
                                $cleanEscalationNote = 'Escalated for Tier 2 management review.';
                            }

                            $priorityMeta = match ($ticket->priority) {
                                'P1'    => ['pill' => 'bg-rose-400/14 text-rose-300 border-rose-400/30',   'dot' => 'bg-rose-400'],
                                'P2'    => ['pill' => 'bg-amber-400/12 text-amber-300 border-amber-400/25', 'dot' => 'bg-amber-400'],
                                default => ['pill' => 'bg-sky-400/12 text-sky-300 border-sky-400/25',       'dot' => 'bg-sky-400'],
                            };

                            $statusMeta = match ($ticket->status) {
                                'Escalated'   => ['pill' => 'bg-amber-400/12 text-amber-300 border-amber-400/25',      'dot' => 'bg-amber-400'],
                                'In Progress' => ['pill' => 'bg-teal-400/14 text-teal-200 border-teal-400/30',         'dot' => 'bg-teal-300'],
                                'Resolved'    => ['pill' => 'bg-emerald-400/12 text-emerald-300 border-emerald-400/25','dot' => 'bg-emerald-400'],
                                default       => ['pill' => 'bg-sky-400/12 text-sky-300 border-sky-400/25',            'dot' => 'bg-sky-400'],
                            };

                            $tierDot = match ($ticket->company?->contract_tier) {
                                'Gold'   => 'bg-[#FBBF24]',
                                'Silver' => 'bg-[#CBD5E1]',
                                default  => 'bg-[#D97706]',
                            };

                            $rowHighlight = ($isEscalated || $isBreached)
                                ? 'border-l-2 border-l-rose-400 bg-rose-400/[0.05] hover:bg-rose-400/[0.09]'
                                : 'hover:bg-teal-300/[0.06]';
                        @endphp
                        <tr
                            data-sla-breached="{{ $isBreached ? 'true' : 'false' }}"
                            class="nx-queue-row transition-colors duration-150 align-top {{ $rowHighlight }}"
                        >
                            <!-- Ticket ID -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="font-mono tabular-nums font-bold {{ ($isEscalated || $isBreached) ? 'text-rose-300' : 'text-teal-200' }}">
                                    {{ $ticketCode }}
                                </div>
                                <div class="text-[11px] text-[#94AEB8] mt-0.5">
                                    {{ $ticket->category }} &bull; {{ $ticket->created_at?->diffForHumans() }}
                                </div>
                            </td>

                            <!-- Company -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="font-semibold text-[#F8FAFC]">
                                    {{ $ticket->company?->name ?? 'N/A' }}
                                </div>
                                @if($ticket->company)
                                    <span class="inline-flex items-center gap-1.5 text-[11px] text-[#94AEB8] mt-0.5">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $tierDot }}"></span>
                                        <span>{{ $ticket->company->contract_tier }} Tier (<span class="font-mono tabular-nums">{{ $ticket->company->sla_response_minutes }}m</span> SLA)</span>
                                    </span>
                                @endif
                            </td>

                            <!-- Asset -->
                            <td class="px-5 py-4 min-w-[180px]">
                                <div class="text-[#E2ECEF] font-medium truncate max-w-[220px]" title="{{ $ticket->asset?->name }}">
                                    {{ $ticket->asset?->name ?? 'N/A' }}
                                </div>
                                @if($ticket->asset?->serial_number)
                                    <div class="font-mono tabular-nums text-[11px] text-[#94AEB8] mt-0.5">
                                        {{ $ticket->asset->serial_number }}
                                    </div>
                                @endif
                            </td>

                            <!-- Priority + Score + SLA Aging Boost -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="flex flex-col items-start gap-1">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md font-mono tabular-nums text-xs font-semibold border {{ $priorityMeta['pill'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $priorityMeta['dot'] }}"></span>
                                        <span>{{ $ticket->priority }} &middot; {{ $ticket->priority_score }}/27</span>
                                    </span>
                                    @if($ticket->status === 'Open' && $ticket->aging_bonus > 0)
                                        <span
                                            title="Effective Dispatch Score: {{ $ticket->effective_score }} (Base {{ $ticket->priority_score }} + {{ $ticket->aging_bonus }} SLA Aging)"
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded font-mono tabular-nums text-[10px] font-semibold bg-teal-400/12 text-teal-200 border border-teal-400/25"
                                        >
                                            <i data-lucide="trending-up" class="w-2.5 h-2.5 text-teal-300"></i>
                                            <span>+{{ $ticket->aging_bonus }} aging (Eff {{ $ticket->effective_score }})</span>
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Status & Single-Line Clickable Escalation Summary Bar -->
                            <td class="px-5 py-4 min-w-[220px] max-w-xs">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold border {{ $statusMeta['pill'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $statusMeta['dot'] }}"></span>
                                        <span>{{ $ticket->status }}</span>
                                    </span>

                                    @if($isBreached)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-semibold bg-rose-400/14 text-rose-300 border border-rose-400/30">
                                            <span class="nx-pulse-rose w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                                            <span>SLA Breached</span>
                                        </span>
                                    @endif
                                </div>

                                @if($isEscalated)
                                    <button
                                        type="button"
                                        onclick="openEscalationModal(this)"
                                        data-ticket-id="{{ $ticket->id }}"
                                        data-ticket-code="{{ $ticketCode }}"
                                        data-priority="{{ $priorityWithScore }}"
                                        data-priority-level="{{ $ticket->priority }}"
                                        data-company-name="{{ $ticket->company?->name ?? 'Unknown Company' }}"
                                        data-company-sla="{{ $ticket->company ? ($ticket->company->contract_tier . ' Tier · ' . $ticket->company->sla_response_minutes . 'm SLA') : 'Standard SLA' }}"
                                        data-asset-name="{{ $ticket->asset?->name ?? 'N/A' }}"
                                        data-asset-serial="{{ $ticket->asset?->serial_number ?? 'N/A' }}"
                                        data-escalated-by="{{ $escalatedBy }}"
                                        data-escalation-note="{{ $cleanEscalationNote }}"
                                        data-description="{{ $ticket->description }}"
                                        data-sla-breached="{{ $isBreached ? '1' : '0' }}"
                                        data-tech-id="{{ $ticket->tech_id ?? '' }}"
                                        class="mt-2 w-full max-w-[260px] flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-xl bg-amber-400/10 hover:bg-amber-400/18 border border-amber-400/25 hover:border-amber-300/45 text-[11px] text-amber-200 transition-all duration-150 cursor-pointer group text-left"
                                    >
                                        <span class="flex items-center gap-1.5 min-w-0">
                                            <i data-lucide="eye" class="w-3.5 h-3.5 text-amber-300 shrink-0"></i>
                                            <span class="truncate font-medium">{{ $cleanEscalationNote }}</span>
                                        </span>
                                        <i data-lucide="maximize-2" class="w-3 h-3 text-amber-300/75 group-hover:text-amber-200 shrink-0"></i>
                                    </button>
                                @endif
                            </td>

                            <!-- Assigned Tech -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if($ticket->technician)
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-lg bg-white/[0.08] border border-white/15 text-slate-100 text-[11px] font-bold flex items-center justify-center uppercase shrink-0">
                                            {{ substr($ticket->technician->name, 0, 2) }}
                                        </div>
                                        <span class="text-xs font-medium text-[#E2ECEF]">
                                            {{ $ticket->technician->name }}
                                        </span>
                                    </div>
                                @else
                                    <span class="italic text-xs text-[#94AEB8]">Not Assigned</span>
                                @endif
                            </td>

                            <!-- Dispatch Actions: Unassign (for In Progress) + Force Assign -->
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                @if($ticket->status === 'Resolved')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-emerald-400/12 text-emerald-300 border border-emerald-400/25 cursor-not-allowed select-none">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                        <span>Resolved</span>
                                    </span>
                                @else
                                    <div class="inline-flex items-center justify-end gap-2">
                                        @if($ticket->status === 'In Progress' && $ticket->tech_id !== null)
                                            <button
                                                type="button"
                                                onclick="openUnassignModal(this)"
                                                data-ticket-id="{{ $ticket->id }}"
                                                data-ticket-code="{{ $ticketCode }}"
                                                data-company-name="{{ $ticket->company?->name ?? 'Unknown Company' }}"
                                                data-tech-name="{{ $ticket->technician?->name ?? 'Assigned Technician' }}"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/[0.06] hover:bg-amber-400/14 text-slate-200 hover:text-amber-200 border border-white/12 hover:border-amber-400/30 transition-all duration-200 cursor-pointer"
                                            >
                                                <i data-lucide="user-minus" class="w-3.5 h-3.5 text-amber-300"></i>
                                                <span>Unassign</span>
                                            </button>
                                        @endif

                                        <button
                                            type="button"
                                            onclick="openForceAssignModal(this)"
                                            data-ticket-id="{{ $ticket->id }}"
                                            data-ticket-code="{{ $ticketCode }}"
                                            data-company-name="{{ $ticket->company?->name ?? 'Unknown Company' }}"
                                            data-asset-name="{{ $ticket->asset?->name ?? 'N/A' }}"
                                            data-priority="{{ $priorityWithScore }}"
                                            data-tech-id="{{ $ticket->tech_id ?? '' }}"
                                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-gradient-to-r hover:from-teal-500 hover:to-emerald-500 text-slate-100 hover:text-[#071A1E] border border-white/15 hover:border-transparent transition-all duration-200 cursor-pointer shadow-sm"
                                        >
                                            <i data-lucide="zap" class="w-3.5 h-3.5 text-teal-300"></i>
                                            <span>Force Assign</span>
                                        </button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="inline-flex flex-col items-center gap-2 text-[#94AEB8]">
                                    <i data-lucide="check-circle-2" class="w-8 h-8 text-emerald-400/75"></i>
                                    <p class="text-sm font-semibold text-[#F8FAFC]">All tenant queues are clear</p>
                                    <p class="text-xs text-[#94AEB8]">No active, open, or escalated tickets at the moment.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                    <tr id="slaFilterEmptyRow" class="hidden">
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="inline-flex flex-col items-center gap-2 text-[#94AEB8]">
                                <i data-lucide="shield-check" class="w-8 h-8 text-emerald-400/80"></i>
                                <p class="text-sm font-semibold text-[#F8FAFC]">Zero SLA Breached active tickets</p>
                                <p class="text-xs text-[#94AEB8]">All active incidents are operating within their tenant SLA thresholds.</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- Escalation Details Modal (Dusk Petrol Glass) -->
<div
    id="escalationDetailsModal"
    onclick="if (event.target === this) closeEscalationModal()"
    class="hidden fixed inset-0 z-50 bg-[#081318]/65 backdrop-blur-sm items-center justify-center p-4"
>
    <div class="nx-modal-panel w-full max-w-xl bg-[#152832]/95 backdrop-blur-2xl border border-white/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-[0_24px_64px_rgba(0,0,0,0.5)] overflow-hidden">
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/90 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-amber-400/14 border border-amber-400/30 flex items-center justify-center text-amber-300">
                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-sm font-bold text-[#F8FAFC]">Escalation Details</h3>
                        <span id="escModalTicketCode" class="font-mono tabular-nums text-xs font-bold px-2 py-0.5 rounded bg-teal-400/14 text-teal-200 border border-teal-400/30">TCK-0000</span>
                        <span id="escModalPriority" class="font-mono tabular-nums text-xs font-semibold px-2 py-0.5 rounded bg-white/[0.07] text-slate-200 border border-white/12">P1 &middot; 27/27</span>
                        <span id="escModalBreachBadge" class="hidden items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-400/14 text-rose-300 border border-rose-400/30">
                            <span class="nx-pulse-rose w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                            <span>SLA Breached</span>
                        </span>
                    </div>
                    <p class="text-xs text-[#94AEB8] mt-0.5">Tier 2 Engineering &amp; Executive Escalation Review</p>
                </div>
            </div>
            <button type="button" onclick="closeEscalationModal()" class="p-1.5 rounded-lg text-slate-300/80 hover:text-white hover:bg-white/[0.08] transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="p-6 space-y-5 max-h-[78vh] overflow-y-auto">
            <!-- Company & Asset Metadata -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div class="p-3.5 rounded-xl bg-[#0F1F27]/90 border border-white/12 space-y-1">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8]">Tenant Organization</span>
                    <div id="escModalCompanyName" class="text-sm font-bold text-[#F8FAFC]">—</div>
                    <div id="escModalCompanySla" class="text-xs text-[#94AEB8] font-mono tabular-nums">—</div>
                </div>
                <div class="p-3.5 rounded-xl bg-[#0F1F27]/90 border border-white/12 space-y-1">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8]">Affected Asset</span>
                    <div id="escModalAssetName" class="text-sm font-bold text-[#F8FAFC]">—</div>
                    <div id="escModalAssetSerial" class="text-xs text-teal-200 font-mono tabular-nums">—</div>
                </div>
            </div>

            <!-- Escalating Tech & Full Escalation Note -->
            <div class="p-4 rounded-xl bg-amber-400/[0.08] border border-amber-400/25 space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-amber-300 flex items-center gap-1.5">
                        <i data-lucide="user-cog" class="w-3.5 h-3.5"></i>
                        <span>Escalated By</span>
                    </span>
                    <span id="escModalTechName" class="text-xs font-bold text-[#F8FAFC] px-2.5 py-0.5 rounded-md bg-white/[0.08] border border-white/12">—</span>
                </div>
                <div id="escModalNote" class="text-sm text-amber-100/95 leading-relaxed whitespace-pre-line pt-1 border-t border-amber-400/15">—</div>
            </div>

            <!-- Full Ticket Issue Description -->
            <div>
                <span class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-2">Full Ticket Issue Description</span>
                <div id="escModalDescription" class="p-4 rounded-xl bg-[#0F1F27]/90 border border-white/12 text-sm text-[#E2ECEF] leading-relaxed whitespace-pre-line">—</div>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 pt-3 border-t border-white/10">
                <button
                    type="button"
                    onclick="closeEscalationModal()"
                    class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition-all duration-200 cursor-pointer"
                >
                    Close
                </button>
                <button
                    id="escModalForceAssignBtn"
                    type="button"
                    onclick="transitionEscalationToForceAssign()"
                    class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl text-xs font-semibold bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] shadow-lg shadow-teal-950/30 transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0 cursor-pointer"
                >
                    <i data-lucide="zap" class="w-3.5 h-3.5"></i>
                    <span>Force Assign Technician</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Admin Unassign / Reclaim Confirmation Modal -->
<div
    id="unassignTicketModal"
    onclick="if (event.target === this) closeUnassignModal()"
    class="hidden fixed inset-0 z-50 bg-[#081318]/65 backdrop-blur-sm items-center justify-center p-4"
>
    <div class="nx-modal-panel w-full max-w-md bg-[#152832]/95 backdrop-blur-2xl border border-white/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-[0_24px_64px_rgba(0,0,0,0.5)] overflow-hidden">
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/90 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-amber-400/14 border border-amber-400/30 flex items-center justify-center text-amber-300">
                    <i data-lucide="user-minus" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-[#F8FAFC]">Unassign &amp; Reclaim Ticket</h3>
                    <p class="text-xs text-[#94AEB8]">Return active dispatch to Open queue for manual control</p>
                </div>
            </div>
            <button type="button" onclick="closeUnassignModal()" class="p-1.5 rounded-lg text-slate-300/80 hover:text-white hover:bg-white/[0.08] transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="unassignTicketForm" method="POST" action="" class="p-6 space-y-4">
            @csrf

            <div class="p-4 rounded-xl bg-[#0F1F27]/90 border border-white/12 space-y-1">
                <div id="unassignModalTicketCode" class="font-mono tabular-nums text-xs font-bold text-teal-200">TCK-0000</div>
                <div id="unassignModalCompanyName" class="text-sm font-semibold text-[#F8FAFC]">—</div>
                <div class="text-xs text-[#94AEB8]">Currently locked on: <strong id="unassignModalTechName" class="text-slate-200">—</strong></div>
            </div>

            <p class="text-xs text-[#94AEB8] leading-relaxed">
                This action frees the technician immediately (<span class="font-mono text-emerald-300">0 / 1 Available</span>), notifies them, and holds the ticket as <strong class="text-sky-300">Open</strong> without triggering Auto-Dispatch so you can reassign manually.
            </p>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-white/10">
                <button
                    type="button"
                    onclick="closeUnassignModal()"
                    class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition-all duration-200 cursor-pointer"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl text-xs font-semibold bg-amber-500 hover:bg-amber-400 text-[#071A1E] shadow-lg shadow-amber-950/30 transition-all duration-200 cursor-pointer"
                >
                    <i data-lucide="undo-2" class="w-3.5 h-3.5"></i>
                    <span>Confirm Unassign</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Force Assign Modal -->
<div
    id="forceAssignModal"
    onclick="if (event.target === this) closeForceAssignModal()"
    class="hidden fixed inset-0 z-50 bg-[#081318]/65 backdrop-blur-sm items-center justify-center p-4"
>
    <div class="nx-modal-panel w-full max-w-lg bg-[#152832]/95 backdrop-blur-2xl border border-white/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-[0_24px_64px_rgba(0,0,0,0.5)] overflow-hidden">
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/90 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-teal-400/14 border border-teal-400/30 flex items-center justify-center text-teal-200">
                    <i data-lucide="zap" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-[#F8FAFC]">Force Assign Incident</h3>
                    <p class="text-xs text-[#94AEB8]">Override queue &amp; dispatch technician immediately</p>
                </div>
            </div>
            <button type="button" onclick="closeForceAssignModal()" class="p-1.5 rounded-lg text-slate-300/80 hover:text-white hover:bg-white/[0.08] transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="forceAssignForm" method="POST" action="" class="p-6 space-y-5">
            @csrf

            <!-- Target Ticket Summary Box -->
            <div class="p-4 rounded-xl bg-[#0F1F27]/90 border border-white/12 space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                    <span id="modalTicketCode" class="font-mono tabular-nums text-xs font-bold text-teal-200">TCK-0000</span>
                    <span id="modalTicketPriority" class="px-2 py-0.5 rounded font-mono tabular-nums text-[11px] font-bold bg-white/[0.07] text-slate-200 border border-white/12">P1 &middot; 27/27</span>
                </div>
                <div id="modalCompanyName" class="text-sm font-semibold text-[#F8FAFC]">—</div>
                <div id="modalAssetName" class="text-xs text-[#94AEB8]">—</div>
            </div>

            <!-- Technician Selector -->
            <div>
                <label for="assignTechSelect" class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-2">
                    Select Field Technician <span class="text-rose-300">*</span>
                </label>
                <select
                    id="assignTechSelect"
                    name="tech_id"
                    required
                    class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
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
                    <div class="mt-2.5 p-3 rounded-xl bg-amber-400/12 border border-amber-400/25 text-xs text-amber-300 flex items-center gap-2">
                        <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0"></i>
                        <span>All field technicians are currently locked on active dispatches (1 / 1 Busy). Unassign an active ticket first to free a slot.</span>
                    </div>
                @else
                    <p class="text-[11px] text-[#94AEB8] mt-2">
                        Available technicians appear first. Busy technicians are locked under the Single-Ticket Dispatch Policy.
                    </p>
                @endif
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-white/10">
                <button
                    type="button"
                    onclick="closeForceAssignModal()"
                    class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition-all duration-200 cursor-pointer"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    {{ $availableTechsCount === 0 ? 'disabled' : '' }}
                    class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl text-xs font-semibold transition-all duration-200 {{ $availableTechsCount === 0 ? 'bg-white/[0.04] text-[#94AEB8]/60 border border-white/10 cursor-not-allowed' : 'bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] shadow-lg shadow-teal-950/30 hover:-translate-y-[1px] active:translate-y-0 cursor-pointer' }}"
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
    const unassignRouteTemplate = @json(route('admin.tickets.unassign', ['ticket' => '__TICKET_ID__']));
    const totalQueueCount = {{ $queueTickets->count() }};

    let activeEscalationPayload = null;

    function populateAndShowForceAssign(payload) {
        const modal = document.getElementById('forceAssignModal');
        const form = document.getElementById('forceAssignForm');

        form.action = assignRouteTemplate.replace('__TICKET_ID__', encodeURIComponent(payload.ticketId));

        document.getElementById('modalTicketCode').textContent = payload.ticketCode;
        document.getElementById('modalCompanyName').textContent = payload.companyName;
        document.getElementById('modalAssetName').textContent = 'Asset: ' + payload.assetName;
        document.getElementById('modalTicketPriority').textContent = payload.priority;

        const select = document.getElementById('assignTechSelect');
        const selectableOption = payload.currentTechId
            ? select.querySelector('option[value="' + payload.currentTechId + '"]:not([disabled])')
            : null;

        if (selectableOption) {
            select.value = payload.currentTechId;
        } else {
            select.selectedIndex = 0;
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function openForceAssignModal(button) {
        populateAndShowForceAssign({
            ticketId: button.getAttribute('data-ticket-id'),
            ticketCode: button.getAttribute('data-ticket-code'),
            companyName: button.getAttribute('data-company-name'),
            assetName: button.getAttribute('data-asset-name'),
            priority: button.getAttribute('data-priority'),
            currentTechId: button.getAttribute('data-tech-id'),
        });
    }

    function closeForceAssignModal() {
        const modal = document.getElementById('forceAssignModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openEscalationModal(button) {
        const modal = document.getElementById('escalationDetailsModal');
        activeEscalationPayload = {
            ticketId: button.getAttribute('data-ticket-id'),
            ticketCode: button.getAttribute('data-ticket-code'),
            priority: button.getAttribute('data-priority'),
            companyName: button.getAttribute('data-company-name'),
            companySla: button.getAttribute('data-company-sla'),
            assetName: button.getAttribute('data-asset-name'),
            assetSerial: button.getAttribute('data-asset-serial'),
            escalatedBy: button.getAttribute('data-escalated-by'),
            escalationNote: button.getAttribute('data-escalation-note'),
            description: button.getAttribute('data-description'),
            slaBreached: button.getAttribute('data-sla-breached') === '1',
            currentTechId: button.getAttribute('data-tech-id'),
        };

        document.getElementById('escModalTicketCode').textContent = activeEscalationPayload.ticketCode;
        document.getElementById('escModalPriority').textContent = activeEscalationPayload.priority;
        document.getElementById('escModalCompanyName').textContent = activeEscalationPayload.companyName;
        document.getElementById('escModalCompanySla').textContent = activeEscalationPayload.companySla;
        document.getElementById('escModalAssetName').textContent = activeEscalationPayload.assetName;
        document.getElementById('escModalAssetSerial').textContent = 'S/N: ' + activeEscalationPayload.assetSerial;
        document.getElementById('escModalTechName').textContent = activeEscalationPayload.escalatedBy;
        document.getElementById('escModalNote').textContent = activeEscalationPayload.escalationNote;
        document.getElementById('escModalDescription').textContent = activeEscalationPayload.description;

        const breachBadge = document.getElementById('escModalBreachBadge');
        if (activeEscalationPayload.slaBreached) {
            breachBadge.classList.remove('hidden');
            breachBadge.classList.add('inline-flex');
        } else {
            breachBadge.classList.add('hidden');
            breachBadge.classList.remove('inline-flex');
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEscalationModal() {
        const modal = document.getElementById('escalationDetailsModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function transitionEscalationToForceAssign() {
        const payload = activeEscalationPayload;
        closeEscalationModal();
        if (payload) {
            populateAndShowForceAssign(payload);
        }
    }

    function openUnassignModal(button) {
        const modal = document.getElementById('unassignTicketModal');
        const form = document.getElementById('unassignTicketForm');
        const ticketId = button.getAttribute('data-ticket-id');

        form.action = unassignRouteTemplate.replace('__TICKET_ID__', encodeURIComponent(ticketId));
        document.getElementById('unassignModalTicketCode').textContent = button.getAttribute('data-ticket-code');
        document.getElementById('unassignModalCompanyName').textContent = button.getAttribute('data-company-name');
        document.getElementById('unassignModalTechName').textContent = button.getAttribute('data-tech-name');

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeUnassignModal() {
        const modal = document.getElementById('unassignTicketModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function filterLiveQueue(mode, shouldScroll) {
        const rows = document.querySelectorAll('tr.nx-queue-row');
        const banner = document.getElementById('slaFilterBanner');
        const emptyRow = document.getElementById('slaFilterEmptyRow');
        const countBadge = document.getElementById('queueVisibleCountBadge');
        const breachedCard = document.getElementById('kpiSlaBreachedCard');
        const totalCard = document.getElementById('kpiTotalActiveCard');

        let visibleCount = 0;

        rows.forEach(function (row) {
            const isBreached = row.getAttribute('data-sla-breached') === 'true';
            if (mode === 'breached' && !isBreached) {
                row.classList.add('hidden');
            } else {
                row.classList.remove('hidden');
                visibleCount++;
            }
        });

        if (mode === 'breached') {
            if (banner) {
                banner.classList.remove('hidden');
                banner.classList.add('inline-flex');
            }
            if (emptyRow) {
                if (visibleCount === 0 && totalQueueCount > 0) {
                    emptyRow.classList.remove('hidden');
                } else {
                    emptyRow.classList.add('hidden');
                }
            }
            if (countBadge) {
                countBadge.textContent = visibleCount + ' SLA Breached';
            }
            if (breachedCard) {
                breachedCard.classList.add('ring-2', 'ring-rose-400/70');
            }
            if (totalCard) {
                totalCard.classList.remove('ring-2', 'ring-teal-300/60');
            }
        } else {
            if (banner) {
                banner.classList.add('hidden');
                banner.classList.remove('inline-flex');
            }
            if (emptyRow) {
                emptyRow.classList.add('hidden');
            }
            if (countBadge) {
                countBadge.textContent = totalQueueCount + ' Active Incidents';
            }
            if (breachedCard) {
                breachedCard.classList.remove('ring-2', 'ring-rose-400/70');
            }
        }

        if (shouldScroll) {
            const queueSection = document.getElementById('live-incident-queue');
            if (queueSection) {
                queueSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeForceAssignModal();
            closeEscalationModal();
            closeUnassignModal();
        }
    });
</script>
@endpush
