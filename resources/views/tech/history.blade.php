@extends('layouts.tech')

@section('title', 'Resolved History')

@section('content')
@php
    $formatDuration = function (?\Illuminate\Support\Carbon $start, ?\Illuminate\Support\Carbon $end): string {
        if (!$start || !$end) {
            return 'N/A';
        }

        $totalMinutes = max(0, (int) $start->diffInMinutes($end, false));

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
@endphp

<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]">Resolved History</h1>
            <p class="text-sm text-[#94A3B8] mt-1">Completed incidents, technical worklogs, and resolution durations</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <div class="flex items-center gap-2 bg-[#0B1B22]/85 backdrop-blur-md border border-slate-300/10 px-4 py-2 rounded-xl">
                <span class="text-xs text-[#94A3B8]">Total Closed:</span>
                <span class="text-sm font-bold font-mono tabular-nums text-emerald-300">{{ $resolvedHistory->count() }}</span>
            </div>
            <a href="{{ route('tech.workspace') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/[0.06] hover:bg-white/[0.11] border border-slate-300/15 text-xs font-semibold text-slate-200 transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5 text-teal-300"></i>
                <span>Command Center</span>
            </a>
        </div>
    </div>

    <!-- Resolved Tickets Table -->
    <section class="bg-[#0B1B22]/85 backdrop-blur-md border border-slate-300/10 ring-1 ring-inset ring-white/[0.04] rounded-2xl overflow-hidden shadow-[0_8px_30px_rgba(0,0,0,0.28)]">
        <div class="px-6 py-4 border-b border-slate-200/10 flex items-center justify-between bg-[#08151B]/80">
            <div class="flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                <h2 class="text-sm font-bold text-[#F8FAFC]">My Closed Incidents</h2>
            </div>
            <span class="text-xs text-[#94A3B8]">Ordered by most recently resolved</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#08151B] text-slate-400 text-[11px] font-semibold uppercase border-b border-slate-200/10 tracking-wider">
                    <tr>
                        <th class="px-5 py-3.5">Ticket ID</th>
                        <th class="px-5 py-3.5">Company</th>
                        <th class="px-5 py-3.5">Asset</th>
                        <th class="px-5 py-3.5">Priority</th>
                        <th class="px-5 py-3.5">Actions Taken</th>
                        <th class="px-5 py-3.5">Root Cause &amp; Worklog</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Duration</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Resolved At</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/[0.07] text-[#E2E8F0]">
                    @forelse($resolvedHistory as $ticket)
                        @php
                            $pColor = match($ticket->priority) {
                                'P1'    => 'bg-rose-500/15 text-rose-300 border-rose-400/30',
                                'P2'    => 'bg-amber-500/15 text-amber-300 border-amber-400/30',
                                default => 'bg-sky-500/15 text-sky-300 border-sky-400/30',
                            };
                            $actions = is_array($ticket->actions_taken) ? $ticket->actions_taken : [];
                        @endphp
                        <tr class="hover:bg-teal-400/[0.04] transition align-top">
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="font-mono tabular-nums font-semibold text-teal-300">
                                    TCK-{{ str_pad($ticket->id, 4, '0', STR_PAD_LEFT) }}
                                </div>
                                <div class="text-[11px] text-[#94A3B8] mt-0.5">{{ $ticket->category }}</div>
                            </td>
                            <td class="px-5 py-4 font-semibold text-[#F8FAFC] whitespace-nowrap">
                                {{ $ticket->company->name ?? 'N/A' }}
                            </td>
                            <td class="px-5 py-4 text-[#E2E8F0] min-w-[160px]">
                                {{ $ticket->asset->name ?? 'N/A' }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-md font-mono tabular-nums text-xs font-semibold border {{ $pColor }}">
                                    {{ $ticket->priority }}
                                </span>
                            </td>
                            <td class="px-5 py-4 min-w-[200px]">
                                @if(count($actions) > 0)
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($actions as $action)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-teal-500/15 text-teal-200 border border-teal-400/30">
                                                {{ $action }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-xs text-slate-500">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 min-w-[240px] max-w-sm">
                                @if($ticket->root_cause)
                                    <div class="text-xs font-semibold text-[#F8FAFC] mb-1">
                                        {{ $ticket->root_cause }}
                                    </div>
                                @endif
                                <p class="text-xs text-[#94A3B8] leading-relaxed" title="{{ $ticket->worklog_notes }}">
                                    {{ $ticket->worklog_notes ?? 'No worklog notes recorded.' }}
                                </p>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5 font-mono tabular-nums text-xs font-semibold text-[#E2E8F0]">
                                    <i data-lucide="timer" class="w-3.5 h-3.5 text-teal-300"></i>
                                    <span>{{ $formatDuration($ticket->assigned_at, $ticket->resolved_at) }}</span>
                                </div>
                                <div class="mt-1">
                                    @if($ticket->sla_breached)
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-rose-500/15 text-rose-300 border border-rose-400/30">
                                            SLA Breached
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-500/15 text-emerald-300 border border-emerald-400/30">
                                            SLA Met
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if($ticket->resolved_at)
                                    <div class="font-mono tabular-nums text-xs text-[#E2E8F0] font-medium">{{ $ticket->resolved_at->format('M d, Y h:i A') }}</div>
                                    <div class="text-[11px] text-[#94A3B8] mt-0.5">{{ $ticket->resolved_at->diffForHumans() }}</div>
                                @else
                                    <span class="text-xs text-slate-500">N/A</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="inline-flex flex-col items-center gap-2 text-[#94A3B8]">
                                    <i data-lucide="archive" class="w-8 h-8 text-slate-600"></i>
                                    <p class="text-sm font-medium text-[#E2E8F0]">No resolved tickets yet</p>
                                    <p class="text-xs text-[#94A3B8]">Completed tickets and their worklogs will appear here.</p>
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
