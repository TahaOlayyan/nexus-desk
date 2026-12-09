@extends('layouts.tech')

@section('title', 'Resolve Ticket')

@section('content')
<div class="max-w-3xl space-y-6">

    <div>
        <a href="{{ route('tech.workspace') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#94AEB8] hover:text-teal-200 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Back to Workspace</span>
        </a>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-400/14 border border-rose-400/30 text-rose-300 text-sm space-y-1 shadow-lg backdrop-blur-xl">
            @foreach($errors->all() as $error)
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                    <span>{{ $error }}</span>
                </div>
            @endforeach
        </div>
    @endif

    @php
        $priorityMeta = match($ticket->priority) {
            'P1'    => ['text' => 'P1 - Critical', 'pill' => 'bg-rose-400/14 text-rose-300 border-rose-400/30',   'dot' => 'bg-rose-400'],
            'P2'    => ['text' => 'P2 - Medium',   'pill' => 'bg-amber-400/12 text-amber-300 border-amber-400/25', 'dot' => 'bg-amber-400'],
            default => ['text' => 'P3 - Low',      'pill' => 'bg-sky-400/12 text-sky-300 border-sky-400/25',       'dot' => 'bg-sky-400'],
        };

        $statusMeta = match($ticket->status) {
            'In Progress' => ['pill' => 'bg-teal-400/14 text-teal-200 border-teal-400/30',         'dot' => 'bg-teal-300'],
            'Escalated'   => ['pill' => 'bg-amber-400/12 text-amber-300 border-amber-400/25',       'dot' => 'bg-amber-400'],
            'Resolved'    => ['pill' => 'bg-emerald-400/12 text-emerald-300 border-emerald-400/25', 'dot' => 'bg-emerald-400'],
            default       => ['pill' => 'bg-sky-400/12 text-sky-300 border-sky-400/25',             'dot' => 'bg-sky-400'],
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
            <span class="font-mono tabular-nums text-sm font-bold px-3.5 py-1.5 rounded-xl bg-teal-400/14 text-teal-200 border border-teal-400/30">
                TCK-{{ str_pad($ticket->id, 4, '0', STR_PAD_LEFT) }}
            </span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md font-mono tabular-nums text-xs font-semibold border {{ $priorityMeta['pill'] }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $priorityMeta['dot'] }}"></span>
                <span>{{ $ticket->priority }} &middot; {{ $ticket->priority_score }}/27</span>
            </span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold border {{ $statusMeta['pill'] }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $statusMeta['dot'] }}"></span>
                {{ $ticket->status }}
            </span>
        </div>

        <button type="button" onclick="openEscalateModal()" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold text-amber-300 bg-amber-400/12 hover:bg-rose-500/20 hover:text-rose-200 border border-amber-400/25 hover:border-rose-400/35 transition-all duration-200 cursor-pointer">
            <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i>
            <span>Escalate Ticket</span>
        </button>
    </div>

    <!-- Incident & Asset Details -->
    <div class="bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-6 shadow-[0_10px_32px_rgba(4,12,17,0.28)]">
        <h2 class="text-xs font-bold uppercase tracking-wider text-[#94AEB8] mb-4 pb-3 border-b border-white/10">
            Incident &amp; Asset Details
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
            <div>
                <span class="block text-xs text-[#94AEB8]">Organization / Branch</span>
                <strong class="text-sm text-[#F8FAFC] mt-1 block">{{ $ticket->company->name ?? 'N/A' }}</strong>
            </div>
            <div>
                <span class="block text-xs text-[#94AEB8]">Affected Asset</span>
                <strong class="text-sm text-[#F8FAFC] mt-1 block">{{ $ticket->asset->name ?? 'N/A' }}</strong>
                @if($ticket->asset?->serial_number)
                    <span class="text-xs font-mono tabular-nums text-teal-200 mt-0.5 block">S/N: {{ $ticket->asset->serial_number }}</span>
                @endif
            </div>
            <div>
                <span class="block text-xs text-[#94AEB8]">Client Requester</span>
                <strong class="text-sm text-[#F8FAFC] mt-1 block">{{ $ticket->client->name ?? 'Unknown Requester' }}</strong>
                @if($ticket->client?->email)
                    <a href="mailto:{{ $ticket->client->email }}" class="inline-flex items-center gap-1 text-xs font-mono text-teal-300 hover:text-teal-200 underline underline-offset-2 mt-0.5 transition">
                        <i data-lucide="mail" class="w-3 h-3"></i>
                        <span>{{ $ticket->client->email }}</span>
                    </a>
                @endif
            </div>
            <div>
                <span class="block text-xs text-[#94AEB8]">Category &amp; Reported At</span>
                <span class="text-sm text-[#E2ECEF] mt-1 block">{{ $ticket->category }} &bull; <span class="font-mono tabular-nums text-xs text-[#94AEB8]">{{ $ticket->created_at->format('Y-m-d h:i A') }}</span></span>
            </div>
        </div>

        <div>
            <span class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-2">Client Problem Description</span>
            <div class="bg-[#0F1F27]/90 border border-white/12 rounded-xl p-4 text-sm text-[#E2ECEF] leading-relaxed">
                {{ $ticket->description }}
            </div>
        </div>
    </div>

    <!-- Technical Resolution & Worklog Form -->
    <div class="bg-[#172B35]/78 backdrop-blur-xl border border-white/12 border-t-2 border-t-teal-400 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-6 shadow-[0_10px_32px_rgba(4,12,17,0.28)]">
        <h2 class="text-sm font-bold uppercase tracking-wider text-[#F8FAFC] mb-4 pb-3 border-b border-white/10">
            Technical Resolution &amp; Worklog
        </h2>

        <form action="{{ route('tech.tickets.resolve', $ticket->id) }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-2">
                    Root Cause (Optional)
                </label>
                <input
                    type="text"
                    name="root_cause"
                    value="{{ old('root_cause') }}"
                    placeholder="e.g., Faulty power supply unit / Misconfigured VLAN"
                    class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 placeholder:text-slate-400/75 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-2.5">
                    Actions Taken (Select all that apply)
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach($standardActions as $action)
                        <label class="flex items-center gap-3 bg-[#0F1F27]/85 border border-white/12 hover:border-teal-300/35 has-[:checked]:border-teal-300/50 has-[:checked]:bg-teal-400/10 rounded-xl px-3.5 py-2.5 cursor-pointer transition select-none">
                            <input
                                type="checkbox"
                                name="actions_taken[]"
                                value="{{ $action }}"
                                {{ in_array($action, (array) $selectedActions, true) ? 'checked' : '' }}
                                class="w-4 h-4 rounded border-white/25 bg-[#0F1F27] text-teal-400 accent-teal-400 focus:ring-0 focus:ring-offset-0 shrink-0"
                            >
                            <span class="text-xs font-medium text-[#E2ECEF]">{{ $action }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-2">
                    Resolution Steps (Worklog)
                </label>
                <textarea
                    name="worklog_notes"
                    rows="5"
                    required
                    placeholder="Write the technical steps taken to fix the issue..."
                    class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-3 text-sm text-slate-100 placeholder:text-slate-400/75 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >{{ old('worklog_notes') }}</textarea>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-4 border-t border-white/10">
                <a href="{{ route('tech.workspace') }}" class="w-full sm:w-auto text-center px-5 py-2.5 rounded-xl text-sm font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition-all duration-200">
                    Cancel
                </a>
                <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-teal-950/30 transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0 cursor-pointer">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                    <span>Mark as Resolved</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Escalation Notice Card -->
    <div class="bg-[#172B35]/78 backdrop-blur-xl border border-rose-400/25 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-5 shadow-[0_10px_32px_rgba(4,12,17,0.28)] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-xl bg-rose-400/14 border border-rose-400/30 flex items-center justify-center text-rose-300 shrink-0 mt-0.5">
                <i data-lucide="shield-alert" class="w-4 h-4"></i>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-[#F8FAFC]">Unable to Resolve at Tier 1?</h3>
                <p class="text-xs text-[#94AEB8] mt-0.5">Escalate this ticket to senior engineering or vendor support with a documented technical reason.</p>
            </div>
        </div>
        <button type="button" onclick="openEscalateModal()" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold text-rose-300 bg-rose-400/14 hover:bg-rose-500 hover:text-white border border-rose-400/30 transition-all duration-200 cursor-pointer shrink-0">
            <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i>
            <span>Escalate Ticket</span>
        </button>
    </div>

</div>

<!-- Escalate Ticket Modal -->
<div id="escalateModal" class="fixed inset-0 z-50 {{ ($errors->has('escalation_reason') || request()->boolean('escalate')) ? 'flex' : 'hidden' }} items-center justify-center bg-[#081318]/65 backdrop-blur-sm p-4" onclick="if (event.target === this) closeEscalateModal()">
    <div class="nx-modal-panel w-full max-w-lg bg-[#152832]/95 backdrop-blur-2xl border border-white/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-[0_24px_64px_rgba(0,0,0,0.5)] overflow-hidden">
        <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between bg-[#12232C]/90">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-rose-400/14 border border-rose-400/30 flex items-center justify-center text-rose-300">
                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-[#F8FAFC]">Escalate Ticket <span class="font-mono tabular-nums text-teal-200">TCK-{{ str_pad($ticket->id, 4, '0', STR_PAD_LEFT) }}</span></h3>
                    <p class="text-xs text-[#94AEB8]">Provide a clear technical justification (10–500 characters)</p>
                </div>
            </div>
            <button type="button" onclick="closeEscalateModal()" class="p-1.5 rounded-lg text-slate-300/80 hover:text-white hover:bg-white/[0.08] transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form action="{{ route('tech.tickets.escalate', $ticket->id) }}" method="POST" class="p-6 space-y-5">
            @csrf

            @error('escalation_reason')
                <div class="p-3 rounded-xl bg-rose-400/14 border border-rose-400/30 text-rose-300 text-xs flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                    <span>{{ $message }}</span>
                </div>
            @enderror

            <div>
                <label for="escalation_reason" class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-2">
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
                    class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-3 text-sm text-slate-100 placeholder:text-slate-400/75 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >{{ old('escalation_reason') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-white/10">
                <button type="button" onclick="closeEscalateModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition-all duration-200 cursor-pointer">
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
