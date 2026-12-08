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
                </tr>
            </thead>
            <tbody class="divide-y divide-white/[0.07] text-[#E2ECEF]">
                @forelse ($tickets as $ticket)
                    @php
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
                            TCK-{{ str_pad($ticket->id, 4, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="px-6 py-4 font-medium text-[#F8FAFC]">{{ $ticket->asset->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md font-mono tabular-nums text-xs font-semibold border {{ $priorityBadge['pill'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $priorityBadge['dot'] }}"></span>
                                {{ $ticket->priority }}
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
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-[#94AEB8]">No tickets found for your branch.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Open New Ticket Modal -->
<div id="ticketModal" class="hidden fixed inset-0 z-50 bg-[#081318]/65 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="nx-modal-panel bg-[#152832]/95 backdrop-blur-2xl border border-white/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-[0_24px_64px_rgba(0,0,0,0.5)] overflow-hidden w-full max-w-lg">
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/90 flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#F8FAFC]">Open New Ticket</h3>
            <span class="text-xs text-[#94AEB8]">Branch incident</span>
        </div>

        <form action="{{ route('client.tickets.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Category</label>
                <select name="category" required class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-3.5 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition">
                    <option value="" disabled selected>Select category...</option>
                    <option value="Hardware">Hardware</option>
                    <option value="Software">Software</option>
                    <option value="Network">Network</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Asset</label>
                <select name="asset_id" required class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-3.5 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition">
                    <option value="" disabled selected>Select an asset...</option>

                    @foreach($assets as $asset)
                        <option value="{{ $asset->id }}">{{ $asset->name }} ({{ $asset->serial_number }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Priority</label>
                <select name="priority" required class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-3.5 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition">
                    <option value="P1">P1 - Critical</option>
                    <option value="P2">P2 - Medium</option>
                    <option value="P3" selected>P3 - Standard</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Description</label>
                <textarea name="description" rows="3" required placeholder="Detailed failure symptoms..." class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-3.5 py-2.5 text-sm text-slate-100 placeholder:text-slate-400/75 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-white/10">
                <button type="button" id="closeModalBtn" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition-all duration-200 cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] font-semibold shadow-lg shadow-teal-950/30 px-5 py-2 rounded-xl text-xs transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0 cursor-pointer">
                    Submit Ticket
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const modal = document.getElementById("ticketModal");
    const openBtn = document.getElementById("openModalBtn");
    const closeBtn = document.getElementById("closeModalBtn");

    openBtn.onclick = () => modal.classList.remove("hidden");
    closeBtn.onclick = () => modal.classList.add("hidden");
    window.onclick = (e) => {
        if (e.target === modal) modal.classList.add("hidden");
    };
</script>
@endpush
