@extends('layouts.admin')

@section('title', 'Companies Management')

@section('content')
<div class="space-y-6">

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-400/12 border border-emerald-400/25 text-emerald-300 text-sm flex items-center gap-2.5 shadow-lg backdrop-blur-xl">
            <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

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

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]">Tenant Companies &amp; SLA Contracts</h1>
            <p class="text-sm text-[#94AEB8] mt-1">Manage B2B client organizations, auto-mapped tier SLAs, and tenant lifecycle</p>
        </div>

        <button
            type="button"
            onclick="openAddCompanyModal()"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] text-sm font-semibold shadow-lg shadow-teal-950/30 transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0 cursor-pointer"
        >
            <i data-lucide="plus-circle" class="w-4 h-4"></i>
            <span>Add Company</span>
        </button>
    </div>

    <!-- Tier Summary Strip -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="nx-fade-up nx-stagger-1 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-4 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:border-teal-300/25 hover:-translate-y-[2px] transition-all duration-200 flex items-center justify-between">
            <div>
                <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-200">
                    <span class="w-2 h-2 rounded-full bg-[#FBBF24]"></span>
                    Gold Tier (120m SLA)
                </span>
                <div class="text-2xl font-bold font-mono tabular-nums text-[#F8FAFC] mt-1">{{ $companies->where('contract_tier', 'Gold')->count() }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-white/[0.07] border border-white/12 flex items-center justify-center text-[#FBBF24]">
                <i data-lucide="crown" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="nx-fade-up nx-stagger-2 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-4 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:border-teal-300/25 hover:-translate-y-[2px] transition-all duration-200 flex items-center justify-between">
            <div>
                <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-200">
                    <span class="w-2 h-2 rounded-full bg-[#CBD5E1]"></span>
                    Silver Tier (240m SLA)
                </span>
                <div class="text-2xl font-bold font-mono tabular-nums text-[#F8FAFC] mt-1">{{ $companies->where('contract_tier', 'Silver')->count() }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-white/[0.07] border border-white/12 flex items-center justify-center text-[#CBD5E1]">
                <i data-lucide="shield" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="nx-fade-up nx-stagger-3 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-4 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:border-teal-300/25 hover:-translate-y-[2px] transition-all duration-200 flex items-center justify-between">
            <div>
                <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-200">
                    <span class="w-2 h-2 rounded-full bg-[#D97706]"></span>
                    Bronze Tier (480m SLA)
                </span>
                <div class="text-2xl font-bold font-mono tabular-nums text-[#F8FAFC] mt-1">{{ $companies->where('contract_tier', 'Bronze')->count() }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-white/[0.07] border border-white/12 flex items-center justify-center text-[#D97706]">
                <i data-lucide="layers" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Companies Table -->
    <section class="bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl overflow-hidden shadow-[0_10px_32px_rgba(4,12,17,0.28)]">
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/75 flex items-center justify-between">
            <h2 class="text-sm font-bold text-[#F8FAFC]">Registered Organizations (<span class="font-mono tabular-nums">{{ $companies->count() }}</span>)</h2>
            <span class="text-xs text-[#94AEB8]">Multi-tenant SLA registry</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#12232C]/90 text-slate-300/80 text-[11px] font-semibold uppercase tracking-wider border-b border-white/10">
                    <tr>
                        <th class="px-6 py-3.5">Company Name</th>
                        <th class="px-6 py-3.5">Contract Tier</th>
                        <th class="px-6 py-3.5">SLA Response Time</th>
                        <th class="px-6 py-3.5">Total Assets</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.07] text-[#E2ECEF]">
                    @forelse($companies as $company)
                        @php
                            $tierDot = match ($company->contract_tier) {
                                'Gold'   => 'bg-[#FBBF24]',
                                'Silver' => 'bg-[#CBD5E1]',
                                default  => 'bg-[#D97706]',
                            };
                            $clientCount = (int) ($company->client_users_count ?? $company->users_count ?? 0);
                        @endphp
                        <tr class="hover:bg-teal-300/[0.06] transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-white/[0.07] border border-white/12 flex items-center justify-center text-xs font-bold text-teal-200 uppercase shrink-0">
                                        {{ substr($company->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-[#F8FAFC]">{{ $company->name }}</div>
                                        <div class="text-[11px] text-[#94AEB8]"><span class="font-mono tabular-nums">{{ $clientCount }}</span> clients &bull; <span class="font-mono tabular-nums">{{ $company->tickets_count }}</span> tickets</div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-white/[0.07] text-slate-200 border border-white/12">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $tierDot }}"></span>
                                    {{ $company->contract_tier }}
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 font-mono tabular-nums text-xs font-semibold text-[#E2ECEF]">
                                    <i data-lucide="clock" class="w-3.5 h-3.5 text-teal-300"></i>
                                    {{ $company->sla_response_minutes }} mins
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/[0.07] border border-white/12 font-mono tabular-nums text-xs font-semibold text-slate-200">
                                    <i data-lucide="server" class="w-3.5 h-3.5 text-teal-300"></i>
                                    {{ $company->assets_count }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <button
                                        type="button"
                                        onclick="openEditCompanyModal(this)"
                                        data-id="{{ $company->id }}"
                                        data-name="{{ $company->name }}"
                                        data-tier="{{ $company->contract_tier }}"
                                        data-sla="{{ $company->sla_response_minutes }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition-all duration-200 cursor-pointer"
                                    >
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                        <span>Edit</span>
                                    </button>

                                    <button
                                        type="button"
                                        onclick="openDeleteCompanyModal(this)"
                                        data-id="{{ $company->id }}"
                                        data-name="{{ $company->name }}"
                                        data-clients="{{ $clientCount }}"
                                        data-assets="{{ $company->assets_count }}"
                                        data-tickets="{{ $company->tickets_count }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-rose-400/12 hover:bg-rose-500/22 text-rose-300 hover:text-rose-200 border border-rose-400/25 hover:border-rose-400/40 transition-all duration-200 cursor-pointer"
                                    >
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        <span>Delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-[#94AEB8]">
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
    class="hidden fixed inset-0 z-50 bg-[#081318]/65 backdrop-blur-sm items-center justify-center p-4"
>
    <div class="nx-modal-panel w-full max-w-md bg-[#152832]/95 backdrop-blur-2xl border border-white/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-[0_24px_64px_rgba(0,0,0,0.5)] overflow-hidden">
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/90 flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#F8FAFC]">Add New Tenant Company</h3>
            <button type="button" onclick="closeAddCompanyModal()" class="p-1.5 rounded-lg text-slate-300/80 hover:text-white hover:bg-white/[0.08] transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form action="{{ route('admin.companies.store') }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Company Name</label>
                <input
                    type="text"
                    name="name"
                    required
                    placeholder="e.g., Jordan Ahli Bank"
                    class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 placeholder:text-slate-400/75 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Contract Tier</label>
                <select
                    id="addCompanyTier"
                    name="contract_tier"
                    required
                    onchange="syncTierSla(this.value, 'addCompanySla')"
                    class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
                    <option value="Gold">Gold (Enterprise 24/7 &mdash; 120m)</option>
                    <option value="Silver" selected>Silver (Business Priority &mdash; 240m)</option>
                    <option value="Bronze">Bronze (Standard SLA &mdash; 480m)</option>
                </select>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8]">SLA Response Time (Minutes)</label>
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-teal-400/12 text-teal-200 border border-teal-400/25">Auto-mapped by tier</span>
                </div>
                <input
                    id="addCompanySla"
                    type="number"
                    name="sla_response_minutes"
                    value="240"
                    readonly
                    tabindex="-1"
                    class="w-full bg-[#0B171D]/85 border border-white/10 rounded-xl px-4 py-2.5 text-sm font-mono tabular-nums text-teal-200 cursor-not-allowed select-none focus:outline-none"
                >
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-white/10">
                <button type="button" onclick="closeAddCompanyModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition-all duration-200 cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] shadow-lg shadow-teal-950/30 transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0 cursor-pointer">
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
    class="hidden fixed inset-0 z-50 bg-[#081318]/65 backdrop-blur-sm items-center justify-center p-4"
>
    <div class="nx-modal-panel w-full max-w-md bg-[#152832]/95 backdrop-blur-2xl border border-white/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-[0_24px_64px_rgba(0,0,0,0.5)] overflow-hidden">
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/90 flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#F8FAFC]">Edit Company Contract</h3>
            <button type="button" onclick="closeEditCompanyModal()" class="p-1.5 rounded-lg text-slate-300/80 hover:text-white hover:bg-white/[0.08] transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="editCompanyForm" method="POST" action="" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Company Name</label>
                <input
                    id="editCompanyName"
                    type="text"
                    name="name"
                    required
                    class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Contract Tier</label>
                <select
                    id="editCompanyTier"
                    name="contract_tier"
                    required
                    onchange="syncTierSla(this.value, 'editCompanySla')"
                    class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
                    <option value="Gold">Gold (120m SLA)</option>
                    <option value="Silver">Silver (240m SLA)</option>
                    <option value="Bronze">Bronze (480m SLA)</option>
                </select>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8]">SLA Response Time (Minutes)</label>
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-teal-400/12 text-teal-200 border border-teal-400/25">Auto-mapped by tier</span>
                </div>
                <input
                    id="editCompanySla"
                    type="number"
                    name="sla_response_minutes"
                    readonly
                    tabindex="-1"
                    class="w-full bg-[#0B171D]/85 border border-white/10 rounded-xl px-4 py-2.5 text-sm font-mono tabular-nums text-teal-200 cursor-not-allowed select-none focus:outline-none"
                >
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-white/10">
                <button type="button" onclick="closeEditCompanyModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition-all duration-200 cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] shadow-lg shadow-teal-950/30 transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0 cursor-pointer">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Company Offboarding Confirmation Modal -->
<div
    id="deleteCompanyModal"
    onclick="if (event.target === this) closeDeleteCompanyModal()"
    class="hidden fixed inset-0 z-50 bg-[#081318]/65 backdrop-blur-sm items-center justify-center p-4"
>
    <div class="nx-modal-panel w-full max-w-lg bg-[#152832]/95 backdrop-blur-2xl border border-rose-400/30 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-[0_24px_64px_rgba(0,0,0,0.5)] overflow-hidden">
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/90 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-rose-400/14 border border-rose-400/30 flex items-center justify-center text-rose-300">
                    <i data-lucide="shield-alert" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-[#F8FAFC]">Company Offboarding &amp; Purge</h3>
                    <p class="text-xs text-rose-300/90">Irreversible multi-tenant cascade deletion</p>
                </div>
            </div>
            <button type="button" onclick="closeDeleteCompanyModal()" class="p-1.5 rounded-lg text-slate-300/80 hover:text-white hover:bg-white/[0.08] transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="deleteCompanyForm" method="POST" action="" class="p-6 space-y-5">
            @csrf
            @method('DELETE')

            <div class="p-4 rounded-xl bg-[#0F1F27]/90 border border-white/12">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8]">Target Tenant Organization</span>
                <div id="deleteCompanyName" class="text-base font-bold text-[#F8FAFC] mt-1">—</div>
            </div>

            <!-- Live Cascade Counts -->
            <div class="grid grid-cols-3 gap-3 text-center">
                <div class="p-3 rounded-xl bg-[#0F1F27]/90 border border-white/12">
                    <div id="deleteCompanyClientsCount" class="text-xl font-bold font-mono tabular-nums text-rose-300">0</div>
                    <div class="text-[11px] text-[#94AEB8] mt-0.5">Client Accounts</div>
                </div>
                <div class="p-3 rounded-xl bg-[#0F1F27]/90 border border-white/12">
                    <div id="deleteCompanyAssetsCount" class="text-xl font-bold font-mono tabular-nums text-amber-300">0</div>
                    <div class="text-[11px] text-[#94AEB8] mt-0.5">CMDB Assets</div>
                </div>
                <div class="p-3 rounded-xl bg-[#0F1F27]/90 border border-white/12">
                    <div id="deleteCompanyTicketsCount" class="text-xl font-bold font-mono tabular-nums text-sky-300">0</div>
                    <div class="text-[11px] text-[#94AEB8] mt-0.5">Tickets</div>
                </div>
            </div>

            <div class="p-3.5 rounded-xl bg-rose-400/12 border border-rose-400/30 text-xs text-rose-200 leading-relaxed flex items-start gap-2.5">
                <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-300 shrink-0 mt-0.5"></i>
                <div>
                    <strong>Immediate Session Termination:</strong> All active client login sessions for this organization will be force-logged out immediately, and all associated client accounts, assets, and tickets will be permanently deleted.
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-white/10">
                <button type="button" onclick="closeDeleteCompanyModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition-all duration-200 cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl text-xs font-semibold bg-rose-500 hover:bg-rose-400 text-white shadow-lg shadow-rose-950/30 transition-all duration-200 cursor-pointer">
                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                    <span>Confirm Offboarding</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const updateCompanyRouteTemplate = @json(route('admin.companies.update', ['company' => '__COMPANY_ID__']));
    const destroyCompanyRouteTemplate = @json(route('admin.companies.destroy', ['company' => '__COMPANY_ID__']));
    const slaTierMap = @json(\App\Models\Company::SLA_TIER_MAP);

    function syncTierSla(tier, inputId) {
        const input = document.getElementById(inputId);
        if (input && slaTierMap[tier]) {
            input.value = slaTierMap[tier];
        }
    }

    function openAddCompanyModal() {
        const modal = document.getElementById('addCompanyModal');
        const tierSelect = document.getElementById('addCompanyTier');
        if (tierSelect) {
            syncTierSla(tierSelect.value, 'addCompanySla');
        }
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
        const tier = btn.getAttribute('data-tier');

        form.action = updateCompanyRouteTemplate.replace('__COMPANY_ID__', encodeURIComponent(id));
        document.getElementById('editCompanyName').value = btn.getAttribute('data-name');
        document.getElementById('editCompanyTier').value = tier;
        syncTierSla(tier, 'editCompanySla');

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditCompanyModal() {
        const modal = document.getElementById('editCompanyModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openDeleteCompanyModal(btn) {
        const modal = document.getElementById('deleteCompanyModal');
        const form = document.getElementById('deleteCompanyForm');
        const id = btn.getAttribute('data-id');

        form.action = destroyCompanyRouteTemplate.replace('__COMPANY_ID__', encodeURIComponent(id));
        document.getElementById('deleteCompanyName').textContent = btn.getAttribute('data-name');
        document.getElementById('deleteCompanyClientsCount').textContent = btn.getAttribute('data-clients') || '0';
        document.getElementById('deleteCompanyAssetsCount').textContent = btn.getAttribute('data-assets') || '0';
        document.getElementById('deleteCompanyTicketsCount').textContent = btn.getAttribute('data-tickets') || '0';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDeleteCompanyModal() {
        const modal = document.getElementById('deleteCompanyModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeAddCompanyModal();
            closeEditCompanyModal();
            closeDeleteCompanyModal();
        }
    });
</script>
@endpush
