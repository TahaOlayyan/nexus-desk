@extends('layouts.client')

@section('title', 'Branch Overview')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]">Branch Overview</h1>
        <p class="text-sm text-[#94AEB8] mt-1">Incident tracking and infrastructure requests</p>
    </div>
    <button id="openModalBtn" type="button" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-teal-950/30 transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0 cursor-pointer">
        <i data-lucide="plus-circle" class="w-4 h-4"></i>
        <span>Open New Ticket</span>
    </button>
</div>

@if(session('success'))
    <div class="mb-6 p-4 rounded-2xl bg-emerald-400/12 border border-emerald-400/25 text-emerald-300 text-sm flex items-center justify-between shadow-lg backdrop-blur-xl">
        <div class="flex items-center gap-2.5">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-300 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
        <span class="text-xs text-emerald-300/80 shrink-0">Just now</span>
    </div>
@endif

@if(session('error'))
    <div class="mb-6 p-4 rounded-2xl bg-rose-400/14 border border-rose-400/30 text-rose-300 text-sm flex items-center gap-2.5 shadow-lg backdrop-blur-xl">
        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-300 shrink-0"></i>
        <span>{{ session('error') }}</span>
    </div>
@endif

@if($errors->any())
    <div class="mb-6 p-4 rounded-2xl bg-rose-400/14 border border-rose-400/30 text-rose-300 text-sm space-y-1 shadow-lg backdrop-blur-xl">
        @foreach($errors->all() as $error)
            <div class="flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                <span>{{ $error }}</span>
            </div>
        @endforeach
    </div>
@endif

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
    <div class="nx-fade-up nx-stagger-1 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-5 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:border-teal-300/25 hover:-translate-y-[2px] transition-all duration-200">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8]">Active Tickets</span>
            <div class="w-9 h-9 rounded-xl bg-teal-400/14 border border-teal-400/30 text-teal-200 flex items-center justify-center">
                <i data-lucide="alert-circle" class="w-4 h-4"></i>
            </div>
        </div>
        <div class="text-3xl font-bold font-mono tabular-nums text-[#F8FAFC] mt-3">{{ $activeTicketsCount }}</div>
    </div>

    <div class="nx-fade-up nx-stagger-2 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-5 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:border-teal-300/25 hover:-translate-y-[2px] transition-all duration-200">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8]">Resolved</span>
            <div class="w-9 h-9 rounded-xl bg-emerald-400/12 border border-emerald-400/25 text-emerald-300 flex items-center justify-center">
                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
            </div>
        </div>
        <div class="text-3xl font-bold font-mono tabular-nums text-emerald-300 mt-3">{{ $resolvedTicketsCount }}</div>
    </div>

    <div class="nx-fade-up nx-stagger-3 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-5 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:border-teal-300/25 hover:-translate-y-[2px] transition-all duration-200">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8]">Total Assets</span>
            <div class="w-9 h-9 rounded-xl bg-white/[0.07] border border-white/12 text-slate-200 flex items-center justify-center">
                <i data-lucide="server" class="w-4 h-4"></i>
            </div>
        </div>
        <div class="text-3xl font-bold font-mono tabular-nums text-[#F8FAFC] mt-3">{{ $assetsCount }}</div>
    </div>
</div>

