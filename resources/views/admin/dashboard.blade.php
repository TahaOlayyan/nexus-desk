@extends('layouts.admin')

@section('title', 'Executive Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Flash Feedback -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-sm flex items-center justify-between gap-3 shadow-lg backdrop-blur-md">
            <div class="flex items-center gap-2.5">
                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0 text-emerald-300"></i>
                <span>{{ session('success') }}</span>
            </div>
            <span class="text-xs text-emerald-300/80 shrink-0">Just now</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-500/15 border border-rose-400/30 text-rose-300 text-sm space-y-1 shadow-lg backdrop-blur-md">
            @foreach($errors->all() as $error)
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                    <span>{{ $error }}</span>
                </div>
            @endforeach
        </div>
    @elseif(session('error'))
        <div class="p-4 rounded-2xl bg-rose-500/15 border border-rose-400/30 text-rose-300 text-sm flex items-center gap-2 shadow-lg backdrop-blur-md">
            <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]">Global Operations Command</h1>
            <p class="text-sm text-[#94A3B8] mt-1">Real-time multi-tenant incident triage, escalations, and SLA enforcement</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.sla.reports') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/[0.06] hover:bg-white/[0.11] text-slate-200 border border-slate-300/15 text-xs font-semibold transition">
                <i data-lucide="bar-chart-3" class="w-3.5 h-3.5 text-teal-300"></i>
                <span>SLA Analytics</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-500 hover:to-emerald-500 text-white font-semibold shadow-lg shadow-teal-950/50 border border-teal-400/25 text-xs transition">
                <i data-lucide="users" class="w-3.5 h-3.5"></i>
                <span>Manage Techs</span>
            </a>
        </div>
    </div>

    <!-- 4 Real KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <!-- KPI 1: Total Active Tickets -->
        <div class="bg-[#0B1B22]/85 backdrop-blur-md border border-slate-300/10 ring-1 ring-inset ring-white/[0.04] rounded-2xl p-5 shadow-[0_8px_30px_rgba(0,0,0,0.28)] flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Total Active Tickets</span>
                <div class="w-9 h-9 rounded-xl bg-teal-500/15 border border-teal-400/30 flex items-center justify-center text-teal-200">
                    <i data-lucide="activity" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-bold font-mono tabular-nums text-[#F8FAFC] tracking-tight">{{ $totalActiveTickets }}</div>
                <p class="text-xs text-[#94A3B8] mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1">
                    <span><strong class="font-mono tabular-nums text-sky-300">{{ $openTicketsCount }}</strong> Open</span>
                    <span class="text-slate-600">&bull;</span>
                    <span><strong class="font-mono tabular-nums text-teal-200">{{ $inProgressTicketsCount }}</strong> Active</span>
                    <span class="text-slate-600">&bull;</span>
                    <span><strong class="font-mono tabular-nums text-amber-300">{{ $escalatedTicketsCount }}</strong> Escalated</span>
                </p>
            </div>
        </div>

        <!-- KPI 2: SLA Breached -->
        <div class="backdrop-blur-md rounded-2xl p-5 shadow-[0_8px_30px_rgba(0,0,0,0.28)] ring-1 ring-inset ring-white/[0.04] flex flex-col justify-between transition {{ $slaBreachedCount > 0 ? 'bg-rose-950/30 border border-rose-400/35' : 'bg-[#0B1B22]/85 border border-slate-300/10' }}">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider {{ $slaBreachedCount > 0 ? 'text-rose-300' : 'text-slate-400' }}">
                    SLA Breached
                </span>
                <div class="w-9 h-9 rounded-xl flex items-center justify-center border {{ $slaBreachedCount > 0 ? 'bg-rose-500/15 border-rose-400/30 text-rose-300' : 'bg-emerald-500/15 border-emerald-400/30 text-emerald-300' }}">
                    <i data-lucide="{{ $slaBreachedCount > 0 ? 'flame' : 'shield-check' }}" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center gap-2.5">
                    <span class="text-3xl font-bold font-mono tabular-nums tracking-tight {{ $slaBreachedCount > 0 ? 'text-rose-300' : 'text-[#F8FAFC]' }}">
                        {{ $slaBreachedCount }}
                    </span>
                    @if($slaBreachedCount > 0)
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[11px] font-semibold bg-rose-500/15 text-rose-300 border border-rose-400/30">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-400 animate-ping"></span>
                            Immediate Action
                        </span>
                    @endif
                </div>
                <p class="text-xs mt-1.5 {{ $slaBreachedCount > 0 ? 'text-rose-200/80' : 'text-[#94A3B8]' }}">
                    {{ $slaBreachedCount > 0 ? 'Active tickets exceeding tenant SLA window' : 'All active tickets within SLA targets' }}
                </p>
            </div>
        </div>

        <!-- KPI 3: Active Companies -->
        <div class="bg-[#0B1B22]/85 backdrop-blur-md border border-slate-300/10 ring-1 ring-inset ring-white/[0.04] rounded-2xl p-5 shadow-[0_8px_30px_rgba(0,0,0,0.28)] flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Active Companies</span>
                <div class="w-9 h-9 rounded-xl bg-slate-200/10 border border-slate-300/25 flex items-center justify-center text-slate-200">
                    <i data-lucide="building-2" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-bold font-mono tabular-nums text-[#F8FAFC] tracking-tight">{{ $activeCompaniesCount }}</div>
                <p class="text-xs text-[#94A3B8] mt-1.5">Contracted B2B client organizations</p>
            </div>
        </div>

        <!-- KPI 4: Available Techs -->
        <div class="bg-[#0B1B22]/85 backdrop-blur-md border {{ $availableTechsCount > 0 ? 'border-slate-300/10' : 'border-amber-400/35' }} ring-1 ring-inset ring-white/[0.04] rounded-2xl p-5 shadow-[0_8px_30px_rgba(0,0,0,0.28)] flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Available Techs</span>
                <div class="w-9 h-9 rounded-xl border flex items-center justify-center {{ $availableTechsCount > 0 ? 'bg-emerald-500/15 border-emerald-400/30 text-emerald-300' : 'bg-amber-500/15 border-amber-400/30 text-amber-300' }}">
                    <i data-lucide="{{ $availableTechsCount > 0 ? 'user-check' : 'user-x' }}" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-bold font-mono tabular-nums tracking-tight {{ $availableTechsCount > 0 ? 'text-emerald-300' : 'text-amber-300' }}">
                    {{ $availableTechsCount }} / {{ $totalTechsCount }} Available
                </div>
                <p class="text-xs text-[#94A3B8] mt-1.5">Single-ticket lock (0 In Progress = Available)</p>
            </div>
        </div>
    </div>

    <!-- Live Multi-Tenant Queue Table -->
    <section class="bg-[#0B1B22]/85 backdrop-blur-md border border-slate-300/10 ring-1 ring-inset ring-white/[0.04] rounded-2xl overflow-hidden shadow-[0_8px_30px_rgba(0,0,0,0.28)]">
        <div class="px-6 py-4 border-b border-slate-200/10 bg-[#08151B]/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-teal-400 animate-pulse"></span>
                <div>
                    <h2 class="text-sm font-bold text-[#F8FAFC]">Live Multi-Tenant Incident Queue</h2>
                    <p class="text-xs text-[#94A3B8]">Prioritized automatically by Escalations, SLA Breaches, and P1 Criticality</p>
                </div>
            </div>

            <div class="flex items-center gap-2 text-xs">
                <span class="px-2.5 py-1 rounded-lg bg-white/[0.06] border border-slate-300/15 text-[#E2E8F0] font-mono tabular-nums font-semibold">
                    {{ $queueTickets->count() }} Active Incidents
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#08151B] text-slate-400 text-[11px] font-semibold uppercase tracking-wider border-b border-slate-200/10">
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
                <tbody class="divide-y divide-slate-200/[0.07] text-[#E2E8F0]">
                    @forelse($queueTickets as $ticket)
                        @php
                            $ticketCode = 'TCK-' . str_pad((string) $ticket->id, 4, '0', STR_PAD_LEFT);
                            $isEscalated = $ticket->status === 'Escalated';
                            $isBreached = (bool) $ticket->sla_breached;

                            $priorityBadge = match ($ticket->priority) {
                                'P1'    => 'bg-rose-500/15 text-rose-300 border-rose-400/30',
                                'P2'    => 'bg-amber-500/15 text-amber-300 border-amber-400/30',
                                default => 'bg-sky-500/15 text-sky-300 border-sky-400/30',
                            };

                            $statusBadge = match ($ticket->status) {
                                'Escalated'   => 'bg-amber-500/15 text-amber-300 border-amber-400/30',
                                'In Progress' => 'bg-teal-500/15 text-teal-200 border-teal-400/30',
                                'Resolved'    => 'bg-emerald-500/15 text-emerald-300 border-emerald-400/30',
                                default       => 'bg-sky-500/15 text-sky-300 border-sky-400/30',
                            };

                            $tierTextColor = match ($ticket->company?->contract_tier) {
                                'Gold'   => 'text-amber-300',
                                'Silver' => 'text-slate-200',
                                'Bronze' => 'text-orange-300',
                                default  => 'text-slate-400',
                            };

                            $rowHighlight = ($isEscalated || $isBreached)
                                ? 'border-l-2 border-l-rose-400 bg-rose-500/[0.04] hover:bg-rose-500/[0.08]'
                                : 'hover:bg-teal-400/[0.04]';
                        @endphp
                        <tr class="transition align-top {{ $rowHighlight }}">
                            <!-- Ticket ID -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="font-mono tabular-nums font-bold {{ ($isEscalated || $isBreached) ? 'text-rose-300' : 'text-teal-300' }}">
                                    {{ $ticketCode }}
                                </div>
                                <div class="text-[11px] text-[#94A3B8] mt-0.5">
                                    {{ $ticket->category }} &bull; {{ $ticket->created_at?->diffForHumans() }}
                                </div>
                            </td>

                            <!-- Company -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="font-semibold text-[#F8FAFC]">
                                    {{ $ticket->company?->name ?? 'N/A' }}
                                </div>
                                @if($ticket->company)
                                    <span class="text-[11px] text-[#94A3B8]">
                                        <span class="font-semibold {{ $tierTextColor }}">{{ $ticket->company->contract_tier }}</span> Tier (<span class="font-mono tabular-nums">{{ $ticket->company->sla_response_minutes }}m</span> SLA)
                                    </span>
                                @endif
                            </td>

                            <!-- Asset -->
                            <td class="px-5 py-4 min-w-[180px]">
                                <div class="text-[#E2E8F0] font-medium truncate max-w-[220px]" title="{{ $ticket->asset?->name }}">
                                    {{ $ticket->asset?->name ?? 'N/A' }}
                                </div>
                                @if($ticket->asset?->serial_number)
                                    <div class="font-mono tabular-nums text-[11px] text-[#94A3B8] mt-0.5">
                                        {{ $ticket->asset->serial_number }}
                                    </div>
                                @endif
                            </td>

                            <!-- Priority -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md font-mono tabular-nums text-xs font-bold border {{ $priorityBadge }}">
                                    {{ $ticket->priority }}
                                </span>
                            </td>

                            <!-- Status & Escalation / SLA Badges -->
                            <td class="px-5 py-4 min-w-[220px] max-w-xs">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-semibold border {{ $statusBadge }}">
                                        @if($isEscalated)
                                            <i data-lucide="alert-octagon" class="w-3.5 h-3.5 text-amber-300"></i>
                                        @endif
                                        <span>{{ $ticket->status }}</span>
                                    </span>

                                    @if($isBreached)
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[11px] font-bold bg-rose-500/15 text-rose-300 border border-rose-400/30">
                                            <i data-lucide="flame" class="w-3 h-3"></i>
                                            SLA Breached
                                        </span>
                                    @endif
                                </div>

                                @if($isEscalated && !empty($ticket->worklog_notes))
                                    <div
                                        title="{{ $ticket->worklog_notes }}"
                                        class="mt-2 p-2.5 rounded-xl bg-[#061015]/90 border border-rose-400/25 text-[11px] text-rose-200/90 leading-relaxed line-clamp-2 cursor-help"
                                    >
                                        <strong class="text-rose-300">Escalation Note:</strong>
                                        {{ \Illuminate\Support\Str::limit($ticket->worklog_notes, 110) }}
                                    </div>
                                @endif
                            </td>

                            <!-- Assigned Tech -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if($ticket->technician)
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-lg bg-teal-500/15 border border-teal-400/30 text-teal-200 text-[11px] font-bold flex items-center justify-center uppercase shrink-0">
                                            {{ substr($ticket->technician->name, 0, 2) }}
                                        </div>
                                        <span class="text-xs font-medium text-[#E2E8F0]">
                                            {{ $ticket->technician->name }}
                                        </span>
                                    </div>
                                @else
                                    <span class="italic text-xs text-[#94A3B8]">Not Assigned</span>
                                @endif
                            </td>

                            <!-- Force Assign Action -->
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                @if($ticket->status === 'Resolved')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/[0.04] text-slate-500 border border-slate-300/10 cursor-not-allowed select-none">
                                        <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-400/70"></i>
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
                                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-teal-500/15 hover:bg-teal-600 text-teal-200 hover:text-white border border-teal-400/30 transition cursor-pointer shadow-sm"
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
                                <div class="inline-flex flex-col items-center gap-2 text-[#94A3B8]">
                                    <i data-lucide="check-circle-2" class="w-8 h-8 text-emerald-400/70"></i>
                                    <p class="text-sm font-semibold text-[#F8FAFC]">All tenant queues are clear</p>
                                    <p class="text-xs text-[#94A3B8]">No active, open, or escalated tickets at the moment.</p>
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
    class="hidden fixed inset-0 z-50 bg-[#03090C]/80 backdrop-blur-sm items-center justify-center p-4"
>
    <div class="w-full max-w-lg bg-[#0A1920]/95 backdrop-blur-2xl border border-slate-200/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200/10 bg-[#08151B]/90 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-teal-500/15 border border-teal-400/30 flex items-center justify-center text-teal-200">
                    <i data-lucide="zap" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-[#F8FAFC]">Force Assign Incident</h3>
                    <p class="text-xs text-[#94A3B8]">Override queue &amp; dispatch technician immediately</p>
                </div>
            </div>
            <button type="button" onclick="closeForceAssignModal()" class="p-1 rounded-lg text-slate-400 hover:text-white hover:bg-white/[0.06] transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="forceAssignForm" method="POST" action="" class="p-6 space-y-5">
            @csrf

            <!-- Target Ticket Summary Box -->
            <div class="p-4 rounded-xl bg-[#061015] border border-slate-300/15 space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                    <span id="modalTicketCode" class="font-mono tabular-nums text-xs font-bold text-teal-300">TCK-0000</span>
                    <span id="modalTicketPriority" class="px-2 py-0.5 rounded font-mono tabular-nums text-[11px] font-bold bg-slate-200/10 text-slate-200 border border-slate-300/25">P1</span>
                </div>
                <div id="modalCompanyName" class="text-sm font-semibold text-[#F8FAFC]">—</div>
                <div id="modalAssetName" class="text-xs text-[#94A3B8]">—</div>
            </div>

            <!-- Technician Selector -->
            <div>
                <label for="assignTechSelect" class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-2">
                    Select Field Technician <span class="text-rose-300">*</span>
                </label>
                <select
                    id="assignTechSelect"
                    name="tech_id"
                    required
                    class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-2.5 text-sm text-[#F1F5F9] focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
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
                    <div class="mt-2.5 p-3 rounded-xl bg-amber-500/15 border border-amber-400/30 text-xs text-amber-300 flex items-center gap-2">
                        <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0"></i>
                        <span>All field technicians are currently locked on active dispatches (1 / 1 Busy).</span>
                    </div>
                @else
                    <p class="text-[11px] text-[#94A3B8] mt-2">
                        Available technicians appear first. Busy technicians are locked under the Single-Ticket Dispatch Policy.
                    </p>
                @endif
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-200/10">
                <button
                    type="button"
                    onclick="closeForceAssignModal()"
                    class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.06] hover:bg-white/[0.11] text-slate-200 border border-slate-300/15 transition cursor-pointer"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    {{ $availableTechsCount === 0 ? 'disabled' : '' }}
                    class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl text-xs font-semibold transition {{ $availableTechsCount === 0 ? 'bg-white/[0.04] text-slate-500 border border-slate-300/10 cursor-not-allowed' : 'bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-500 hover:to-emerald-500 text-white shadow-lg shadow-teal-950/50 border border-teal-400/25 cursor-pointer' }}"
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
