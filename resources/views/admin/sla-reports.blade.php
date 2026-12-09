@extends('layouts.admin')

@section('title', 'SLA Compliance & Analytics')

@section('content')
<div class="space-y-6">

    <!-- Print-Only Executive Banner -->
    <div class="hidden print-only border-b-2 border-slate-300 pb-4 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Nexus Desk — Executive SLA Compliance Report</h1>
                <p class="text-sm text-slate-600 mt-1">Reporting Window: Last {{ $days }} Days &bull; Generated {{ now()->format('M d, Y H:i') }}</p>
            </div>
            <div class="text-right text-xs text-slate-500">
                <div>Prepared by: {{ Auth::user()->name }}</div>
                <div>Multi-Tenant B2B IT Service Desk</div>
            </div>
        </div>
    </div>

    <!-- Screen Header + Timeframe Filter + Export Report -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 no-print">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]">SLA Compliance &amp; Analytics</h1>
            <p class="text-sm text-[#94AEB8] mt-1">Contractual response tracking, resolution velocity, and breach auditing across all tenants</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <!-- Working Timeframe Filter Form -->
            <form method="GET" action="{{ route('admin.sla.reports') }}" class="inline-flex items-center gap-2">
                <label for="slaDaysSelect" class="text-xs font-semibold text-[#94AEB8]">Window:</label>
                <select
                    id="slaDaysSelect"
                    name="days"
                    onchange="this.form.submit()"
                    class="bg-[#0F1F27]/90 border border-white/15 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 cursor-pointer transition"
                >
                    <option value="7" {{ $days === 7 ? 'selected' : '' }}>Last 7 Days</option>
                    <option value="30" {{ $days === 30 ? 'selected' : '' }}>Last 30 Days</option>
                    <option value="90" {{ $days === 90 ? 'selected' : '' }}>Last 90 Days</option>
                </select>
            </form>

            <!-- Export Report Button -->
            <button
                type="button"
                onclick="window.print()"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] text-xs font-semibold shadow-lg shadow-teal-950/30 transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0 cursor-pointer"
            >
                <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                <span>Export Report</span>
            </button>
        </div>
    </div>

    <!-- 4 KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <!-- KPI 1: Overall Compliance % -->
        <div class="nx-fade-up nx-stagger-1 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-5 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:border-teal-300/25 hover:-translate-y-[2px] transition-all duration-200 print-card">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8] print-text-dark">Overall Compliance</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-400/12 border border-emerald-400/25 flex items-center justify-center text-emerald-300 no-print">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-bold font-mono tabular-nums tracking-tight print-text-dark {{ $overallCompliance >= 90 ? 'text-emerald-300' : ($overallCompliance >= 75 ? 'text-amber-300' : 'text-rose-300') }}">
                    {{ number_format($overallCompliance, 1) }}%
                </div>
                <p class="text-xs text-[#94AEB8] mt-1.5 print-subtext">Across <span class="font-mono tabular-nums">{{ $totalTickets }}</span> tickets in last <span class="font-mono tabular-nums">{{ $days }}</span> days</p>
            </div>
        </div>

        <!-- KPI 2: Avg Resolution Time -->
        <div class="nx-fade-up nx-stagger-2 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-5 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:border-teal-300/25 hover:-translate-y-[2px] transition-all duration-200 print-card">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8] print-text-dark">Avg Resolution Time</span>
                <div class="w-9 h-9 rounded-xl bg-teal-400/14 border border-teal-400/30 flex items-center justify-center text-teal-200 no-print">
                    <i data-lucide="timer" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-bold font-mono tabular-nums text-[#F8FAFC] tracking-tight print-text-dark">{{ $avgResolutionTime }}</div>
                <p class="text-xs text-[#94AEB8] mt-1.5 print-subtext">Mean time from assignment to closure</p>
            </div>
        </div>

        <!-- KPI 3: Met SLA Target -->
        <div class="nx-fade-up nx-stagger-3 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-5 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:border-teal-300/25 hover:-translate-y-[2px] transition-all duration-200 print-card">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8] print-text-dark">Met SLA Target</span>
                <div class="w-9 h-9 rounded-xl bg-sky-400/12 border border-sky-400/25 flex items-center justify-center text-sky-300 no-print">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-bold font-mono tabular-nums text-emerald-300 tracking-tight print-text-dark">{{ $metSlaCount }}</div>
                <p class="text-xs text-[#94AEB8] mt-1.5 print-subtext">Incidents handled within tenant SLA</p>
            </div>
        </div>

        <!-- KPI 4: SLA Breaches -->
        <div class="nx-fade-up nx-stagger-4 backdrop-blur-xl ring-1 ring-inset ring-white/[0.05] rounded-2xl p-5 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:-translate-y-[2px] transition-all duration-200 print-card {{ $breachesCount > 0 ? 'bg-rose-950/35 border border-rose-400/35 hover:border-rose-400/50' : 'bg-[#172B35]/78 border border-white/12 hover:border-teal-300/25' }}">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider print-text-dark {{ $breachesCount > 0 ? 'text-rose-300' : 'text-[#94AEB8]' }}">
                    SLA Breaches
                </span>
                <div class="w-9 h-9 rounded-xl flex items-center justify-center border no-print {{ $breachesCount > 0 ? 'bg-rose-400/14 border-rose-400/30 text-rose-300' : 'bg-white/[0.07] border-white/12 text-slate-200' }}">
                    <i data-lucide="flame" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-bold font-mono tabular-nums tracking-tight print-text-dark {{ $breachesCount > 0 ? 'text-rose-300' : 'text-[#F8FAFC]' }}">
                    {{ $breachesCount }}
                </div>
                <p class="text-xs mt-1.5 print-subtext {{ $breachesCount > 0 ? 'text-rose-200/85' : 'text-[#94AEB8]' }}">
                    Contractual SLA violations logged
                </p>
            </div>
        </div>
    </div>

    <!-- Compliance Breakdown by Company Table -->
    <section class="bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl overflow-hidden shadow-[0_10px_32px_rgba(4,12,17,0.28)] print-card">
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/75 flex items-center justify-between print-card">
            <div>
                <h2 class="text-sm font-bold text-[#F8FAFC] print-text-dark">Compliance Breakdown by Company</h2>
                <p class="text-xs text-[#94AEB8] print-subtext">Per-tenant SLA adherence over the last <span class="font-mono tabular-nums">{{ $days }}</span> days</p>
            </div>
            <span class="text-xs font-mono tabular-nums font-semibold text-[#94AEB8] print-subtext">{{ $companyBreakdown->count() }} Tenants</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#12232C]/90 text-slate-300/80 text-[11px] font-semibold uppercase tracking-wider border-b border-white/10">
                    <tr>
                        <th class="px-6 py-3.5">Company</th>
                        <th class="px-6 py-3.5">Contract Tier</th>
                        <th class="px-6 py-3.5">Target SLA</th>
                        <th class="px-6 py-3.5">Avg Resolution Time</th>
                        <th class="px-6 py-3.5">Total Tickets</th>
                        <th class="px-6 py-3.5 min-w-[220px]">SLA Compliance</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.07] text-[#E2ECEF]">
                    @forelse($companyBreakdown as $row)
                        @php
                            $comp = $row['company'];
                            $pct = $row['compliance_percent'];

                            $tierDot = match ($comp->contract_tier) {
                                'Gold'   => 'bg-[#FBBF24]',
                                'Silver' => 'bg-[#CBD5E1]',
                                default  => 'bg-[#D97706]',
                            };

                            $barColor = $pct >= 90
                                ? 'bg-emerald-400'
                                : ($pct >= 75 ? 'bg-amber-400' : 'bg-rose-400');

                            $pctTextColor = $pct >= 90
                                ? 'text-emerald-300'
                                : ($pct >= 75 ? 'text-amber-300' : 'text-rose-300');
                        @endphp
                        <tr class="hover:bg-teal-300/[0.06] transition-colors duration-150">
                            <td class="px-6 py-4 font-semibold text-[#F8FAFC] whitespace-nowrap print-text-dark">
                                {{ $comp->name }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-white/[0.07] text-slate-200 border border-white/12 print-badge">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $tierDot }}"></span>
                                    {{ $comp->contract_tier }}
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap font-mono tabular-nums text-xs text-[#E2ECEF] print-text-dark">
                                {{ $comp->sla_response_minutes }} mins
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap font-mono tabular-nums font-medium text-[#E2ECEF] print-text-dark">
                                {{ $row['avg_resolution_time'] }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap font-mono tabular-nums font-semibold text-[#F8FAFC] print-text-dark">
                                {{ $row['total_tickets'] }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex-1 h-2 bg-[#0F1F27] rounded-full overflow-hidden border border-white/10 print-track">
                                        <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $pct }}%"></div>
                                    </div>
                                    <span class="font-mono tabular-nums text-xs font-bold w-11 text-right {{ $pctTextColor }} print-text-dark">
                                        {{ $pct }}%
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-[#94AEB8]">
                                No tenant companies available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Recent SLA Breach Log Table -->
    <section class="bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl overflow-hidden shadow-[0_10px_32px_rgba(4,12,17,0.28)] print-card">
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/75 flex items-center justify-between print-card">
            <div class="flex items-center gap-2.5">
                <span class="nx-pulse-rose w-2 h-2 rounded-full bg-rose-400 no-print"></span>
                <div>
                    <h2 class="text-sm font-bold text-[#F8FAFC] print-text-dark">Recent SLA Breach Log</h2>
                    <p class="text-xs text-[#94AEB8] print-subtext">Detailed audit log of tickets exceeding tenant SLA thresholds</p>
                </div>
            </div>

            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg font-mono tabular-nums text-xs font-semibold print-badge {{ $breachLog->isNotEmpty() ? 'bg-rose-400/14 text-rose-300 border border-rose-400/30' : 'bg-emerald-400/12 text-emerald-300 border border-emerald-400/25' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $breachLog->isNotEmpty() ? 'bg-rose-400' : 'bg-emerald-400' }} no-print"></span>
                <span>{{ $breachLog->count() }} Breaches</span>
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#12232C]/90 text-slate-300/80 text-[11px] font-semibold uppercase tracking-wider border-b border-white/10">
                    <tr>
                        <th class="px-6 py-3.5">Ticket ID</th>
                        <th class="px-6 py-3.5">Company</th>
                        <th class="px-6 py-3.5">Priority</th>
                        <th class="px-6 py-3.5">Allowed Time</th>
                        <th class="px-6 py-3.5">Actual Time</th>
                        <th class="px-6 py-3.5">Overdue By</th>
                        <th class="px-6 py-3.5">Assigned Tech</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.07] text-[#E2ECEF]">
                    @forelse($breachLog as $entry)
                        @php
                            $pMeta = match ($entry['priority']) {
                                'P1'    => ['pill' => 'bg-rose-400/14 text-rose-300 border-rose-400/30',   'dot' => 'bg-rose-400'],
                                'P2'    => ['pill' => 'bg-amber-400/12 text-amber-300 border-amber-400/25', 'dot' => 'bg-amber-400'],
                                default => ['pill' => 'bg-sky-400/12 text-sky-300 border-sky-400/25',       'dot' => 'bg-sky-400'],
                            };
                        @endphp
                        <tr class="hover:bg-teal-300/[0.06] transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap font-mono tabular-nums font-bold text-rose-300 print-text-dark">
                                {{ $entry['ticket_code'] }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap font-semibold text-[#F8FAFC] print-text-dark">
                                {{ $entry['company_name'] }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md font-mono tabular-nums text-xs font-semibold border {{ $pMeta['pill'] }} print-badge">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $pMeta['dot'] }} no-print"></span>
                                    <span>{{ $entry['priority'] }} &middot; {{ $entry['ticket']->priority_score }}/27</span>
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap font-mono tabular-nums text-xs text-[#E2ECEF] print-text-dark">
                                {{ $entry['allowed_minutes'] }}m
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap font-mono tabular-nums text-xs text-[#E2ECEF] print-text-dark">
                                {{ $entry['actual_formatted'] }} ({{ $entry['actual_minutes'] }}m)
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md font-mono tabular-nums text-xs font-bold bg-rose-400/14 text-rose-300 border border-rose-400/30 print-badge">
                                    +{{ $entry['overdue_minutes'] }}m
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($entry['tech_name'])
                                    <span class="text-xs font-medium text-[#E2ECEF] print-text-dark">{{ $entry['tech_name'] }}</span>
                                @else
                                    <span class="italic text-xs text-[#94AEB8] print-subtext">Not Assigned</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="inline-flex flex-col items-center gap-2 text-[#94AEB8]">
                                    <i data-lucide="shield-check" class="w-8 h-8 text-emerald-400/75"></i>
                                    <p class="text-sm font-semibold text-[#F8FAFC] print-text-dark">Zero SLA breaches in this window</p>
                                    <p class="text-xs text-[#94AEB8] print-subtext">All tenant incidents met contractual response targets over the last {{ $days }} days.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
