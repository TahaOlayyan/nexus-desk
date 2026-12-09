@extends('layouts.tech')

@section('title', 'Technician Command Center')

@section('content')
@php
    $formatElapsed = function (?\Illuminate\Support\Carbon $timestamp): string {
        if (!$timestamp) {
            return 'N/A';
        }

        $totalMinutes = max(0, (int) $timestamp->diffInMinutes(now(), false));

        if ($totalMinutes < 1) {
            return '< 1m';
        }
        if ($totalMinutes < 60) {
            return "{$totalMinutes}m";
        }
        if ($totalMinutes < 1440) {
            $hours = intdiv($totalMinutes, 60);
            $mins = $totalMinutes % 60;
            return $mins > 0 ? "{$hours}h {$mins}m" : "{$hours}h";
        }

        $days = intdiv($totalMinutes, 1440);
        $hours = intdiv($totalMinutes % 1440, 60);
        return $hours > 0 ? "{$days}d {$hours}h" : "{$days}d";
    };

    $errorBannerMessage = $errors->first() ?: session('error');
@endphp

<div class="space-y-6">

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-400/12 border border-emerald-400/25 text-emerald-300 text-sm flex items-center gap-2.5 shadow-lg backdrop-blur-xl">
            <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('warning'))
        <div class="p-4 rounded-2xl bg-amber-400/12 border border-amber-400/25 text-amber-300 text-sm flex items-center gap-2.5 shadow-lg backdrop-blur-xl">
            <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0"></i>
            <span>{{ session('warning') }}</span>
        </div>
    @endif

    @if($errorBannerMessage)
        <div class="p-4 rounded-2xl bg-rose-400/14 border border-rose-400/30 text-rose-300 text-sm flex items-center gap-2.5 shadow-lg backdrop-blur-xl">
            <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
            <span>{{ $errorBannerMessage }}</span>
        </div>
    @endif

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]">Technician Command Center</h1>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-semibold uppercase tracking-wider {{ $isBusy ? 'bg-amber-400/12 text-amber-300 border border-amber-400/25' : 'bg-emerald-400/12 text-emerald-300 border border-emerald-400/25' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $isBusy ? 'bg-amber-400 nx-pulse-amber' : 'bg-emerald-400' }}"></span>
                    <span>{{ $isBusy ? 'Focus Mode Locked' : 'Dispatch Ready' }}</span>
                </span>
            </div>
            <p class="text-sm text-[#94AEB8] mt-1">Single-ticket field dispatch mode, SLA telemetry, and live incident queue</p>
        </div>
        <a href="{{ route('tech.history') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 text-xs font-semibold transition-all duration-200">
            <i data-lucide="history" class="w-3.5 h-3.5 text-teal-300"></i>
            <span>View Resolved History</span>
        </a>
    </div>

    <!-- Top KPI Bar (4 Cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <!-- KPI 1: My Active Tasks (Single-Ticket Lock Cap) -->
        <div class="nx-fade-up nx-stagger-1 bg-[#172B35]/78 backdrop-blur-xl border {{ $isBusy ? 'border-amber-400/30 hover:border-amber-400/45' : 'border-white/12 hover:border-teal-300/25' }} ring-1 ring-inset ring-white/[0.05] rounded-2xl p-5 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:-translate-y-[2px] transition-all duration-200 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8]">My Active Tasks</span>
                <div class="w-9 h-9 rounded-xl border flex items-center justify-center {{ $isBusy ? 'bg-amber-400/12 border-amber-400/25 text-amber-300' : 'bg-emerald-400/12 border-emerald-400/25 text-emerald-300' }}">
                    <i data-lucide="{{ $isBusy ? 'lock' : 'user-check' }}" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                @if($isBusy)
                    <div class="text-2xl font-bold font-mono tabular-nums text-amber-300 tracking-tight">1 / 1 — Busy</div>
                    <p class="text-xs text-amber-200/80 mt-1">Locked on active field dispatch</p>
                @else
                    <div class="text-2xl font-bold font-mono tabular-nums text-emerald-300 tracking-tight">0 / 1 — Available</div>
                    <p class="text-xs text-[#94AEB8] mt-1">Ready to claim an open incident</p>
                @endif
            </div>
        </div>

        <!-- KPI 2: Open Queue Available -->
        <div class="nx-fade-up nx-stagger-2 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-5 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:border-teal-300/25 hover:-translate-y-[2px] transition-all duration-200 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8]">Open Queue</span>
                <div class="w-9 h-9 rounded-xl bg-sky-400/12 border border-sky-400/25 flex items-center justify-center text-sky-300">
                    <i data-lucide="inbox" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-bold font-mono tabular-nums text-[#F8FAFC] tracking-tight">{{ $openQueueCount }}</div>
                <p class="text-xs text-[#94AEB8] mt-1">Unassigned tickets awaiting claim</p>
            </div>
        </div>

        <!-- KPI 3: Tickets Resolved + SLA Compliance -->
        <div class="nx-fade-up nx-stagger-3 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-5 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:border-teal-300/25 hover:-translate-y-[2px] transition-all duration-200 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8]">Tickets Resolved</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-400/12 border border-emerald-400/25 flex items-center justify-center text-emerald-300">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-baseline gap-2.5">
                    <span class="text-3xl font-bold font-mono tabular-nums text-[#F8FAFC] tracking-tight">{{ $resolvedCount }}</span>
                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md font-mono tabular-nums text-[11px] font-semibold bg-emerald-400/12 text-emerald-300 border border-emerald-400/25">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        {{ $slaRate }}% SLA
                    </span>
                </div>
                <p class="text-xs text-[#94AEB8] mt-1">SLA compliance on closed incidents</p>
            </div>
        </div>

        <!-- KPI 4: Performance & Rank -->
        <div class="nx-fade-up nx-stagger-4 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-5 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:border-teal-300/25 hover:-translate-y-[2px] transition-all duration-200 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8]">Performance &amp; Rank</span>
                <div class="w-9 h-9 rounded-xl bg-white/[0.07] border border-white/12 flex items-center justify-center text-teal-200">
                    <i data-lucide="award" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-3xl font-bold font-mono tabular-nums text-[#F8FAFC] tracking-tight">{{ $performanceScore }}</span>
                    <span class="text-xs font-semibold text-[#94AEB8]">pts</span>
                    <span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-white/[0.07] text-slate-200 border border-white/12">
                        {{ $rankTitle }}
                    </span>
                </div>
                <p class="text-xs text-[#94AEB8] mt-1.5 flex items-center gap-1.5">
                    <i data-lucide="clock" class="w-3 h-3 text-teal-300"></i>
                    <span>Avg Resolution: <strong class="font-mono tabular-nums text-[#E2ECEF]">{{ $avgResolutionTime }}</strong></span>
                </p>
            </div>
        </div>
    </div>

    <!-- Split Command Center Grid (8 cols Focus Mode Dispatch | 4 cols Global Open Queue) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left / Center Panel (8 cols): Hero Focus Mode Active Dispatch Card -->
        <section class="lg:col-span-8 bg-[#172B35]/85 backdrop-blur-xl border border-white/15 border-t-2 border-t-teal-400 ring-1 ring-inset ring-white/[0.06] rounded-2xl overflow-hidden shadow-[0_14px_38px_rgba(4,12,17,0.34)]">
            <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between bg-[#12232C]/85">
                <div class="flex items-center gap-2.5">
                    <span class="w-2 h-2 rounded-full {{ $isBusy ? 'bg-amber-400 nx-pulse-amber' : 'bg-emerald-400' }}"></span>
                    <h2 class="text-sm font-bold text-[#F8FAFC]">Active Field Dispatch (Focus Mode)</h2>
                </div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md font-mono tabular-nums text-xs font-semibold {{ $isBusy ? 'bg-teal-400/14 text-teal-200 border border-teal-400/30' : 'bg-emerald-400/12 text-emerald-300 border border-emerald-400/25' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $isBusy ? 'bg-teal-300' : 'bg-emerald-400' }}"></span>
                    <span>{{ $isBusy ? '1 / 1 Active Cap Reached' : '0 / 1 Slot Open' }}</span>
                </span>
            </div>

            @if($activeTicket)
                @php
                    $ticketCode = 'TCK-' . str_pad((string) $activeTicket->id, 4, '0', STR_PAD_LEFT);
                    $priorityMeta = match ($activeTicket->priority) {
                        'P1'    => ['label' => 'P1 - Critical', 'badge' => 'bg-rose-400/14 text-rose-300 border-rose-400/30',   'dot' => 'bg-rose-400'],
                        'P2'    => ['label' => 'P2 - Medium',   'badge' => 'bg-amber-400/12 text-amber-300 border-amber-400/25', 'dot' => 'bg-amber-400'],
                        default => ['label' => 'P3 - Low',      'badge' => 'bg-sky-400/12 text-sky-300 border-sky-400/25',       'dot' => 'bg-sky-400'],
                    };

                    $slaTargetMinutes = (int) ($activeTicket->company?->sla_response_minutes ?? 120);
                    $incidentElapsedMinutes = $activeTicket->created_at
                        ? max(0, (int) $activeTicket->created_at->diffInMinutes(now(), false))
                        : 0;
                    $isSlaBreached = (bool) $activeTicket->sla_breached || $incidentElapsedMinutes > $slaTargetMinutes;
                    $isSlaAtRisk = !$isSlaBreached && ($incidentElapsedMinutes >= (int) round($slaTargetMinutes * 0.7) || ($activeTicket->priority === 'P1' && $incidentElapsedMinutes >= 60));
                @endphp

                <div class="p-6 space-y-6">
                    <!-- Top Identity & Live SLA Strip -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-white/10">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="font-mono tabular-nums text-base font-bold px-3.5 py-1.5 rounded-xl bg-teal-400/14 text-teal-200 border border-teal-400/30 shadow-[0_0_18px_rgba(45,212,191,0.12)]">
                                {{ $ticketCode }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl font-mono tabular-nums text-xs font-semibold border {{ $priorityMeta['badge'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $priorityMeta['dot'] }}"></span>
                                <span>{{ $activeTicket->priority }} &middot; {{ $activeTicket->priority_score }}/27</span>
                            </span>
                            <span class="px-2.5 py-1 rounded-lg text-xs font-medium bg-white/[0.07] text-slate-200 border border-white/12">
                                {{ $activeTicket->category }}
                            </span>
                        </div>

                        <!-- Live Elapsed & SLA Telemetry -->
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl font-mono tabular-nums text-xs font-semibold bg-[#0F1F27]/85 text-[#E2ECEF] border border-white/12">
                                <i data-lucide="timer" class="w-3.5 h-3.5 text-teal-300"></i>
                                <span>On Task: {{ $formatElapsed($activeTicket->assigned_at) }}</span>
                                <span class="text-white/25">&bull;</span>
                                <span class="text-[#94AEB8]">Age: {{ $formatElapsed($activeTicket->created_at) }}</span>
                            </span>

                            @if($isSlaBreached)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl font-mono tabular-nums text-xs font-semibold bg-rose-400/14 text-rose-300 border border-rose-400/30">
                                    <span class="nx-pulse-rose w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                                    <span>SLA Breached ({{ $slaTargetMinutes }}m limit)</span>
                                </span>
                            @elseif($isSlaAtRisk)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl font-mono tabular-nums text-xs font-semibold bg-amber-400/12 text-amber-300 border border-amber-400/25">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                    <span>SLA At Risk ({{ $slaTargetMinutes }}m window)</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl font-mono tabular-nums text-xs font-semibold bg-emerald-400/12 text-emerald-300 border border-emerald-400/25">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                    <span>Within SLA ({{ $slaTargetMinutes }}m {{ $activeTicket->company?->contract_tier }})</span>
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Structured Metadata Grid: Company, Asset + Serial, Client Requester + mailto -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Company -->
                        <div class="p-4 rounded-xl bg-[#12232C]/85 border border-white/10 space-y-1">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8] flex items-center gap-1.5">
                                <i data-lucide="building-2" class="w-3.5 h-3.5 text-slate-200"></i>
                                <span>Tenant Organization</span>
                            </span>
                            <div class="text-sm font-bold text-[#F8FAFC]">
                                {{ $activeTicket->company?->name ?? 'N/A' }}
                            </div>
                            @if($activeTicket->company)
                                <div class="text-xs text-[#94AEB8]">
                                    {{ $activeTicket->company->contract_tier }} Contract &bull; <span class="font-mono tabular-nums">{{ $activeTicket->company->sla_response_minutes }}m</span> SLA
                                </div>
                            @endif
                        </div>

                        <!-- Asset Name & Serial Number -->
                        <div class="p-4 rounded-xl bg-[#12232C]/85 border border-white/10 space-y-1">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8] flex items-center gap-1.5">
                                <i data-lucide="cpu" class="w-3.5 h-3.5 text-teal-300"></i>
                                <span>Target Asset &amp; Serial</span>
                            </span>
                            <div class="text-sm font-bold text-[#F8FAFC]">
                                {{ $activeTicket->asset?->name ?? 'N/A' }}
                            </div>
                            <div class="font-mono tabular-nums text-xs text-teal-200">
                                S/N: {{ $activeTicket->asset?->serial_number ?? 'N/A' }}
                            </div>
                        </div>

                        <!-- Client Requester Details -->
                        <div class="p-4 rounded-xl bg-[#12232C]/85 border border-white/10 space-y-1">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8] flex items-center gap-1.5">
                                <i data-lucide="user" class="w-3.5 h-3.5 text-teal-300"></i>
                                <span>Client Requester</span>
                            </span>
                            <div class="text-sm font-bold text-[#F8FAFC]">
                                {{ $activeTicket->client?->name ?? 'Unknown Requester' }}
                            </div>
                            @if($activeTicket->client?->email)
                                <a
                                    href="mailto:{{ $activeTicket->client->email }}"
                                    class="inline-flex items-center gap-1.5 text-xs font-mono text-teal-300 hover:text-teal-200 underline underline-offset-2 break-all transition"
                                >
                                    <i data-lucide="mail" class="w-3 h-3 shrink-0"></i>
                                    <span>{{ $activeTicket->client->email }}</span>
                                </a>
                            @else
                                <div class="text-xs text-[#94AEB8]">No email on file</div>
                            @endif
                        </div>
                    </div>

                    <!-- Full Issue Description -->
                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-2">
                            Full Issue Description
                        </span>
                        <div class="bg-[#0F1F27]/90 border border-white/12 rounded-xl p-4 text-sm text-[#E2ECEF] leading-relaxed whitespace-pre-line">
                            {{ $activeTicket->description }}
                        </div>
                    </div>

                    <!-- Action Bar: Resolve, Release, Escalate -->
                    <div class="pt-5 border-t border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="text-xs text-[#94AEB8] flex items-center gap-1.5">
                            <i data-lucide="shield-alert" class="w-3.5 h-3.5 text-teal-300 shrink-0"></i>
                            <span>Complete, release, or escalate this ticket to unlock new queue dispatches.</span>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <a
                                href="{{ route('tech.tickets.resolve.form', $activeTicket->id) }}"
                                class="inline-flex items-center justify-center gap-1.5 bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] px-4 py-2.5 rounded-xl text-xs font-semibold shadow-lg shadow-teal-950/30 transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0"
                            >
                                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                                <span>Resolve</span>
                            </a>

                            <form
                                action="{{ route('tech.tickets.release', $activeTicket->id) }}"
                                method="POST"
                                class="inline"
                                onsubmit="return confirm('Release {{ $ticketCode }} back to the Global Open Queue?');"
                            >
                                @csrf
                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center gap-1.5 bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 px-4 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 cursor-pointer"
                                >
                                    <i data-lucide="undo-2" class="w-4 h-4"></i>
                                    <span>Release</span>
                                </button>
                            </form>

                            <button
                                type="button"
                                onclick="openWorkspaceEscalateModal()"
                                class="inline-flex items-center justify-center gap-1.5 bg-amber-400/12 hover:bg-rose-500/20 text-amber-300 hover:text-rose-200 border border-amber-400/25 hover:border-rose-400/35 px-4 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 cursor-pointer"
                            >
                                <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                                <span>Escalate</span>
                            </button>
                        </div>
                    </div>
                </div>
            @else
                <!-- Sleek Empty-State Dispatch Card (When Available) -->
                <div class="px-6 py-16 text-center">
                    <div class="max-w-md mx-auto flex flex-col items-center gap-3">
                        <div class="w-14 h-14 rounded-2xl bg-teal-400/14 border border-teal-400/30 flex items-center justify-center text-teal-200 shadow-lg shadow-teal-950/30">
                            <i data-lucide="radar" class="w-7 h-7"></i>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md font-mono tabular-nums text-[11px] font-semibold bg-emerald-400/12 text-emerald-300 border border-emerald-400/25">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            Status: Available (0 / 1 Active)
                        </span>
                        <h3 class="text-base font-bold text-[#F8FAFC]">
                            Available for Dispatch — Select a ticket from the Global Open Queue
                        </h3>
                        <p class="text-xs text-[#94AEB8] leading-relaxed">
                            Your workspace is unlocked. Claim any unassigned incident on the right panel to enter Focus Mode and notify the client requester automatically.
                        </p>
                    </div>
                </div>
            @endif
        </section>

        <!-- Right Panel (4 cols): Global Open Queue (Live Queue Cards) -->
        <aside class="lg:col-span-4 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl overflow-hidden shadow-[0_10px_32px_rgba(4,12,17,0.28)]">
            <div class="px-5 py-4 border-b border-white/10 flex items-center justify-between bg-[#12232C]/75">
                <div class="flex items-center gap-2.5">
                    <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                    <h2 class="text-sm font-bold text-[#F8FAFC]">Global Open Queue</h2>
                </div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md font-mono tabular-nums text-[11px] font-semibold bg-sky-400/12 text-sky-300 border border-sky-400/25">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-400"></span>
                    {{ $openQueueCount }} available
                </span>
            </div>

            @if($isBusy)
                <div class="px-4 py-2.5 bg-amber-400/10 border-b border-amber-400/20 text-[11px] text-amber-300 flex items-center gap-2">
                    <i data-lucide="lock" class="w-3.5 h-3.5 shrink-0"></i>
                    <span>Claiming locked while Focus Mode is active.</span>
                </div>
            @endif

            <div class="p-4 space-y-3 max-h-[760px] overflow-y-auto">
                @forelse($openQueue as $ticket)
                    @php
                        $pMeta = match($ticket->priority) {
                            'P1'    => ['pill' => 'bg-rose-400/14 text-rose-300 border-rose-400/30',   'dot' => 'bg-rose-400'],
                            'P2'    => ['pill' => 'bg-amber-400/12 text-amber-300 border-amber-400/25', 'dot' => 'bg-amber-400'],
                            default => ['pill' => 'bg-sky-400/12 text-sky-300 border-sky-400/25',       'dot' => 'bg-sky-400'],
                        };
                        $createdMinutes = $ticket->created_at ? max(0, (int) $ticket->created_at->diffInMinutes(now(), false)) : 0;
                        $isQueueUrgent = $ticket->sla_breached || ($ticket->priority === 'P1' && $createdMinutes > 60);
                    @endphp
                    <div class="bg-[#12232C]/85 border {{ $isQueueUrgent ? 'border-rose-400/30' : 'border-white/10 hover:border-teal-300/25' }} rounded-xl p-4 space-y-3 transition-all duration-200">
                        <!-- Top Row: ID + Priority + Category + Elapsed -->
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span class="font-mono tabular-nums text-xs font-bold text-[#F8FAFC]">
                                    TCK-{{ str_pad($ticket->id, 4, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded font-mono tabular-nums text-[11px] font-semibold border {{ $pMeta['pill'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $pMeta['dot'] }}"></span>
                                    <span>{{ $ticket->priority }} &middot; {{ $ticket->priority_score }}/27</span>
                                </span>
                                @if($ticket->aging_bonus > 0)
                                    <span
                                        title="Effective Dispatch Score: {{ $ticket->effective_score }} (Base {{ $ticket->priority_score }} + {{ $ticket->aging_bonus }} SLA Aging)"
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded font-mono tabular-nums text-[11px] font-semibold bg-teal-400/12 text-teal-200 border border-teal-400/25"
                                    >
                                        <i data-lucide="trending-up" class="w-3 h-3 text-teal-300"></i>
                                        <span>+{{ $ticket->aging_bonus }} aging</span>
                                    </span>
                                @endif
                                <span class="px-2 py-0.5 rounded text-[11px] font-medium bg-white/[0.07] text-slate-200 border border-white/12">
                                    {{ $ticket->category }}
                                </span>
                            </div>

                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded font-mono tabular-nums text-[11px] font-semibold shrink-0 {{ $isQueueUrgent ? ($ticket->sla_breached ? 'bg-rose-400/14 text-rose-300 border border-rose-400/30' : 'bg-amber-400/12 text-amber-300 border border-amber-400/25') : 'text-[#94AEB8] bg-[#0F1F27]/80 border border-white/10' }}">
                                <i data-lucide="{{ $isQueueUrgent ? 'alert-circle' : 'clock' }}" class="w-3 h-3"></i>
                                <span>{{ $formatElapsed($ticket->created_at) }}</span>
                            </span>
                        </div>

                        <!-- Company & Asset -->
                        <div class="space-y-1">
                            <div class="text-sm font-semibold text-[#F8FAFC] truncate" title="{{ $ticket->company->name ?? 'N/A' }}">
                                {{ $ticket->company->name ?? 'N/A' }}
                            </div>
                            <div class="text-xs text-[#94AEB8] flex items-center gap-1.5 truncate" title="{{ $ticket->asset->name ?? 'N/A' }}">
                                <i data-lucide="server" class="w-3 h-3 text-teal-300 shrink-0"></i>
                                <span class="truncate">{{ $ticket->asset->name ?? 'N/A' }}</span>
                            </div>
                        </div>

                        <!-- 2-line Description Preview -->
                        <p class="text-xs text-[#94AEB8] leading-relaxed line-clamp-2" title="{{ $ticket->description }}">
                            {{ $ticket->description }}
                        </p>

                        <!-- Claim Action (Active when Available, Clearly Muted when Busy) -->
                        @if($isBusy)
                            <button
                                type="button"
                                disabled
                                class="w-full inline-flex items-center justify-center gap-2 bg-[#0F1F27]/70 text-[#94AEB8]/60 border border-white/10 px-4 py-2 rounded-xl text-xs font-semibold cursor-not-allowed select-none"
                            >
                                <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                                <span>Locked — Finish Active Task</span>
                            </button>
                        @else
                            <form action="{{ route('tech.tickets.claim', $ticket->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] shadow-lg shadow-teal-950/30 px-4 py-2 rounded-xl text-xs font-semibold transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0 cursor-pointer">
                                    <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                                    <span>Assign to Me</span>
                                </button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="py-10 text-center text-[#94AEB8]">
                        <i data-lucide="inbox" class="w-8 h-8 text-[#94AEB8]/50 mx-auto mb-2"></i>
                        <p class="text-sm font-medium text-[#F8FAFC]">Queue is clear!</p>
                        <p class="text-xs text-[#94AEB8] mt-0.5">No unassigned tickets right now.</p>
                    </div>
                @endforelse
            </div>
        </aside>

    </div>

</div>

@if($activeTicket)
    @php
        $modalTicketCode = 'TCK-' . str_pad((string) $activeTicket->id, 4, '0', STR_PAD_LEFT);
    @endphp
    <!-- Inline Focus Mode Escalate Ticket Modal -->
    <div
        id="workspaceEscalateModal"
        onclick="if (event.target === this) closeWorkspaceEscalateModal()"
        class="fixed inset-0 z-50 {{ $errors->has('escalation_reason') ? 'flex' : 'hidden' }} items-center justify-center bg-[#081318]/65 backdrop-blur-sm p-4"
    >
        <div class="nx-modal-panel w-full max-w-lg bg-[#152832]/95 backdrop-blur-2xl border border-white/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-[0_24px_64px_rgba(0,0,0,0.5)] overflow-hidden">
            <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between bg-[#12232C]/90">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-rose-400/14 border border-rose-400/30 flex items-center justify-center text-rose-300">
                        <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-[#F8FAFC]">Escalate Ticket <span class="font-mono tabular-nums text-teal-200">{{ $modalTicketCode }}</span></h3>
                        <p class="text-xs text-[#94AEB8]">Provide a clear technical justification (10–500 characters)</p>
                    </div>
                </div>
                <button type="button" onclick="closeWorkspaceEscalateModal()" class="p-1.5 rounded-lg text-slate-300/80 hover:text-white hover:bg-white/[0.08] transition cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form action="{{ route('tech.tickets.escalate', $activeTicket->id) }}" method="POST" class="p-6 space-y-5">
                @csrf

                @error('escalation_reason')
                    <div class="p-3 rounded-xl bg-rose-400/14 border border-rose-400/30 text-rose-300 text-xs flex items-center gap-2">
                        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror

                <div>
                    <label for="workspace_escalation_reason" class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-2">
                        Escalation Reason <span class="text-rose-300">*</span>
                    </label>
                    <textarea
                        id="workspace_escalation_reason"
                        name="escalation_reason"
                        rows="4"
                        required
                        minlength="10"
                        maxlength="500"
                        placeholder="e.g., Hardware fault requires Tier 2 architecture review or vendor RMA intervention..."
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-3 text-sm text-slate-100 placeholder:text-slate-400/75 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >{{ old('escalation_reason') }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-white/10">
                    <button type="button" onclick="closeWorkspaceEscalateModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition-all duration-200 cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" class="inline-flex items-center gap-1.5 bg-rose-500 hover:bg-rose-400 text-white px-5 py-2 rounded-xl text-xs font-semibold transition-all duration-200 shadow-lg shadow-rose-950/30 cursor-pointer">
                        <i data-lucide="send" class="w-3.5 h-3.5"></i>
                        <span>Confirm Escalation</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
    function openWorkspaceEscalateModal() {
        const modal = document.getElementById('workspaceEscalateModal');
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        const textarea = document.getElementById('workspace_escalation_reason');
        if (textarea) textarea.focus();
    }

    function closeWorkspaceEscalateModal() {
        const modal = document.getElementById('workspaceEscalateModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeWorkspaceEscalateModal();
        }
    });
</script>
@endpush
