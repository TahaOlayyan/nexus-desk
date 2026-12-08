@extends('layouts.admin')

@section('title', 'Companies Management')

@section('content')
<div class="space-y-6">

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-sm flex items-center gap-2.5 shadow-lg backdrop-blur-md">
            <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
            <span>{{ session('success') }}</span>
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
    @endif

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]">Tenant Companies &amp; SLA Contracts</h1>
            <p class="text-sm text-[#94A3B8] mt-1">Manage B2B client organizations, contract tiers, and response time commitments</p>
        </div>

        <button
            type="button"
            onclick="openAddCompanyModal()"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-500 hover:to-emerald-500 text-white text-sm font-semibold shadow-lg shadow-teal-950/50 border border-teal-400/25 transition cursor-pointer"
        >
            <i data-lucide="plus-circle" class="w-4 h-4"></i>
            <span>Add Company</span>
        </button>
    </div>

    <!-- Tier Summary Strip -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-[#0B1B22]/85 backdrop-blur-md border border-slate-300/10 ring-1 ring-inset ring-white/[0.04] rounded-2xl p-4 shadow-[0_8px_30px_rgba(0,0,0,0.28)] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-wider text-amber-300">Gold Tier</span>
                <div class="text-2xl font-bold font-mono tabular-nums text-[#F8FAFC] mt-1">{{ $companies->where('contract_tier', 'Gold')->count() }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-500/15 border border-amber-400/30 flex items-center justify-center text-amber-300">
                <i data-lucide="crown" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-[#0B1B22]/85 backdrop-blur-md border border-slate-300/10 ring-1 ring-inset ring-white/[0.04] rounded-2xl p-4 shadow-[0_8px_30px_rgba(0,0,0,0.28)] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-200">Silver Tier</span>
                <div class="text-2xl font-bold font-mono tabular-nums text-[#F8FAFC] mt-1">{{ $companies->where('contract_tier', 'Silver')->count() }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-slate-200/10 border border-slate-300/25 flex items-center justify-center text-slate-200">
                <i data-lucide="shield" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-[#0B1B22]/85 backdrop-blur-md border border-slate-300/10 ring-1 ring-inset ring-white/[0.04] rounded-2xl p-4 shadow-[0_8px_30px_rgba(0,0,0,0.28)] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-wider text-orange-300">Bronze Tier</span>
                <div class="text-2xl font-bold font-mono tabular-nums text-[#F8FAFC] mt-1">{{ $companies->where('contract_tier', 'Bronze')->count() }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-orange-500/15 border border-orange-400/30 flex items-center justify-center text-orange-300">
                <i data-lucide="layers" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Companies Table -->
    <section class="bg-[#0B1B22]/85 backdrop-blur-md border border-slate-300/10 ring-1 ring-inset ring-white/[0.04] rounded-2xl overflow-hidden shadow-[0_8px_30px_rgba(0,0,0,0.28)]">
        <div class="px-6 py-4 border-b border-slate-200/10 bg-[#08151B]/80 flex items-center justify-between">
            <h2 class="text-sm font-bold text-[#F8FAFC]">Registered Organizations (<span class="font-mono tabular-nums">{{ $companies->count() }}</span>)</h2>
            <span class="text-xs text-[#94A3B8]">Multi-tenant SLA registry</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#08151B] text-slate-400 text-[11px] font-semibold uppercase tracking-wider border-b border-slate-200/10">
                    <tr>
                        <th class="px-6 py-3.5">Company Name</th>
                        <th class="px-6 py-3.5">Contract Tier</th>
                        <th class="px-6 py-3.5">SLA Response Time</th>
                        <th class="px-6 py-3.5">Total Assets</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/[0.07] text-[#E2E8F0]">
                    @forelse($companies as $company)
                        @php
                            $tierBadge = match ($company->contract_tier) {
                                'Gold'   => 'bg-amber-500/15 text-amber-300 border-amber-400/30',
                                'Silver' => 'bg-slate-300/15 text-slate-200 border-slate-300/30',
                                default  => 'bg-orange-500/15 text-orange-300 border-orange-400/30',
                            };
                        @endphp
                        <tr class="hover:bg-teal-400/[0.04] transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-teal-500/15 border border-teal-400/30 flex items-center justify-center text-xs font-bold text-teal-200 uppercase shrink-0">
                                        {{ substr($company->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-[#F8FAFC]">{{ $company->name }}</div>
                                        <div class="text-[11px] text-[#94A3B8]"><span class="font-mono tabular-nums">{{ $company->users_count }}</span> users &bull; <span class="font-mono tabular-nums">{{ $company->tickets_count }}</span> tickets</div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold border {{ $tierBadge }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                    {{ $company->contract_tier }}
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 font-mono tabular-nums text-xs font-semibold text-[#E2E8F0]">
                                    <i data-lucide="clock" class="w-3.5 h-3.5 text-teal-300"></i>
                                    {{ $company->sla_response_minutes }} mins
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#061015] border border-slate-300/15 font-mono tabular-nums text-xs font-semibold text-[#E2E8F0]">
                                    <i data-lucide="server" class="w-3.5 h-3.5 text-teal-300"></i>
                                    {{ $company->assets_count }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <button
                                    type="button"
                                    onclick="openEditCompanyModal(this)"
                                    data-id="{{ $company->id }}"
                                    data-name="{{ $company->name }}"
                                    data-tier="{{ $company->contract_tier }}"
                                    data-sla="{{ $company->sla_response_minutes }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/[0.06] hover:bg-white/[0.11] text-slate-200 hover:text-teal-200 border border-slate-300/15 hover:border-teal-400/30 transition cursor-pointer"
                                >
                                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                    <span>Edit</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-[#94A3B8]">
                                No tenant companies registered yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- Add Company Modal -->
<div
    id="addCompanyModal"
    onclick="if (event.target === this) closeAddCompanyModal()"
    class="hidden fixed inset-0 z-50 bg-[#03090C]/80 backdrop-blur-sm items-center justify-center p-4"
>
    <div class="w-full max-w-md bg-[#0A1920]/95 backdrop-blur-2xl border border-slate-200/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200/10 bg-[#08151B]/90 flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#F8FAFC]">Add New Tenant Company</h3>
            <button type="button" onclick="closeAddCompanyModal()" class="p-1 rounded-lg text-slate-400 hover:text-white hover:bg-white/[0.06] transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form action="{{ route('admin.companies.store') }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Company Name</label>
                <input
                    type="text"
                    name="name"
                    required
                    placeholder="e.g., Jordan Ahli Bank"
                    class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-2.5 text-sm text-[#F1F5F9] placeholder:text-slate-500 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Contract Tier</label>
                <select
                    id="addCompanyTier"
                    name="contract_tier"
                    required
                    onchange="suggestTierSla(this.value, 'addCompanySla')"
                    class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-2.5 text-sm text-[#F1F5F9] focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
                    <option value="Gold">Gold (Enterprise 24/7)</option>
                    <option value="Silver" selected>Silver (Business Priority)</option>
                    <option value="Bronze">Bronze (Standard SLA)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">SLA Response Time (Minutes)</label>
                <input
                    id="addCompanySla"
                    type="number"
                    name="sla_response_minutes"
                    min="5"
                    max="10080"
                    value="120"
                    required
                    class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-2.5 text-sm font-mono tabular-nums text-[#F1F5F9] focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-slate-200/10">
                <button type="button" onclick="closeAddCompanyModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.06] hover:bg-white/[0.11] text-slate-200 border border-slate-300/15 transition cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-500 hover:to-emerald-500 text-white shadow-lg shadow-teal-950/50 border border-teal-400/25 transition cursor-pointer">
                    Create Company
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Company Modal -->
<div
    id="editCompanyModal"
    onclick="if (event.target === this) closeEditCompanyModal()"
    class="hidden fixed inset-0 z-50 bg-[#03090C]/80 backdrop-blur-sm items-center justify-center p-4"
>
    <div class="w-full max-w-md bg-[#0A1920]/95 backdrop-blur-2xl border border-slate-200/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200/10 bg-[#08151B]/90 flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#F8FAFC]">Edit Company Contract</h3>
            <button type="button" onclick="closeEditCompanyModal()" class="p-1 rounded-lg text-slate-400 hover:text-white hover:bg-white/[0.06] transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="editCompanyForm" method="POST" action="" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Company Name</label>
                <input
                    id="editCompanyName"
                    type="text"
                    name="name"
                    required
                    class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-2.5 text-sm text-[#F1F5F9] focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Contract Tier</label>
                <select
                    id="editCompanyTier"
                    name="contract_tier"
                    required
                    class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-2.5 text-sm text-[#F1F5F9] focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
                    <option value="Gold">Gold</option>
                    <option value="Silver">Silver</option>
                    <option value="Bronze">Bronze</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">SLA Response Time (Minutes)</label>
                <input
                    id="editCompanySla"
                    type="number"
                    name="sla_response_minutes"
                    min="5"
                    max="10080"
                    required
                    class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-2.5 text-sm font-mono tabular-nums text-[#F1F5F9] focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-slate-200/10">
                <button type="button" onclick="closeEditCompanyModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.06] hover:bg-white/[0.11] text-slate-200 border border-slate-300/15 transition cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-500 hover:to-emerald-500 text-white shadow-lg shadow-teal-950/50 border border-teal-400/25 transition cursor-pointer">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const updateCompanyRouteTemplate = @json(route('admin.companies.update', ['company' => '__COMPANY_ID__']));

    function suggestTierSla(tier, inputId) {
        const defaults = { Gold: 30, Silver: 120, Bronze: 240 };
        const input = document.getElementById(inputId);
        if (input && defaults[tier]) {
            input.value = defaults[tier];
        }
    }

    function openAddCompanyModal() {
        const modal = document.getElementById('addCompanyModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeAddCompanyModal() {
        const modal = document.getElementById('addCompanyModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openEditCompanyModal(btn) {
        const modal = document.getElementById('editCompanyModal');
        const form = document.getElementById('editCompanyForm');
        const id = btn.getAttribute('data-id');

        form.action = updateCompanyRouteTemplate.replace('__COMPANY_ID__', encodeURIComponent(id));
        document.getElementById('editCompanyName').value = btn.getAttribute('data-name');
        document.getElementById('editCompanyTier').value = btn.getAttribute('data-tier');
        document.getElementById('editCompanySla').value = btn.getAttribute('data-sla');

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditCompanyModal() {
        const modal = document.getElementById('editCompanyModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeAddCompanyModal();
            closeEditCompanyModal();
        }
    });
</script>
@endpush
