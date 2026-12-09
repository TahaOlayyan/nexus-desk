@extends('layouts.admin')

@section('title', 'Resolved Archive')

@section('content')
@php
    $formatTicketDuration = function (?\Illuminate\Support\Carbon $start, ?\Illuminate\Support\Carbon $end): string {
        if (! $start || ! $end) {
            return 'N/A';
        }

        $totalMinutes = max(0, (int) round($start->diffInMinutes($end, false)));

        if ($totalMinutes < 1) {
            return '< 1m';
        }

        if ($totalMinutes < 60) {
            return "{$totalMinutes}m";
        }

        $hours = intdiv($totalMinutes, 60);
        $mins = $totalMinutes % 60;

        return $mins > 0 ? "{$hours}h {$mins}m" : "{$hours}h";
    };

    $complianceColor = $slaComplianceRate >= 90
        ? 'text-emerald-300'
        : ($slaComplianceRate >= 75 ? 'text-amber-300' : 'text-rose-300');
@endphp

<div class="space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]">Resolved Archive</h1>
            <p class="text-sm text-[#94AEB8] mt-1">Cross-tenant audit trail of closed incidents, root causes, and technical worklogs</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 text-xs font-semibold transition-all duration-200">
                <i data-lucide="layout-dashboard" class="w-3.5 h-3.5 text-teal-300"></i>
                <span>Live Queue</span>
            </a>
            <a href="{{ route('admin.sla.reports') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 text-xs font-semibold transition-all duration-200">
                <i data-lucide="bar-chart-3" class="w-3.5 h-3.5 text-teal-300"></i>
                <span>SLA Analytics</span>
            </a>
        </div>
    </div>

    <!-- 3 KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- KPI 1: Total Resolved -->
        <div class="nx-fade-up nx-stagger-1 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-5 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:border-teal-300/25 hover:-translate-y-[2px] transition-all duration-200 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8]">Total Resolved</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-400/12 border border-emerald-400/25 flex items-center justify-center text-emerald-300">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-bold font-mono tabular-nums text-[#F8FAFC] tracking-tight">{{ $totalResolved }}</div>
                <p class="text-xs text-[#94AEB8] mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1">
                    <span><strong class="font-mono tabular-nums text-emerald-300">{{ $slaMetResolvedCount }}</strong> Met</span>
                    <span class="text-white/20">&bull;</span>
                    <span><strong class="font-mono tabular-nums {{ $slaBreachedResolvedCount > 0 ? 'text-rose-300' : 'text-[#94AEB8]' }}">{{ $slaBreachedResolvedCount }}</strong> Breached</span>
                </p>
            </div>
        </div>

        <!-- KPI 2: SLA Compliance Rate -->
        <div class="nx-fade-up nx-stagger-2 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-5 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:border-teal-300/25 hover:-translate-y-[2px] transition-all duration-200 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8]">SLA Compliance Rate</span>
                <div class="w-9 h-9 rounded-xl bg-teal-400/14 border border-teal-400/30 flex items-center justify-center text-teal-200">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-bold font-mono tabular-nums tracking-tight {{ $complianceColor }}">
                    {{ number_format($slaComplianceRate, 1) }}%
                </div>
                <p class="text-xs text-[#94AEB8] mt-1.5">
                    {{ $hasActiveFilters ? 'Adherence across filtered archive slice' : 'Overall contractual SLA adherence' }}
                </p>
            </div>
        </div>

        <!-- KPI 3: Average Resolution Time -->
        <div class="nx-fade-up nx-stagger-3 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-5 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:border-teal-300/25 hover:-translate-y-[2px] transition-all duration-200 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8]">Average Resolution Time</span>
                <div class="w-9 h-9 rounded-xl bg-sky-400/12 border border-sky-400/25 flex items-center justify-center text-sky-300">
                    <i data-lucide="timer" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-bold font-mono tabular-nums text-[#F8FAFC] tracking-tight">{{ $avgResolutionTime }}</div>
                <p class="text-xs text-[#94AEB8] mt-1.5">Mean handling duration from dispatch to closure</p>
            </div>
        </div>
    </div>

    <!-- Frosted Filter Bar -->
    <section class="bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-5 shadow-[0_10px_32px_rgba(4,12,17,0.28)]">
        <form method="GET" action="{{ route('admin.tickets.resolved') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">
            <!-- Company Filter -->
            <div class="lg:col-span-3">
                <label for="filterCompany" class="block text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Company</label>
                <select
                    id="filterCompany"
                    name="company_id"
                    class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-3.5 py-2.5 text-xs font-medium text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
                    <option value="">All Companies</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" {{ (int) $companyId === (int) $company->id ? 'selected' : '' }}>
                            {{ $company->name }} ({{ $company->contract_tier }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Technician Filter -->
            <div class="lg:col-span-3">
                <label for="filterTech" class="block text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Technician</label>
                <select
                    id="filterTech"
                    name="tech_id"
                    class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-3.5 py-2.5 text-xs font-medium text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
                    <option value="">All Technicians</option>
                    @foreach($technicians as $tech)
                        <option value="{{ $tech->id }}" {{ (int) $techId === (int) $tech->id ? 'selected' : '' }}>
                            {{ $tech->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- SLA Status Filter -->
            <div class="lg:col-span-2">
                <label for="filterSla" class="block text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">SLA Status</label>
                <select
                    id="filterSla"
                    name="sla"
                    class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-3.5 py-2.5 text-xs font-medium text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
                    <option value="" {{ $slaFilter === '' ? 'selected' : '' }}>All</option>
                    <option value="met" {{ $slaFilter === 'met' ? 'selected' : '' }}>SLA Met</option>
                    <option value="breached" {{ $slaFilter === 'breached' ? 'selected' : '' }}>SLA Breached</option>
                </select>
            </div>

            <!-- Search Input -->
            <div class="sm:col-span-2 lg:col-span-4 flex flex-wrap sm:flex-nowrap items-end gap-2">
                <div class="flex-1 min-w-[180px]">
                    <label for="filterQuery" class="block text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Search</label>
                    <div class="relative">
                        <i data-lucide="search" class="w-3.5 h-3.5 text-[#94AEB8] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input
                            id="filterQuery"
                            type="text"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Ticket ID or keywords..."
                            class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl pl-9 pr-3.5 py-2.5 text-xs text-slate-100 placeholder:text-slate-400/75 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                        >
                    </div>
                </div>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] text-xs font-semibold shadow-lg shadow-teal-950/30 transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0 cursor-pointer shrink-0"
                >
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                    <span>Apply</span>
                </button>

                @if($hasActiveFilters)
                    <a
                        href="{{ route('admin.tickets.resolved') }}"
                        class="inline-flex items-center justify-center gap-1 px-3.5 py-2.5 rounded-xl bg-white/[0.08] hover:bg-white/[0.14] text-slate-200 border border-white/15 text-xs font-semibold transition-all duration-200 shrink-0"
                    >
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 text-rose-300"></i>
                        <span>Reset</span>
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- Resolved Tickets Audit Table -->
    <section class="bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl overflow-hidden shadow-[0_10px_32px_rgba(4,12,17,0.28)]">
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/75 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.75)]"></span>
                <div>
                    <h2 class="text-sm font-bold text-[#F8FAFC]">Closed Incident Registry</h2>
                    <p class="text-xs text-[#94AEB8]">Ordered by most recently resolved across all client tenants</p>
                </div>
            </div>

            <span class="px-2.5 py-1 rounded-lg bg-white/[0.07] border border-white/12 text-slate-200 font-mono tabular-nums text-xs font-semibold">
                {{ $resolvedTickets->total() }} {{ \Illuminate\Support\Str::plural('Record', $resolvedTickets->total()) }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#12232C]/90 text-slate-300/80 text-[11px] font-semibold uppercase tracking-wider border-b border-white/10">
                    <tr>
                        <th class="px-5 py-3.5">Ticket ID</th>
                        <th class="px-5 py-3.5">Company &amp; Asset</th>
                        <th class="px-5 py-3.5">Priority</th>
                        <th class="px-5 py-3.5">Resolved By</th>
                        <th class="px-5 py-3.5">Resolution Time &amp; SLA</th>
                        <th class="px-5 py-3.5">Resolved At</th>
                        <th class="px-5 py-3.5 text-right">Audit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.07] text-[#E2ECEF]">
                    @forelse($resolvedTickets as $ticket)
                        @php
                            $ticketCode = 'TCK-' . str_pad((string) $ticket->id, 4, '0', STR_PAD_LEFT);
                            $isBreached = (bool) $ticket->sla_breached;
                            $priorityWithScore = $ticket->priority . ' · ' . $ticket->priority_score . '/27';

                            $priorityMeta = match ($ticket->priority) {
                                'P1'    => ['pill' => 'bg-rose-400/14 text-rose-300 border-rose-400/30',   'dot' => 'bg-rose-400'],
                                'P2'    => ['pill' => 'bg-amber-400/12 text-amber-300 border-amber-400/25', 'dot' => 'bg-amber-400'],
                                default => ['pill' => 'bg-sky-400/12 text-sky-300 border-sky-400/25',       'dot' => 'bg-sky-400'],
                            };

                            $tierDot = match ($ticket->company?->contract_tier) {
                                'Gold'   => 'bg-[#FBBF24]',
                                'Silver' => 'bg-[#CBD5E1]',
                                default  => 'bg-[#D97706]',
                            };

                            $startTimestamp = $ticket->assigned_at ?? $ticket->created_at;
                            $durationFormatted = $formatTicketDuration($startTimestamp, $ticket->resolved_at);

                            // Safely normalize actions_taken whether array, JSON string, plain string, or empty
                            $rawActions = $ticket->getRawOriginal('actions_taken');
                            $normalizedActions = [];
                            if (is_array($ticket->actions_taken)) {
                                $normalizedActions = array_values(array_filter(
                                    $ticket->actions_taken,
                                    fn ($item) => is_string($item) && trim($item) !== ''
                                ));
                            } elseif (is_string($rawActions) && trim($rawActions) !== '') {
                                $decoded = json_decode($rawActions, true);
                                if (is_array($decoded)) {
                                    $normalizedActions = array_values(array_filter(
                                        $decoded,
                                        fn ($item) => is_string($item) && trim($item) !== ''
                                    ));
                                } else {
                                    $normalizedActions = [trim($rawActions)];
                                }
                            }

                            $companyMetaLabel = $ticket->company
                                ? ($ticket->company->contract_tier . ' Tier · ' . $ticket->company->sla_response_minutes . 'm SLA')
                                : 'Standard SLA';
                        @endphp
                        <tr class="hover:bg-teal-300/[0.06] transition-colors duration-150 align-top">
                            <!-- Ticket ID -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="font-mono tabular-nums font-bold text-teal-200">
                                    {{ $ticketCode }}
                                </div>
                                <div class="text-[11px] text-[#94AEB8] mt-0.5">
                                    {{ $ticket->category }}
                                </div>
                            </td>

                            <!-- Company & Asset -->
                            <td class="px-5 py-4 min-w-[220px] max-w-xs">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $tierDot }} shrink-0"></span>
                                    <span class="font-semibold text-[#F8FAFC] truncate">{{ $ticket->company?->name ?? 'N/A' }}</span>
                                </div>
                                <div class="text-xs text-[#E2ECEF] truncate mt-0.5" title="{{ $ticket->asset?->name }}">
                                    {{ $ticket->asset?->name ?? 'N/A' }}
                                    @if($ticket->asset?->serial_number)
                                        <span class="font-mono tabular-nums text-[11px] text-[#94AEB8]">&bull; {{ $ticket->asset->serial_number }}</span>
                                    @endif
                                </div>
                                @if($ticket->root_cause)
                                    <div class="text-[11px] text-[#94AEB8] truncate mt-1" title="{{ $ticket->root_cause }}">
                                        <span class="text-teal-300/90 font-medium">Root Cause:</span> {{ $ticket->root_cause }}
                                    </div>
                                @endif
                            </td>

                            <!-- Priority -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md font-mono tabular-nums text-xs font-semibold border {{ $priorityMeta['pill'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $priorityMeta['dot'] }}"></span>
                                    <span>{{ $ticket->priority }} &middot; {{ $ticket->priority_score }}/27</span>
                                </span>
                            </td>

                            <!-- Resolved By -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if($ticket->technician)
                                    <div class="flex items-center gap-2.5">
                                        @if($ticket->technician->avatar)
                                            <img
                                                src="{{ asset('storage/' . $ticket->technician->avatar) }}"
                                                alt="{{ $ticket->technician->name }}"
                                                class="w-7 h-7 rounded-lg object-cover border border-white/20 shrink-0"
                                            >
                                        @else
                                            <div class="w-7 h-7 rounded-lg bg-teal-400/14 border border-teal-400/30 text-teal-200 text-[11px] font-bold flex items-center justify-center uppercase shrink-0">
                                                {{ substr($ticket->technician->name, 0, 2) }}
                                            </div>
                                        @endif
                                        <span class="text-xs font-medium text-[#E2ECEF]">{{ $ticket->technician->name }}</span>
                                    </div>
                                @else
                                    <span class="italic text-xs text-[#94AEB8]">Unassigned</span>
                                @endif
                            </td>

                            <!-- Resolution Time & SLA -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="flex flex-col items-start gap-1">
                                    @if($isBreached)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-rose-400/14 text-rose-300 border border-rose-400/30">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                                            <span>Breached</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-400/12 text-emerald-300 border border-emerald-400/25">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                            <span>Met</span>
                                        </span>
                                    @endif

                                    <span class="inline-flex items-center gap-1 font-mono tabular-nums text-xs text-[#E2ECEF]">
                                        <i data-lucide="timer" class="w-3 h-3 text-teal-300"></i>
                                        <span>{{ $durationFormatted }}</span>
                                    </span>
                                </div>
                            </td>

                            <!-- Resolved At -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if($ticket->resolved_at)
                                    <div class="font-mono tabular-nums text-xs font-medium text-[#E2ECEF]">
                                        {{ $ticket->resolved_at->format('M d, Y h:i A') }}
                                    </div>
                                    <div class="text-[11px] text-[#94AEB8] mt-0.5">
                                        {{ $ticket->resolved_at->diffForHumans() }}
                                    </div>
                                @else
                                    <span class="text-xs text-[#94AEB8]">N/A</span>
                                @endif
                            </td>

                            <!-- Audit Button -->
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <button
                                    type="button"
                                    onclick="openResolutionAuditModal(this)"
                                    data-ticket-code="{{ $ticketCode }}"
                                    data-priority="{{ $priorityWithScore }}"
                                    data-category="{{ $ticket->category }}"
                                    data-company-name="{{ $ticket->company?->name ?? 'N/A' }}"
                                    data-company-meta="{{ $companyMetaLabel }}"
                                    data-asset-name="{{ $ticket->asset?->name ?? 'N/A' }}"
                                    data-asset-serial="{{ $ticket->asset?->serial_number ?? 'N/A' }}"
                                    data-sla-breached="{{ $isBreached ? '1' : '0' }}"
                                    data-duration="{{ $durationFormatted }}"
                                    data-description="{{ $ticket->description }}"
                                    data-root-cause="{{ $ticket->root_cause ?? '' }}"
                                    data-actions='@json($normalizedActions)'
                                    data-worklog="{{ $ticket->worklog_notes ?? '' }}"
                                    data-created-at="{{ $ticket->created_at?->format('M d, Y h:i A') ?? 'N/A' }}"
                                    data-assigned-at="{{ $ticket->assigned_at?->format('M d, Y h:i A') ?? 'N/A' }}"
                                    data-resolved-at="{{ $ticket->resolved_at?->format('M d, Y h:i A') ?? 'N/A' }}"
                                    data-tech-name="{{ $ticket->technician?->name ?? 'Unassigned' }}"
                                    data-tech-email="{{ $ticket->technician?->email ?? '' }}"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-teal-400/18 text-slate-100 hover:text-teal-200 border border-white/15 hover:border-teal-300/35 transition-all duration-200 cursor-pointer shadow-sm"
                                >
                                    <i data-lucide="file-search" class="w-3.5 h-3.5 text-teal-300"></i>
                                    <span>View Details</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center">
                                <div class="inline-flex flex-col items-center gap-2.5 text-[#94AEB8]">
                                    <div class="w-11 h-11 rounded-2xl bg-white/[0.06] border border-white/12 flex items-center justify-center text-teal-300/80">
                                        <i data-lucide="archive" class="w-5 h-5"></i>
                                    </div>
                                    <p class="text-sm font-semibold text-[#F8FAFC]">No matching resolved tickets</p>
                                    <p class="text-xs text-[#94AEB8]">
                                        {{ $hasActiveFilters ? 'Try broadening or resetting your filter criteria.' : 'Resolved incidents across tenant organizations will appear here.' }}
                                    </p>
                                    @if($hasActiveFilters)
                                        <a href="{{ route('admin.tickets.resolved') }}" class="mt-1 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-teal-200 border border-white/15 transition">
                                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                                            <span>Clear Filters</span>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Dusk Petrol Glass Pagination Footer -->
        @if($resolvedTickets->hasPages())
            <div class="px-6 py-4 border-t border-white/10 bg-[#12232C]/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="text-xs text-[#94AEB8]">
                    Showing
                    <span class="font-mono tabular-nums font-semibold text-[#F8FAFC]">{{ $resolvedTickets->firstItem() }}</span>
                    to
                    <span class="font-mono tabular-nums font-semibold text-[#F8FAFC]">{{ $resolvedTickets->lastItem() }}</span>
                    of
                    <span class="font-mono tabular-nums font-semibold text-[#F8FAFC]">{{ $resolvedTickets->total() }}</span>
                    resolved incidents
                </div>

                <div class="flex flex-wrap items-center gap-1.5">
                    @if($resolvedTickets->onFirstPage())
                        <span class="px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/[0.03] text-[#94AEB8]/50 border border-white/10 cursor-not-allowed select-none">
                            Previous
                        </span>
                    @else
                        <a href="{{ $resolvedTickets->previousPageUrl() }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition">
                            Previous
                        </a>
                    @endif

                    @foreach($resolvedTickets->getUrlRange(max(1, $resolvedTickets->currentPage() - 2), min($resolvedTickets->lastPage(), $resolvedTickets->currentPage() + 2)) as $page => $url)
                        @if($page === $resolvedTickets->currentPage())
                            <span class="px-3 py-1.5 rounded-xl font-mono tabular-nums text-xs font-bold bg-teal-400/20 text-teal-200 border border-teal-300/35 shadow-[0_0_16px_rgba(45,212,191,0.14)]">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="px-3 py-1.5 rounded-xl font-mono tabular-nums text-xs font-semibold bg-white/[0.06] hover:bg-white/[0.12] text-slate-200 border border-white/12 transition">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    @if($resolvedTickets->hasMorePages())
                        <a href="{{ $resolvedTickets->nextPageUrl() }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition">
                            Next
                        </a>
                    @else
                        <span class="px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/[0.03] text-[#94AEB8]/50 border border-white/10 cursor-not-allowed select-none">
                            Next
                        </span>
                    @endif
                </div>
            </div>
        @endif
    </section>
</div>

<!-- Resolution Audit Modal (Dusk Petrol Glass) -->
<div
    id="resolutionAuditModal"
    onclick="if (event.target === this) closeResolutionAuditModal()"
    class="hidden fixed inset-0 z-50 bg-[#081318]/65 backdrop-blur-sm items-center justify-center p-4"
>
    <div class="nx-modal-panel w-full max-w-2xl bg-[#152832]/95 backdrop-blur-2xl border border-white/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-[0_24px_64px_rgba(0,0,0,0.5)] overflow-hidden">
        <!-- Modal Header -->
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/90 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-emerald-400/14 border border-emerald-400/30 flex items-center justify-center text-emerald-300 shrink-0">
                    <i data-lucide="file-check-2" class="w-4 h-4"></i>
                </div>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-sm font-bold text-[#F8FAFC]">Resolution Audit Report</h3>
                        <span id="auditModalTicketCode" class="font-mono tabular-nums text-xs font-bold px-2 py-0.5 rounded bg-teal-400/14 text-teal-200 border border-teal-400/30">TCK-0000</span>
                        <span id="auditModalPriority" class="font-mono tabular-nums text-xs font-semibold px-2 py-0.5 rounded bg-white/[0.07] text-slate-200 border border-white/12">P1 &middot; 23/27</span>
                        <span id="auditModalSlaBadge" class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-400/12 text-emerald-300 border border-emerald-400/25">
                            <span id="auditModalSlaDot" class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            <span id="auditModalSlaText">SLA Met</span>
                        </span>
                    </div>
                    <p id="auditModalCategorySubtitle" class="text-xs text-[#94AEB8] mt-0.5">Technical closure &amp; root-cause verification</p>
                </div>
            </div>

            <button type="button" onclick="closeResolutionAuditModal()" class="p-1.5 rounded-lg text-slate-300/80 hover:text-white hover:bg-white/[0.08] transition cursor-pointer shrink-0">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="p-6 space-y-5 max-h-[78vh] overflow-y-auto">
            <!-- Tenant & Asset Metadata -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div class="p-3.5 rounded-xl bg-[#0F1F27]/90 border border-white/12 space-y-1">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8]">Tenant Organization</span>
                    <div id="auditModalCompanyName" class="text-sm font-bold text-[#F8FAFC]">—</div>
                    <div id="auditModalCompanyMeta" class="text-xs text-[#94AEB8] font-mono tabular-nums">—</div>
                </div>

                <div class="p-3.5 rounded-xl bg-[#0F1F27]/90 border border-white/12 space-y-1">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8]">Affected CMDB Asset</span>
                    <div id="auditModalAssetName" class="text-sm font-bold text-[#F8FAFC]">—</div>
                    <div id="auditModalAssetSerial" class="text-xs text-teal-200 font-mono tabular-nums">—</div>
                </div>
            </div>

            <!-- Original Issue Description -->
            <div>
                <span class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-2">Original Issue Description</span>
                <div id="auditModalDescription" class="p-4 rounded-xl bg-[#0F1F27]/90 border border-white/12 text-sm text-[#E2ECEF] leading-relaxed whitespace-pre-line">—</div>
            </div>

            <!-- Highlighted Root Cause Block -->
            <div class="p-4 rounded-xl bg-teal-400/[0.08] border border-teal-400/25 space-y-1.5">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-teal-300 flex items-center gap-1.5">
                    <i data-lucide="crosshair" class="w-3.5 h-3.5"></i>
                    <span>Identified Root Cause</span>
                </span>
                <div id="auditModalRootCause" class="text-sm font-semibold text-[#F8FAFC] leading-relaxed">—</div>
            </div>

            <!-- Actions Taken Chips -->
            <div>
                <span class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-2">Actions Taken</span>
                <div id="auditModalActionsList" class="flex flex-wrap gap-2"></div>
            </div>

            <!-- Technician Worklog Notes -->
            <div>
                <span class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-2">Technician Worklog Notes</span>
                <div id="auditModalWorklog" class="p-4 rounded-xl bg-[#0F1F27]/90 border border-white/12 text-sm text-[#E2ECEF] leading-relaxed whitespace-pre-line">—</div>
            </div>

            <!-- Audit Timeline & Resolver Attribution -->
            <div class="p-4 rounded-xl bg-[#12232C]/85 border border-white/12 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-white/10">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8] flex items-center gap-1.5">
                        <i data-lucide="clock" class="w-3.5 h-3.5 text-teal-300"></i>
                        <span>Audit Lifecycle Timeline</span>
                    </span>
                    <span id="auditModalDurationPill" class="px-2.5 py-0.5 rounded-md font-mono tabular-nums text-xs font-semibold bg-white/[0.07] text-teal-200 border border-white/12">
                        Duration: —
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="p-3 rounded-xl bg-[#0F1F27]/85 border border-white/10">
                        <div class="text-[10px] font-semibold uppercase tracking-wider text-[#94AEB8]">1. Created At</div>
                        <div id="auditModalCreatedAt" class="font-mono tabular-nums text-xs font-semibold text-[#E2ECEF] mt-1">—</div>
                    </div>
                    <div class="p-3 rounded-xl bg-[#0F1F27]/85 border border-white/10">
                        <div class="text-[10px] font-semibold uppercase tracking-wider text-[#94AEB8]">2. Assigned At</div>
                        <div id="auditModalAssignedAt" class="font-mono tabular-nums text-xs font-semibold text-teal-200 mt-1">—</div>
                    </div>
                    <div class="p-3 rounded-xl bg-[#0F1F27]/85 border border-white/10">
                        <div class="text-[10px] font-semibold uppercase tracking-wider text-[#94AEB8]">3. Resolved At</div>
                        <div id="auditModalResolvedAt" class="font-mono tabular-nums text-xs font-semibold text-emerald-300 mt-1">—</div>
                    </div>
                </div>

                <div class="pt-3 border-t border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                    <div class="flex items-center gap-2">
                        <span class="text-[#94AEB8]">Resolved By:</span>
                        <strong id="auditModalTechName" class="text-[#F8FAFC] font-semibold">—</strong>
                    </div>
                    <a
                        id="auditModalTechEmailLink"
                        href="#"
                        class="hidden items-center gap-1.5 font-mono text-teal-300 hover:text-teal-200 underline underline-offset-2 transition"
                    >
                        <i data-lucide="mail" class="w-3.5 h-3.5 shrink-0"></i>
                        <span id="auditModalTechEmailText"></span>
                    </a>
                </div>
            </div>

            <div class="flex justify-end pt-2 border-t border-white/10">
                <button
                    type="button"
                    onclick="closeResolutionAuditModal()"
                    class="px-5 py-2 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition-all duration-200 cursor-pointer"
                >
                    Close Audit View
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openResolutionAuditModal(button) {
        const modal = document.getElementById('resolutionAuditModal');
        if (!modal) return;

        const ticketCode = button.getAttribute('data-ticket-code') || 'TCK-0000';
        const priority = button.getAttribute('data-priority') || 'P3';
        const category = button.getAttribute('data-category') || 'Incident';
        const companyName = button.getAttribute('data-company-name') || 'N/A';
        const companyMeta = button.getAttribute('data-company-meta') || '';
        const assetName = button.getAttribute('data-asset-name') || 'N/A';
        const assetSerial = button.getAttribute('data-asset-serial') || 'N/A';
        const isBreached = button.getAttribute('data-sla-breached') === '1';
        const duration = button.getAttribute('data-duration') || 'N/A';
        const description = button.getAttribute('data-description') || 'No description provided.';
        const rootCause = (button.getAttribute('data-root-cause') || '').trim();
        const worklog = (button.getAttribute('data-worklog') || '').trim();
        const createdAt = button.getAttribute('data-created-at') || 'N/A';
        const assignedAt = button.getAttribute('data-assigned-at') || 'N/A';
        const resolvedAt = button.getAttribute('data-resolved-at') || 'N/A';
        const techName = button.getAttribute('data-tech-name') || 'Unassigned';
        const techEmail = (button.getAttribute('data-tech-email') || '').trim();

        let actions = [];
        const rawActions = button.getAttribute('data-actions');
        if (rawActions) {
            try {
                const parsed = JSON.parse(rawActions);
                if (Array.isArray(parsed)) {
                    actions = parsed.filter(function (item) {
                        return typeof item === 'string' && item.trim() !== '';
                    });
                } else if (typeof parsed === 'string' && parsed.trim() !== '') {
                    actions = [parsed.trim()];
                }
            } catch (e) {
                if (rawActions.trim() !== '') {
                    actions = [rawActions.trim()];
                }
            }
        }

        document.getElementById('auditModalTicketCode').textContent = ticketCode;
        document.getElementById('auditModalPriority').textContent = priority;
        document.getElementById('auditModalCategorySubtitle').textContent = category + ' Category \u00B7 Closed Incident Audit';
        document.getElementById('auditModalCompanyName').textContent = companyName;
        document.getElementById('auditModalCompanyMeta').textContent = companyMeta;
        document.getElementById('auditModalAssetName').textContent = assetName;
        document.getElementById('auditModalAssetSerial').textContent = 'S/N: ' + assetSerial;
        document.getElementById('auditModalDescription').textContent = description;
        document.getElementById('auditModalRootCause').textContent = rootCause !== '' ? rootCause : 'No specific root cause documented.';
        document.getElementById('auditModalWorklog').textContent = worklog !== '' ? worklog : 'No worklog notes recorded.';
        document.getElementById('auditModalDurationPill').textContent = 'Resolution Time: ' + duration;
        document.getElementById('auditModalCreatedAt').textContent = createdAt;
        document.getElementById('auditModalAssignedAt').textContent = assignedAt;
        document.getElementById('auditModalResolvedAt').textContent = resolvedAt;
        document.getElementById('auditModalTechName').textContent = techName;

        const slaBadge = document.getElementById('auditModalSlaBadge');
        const slaDot = document.getElementById('auditModalSlaDot');
        const slaText = document.getElementById('auditModalSlaText');
        if (isBreached) {
            slaBadge.className = 'inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-400/14 text-rose-300 border border-rose-400/30';
            slaDot.className = 'w-1.5 h-1.5 rounded-full bg-rose-400';
            slaText.textContent = 'SLA Breached';
        } else {
            slaBadge.className = 'inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-400/12 text-emerald-300 border border-emerald-400/25';
            slaDot.className = 'w-1.5 h-1.5 rounded-full bg-emerald-400';
            slaText.textContent = 'SLA Met';
        }

        const actionsContainer = document.getElementById('auditModalActionsList');
        actionsContainer.innerHTML = '';
        if (actions.length > 0) {
            actions.forEach(function (actionLabel) {
                const chip = document.createElement('span');
                chip.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-medium bg-white/[0.07] text-slate-100 border border-white/12';

                const dot = document.createElement('span');
                dot.className = 'w-1.5 h-1.5 rounded-full bg-teal-300 shrink-0';

                const label = document.createElement('span');
                label.textContent = actionLabel;

                chip.appendChild(dot);
                chip.appendChild(label);
                actionsContainer.appendChild(chip);
            });
        } else {
            const emptyNote = document.createElement('span');
            emptyNote.className = 'text-xs italic text-[#94AEB8]';
            emptyNote.textContent = 'No standardized action tags recorded.';
            actionsContainer.appendChild(emptyNote);
        }

        const emailLink = document.getElementById('auditModalTechEmailLink');
        const emailText = document.getElementById('auditModalTechEmailText');
        if (techEmail !== '') {
            emailLink.href = 'mailto:' + techEmail;
            emailText.textContent = techEmail;
            emailLink.classList.remove('hidden');
            emailLink.classList.add('inline-flex');
        } else {
            emailLink.href = '#';
            emailText.textContent = '';
            emailLink.classList.add('hidden');
            emailLink.classList.remove('inline-flex');
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeResolutionAuditModal() {
        const modal = document.getElementById('resolutionAuditModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeResolutionAuditModal();
        }
    });
</script>
@endpush
