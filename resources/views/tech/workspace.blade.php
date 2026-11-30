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

    $rankStyle = match ($rankTitle) {
        'Elite Incident Commander' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
        'Senior Ops Engineer'      => 'bg-violet-500/15 text-violet-300 border-violet-500/30',
        'Incident Specialist'      => 'bg-blue-500/15 text-blue-300 border-blue-500/20',
        default                    => 'bg-slate-800/80 text-slate-300 border-slate-700',
    };

    $errorBannerMessage = $errors->first() ?: session('error');
@endphp

<div class="space-y-6">

    @if(session('success'))
    <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm flex items-center gap-2 shadow-lg">
        <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('warning'))
    <div class="p-4 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 text-sm flex items-center gap-2 shadow-lg">
        <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0"></i>
        <span>{{ session('warning') }}</span>
    </div>
    @endif

    @if($errorBannerMessage)
    <div class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/25 text-rose-400 text-sm flex items-center gap-2 shadow-lg">
        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
        <span>{{ $errorBannerMessage }}</span>
    </div>
    @endif

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-2xl font-bold tracking-tight text-white">Technician Command Center</h1>
                <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold uppercase tracking-wider {{ $isBusy ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30' : 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' }}">
                    {{ $isBusy ? 'Focus Mode Locked' : 'Dispatch Ready' }}
                </span>
            </div>
            <p class="text-sm text-slate-400 mt-1">Single-ticket field dispatch mode, SLA telemetry, and live incident queue</p>
        </div>
        <a href="{{ route('tech.history') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[#0b1222] hover:bg-slate-800/80 border border-slate-800 text-xs font-semibold text-slate-300 hover:text-white transition">
            <i data-lucide="history" class="w-3.5 h-3.5 text-emerald-400"></i>
            <span>View Resolved History</span>
        </a>
    </div>

    <!-- Top KPI Bar (4 Cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <!-- KPI 1: My Active Tasks (Single-Ticket Lock Cap) -->
        <div class="bg-[#0b1222] border {{ $isBusy ? 'border-amber-500/35' : 'border-emerald-500/25' }} rounded-2xl p-5 shadow-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">My Active Tasks</span>
                <div class="w-9 h-9 rounded-xl border flex items-center justify-center {{ $isBusy ? 'bg-amber-500/15 border-amber-500/30 text-amber-400' : 'bg-emerald-500/15 border-emerald-500/30 text-emerald-400' }}">
                    <i data-lucide="{{ $isBusy ? 'lock' : 'user-check' }}" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                @if($isBusy)
                    <div class="text-2xl font-bold text-amber-400 tracking-tight">1 / 1 — Busy</div>
                    <p class="text-xs text-amber-300/80 mt-1">Locked on active field dispatch</p>
                @else
                    <div class="text-2xl font-bold text-emerald-400 tracking-tight">0 / 1 — Available</div>
                    <p class="text-xs text-slate-400 mt-1">Ready to claim an open incident</p>
                @endif
            </div>
        </div>

        <!-- KPI 2: Open Queue Available -->
        <div class="bg-[#0b1222] border border-slate-800/80 rounded-2xl p-5 shadow-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Open Queue</span>
                <div class="w-9 h-9 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-400">
                    <i data-lucide="inbox" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-bold text-white tracking-tight">{{ $openQueueCount }}</div>
                <p class="text-xs text-slate-400 mt-1">Unassigned tickets awaiting claim</p>
            </div>
        </div>

        <!-- KPI 3: Tickets Resolved + SLA Compliance -->
        <div class="bg-[#0b1222] border border-slate-800/80 rounded-2xl p-5 shadow-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tickets Resolved</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-baseline gap-2.5">
                    <span class="text-3xl font-bold text-white tracking-tight">{{ $resolvedCount }}</span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                        <i data-lucide="shield-check" class="w-3 h-3"></i>
                        {{ $slaRate }}% SLA
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-1">SLA compliance on closed incidents</p>
            </div>
        </div>

        <!-- KPI 4: Performance & Rank -->
        <div class="bg-[#0b1222] border border-slate-800/80 rounded-2xl p-5 shadow-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Performance &amp; Rank</span>
                <div class="w-9 h-9 rounded-xl bg-violet-500/10 border border-violet-500/20 flex items-center justify-center text-violet-400">
                    <i data-lucide="award" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-3xl font-bold text-white tracking-tight">{{ $performanceScore }}</span>
                    <span class="text-xs font-semibold text-slate-400">pts</span>
                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold border {{ $rankStyle }}">
                        {{ $rankTitle }}
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-1.5 flex items-center gap-1.5">
                    <i data-lucide="clock" class="w-3 h-3 text-slate-500"></i>
                    <span>Avg Resolution: <strong class="text-slate-200">{{ $avgResolutionTime }}</strong></span>
                </p>
            </div>
        </div>
    </div>

    <!-- Split Command Center Grid (8 cols Focus Mode Dispatch | 4 cols Global Open Queue) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left / Center Panel (8 cols): Focus Mode Dispatch Card -->
        <section class="lg:col-span-8 bg-[#0b1222] border {{ $isBusy ? 'border-amber-500/30' : 'border-slate-800/80' }} rounded-2xl overflow-hidden shadow-xl">
            <div class="px-6 py-4 border-b border-slate-800 flex items-center justify-between bg-[#080d1a]/60">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full {{ $isBusy ? 'bg-amber-400 animate-pulse' : 'bg-emerald-400' }}"></span>
                    <h2 class="text-sm font-semibold text-white">Active Field Dispatch (Focus Mode)</h2>
                </div>
                <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold {{ $isBusy ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30' : 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' }}">
                    {{ $isBusy ? '1 / 1 Active Cap Reached' : '0 / 1 Slot Open' }}
                </span>
            </div>

            @if($activeTicket)
                @php
                    $ticketCode = 'TCK-' . str_pad((string) $activeTicket->id, 4, '0', STR_PAD_LEFT);
                    $priorityMeta = match ($activeTicket->priority) {
                        'P1'    => ['label' => 'P1 - Critical', 'badge' => 'bg-rose-500/15 text-rose-400 border-rose-500/30'],
                        'P2'    => ['label' => 'P2 - Medium',   'badge' => 'bg-amber-500/15 text-amber-400 border-amber-500/30'],
                        default => ['label' => 'P3 - Low',      'badge' => 'bg-blue-500/15 text-blue-400 border-blue-500/30'],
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
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-800/90">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="font-mono text-base font-bold px-3.5 py-1.5 rounded-xl bg-amber-500/15 text-amber-300 border border-amber-500/30">
                                {{ $ticketCode }}
                            </span>
                            <span class="px-3 py-1.5 rounded-xl text-xs font-bold border {{ $priorityMeta['badge'] }}">
                                {{ $priorityMeta['label'] }}
                            </span>
                            <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-900 text-slate-300 border border-slate-800">
                                {{ $activeTicket->category }}
                            </span>
                        </div>

                        <!-- Live Elapsed & SLA Telemetry -->
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-[#080d1a] text-slate-200 border border-slate-800">
                                <i data-lucide="timer" class="w-3.5 h-3.5 text-amber-400"></i>
                                <span>On Task: {{ $formatElapsed($activeTicket->assigned_at) }}</span>
                                <span class="text-slate-600">&bull;</span>
                                <span class="text-slate-400">Age: {{ $formatElapsed($activeTicket->created_at) }}</span>
                            </span>

                            @if($isSlaBreached)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-rose-500/15 text-rose-400 border border-rose-500/35">
                                    <i data-lucide="flame" class="w-3.5 h-3.5"></i>
                                    <span>SLA Breached ({{ $slaTargetMinutes }}m limit)</span>
                                </span>
                            @elseif($isSlaAtRisk)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-amber-500/15 text-amber-300 border border-amber-500/35">
                                    <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i>
                                    <span>SLA At Risk ({{ $slaTargetMinutes }}m window)</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                                    <span>Within SLA ({{ $slaTargetMinutes }}m {{ $activeTicket->company?->contract_tier }})</span>
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Structured Metadata Grid: Company, Asset + Serial, Client Requester + mailto -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Company -->
                        <div class="p-4 rounded-xl bg-[#080d1a] border border-slate-800/90 space-y-1">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
                                <i data-lucide="building-2" class="w-3.5 h-3.5 text-indigo-400"></i>
                                <span>Tenant Organization</span>
                            </span>
                            <div class="text-sm font-bold text-white">
                                {{ $activeTicket->company?->name ?? 'N/A' }}
                            </div>
                            @if($activeTicket->company)
                                <div class="text-xs text-slate-400">
                                    {{ $activeTicket->company->contract_tier }} Contract &bull; {{ $activeTicket->company->sla_response_minutes }}m SLA
                                </div>
                            @endif
                        </div>

                        <!-- Asset Name & Serial Number -->
                        <div class="p-4 rounded-xl bg-[#080d1a] border border-slate-800/90 space-y-1">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
                                <i data-lucide="cpu" class="w-3.5 h-3.5 text-blue-400"></i>
                                <span>Target Asset &amp; Serial</span>
                            </span>
                            <div class="text-sm font-bold text-white">
                                {{ $activeTicket->asset?->name ?? 'N/A' }}
                            </div>
                            <div class="font-mono text-xs text-amber-400/90">
                                S/N: {{ $activeTicket->asset?->serial_number ?? 'N/A' }}
                            </div>
                        </div>

                        <!-- Client Requester Details -->
                        <div class="p-4 rounded-xl bg-[#080d1a] border border-slate-800/90 space-y-1">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
                                <i data-lucide="user" class="w-3.5 h-3.5 text-emerald-400"></i>
                                <span>Client Requester</span>
                            </span>
                            <div class="text-sm font-bold text-white">
                                {{ $activeTicket->client?->name ?? 'Unknown Requester' }}
                            </div>
                            @if($activeTicket->client?->email)
                                <a
                                    href="mailto:{{ $activeTicket->client->email }}"
                                    class="inline-flex items-center gap-1.5 text-xs font-mono text-blue-400 hover:text-blue-300 underline underline-offset-2 break-all transition"
                                >
                                    <i data-lucide="mail" class="w-3 h-3 shrink-0"></i>
                                    <span>{{ $activeTicket->client->email }}</span>
                                </a>
                            @else
                                <div class="text-xs text-slate-500">No email on file</div>
                            @endif
                        </div>
                    </div>

                    <!-- Full Issue Description -->
                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                            Full Issue Description
                        </span>
                        <div class="bg-[#030712] border border-slate-800 rounded-xl p-4 text-sm text-slate-200 leading-relaxed whitespace-pre-line">
                            {{ $activeTicket->description }}
                        </div>
                    </div>

                    <!-- Action Bar: Resolve, Release (with confirm), Escalate Modal Trigger -->
                    <div class="pt-4 border-t border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="text-xs text-slate-400 flex items-center gap-1.5">
                            <i data-lucide="shield-alert" class="w-3.5 h-3.5 text-amber-400 shrink-0"></i>
                            <span>Complete, release, or escalate this ticket to unlock new queue dispatches.</span>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <a
                                href="{{ route('tech.tickets.resolve.form', $activeTicket->id) }}"
                                class="inline-flex items-center justify-center gap-1.5 bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2.5 rounded-xl text-xs font-semibold shadow-lg shadow-emerald-600/20 transition"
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
                                    class="inline-flex items-center justify-center gap-1.5 bg-slate-800/90 hover:bg-amber-500/15 text-slate-200 hover:text-amber-300 border border-slate-700 hover:border-amber-500/35 px-4 py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer"
                                >
                                    <i data-lucide="undo-2" class="w-4 h-4"></i>
                                    <span>Release</span>
                                </button>
                            </form>

                            <button
                                type="button"
                                onclick="openWorkspaceEscalateModal()"
                                class="inline-flex items-center justify-center gap-1.5 bg-rose-500/10 hover:bg-rose-600 text-rose-400 hover:text-white border border-rose-500/30 px-4 py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer"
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
                        <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 border border-emerald-500/25 flex items-center justify-center text-emerald-400 shadow-lg shadow-emerald-950/30">
                            <i data-lucide="radar" class="w-7 h-7"></i>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                            Status: Available (0 / 1 Active)
                        </span>
                        <h3 class="text-base font-bold text-white">
                            Available for Dispatch — Select a ticket from the Global Open Queue
                        </h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Your workspace is unlocked. Claim any unassigned incident on the right panel to enter Focus Mode and notify the client requester automatically.
                        </p>
                    </div>
                </div>
            @endif
        </section>

        <!-- Right Panel (4 cols): Global Open Queue (Live Queue Cards) -->
        <aside class="lg:col-span-4 bg-[#0b1222] border border-slate-800/80 rounded-2xl overflow-hidden shadow-xl">
            <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between bg-[#080d1a]/60">
                <div class="flex items-center gap-2.5">
                    <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                    <h2 class="text-sm font-semibold text-white">Global Open Queue</h2>
                </div>
                <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-blue-500/10 text-blue-400 border border-blue-500/20">
                    {{ $openQueueCount }} available
                </span>
            </div>

            @if($isBusy)
                <div class="px-4 py-2.5 bg-amber-500/10 border-b border-amber-500/20 text-[11px] text-amber-300 flex items-center gap-2">
                    <i data-lucide="lock" class="w-3.5 h-3.5 shrink-0"></i>
                    <span>Claiming locked while Focus Mode is active.</span>
                </div>
            @endif

            <div class="p-4 space-y-3 max-h-[760px] overflow-y-auto">
                @forelse($openQueue as $ticket)
                @php
                    $pColor = match($ticket->priority) {
                        'P1' => 'bg-red-500/15 text-red-400 border-red-500/30',
                        'P2' => 'bg-amber-500/15 text-amber-400 border-amber-500/30',
                        default => 'bg-blue-500/15 text-blue-400 border-blue-500/30',
                    };
                    $catColor = match($ticket->category) {
                        'Network'  => 'bg-cyan-500/10 text-cyan-300 border-cyan-500/20',
                        'Hardware' => 'bg-orange-500/10 text-orange-300 border-orange-500/20',
                        default    => 'bg-indigo-500/10 text-indigo-300 border-indigo-500/20',
                    };
                    $createdMinutes = $ticket->created_at ? max(0, (int) $ticket->created_at->diffInMinutes(now(), false)) : 0;
                    $isQueueUrgent = $ticket->sla_breached || ($ticket->priority === 'P1' && $createdMinutes > 60);
                @endphp
                <div class="bg-[#080d1a] border {{ $isQueueUrgent ? 'border-red-500/35' : 'border-slate-800/90 hover:border-slate-700' }} rounded-xl p-4 space-y-3 transition">
                    <!-- Top Row: ID + Priority + Category + Elapsed -->
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="font-mono text-xs font-bold text-white">
                                TCK-{{ str_pad($ticket->id, 4, '0', STR_PAD_LEFT) }}
                            </span>
                            <span class="px-2 py-0.5 rounded text-[11px] font-semibold border {{ $pColor }}">
                                {{ $ticket->priority }}
                            </span>
                            <span class="px-2 py-0.5 rounded text-[11px] font-medium border {{ $catColor }}">
                                {{ $ticket->category }}
                            </span>
                        </div>

                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold shrink-0 {{ $isQueueUrgent ? ($ticket->sla_breached ? 'bg-red-500/15 text-red-400 border border-red-500/30' : 'bg-amber-500/15 text-amber-300 border border-amber-500/30') : 'text-slate-400 bg-slate-900 border border-slate-800' }}">
                            <i data-lucide="{{ $isQueueUrgent ? 'alert-circle' : 'clock' }}" class="w-3 h-3"></i>
                            <span>{{ $formatElapsed($ticket->created_at) }}</span>
                        </span>
                    </div>

                    <!-- Company & Asset -->
                    <div class="space-y-1">
                        <div class="text-sm font-semibold text-white truncate" title="{{ $ticket->company->name ?? 'N/A' }}">
                            {{ $ticket->company->name ?? 'N/A' }}
                        </div>
                        <div class="text-xs text-slate-400 flex items-center gap-1.5 truncate" title="{{ $ticket->asset->name ?? 'N/A' }}">
                            <i data-lucide="server" class="w-3 h-3 text-blue-400 shrink-0"></i>
                            <span class="truncate">{{ $ticket->asset->name ?? 'N/A' }}</span>
                        </div>
                    </div>

                    <!-- 2-line Description Preview -->
                    <p class="text-xs text-slate-400 leading-relaxed line-clamp-2" title="{{ $ticket->description }}">
                        {{ $ticket->description }}
                    </p>

                    <!-- Claim Action (Active when Available, Disabled when Busy) -->
                    @if($isBusy)
                        <button
                            type="button"
                            disabled
                            class="w-full inline-flex items-center justify-center gap-2 bg-slate-900/80 text-slate-500 border border-slate-800 px-4 py-2 rounded-lg text-xs font-semibold cursor-not-allowed opacity-75 select-none"
                        >
                            <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                            <span>Locked — Finish Active Task</span>
                        </button>
                    @else
                        <form action="{{ route('tech.tickets.claim', $ticket->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-blue-600/15 hover:bg-blue-600 text-blue-400 hover:text-white border border-blue-500/30 px-4 py-2 rounded-lg text-xs font-semibold transition cursor-pointer">
                                <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                                <span>Assign to Me</span>
                            </button>
                        </form>
                    @endif
                </div>
                @empty
                <div class="py-10 text-center text-slate-500">
                    <i data-lucide="inbox" class="w-8 h-8 text-slate-700 mx-auto mb-2"></i>
                    <p class="text-sm font-medium text-slate-400">Queue is clear!</p>
                    <p class="text-xs text-slate-500 mt-0.5">No unassigned tickets right now.</p>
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
        class="fixed inset-0 z-50 {{ $errors->has('escalation_reason') ? 'flex' : 'hidden' }} items-center justify-center bg-black/75 backdrop-blur-sm p-4"
    >
        <div class="w-full max-w-lg bg-[#0b1222] border border-slate-800 rounded-2xl shadow-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-800 flex items-center justify-between bg-[#080d1a]">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-rose-500/10 border border-rose-500/25 flex items-center justify-center text-rose-400">
                        <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-white">Escalate Ticket {{ $modalTicketCode }}</h3>
                        <p class="text-xs text-slate-400">Provide a clear technical justification (10–500 characters)</p>
                    </div>
                </div>
                <button type="button" onclick="closeWorkspaceEscalateModal()" class="text-slate-400 hover:text-white transition cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form action="{{ route('tech.tickets.escalate', $activeTicket->id) }}" method="POST" class="p-6 space-y-5">
                @csrf

                @error('escalation_reason')
                <div class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/25 text-rose-400 text-xs flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                    <span>{{ $message }}</span>
                </div>
                @enderror

                <div>
                    <label for="workspace_escalation_reason" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                        Escalation Reason <span class="text-rose-400">*</span>
                    </label>
                    <textarea
                        id="workspace_escalation_reason"
                        name="escalation_reason"
                        rows="4"
                        required
                        minlength="10"
                        maxlength="500"
                        placeholder="e.g., Hardware fault requires Tier 2 architecture review or vendor RMA intervention..."
                        class="w-full bg-[#030712] border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-200 focus:outline-none focus:border-rose-500"
                    >{{ old('escalation_reason') }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-800">
                    <button type="button" onclick="closeWorkspaceEscalateModal()" class="px-4 py-2 rounded-xl text-xs font-medium text-slate-400 hover:text-white border border-slate-800 hover:bg-slate-800/40 transition cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" class="inline-flex items-center gap-1.5 bg-rose-600 hover:bg-rose-500 text-white px-5 py-2 rounded-xl text-xs font-semibold transition shadow-lg shadow-rose-600/20 cursor-pointer">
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
