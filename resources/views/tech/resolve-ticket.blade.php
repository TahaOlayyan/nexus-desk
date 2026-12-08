@extends('layouts.tech')

@section('title', 'Resolve Ticket')

@section('content')
<div class="max-w-3xl space-y-6">

    <div>
        <a href="{{ route('tech.workspace') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#94A3B8] hover:text-teal-300 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Back to Workspace</span>
        </a>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-500/15 border border-rose-400/30 text-rose-300 text-sm space-y-1 shadow-lg backdrop-blur-md">
            @foreach($errors->all() as $error)
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                    <span>{{ $error }}</span>
                </div>
            @endforeach
        </div>
    @endif

    @php
        $priorityLabel = match($ticket->priority) {
            'P1'    => ['text' => 'P1 - Critical', 'class' => 'bg-rose-500/15 text-rose-300 border-rose-400/30'],
            'P2'    => ['text' => 'P2 - Medium',   'class' => 'bg-amber-500/15 text-amber-300 border-amber-400/30'],
            default => ['text' => 'P3 - Low',      'class' => 'bg-sky-500/15 text-sky-300 border-sky-400/30'],
        };

        $statusPill = match($ticket->status) {
            'In Progress' => 'bg-teal-500/15 text-teal-200 border-teal-400/30',
            'Escalated'   => 'bg-amber-500/15 text-amber-300 border-amber-400/30',
            'Resolved'    => 'bg-emerald-500/15 text-emerald-300 border-emerald-400/30',
            default       => 'bg-sky-500/15 text-sky-300 border-sky-400/30',
        };

        $standardActions = [
            'Restarted Hardware / Service',
            'Replaced Faulty Cable / Component',
            'Updated Firmware / Drivers',
            'Reconfigured Network / VLAN',
            'Cleared Cache / Reset Application',
            'Ran Diagnostic Health Check',
            'On-Site Physical Inspection',
        ];

        $selectedActions = old('actions_taken', []);
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2.5">
            <span class="font-mono tabular-nums text-sm font-bold px-3.5 py-1.5 rounded-xl bg-teal-500/15 text-teal-200 border border-teal-400/30">
                TCK-{{ str_pad($ticket->id, 4, '0', STR_PAD_LEFT) }}
            </span>
            <span class="px-2.5 py-1 rounded-md text-xs font-semibold border {{ $priorityLabel['class'] }}">
                {{ $priorityLabel['text'] }}
            </span>
            <span class="px-2.5 py-1 rounded-md text-xs font-semibold border {{ $statusPill }}">
                {{ $ticket->status }}
            </span>
        </div>

        <button type="button" onclick="openEscalateModal()" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold text-amber-300 bg-amber-500/15 hover:bg-rose-600 hover:text-white border border-amber-400/30 hover:border-rose-400/40 transition cursor-pointer">
            <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i>
            <span>Escalate Ticket</span>
        </button>
    </div>

    <!-- Incident & Asset Details -->
    <div class="bg-[#0B1B22]/85 backdrop-blur-md border border-slate-300/10 ring-1 ring-inset ring-white/[0.04] rounded-2xl p-6 shadow-[0_8px_30px_rgba(0,0,0,0.28)]">
        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4 pb-3 border-b border-slate-200/10">
            Incident &amp; Asset Details
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
            <div>
                <span class="block text-xs text-[#94A3B8]">Organization / Branch</span>
                <strong class="text-sm text-[#F8FAFC] mt-1 block">{{ $ticket->company->name ?? 'N/A' }}</strong>
            </div>
            <div>
                <span class="block text-xs text-[#94A3B8]">Affected Asset</span>
                <strong class="text-sm text-[#F8FAFC] mt-1 block">{{ $ticket->asset->name ?? 'N/A' }}</strong>
                @if($ticket->asset?->serial_number)
                    <span class="text-xs font-mono tabular-nums text-teal-300 mt-0.5 block">S/N: {{ $ticket->asset->serial_number }}</span>
                @endif
            </div>
            <div>
                <span class="block text-xs text-[#94A3B8]">Client Requester</span>
                <strong class="text-sm text-[#F8FAFC] mt-1 block">{{ $ticket->client->name ?? 'Unknown Requester' }}</strong>
                @if($ticket->client?->email)
                    <a href="mailto:{{ $ticket->client->email }}" class="inline-flex items-center gap-1 text-xs font-mono text-teal-300 hover:text-teal-200 underline underline-offset-2 mt-0.5 transition">
                        <i data-lucide="mail" class="w-3 h-3"></i>
                        <span>{{ $ticket->client->email }}</span>
                    </a>
                @endif
            </div>
            <div>
                <span class="block text-xs text-[#94A3B8]">Category &amp; Reported At</span>
                <span class="text-sm text-[#E2E8F0] mt-1 block">{{ $ticket->category }} &bull; <span class="font-mono tabular-nums text-xs text-[#94A3B8]">{{ $ticket->created_at->format('Y-m-d h:i A') }}</span></span>
            </div>
        </div>

        <div>
            <span class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-2">Client Problem Description</span>
            <div class="bg-[#061015] border border-slate-300/15 rounded-xl p-4 text-sm text-[#E2E8F0] leading-relaxed">
                {{ $ticket->description }}
            </div>
        </div>
    </div>

    <!-- Technical Resolution & Worklog Form -->
    <div class="bg-[#0B1B22]/85 backdrop-blur-md border border-slate-300/10 border-t-2 border-t-teal-400 ring-1 ring-inset ring-white/[0.04] rounded-2xl p-6 shadow-[0_8px_30px_rgba(0,0,0,0.28)]">
        <h2 class="text-sm font-bold uppercase tracking-wider text-[#F8FAFC] mb-4 pb-3 border-b border-slate-200/10">
            Technical Resolution &amp; Worklog
        </h2>

        <form action="{{ route('tech.tickets.resolve', $ticket->id) }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-2">
                    Root Cause (Optional)
                </label>
                <input
                    type="text"
                    name="root_cause"
                    value="{{ old('root_cause') }}"
                    placeholder="e.g., Faulty power supply unit / Misconfigured VLAN"
                    class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-2.5 text-sm text-[#F1F5F9] placeholder:text-slate-500 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-2.5">
                    Actions Taken (Select all that apply)
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach($standardActions as $action)
                        <label class="flex items-center gap-3 bg-[#061015] border border-slate-300/15 hover:border-teal-400/30 has-[:checked]:border-teal-400/50 has-[:checked]:bg-teal-500/10 rounded-xl px-3.5 py-2.5 cursor-pointer transition select-none">
                            <input
                                type="checkbox"
                                name="actions_taken[]"
                                value="{{ $action }}"
                                {{ in_array($action, (array) $selectedActions, true) ? 'checked' : '' }}
                                class="w-4 h-4 rounded border-slate-500 bg-[#08151B] text-teal-500 accent-teal-500 focus:ring-0 focus:ring-offset-0 shrink-0"
                            >
                            <span class="text-xs font-medium text-[#E2E8F0]">{{ $action }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-2">
                    Resolution Steps (Worklog)
                </label>
                <textarea
                    name="worklog_notes"
                    rows="5"
                    required
                    placeholder="Write the technical steps taken to fix the issue..."
                    class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-3 text-sm text-[#F1F5F9] placeholder:text-slate-500 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >{{ old('worklog_notes') }}</textarea>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-4 border-t border-slate-200/10">
                <a href="{{ route('tech.workspace') }}" class="w-full sm:w-auto text-center px-5 py-2.5 rounded-xl text-sm font-semibold bg-white/[0.06] hover:bg-white/[0.11] text-slate-200 border border-slate-300/15 transition">
                    Cancel
                </a>
                <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-500 hover:to-emerald-500 text-white px-6 py-2.5 rounded-xl text-sm font-semibold transition shadow-lg shadow-teal-950/50 border border-teal-400/25 cursor-pointer">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                    <span>Mark as Resolved</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Escalation Notice Card -->
    <div class="bg-[#0B1B22]/85 backdrop-blur-md border border-rose-400/25 ring-1 ring-inset ring-white/[0.04] rounded-2xl p-5 shadow-[0_8px_30px_rgba(0,0,0,0.28)] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-xl bg-rose-500/15 border border-rose-400/30 flex items-center justify-center text-rose-300 shrink-0 mt-0.5">
                <i data-lucide="shield-alert" class="w-4 h-4"></i>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-[#F8FAFC]">Unable to Resolve at Tier 1?</h3>
                <p class="text-xs text-[#94A3B8] mt-0.5">Escalate this ticket to senior engineering or vendor support with a documented technical reason.</p>
            </div>
        </div>
        <button type="button" onclick="openEscalateModal()" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold text-rose-300 bg-rose-500/15 hover:bg-rose-600 hover:text-white border border-rose-400/30 transition cursor-pointer shrink-0">
            <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i>
            <span>Escalate Ticket</span>
        </button>
    </div>

</div>

<!-- Escalate Ticket Modal -->
<div id="escalateModal" class="fixed inset-0 z-50 {{ ($errors->has('escalation_reason') || request()->boolean('escalate')) ? 'flex' : 'hidden' }} items-center justify-center bg-[#03090C]/80 backdrop-blur-sm p-4" onclick="if (event.target === this) closeEscalateModal()">
    <div class="w-full max-w-lg bg-[#0A1920]/95 backdrop-blur-2xl border border-slate-200/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200/10 flex items-center justify-between bg-[#08151B]/90">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-rose-500/15 border border-rose-400/30 flex items-center justify-center text-rose-300">
                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-[#F8FAFC]">Escalate Ticket <span class="font-mono tabular-nums text-teal-300">TCK-{{ str_pad($ticket->id, 4, '0', STR_PAD_LEFT) }}</span></h3>
                    <p class="text-xs text-[#94A3B8]">Provide a clear technical justification (10–500 characters)</p>
                </div>
            </div>
            <button type="button" onclick="closeEscalateModal()" class="p-1 rounded-lg text-slate-400 hover:text-white hover:bg-white/[0.06] transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form action="{{ route('tech.tickets.escalate', $ticket->id) }}" method="POST" class="p-6 space-y-5">
            @csrf

            @error('escalation_reason')
                <div class="p-3 rounded-xl bg-rose-500/15 border border-rose-400/30 text-rose-300 text-xs flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                    <span>{{ $message }}</span>
                </div>
            @enderror

            <div>
                <label for="escalation_reason" class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-2">
                    Escalation Reason <span class="text-rose-300">*</span>
                </label>
                <textarea
                    id="escalation_reason"
                    name="escalation_reason"
                    rows="4"
                    required
                    minlength="10"
                    maxlength="500"
                    placeholder="e.g., Suspected motherboard/hardware controller failure requiring vendor RMA and Tier 2 network architect intervention..."
                    class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-3 text-sm text-[#F1F5F9] placeholder:text-slate-500 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >{{ old('escalation_reason') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-200/10">
                <button type="button" onclick="closeEscalateModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.06] hover:bg-white/[0.11] text-slate-200 border border-slate-300/15 transition cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="inline-flex items-center gap-1.5 bg-rose-600 hover:bg-rose-500 text-white border border-rose-400/30 px-5 py-2 rounded-xl text-xs font-semibold transition shadow-lg shadow-rose-950/50 cursor-pointer">
                    <i data-lucide="send" class="w-3.5 h-3.5"></i>
                    <span>Confirm Escalation</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEscalateModal() {
        const modal = document.getElementById('escalateModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        const textarea = document.getElementById('escalation_reason');
        if (textarea) textarea.focus();
    }

    function closeEscalateModal() {
        const modal = document.getElementById('escalateModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeEscalateModal();
        }
    });
</script>
@endsection