<div class="bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl overflow-hidden shadow-[0_10px_32px_rgba(4,12,17,0.28)]">
    <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/75 flex items-center justify-between">
        <h2 class="text-sm font-bold text-[#F8FAFC]">Recent Branch Tickets</h2>
        <span class="text-xs text-[#94AEB8]">Auto-synced</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#12232C]/90 text-slate-300/80 text-[11px] font-semibold uppercase tracking-wider border-b border-white/10">
                <tr>
                    <th class="px-6 py-3.5">Ticket ID</th>
                    <th class="px-6 py-3.5">Asset</th>
                    <th class="px-6 py-3.5">Priority</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5">Assigned Tech</th>
                    <th class="px-6 py-3.5">Created At</th>
                    <th class="px-6 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/[0.07] text-[#E2ECEF]">
                @forelse ($tickets as $ticket)
                    @php
                        $ticketCode = 'TCK-' . str_pad((string) $ticket->id, 4, '0', STR_PAD_LEFT);
                        $canCancel = $ticket->status === 'Open' && $ticket->tech_id === null;

                        $statusBadge = match ($ticket->status) {
                            'Open'        => ['pill' => 'bg-sky-400/12 text-sky-300 border-sky-400/25',             'dot' => 'bg-sky-400'],
                            'In Progress' => ['pill' => 'bg-teal-400/14 text-teal-200 border-teal-400/30',          'dot' => 'bg-teal-300'],
                            'Escalated'   => ['pill' => 'bg-amber-400/12 text-amber-300 border-amber-400/25',       'dot' => 'bg-amber-400'],
                            default       => ['pill' => 'bg-emerald-400/12 text-emerald-300 border-emerald-400/25', 'dot' => 'bg-emerald-400'],
                        };

                        $priorityBadge = match ($ticket->priority) {
                            'P1'    => ['pill' => 'bg-rose-400/14 text-rose-300 border-rose-400/30',   'dot' => 'bg-rose-400'],
                            'P2'    => ['pill' => 'bg-amber-400/12 text-amber-300 border-amber-400/25', 'dot' => 'bg-amber-400'],
                            default => ['pill' => 'bg-sky-400/12 text-sky-300 border-sky-400/25',       'dot' => 'bg-sky-400'],
                        };
                    @endphp
                    <tr class="hover:bg-teal-300/[0.06] transition-colors duration-150">
                        <td class="px-6 py-4 font-mono tabular-nums font-semibold text-teal-200 whitespace-nowrap">
                            {{ $ticketCode }}
                        </td>
                        <td class="px-6 py-4 font-medium text-[#F8FAFC]">{{ $ticket->asset?->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md font-mono tabular-nums text-xs font-semibold border {{ $priorityBadge['pill'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $priorityBadge['dot'] }}"></span>
                                <span>{{ $ticket->priority }}</span>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold border {{ $statusBadge['pill'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $statusBadge['dot'] }}"></span>
                                {{ $ticket->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($ticket->status === 'Escalated')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-amber-400/12 text-amber-300 border border-amber-400/25">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 shrink-0"></span>
                                    <span>Escalated (Tier 2 Review)</span>
                                </span>
                            @elseif($ticket->status === 'In Progress' && $ticket->technician)
                                <div class="flex items-center gap-2.5">
                                    @if($ticket->technician->avatar)
                                        <img
                                            src="{{ asset('storage/' . $ticket->technician->avatar) }}"
                                            alt="{{ $ticket->technician->name }}"
                                            class="w-8 h-8 rounded-lg object-cover border border-white/20 shrink-0"
                                        >
                                    @else
                                        <div class="w-8 h-8 rounded-lg bg-teal-400/14 border border-teal-400/30 text-teal-200 text-xs font-bold flex items-center justify-center uppercase shrink-0">
                                            {{ substr($ticket->technician->name, 0, 2) }}
                                        </div>
                                    @endif
                                    <div class="leading-tight">
                                        <div class="text-xs font-semibold text-[#F8FAFC]">{{ $ticket->technician->name }}</div>
                                        <a
                                            href="mailto:{{ $ticket->technician->email }}"
                                            class="inline-flex items-center gap-1 text-[11px] font-mono text-teal-300 hover:text-teal-200 underline underline-offset-2 mt-0.5 transition"
                                        >
                                            <i data-lucide="mail" class="w-3 h-3 shrink-0"></i>
                                            <span>{{ $ticket->technician->email }}</span>
                                        </a>
                                    </div>
                                </div>
                            @elseif($ticket->status === 'Resolved' && $ticket->technician)
                                <div class="leading-tight">
                                    <div class="text-xs font-medium text-emerald-300">
                                        Resolved by {{ $ticket->technician->name }}
                                    </div>
                                    <a
                                        href="mailto:{{ $ticket->technician->email }}"
                                        class="inline-flex items-center gap-1 text-[11px] font-mono text-[#94AEB8] hover:text-teal-200 underline underline-offset-2 mt-0.5 transition"
                                    >
                                        <i data-lucide="mail" class="w-3 h-3 shrink-0"></i>
                                        <span>{{ $ticket->technician->email }}</span>
                                    </a>
                                </div>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-sky-400/12 text-sky-300 border border-sky-400/25">
                                    <span class="w-1.5 h-1.5 rounded-full bg-sky-400"></span>
                                    <span>Awaiting Dispatch</span>
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-mono tabular-nums text-[#94AEB8] text-xs whitespace-nowrap">{{ $ticket->created_at->format('Y-m-d') }}</td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            @if($canCancel)
                                <button
                                    type="button"
                                    onclick="openCancelTicketModal(this)"
                                    data-ticket-id="{{ $ticket->id }}"
                                    data-ticket-code="{{ $ticketCode }}"
                                    data-asset-name="{{ $ticket->asset?->name ?? 'Asset' }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/[0.06] hover:bg-rose-400/14 text-slate-200 hover:text-rose-300 border border-white/12 hover:border-rose-400/30 transition-all duration-200 cursor-pointer"
                                >
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    <span>Cancel</span>
                                </button>
                            @else
                                <span class="text-xs text-[#94AEB8]/50 select-none">&mdash;</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-[#94AEB8]">No tickets found for your branch.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Open New Ticket Modal -->
<div id="ticketModal" class="{{ $errors->any() ? 'flex' : 'hidden' }} fixed inset-0 z-50 bg-[#081318]/65 backdrop-blur-sm items-center justify-center p-4">
    <div class="nx-modal-panel bg-[#152832]/95 backdrop-blur-2xl border border-white/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-[0_24px_64px_rgba(0,0,0,0.5)] overflow-hidden w-full max-w-lg">
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/90 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-[#F8FAFC]">Open New Ticket</h3>
                <p class="text-xs text-[#94AEB8]">Priority is assigned automatically by IT Operations</p>
            </div>
            <button type="button" onclick="closeTicketModal()" class="p-1.5 rounded-lg text-slate-300/80 hover:text-white hover:bg-white/[0.08] transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form action="{{ route('client.tickets.store') }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Incident Category</label>
                    <select name="category" required class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-3.5 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition">
                        <option value="" disabled {{ old('category') ? '' : 'selected' }}>Select category...</option>
                        <option value="Hardware" {{ old('category') === 'Hardware' ? 'selected' : '' }}>Hardware</option>
                        <option value="Software" {{ old('category') === 'Software' ? 'selected' : '' }}>Software</option>
                        <option value="Network" {{ old('category') === 'Network' ? 'selected' : '' }}>Network</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Affected Asset</label>
                    <select id="ticketAssetSelect" name="asset_id" required class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-3.5 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition">
                        <option value="" disabled {{ old('asset_id') ? '' : 'selected' }}>Select an asset...</option>
                        @foreach($assets as $asset)
                            <option
                                value="{{ $asset->id }}"
                                {{ (string) old('asset_id') === (string) $asset->id ? 'selected' : '' }}
                            >
                                {{ $asset->name }} ({{ $asset->serial_number }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="ticketImpactSelect" class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Business Impact</label>
                    <select id="ticketImpactSelect" name="impact" required class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-3.5 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition">
                        <option value="1" {{ (int) old('impact', 1) === 1 ? 'selected' : '' }}>Single User</option>
                        <option value="2" {{ (int) old('impact', 1) === 2 ? 'selected' : '' }}>Department / Team</option>
                        <option value="3" {{ (int) old('impact', 1) === 3 ? 'selected' : '' }}>Organization-Wide / Critical</option>
                    </select>
                </div>

                <div>
                    <label for="ticketUrgencySelect" class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Operational Urgency</label>
                    <select id="ticketUrgencySelect" name="urgency" required class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-3.5 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition">
                        <option value="1" {{ (int) old('urgency', 1) === 1 ? 'selected' : '' }}>Minor Slowdown / Workaround</option>
                        <option value="2" {{ (int) old('urgency', 1) === 2 ? 'selected' : '' }}>Workflow Degraded</option>
                        <option value="3" {{ (int) old('urgency', 1) === 3 ? 'selected' : '' }}>Operations Halted</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Description</label>
                <textarea name="description" rows="3" required placeholder="Detailed failure symptoms..." class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-3.5 py-2.5 text-sm text-slate-100 placeholder:text-slate-400/75 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition">{{ old('description') }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-white/10">
                <button type="button" id="closeModalBtn" onclick="closeTicketModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition-all duration-200 cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] font-semibold shadow-lg shadow-teal-950/30 px-5 py-2 rounded-xl text-xs transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0 cursor-pointer">
                    Submit Ticket
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Cancel Unassigned Ticket Confirmation Modal -->
<div
    id="cancelTicketModal"
    onclick="if (event.target === this) closeCancelTicketModal()"
    class="hidden fixed inset-0 z-50 bg-[#081318]/65 backdrop-blur-sm items-center justify-center p-4"
>
    <div class="nx-modal-panel bg-[#152832]/95 backdrop-blur-2xl border border-white/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-[0_24px_64px_rgba(0,0,0,0.5)] overflow-hidden w-full max-w-md">
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/90 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-rose-400/14 border border-rose-400/30 flex items-center justify-center text-rose-300">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-[#F8FAFC]">Cancel Unassigned Ticket</h3>
                    <p class="text-xs text-[#94AEB8]">Remove queued incident before technician dispatch</p>
                </div>
            </div>
            <button type="button" onclick="closeCancelTicketModal()" class="p-1.5 rounded-lg text-slate-300/80 hover:text-white hover:bg-white/[0.08] transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="cancelTicketForm" method="POST" action="" class="p-6 space-y-4">
            @csrf
            @method('DELETE')

            <div class="p-4 rounded-xl bg-[#0F1F27]/90 border border-white/12 space-y-1">
                <div id="cancelModalTicketCode" class="font-mono tabular-nums text-xs font-bold text-teal-200">TCK-0000</div>
                <div id="cancelModalAssetName" class="text-sm font-semibold text-[#F8FAFC]">—</div>
            </div>

            <p class="text-xs text-[#94AEB8] leading-relaxed">
                Are you sure you want to permanently cancel this ticket? Once a field technician claims or is dispatched to the incident, cancellation is locked.
            </p>

            <div class="flex justify-end gap-3 pt-3 border-t border-white/10">
                <button type="button" onclick="closeCancelTicketModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition-all duration-200 cursor-pointer">
                    Keep Ticket
                </button>
                <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl text-xs font-semibold bg-rose-500 hover:bg-rose-400 text-white shadow-lg shadow-rose-950/30 transition-all duration-200 cursor-pointer">
                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                    <span>Confirm Cancel</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const modal = document.getElementById('ticketModal');
    const openBtn = document.getElementById('openModalBtn');
    const destroyTicketRouteTemplate = @json(route('client.tickets.destroy', ['ticket' => '__TICKET_ID__']));

    function openTicketModal() {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeTicketModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    if (openBtn) {
        openBtn.addEventListener('click', openTicketModal);
    }

    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                closeTicketModal();
            }
        });
    }

    function openCancelTicketModal(button) {
        const cancelModal = document.getElementById('cancelTicketModal');
        const form = document.getElementById('cancelTicketForm');
        const ticketId = button.getAttribute('data-ticket-id');
        const ticketCode = button.getAttribute('data-ticket-code');
        const assetName = button.getAttribute('data-asset-name');

        form.action = destroyTicketRouteTemplate.replace('__TICKET_ID__', encodeURIComponent(ticketId));
        document.getElementById('cancelModalTicketCode').textContent = ticketCode;
        document.getElementById('cancelModalAssetName').textContent = assetName;

        cancelModal.classList.remove('hidden');
        cancelModal.classList.add('flex');
    }

    function closeCancelTicketModal() {
        const cancelModal = document.getElementById('cancelTicketModal');
        if (!cancelModal) return;
        cancelModal.classList.add('hidden');
        cancelModal.classList.remove('flex');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeTicketModal();
            closeCancelTicketModal();
        }
    });
</script>
@endpush
