@extends('layouts.client')

@section('title', 'Branch Overview')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]">Branch Overview</h1>
        <p class="text-sm text-[#94A3B8] mt-1">Incident tracking and infrastructure requests</p>
    </div>
    <button id="openModalBtn" type="button" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-500 hover:to-emerald-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition shadow-lg shadow-teal-950/50 border border-teal-400/25 cursor-pointer">
        <i data-lucide="plus-circle" class="w-4 h-4"></i>
        <span>Open New Ticket</span>
    </button>
</div>

@if(session('success'))
    <div class="mb-6 p-4 rounded-2xl bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-sm flex items-center justify-between shadow-lg backdrop-blur-md">
        <div class="flex items-center gap-2.5">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-300 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
        <span class="text-xs text-emerald-300/80 shrink-0">Just now</span>
    </div>
@endif

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
    <div class="bg-[#0B1B22]/85 backdrop-blur-md border border-slate-300/10 ring-1 ring-inset ring-white/[0.04] rounded-2xl p-5 shadow-[0_8px_30px_rgba(0,0,0,0.28)]">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Active Tickets</span>
            <div class="w-9 h-9 rounded-xl bg-teal-500/15 border border-teal-400/30 text-teal-200 flex items-center justify-center">
                <i data-lucide="alert-circle" class="w-4 h-4"></i>
            </div>
        </div>
        <div class="text-3xl font-bold font-mono tabular-nums text-teal-300 mt-3">{{ $activeTicketsCount }}</div>
    </div>

    <div class="bg-[#0B1B22]/85 backdrop-blur-md border border-slate-300/10 ring-1 ring-inset ring-white/[0.04] rounded-2xl p-5 shadow-[0_8px_30px_rgba(0,0,0,0.28)]">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Resolved</span>
            <div class="w-9 h-9 rounded-xl bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 flex items-center justify-center">
                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
            </div>
        </div>
        <div class="text-3xl font-bold font-mono tabular-nums text-emerald-300 mt-3">{{ $resolvedTicketsCount }}</div>
    </div>

    <div class="bg-[#0B1B22]/85 backdrop-blur-md border border-slate-300/10 ring-1 ring-inset ring-white/[0.04] rounded-2xl p-5 shadow-[0_8px_30px_rgba(0,0,0,0.28)]">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Total Assets</span>
            <div class="w-9 h-9 rounded-xl bg-slate-200/10 border border-slate-300/25 text-slate-200 flex items-center justify-center">
                <i data-lucide="server" class="w-4 h-4"></i>
            </div>
        </div>
        <div class="text-3xl font-bold font-mono tabular-nums text-[#F8FAFC] mt-3">{{ $assetsCount }}</div>
    </div>
</div>

