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
            <h1 class="text-2xl font-bold tracking-tight text-white">SLA Compliance &amp; Analytics</h1>
            <p class="text-sm text-slate-400 mt-1">Contractual response tracking, resolution velocity, and breach auditing across all tenants</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <!-- Working Timeframe Filter Form -->
            <form method="GET" action="{{ route('admin.sla.reports') }}" class="inline-flex items-center gap-2">
                <label for="slaDaysSelect" class="text-xs font-semibold text-slate-400">Window:</label>
                <select
                    id="slaDaysSelect"
                    name="days"
                    onchange="this.form.submit()"
                    class="bg-[#070b14] border border-slate-800 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-200 focus:outline-none focus:border-blue-500 cursor-pointer"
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
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold shadow-lg shadow-blue-600/25 transition cursor-pointer"
            >
                <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                <span>Export Report</span>
            </button>
        </div>
    </div>

    <!-- 4 KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <!-- KPI 1: Overall Compliance % -->
        <div class="bg-[#0d1322] border border-slate-800 rounded-2xl p-5 shadow-xl print-card">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 print-text-dark">Overall Compliance</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400 no-print">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-bold tracking-tight print-text-dark {{ $overallCompliance >= 90 ? 'text-emerald-400' : ($overallCompliance >= 75 ? 'text-amber-400' : 'text-rose-400') }}">
                    {{ number_format($overallCompliance, 1) }}%
                </div>
                <p class="text-xs text-slate-400 mt-1.5">Across {{ $totalTickets }} tickets in last {{ $days }} days</p>
            </div>
        </div>

        <!-- KPI 2: Avg Resolution Time -->
        <div class="bg-[#0d1322] border border-slate-800 rounded-2xl p-5 shadow-xl print-card">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 print-text-dark">Avg Resolution Time</span>
                <div class="w-9 h-9 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-400 no-print">
                    <i data-lucide="timer" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-bold text-white tracking-tight print-text-dark">{{ $avgResolutionTime }}</div>
                <p class="text-xs text-slate-400 mt-1.5">Mean time from assignment to closure</p>
            </div>
        </div>

        <!-- KPI 3: Met SLA Target -->
        <div class="bg-[#0d1322] border border-slate-800 rounded-2xl p-5 shadow-xl print-card">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 print-text-dark">Met SLA Target</span>
                <div class="w-9 h-9 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400 no-print">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-bold text-emerald-400 tracking-tight print-text-dark">{{ $metSlaCount }}</div>
                <p class="text-xs text-slate-400 mt-1.5">Incidents handled within tenant SLA</p>
            </div>
        </div>

        <!-- KPI 4: SLA Breaches -->
        <div class="rounded-2xl p-5 shadow-xl print-card {{ $breachesCount > 0 ? 'bg-rose-950/20 border border-rose-500/40' : 'bg-[#0d1322] border border-slate-800' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider print-text-dark {{ $breachesCount > 0 ? 'text-rose-300' : 'text-slate-400' }}">
                    SLA Breaches
                </span>
                <div class="w-9 h-9 rounded-xl flex items-center justify-center border no-print {{ $breachesCount > 0 ? 'bg-rose-500/15 border-rose-500/30 text-rose-400' : 'bg-slate-800 border-slate-700 text-slate-400' }}">
                    <i data-lucide="flame" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-bold tracking-tight print-text-dark {{ $breachesCount > 0 ? 'text-rose-400' : 'text-white' }}">
                    {{ $breachesCount }}
                </div>
                <p class="text-xs mt-1.5 {{ $breachesCount > 0 ? 'text-rose-300/80' : 'text-slate-400' }}">
                    Contractual SLA violations logged
                </p>
            </div>
        </div>
    </div>

    <!-- Compliance Breakdown by Company Table -->
    <section class="bg-[#0d1322] border border-slate-800 rounded-2xl overflow-hidden shadow-xl print-card">
        <div class="px-6 py-4 border-b border-slate-800 bg-[#0b101d]/70 flex items-center justify-between print-card">
            <div>
                <h2 class="text-sm font-bold text-white print-text-dark">Compliance Breakdown by Company</h2>
                <p class="text-xs text-slate-400">Per-tenant SLA adherence over the last {{ $days }} days</p>
            </div>
            <span class="text-xs font-semibold text-slate-400">{{ $companyBreakdown->count() }} Tenants</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#0b101d] text-slate-400 text-xs uppercase tracking-wider border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-3.5">Company</th>
                        <th class="px-6 py-3.5">Contract Tier</th>
                        <th class="px-6 py-3.5">Target SLA</th>
                        <th class="px-6 py-3.5">Avg Resolution Time</th>
                        <th class="px-6 py-3.5">Total Tickets</th>
                        <th class="px-6 py-3.5 min-w-[220px]">SLA Compliance</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80 text-slate-300">
                    @forelse($companyBreakdown as $row)
                        @php
                            $comp = $row['company'];
                            $pct = $row['compliance_percent'];

                            $tierStyle = match ($comp->contract_tier) {
                                'Gold'   => 'bg-amber-500/15 text-amber-400 border-amber-500/30',
                                'Silver' => 'bg-slate-400/15 text-slate-200 border-slate-400/30',
                                default  => 'bg-orange-500/15 text-orange-400 border-orange-500/30',
                            };

                            $barColor = $pct >= 90
                                ? 'bg-emerald-500'
                                : ($pct >= 75 ? 'bg-amber-500' : 'bg-rose-500');

                            $pctTextColor = $pct >= 90
                                ? 'text-emerald-400'
                                : ($pct >= 75 ? 'text-amber-400' : 'text-rose-400');
                        @endphp
                        <tr class="hover:bg-slate-800/30 transition">
                            <td class="px-6 py-4 font-semibold text-white whitespace-nowrap print-text-dark">
                                {{ $comp->name }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold border {{ $tierStyle }}">
                                    {{ $comp->contract_tier }}
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap font-mono text-xs text-slate-300 print-text-dark">
                                {{ $comp->sla_response_minutes }} mins
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap font-medium text-slate-200 print-text-dark">
                                {{ $row['avg_resolution_time'] }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap font-semibold text-white print-text-dark">
                                {{ $row['total_tickets'] }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex-1 h-2 bg-[#070b14] rounded-full overflow-hidden border border-slate-800">
                                        <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $pct }}%"></div>
                                    </div>
                                    <span class="font-mono text-xs font-bold w-11 text-right {{ $pctTextColor }} print-text-dark">
                                        {{ $pct }}%
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500">
                                No tenant companies available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Recent SLA Breach Log Table -->
    <section class="bg-[#0d1322] border border-slate-800 rounded-2xl overflow-hidden shadow-xl print-card">
        <div class="px-6 py-4 border-b border-slate-800 bg-[#0b101d]/70 flex items-center justify-between print-card">
            <div class="flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-rose-500 no-print"></span>
                <div>
                    <h2 class="text-sm font-bold text-white print-text-dark">Recent SLA Breach Log</h2>
                    <p class="text-xs text-slate-400">Detailed audit log of tickets exceeding tenant SLA thresholds</p>
                </div>
            </div>

            <span class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ $breachLog->isNotEmpty() ? 'bg-rose-500/15 text-rose-300 border border-rose-500/30' : 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' }}">
                {{ $breachLog->count() }} Breaches
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#0b101d] text-slate-400 text-xs uppercase tracking-wider border-b border-slate-800">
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
                <tbody class="divide-y divide-slate-800/80 text-slate-300">
                    @forelse($breachLog as $entry)
                        @php
                            $pBadge = match ($entry['priority']) {
                                'P1'    => 'bg-rose-500/15 text-rose-400 border-rose-500/30',
                                'P2'    => 'bg-amber-500/15 text-amber-400 border-amber-500/30',
                                default => 'bg-blue-500/15 text-blue-400 border-blue-500/30',
                            };
                        @endphp
                        <tr class="hover:bg-slate-800/30 transition">
                            <td class="px-6 py-4 whitespace-nowrap font-mono font-bold text-rose-400 print-text-dark">
                                {{ $entry['ticket_code'] }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap font-semibold text-white print-text-dark">
                                {{ $entry['company_name'] }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold border {{ $pBadge }}">
                                    {{ $entry['priority'] }}
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap font-mono text-xs text-slate-300 print-text-dark">
                                {{ $entry['allowed_minutes'] }}m
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap font-mono text-xs text-slate-200 print-text-dark">
                                {{ $entry['actual_formatted'] }} ({{ $entry['actual_minutes'] }}m)
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md font-mono text-xs font-bold bg-rose-500/15 text-rose-400 border border-rose-500/30 print-text-dark">
                                    +{{ $entry['overdue_minutes'] }}m
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($entry['tech_name'])
                                    <span class="text-xs font-medium text-slate-200 print-text-dark">{{ $entry['tech_name'] }}</span>
                                @else
                                    <span class="italic text-xs text-slate-500">Not Assigned</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="inline-flex flex-col items-center gap-2 text-slate-500">
                                    <i data-lucide="shield-check" class="w-8 h-8 text-emerald-500/60"></i>
                                    <p class="text-sm font-semibold text-slate-300">Zero SLA breaches in this window</p>
                                    <p class="text-xs text-slate-500">All tenant incidents met contractual response targets over the last {{ $days }} days.</p>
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