<div class="bg-[#0B1B22]/85 backdrop-blur-md border border-slate-300/10 ring-1 ring-inset ring-white/[0.04] rounded-2xl overflow-hidden shadow-[0_8px_30px_rgba(0,0,0,0.28)]">
    <div class="px-6 py-4 border-b border-slate-200/10 bg-[#08151B]/80 flex items-center justify-between">
        <h2 class="text-sm font-bold text-[#F8FAFC]">Recent Branch Tickets</h2>
        <span class="text-xs text-[#94A3B8]">Auto-synced</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#08151B] text-slate-400 text-[11px] font-semibold uppercase border-b border-slate-200/10 tracking-wider">
                <tr>
                    <th class="px-6 py-3.5">Ticket ID</th>
                    <th class="px-6 py-3.5">Asset</th>
                    <th class="px-6 py-3.5">Priority</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5">Assigned Tech</th>
                    <th class="px-6 py-3.5">Created At</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200/[0.07] text-[#E2E8F0]">
                @forelse ($tickets as $ticket)
                    @php
                        $statusBadge = match ($ticket->status) {
                            'Open'        => 'bg-sky-500/15 text-sky-300 border-sky-400/30',
                            'In Progress' => 'bg-teal-500/15 text-teal-200 border-teal-400/30',
                            'Escalated'   => 'bg-amber-500/15 text-amber-300 border-amber-400/30',
                            default       => 'bg-emerald-500/15 text-emerald-300 border-emerald-400/30',
                        };

                        $priorityBadge = match ($ticket->priority) {
                            'P1'    => 'bg-rose-500/15 text-rose-300 border-rose-400/30',
                            'P2'    => 'bg-amber-500/15 text-amber-300 border-amber-400/30',
                            default => 'bg-sky-500/15 text-sky-300 border-sky-400/30',
                        };
                    @endphp
                    <tr class="hover:bg-teal-400/[0.04] transition">
                        <td class="px-6 py-4 font-mono tabular-nums font-semibold text-teal-300 whitespace-nowrap">
                            TCK-{{ str_pad($ticket->id, 4, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="px-6 py-4 font-medium text-[#F8FAFC]">{{ $ticket->asset->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-md font-mono tabular-nums text-xs font-semibold border {{ $priorityBadge }}">
                                {{ $ticket->priority }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold border {{ $statusBadge }}">
                                {{ $ticket->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($ticket->status === 'Escalated')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-amber-500/15 text-amber-300 border border-amber-400/30">
                                    <i data-lucide="shield-alert" class="w-3.5 h-3.5 text-amber-300 shrink-0"></i>
                                    <span>Escalated (Tier 2 Review)</span>
                                </span>
                            @elseif($ticket->status === 'In Progress' && $ticket->technician)
                                <div class="flex items-center gap-2.5">
                                    @if($ticket->technician->avatar)
                                        <img
                                            src="{{ asset('storage/' . $ticket->technician->avatar) }}"
                                            alt="{{ $ticket->technician->name }}"
                                            class="w-8 h-8 rounded-lg object-cover border border-slate-300/20 shrink-0"
                                        >
                                    @else
                                        <div class="w-8 h-8 rounded-lg bg-teal-500/15 border border-teal-400/30 text-teal-200 text-xs font-bold flex items-center justify-center uppercase shrink-0">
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
                                        class="inline-flex items-center gap-1 text-[11px] font-mono text-[#94A3B8] hover:text-teal-300 underline underline-offset-2 mt-0.5 transition"
                                    >
                                        <i data-lucide="mail" class="w-3 h-3 shrink-0"></i>
                                        <span>{{ $ticket->technician->email }}</span>
                                    </a>
                                </div>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-sky-500/15 text-sky-300 border border-sky-400/30">
                                    <span class="w-1.5 h-1.5 rounded-full bg-sky-400"></span>
                                    <span>Awaiting Dispatch</span>
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-mono tabular-nums text-[#94A3B8] text-xs whitespace-nowrap">{{ $ticket->created_at->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-[#94A3B8]">No tickets found for your branch.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Open New Ticket Modal -->
<div id="ticketModal" class="hidden fixed inset-0 z-50 bg-[#03090C]/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-[#0A1920]/95 backdrop-blur-2xl border border-slate-200/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl w-full max-w-lg overflow-hidden shadow-2xl">
        <div class="px-6 py-4 border-b border-slate-200/10 bg-[#08151B]/90 flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#F8FAFC]">Open New Ticket</h3>
            <span class="text-xs text-[#94A3B8]">Branch incident</span>
        </div>

        <form action="{{ route('client.tickets.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Category</label>
                <select name="category" required class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-3.5 py-2.5 text-sm text-[#F1F5F9] focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition">
                    <option value="" disabled selected>Select category...</option>
                    <option value="Hardware">Hardware</option>
                    <option value="Software">Software</option>
                    <option value="Network">Network</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Asset</label>
                <select name="asset_id" required class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-3.5 py-2.5 text-sm text-[#F1F5F9] focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition">
                    <option value="" disabled selected>Select an asset...</option>

                    @foreach($assets as $asset)
                        <option value="{{ $asset->id }}">{{ $asset->name }} ({{ $asset->serial_number }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Priority</label>
                <select name="priority" required class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-3.5 py-2.5 text-sm text-[#F1F5F9] focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition">
                    <option value="P1">P1 - Critical</option>
                    <option value="P2">P2 - Medium</option>
                    <option value="P3" selected>P3 - Standard</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Description</label>
                <textarea name="description" rows="3" required placeholder="Detailed failure symptoms..." class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-3.5 py-2.5 text-sm text-[#F1F5F9] placeholder:text-slate-500 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-200/10">
                <button type="button" id="closeModalBtn" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.06] hover:bg-white/[0.11] text-slate-200 border border-slate-300/15 transition cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-500 hover:to-emerald-500 text-white font-semibold shadow-lg shadow-teal-950/50 border border-teal-400/25 px-5 py-2 rounded-xl text-xs transition cursor-pointer">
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
