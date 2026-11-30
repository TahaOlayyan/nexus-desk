@extends('layouts.admin')

@section('title', 'Companies Management')

@section('content')
<div class="space-y-6">

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/25 text-emerald-400 text-sm flex items-center gap-2.5 shadow-lg">
            <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/25 text-rose-400 text-sm space-y-1 shadow-lg">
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
            <h1 class="text-2xl font-bold tracking-tight text-white">Tenant Companies &amp; SLA Contracts</h1>
            <p class="text-sm text-slate-400 mt-1">Manage B2B client organizations, contract tiers, and response time commitments</p>
        </div>

        <button
            type="button"
            onclick="openAddCompanyModal()"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold shadow-lg shadow-blue-600/25 transition cursor-pointer"
        >
            <i data-lucide="plus-circle" class="w-4 h-4"></i>
            <span>Add Company</span>
        </button>
    </div>

    <!-- Tier Summary Strip -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-[#0d1322] border border-slate-800 rounded-2xl p-4 flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-amber-400">Gold Tier</span>
                <div class="text-2xl font-bold text-white mt-1">{{ $companies->where('contract_tier', 'Gold')->count() }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/25 flex items-center justify-center text-amber-400">
                <i data-lucide="crown" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-[#0d1322] border border-slate-800 rounded-2xl p-4 flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-300">Silver Tier</span>
                <div class="text-2xl font-bold text-white mt-1">{{ $companies->where('contract_tier', 'Silver')->count() }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-slate-400/10 border border-slate-400/25 flex items-center justify-center text-slate-300">
                <i data-lucide="shield" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-[#0d1322] border border-slate-800 rounded-2xl p-4 flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-orange-400">Bronze Tier</span>
                <div class="text-2xl font-bold text-white mt-1">{{ $companies->where('contract_tier', 'Bronze')->count() }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-orange-500/10 border border-orange-500/25 flex items-center justify-center text-orange-400">
                <i data-lucide="layers" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Companies Table -->
    <section class="bg-[#0d1322] border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="px-6 py-4 border-b border-slate-800 bg-[#0b101d]/70 flex items-center justify-between">
            <h2 class="text-sm font-bold text-white">Registered Organizations ({{ $companies->count() }})</h2>
            <span class="text-xs text-slate-400">Multi-tenant SLA registry</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#0b101d] text-slate-400 text-xs uppercase tracking-wider border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-3.5">Company Name</th>
                        <th class="px-6 py-3.5">Contract Tier</th>
                        <th class="px-6 py-3.5">SLA Response Time</th>
                        <th class="px-6 py-3.5">Total Assets</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80 text-slate-300">
                    @forelse($companies as $company)
                        @php
                            $tierBadge = match ($company->contract_tier) {
                                'Gold'   => 'bg-amber-500/15 text-amber-400 border-amber-500/30',
                                'Silver' => 'bg-slate-400/15 text-slate-200 border-slate-400/30',
                                default  => 'bg-orange-500/15 text-orange-400 border-orange-500/30',
                            };
                        @endphp
                        <tr class="hover:bg-slate-800/30 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-blue-600/15 border border-blue-500/25 flex items-center justify-center text-xs font-bold text-blue-400 uppercase shrink-0">
                                        {{ substr($company->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-white">{{ $company->name }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $company->users_count }} users &bull; {{ $company->tickets_count }} tickets</div>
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
                                <span class="inline-flex items-center gap-1.5 font-mono text-xs font-semibold text-slate-200">
                                    <i data-lucide="clock" class="w-3.5 h-3.5 text-indigo-400"></i>
                                    {{ $company->sla_response_minutes }} mins
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#070b14] border border-slate-800 text-xs font-semibold text-slate-200">
                                    <i data-lucide="server" class="w-3.5 h-3.5 text-blue-400"></i>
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
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-800/70 hover:bg-blue-600/20 text-slate-200 hover:text-blue-300 border border-slate-700 hover:border-blue-500/30 transition cursor-pointer"
                                >
                                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                    <span>Edit</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500">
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
    class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-sm items-center justify-center p-4"
>
    <div class="w-full max-w-md bg-[#0d1322] border border-slate-800 rounded-2xl shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-800 bg-[#0b101d] flex items-center justify-between">
            <h3 class="text-sm font-bold text-white">Add New Tenant Company</h3>
            <button type="button" onclick="closeAddCompanyModal()" class="text-slate-400 hover:text-white transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form action="{{ route('admin.companies.store') }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Company Name</label>
                <input
                    type="text"
                    name="name"
                    required
                    placeholder="e.g., Jordan Ahli Bank"
                    class="w-full bg-[#070b14] border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white placeholder:text-slate-600 focus:outline-none focus:border-blue-500"
                >
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Contract Tier</label>
                <select
                    id="addCompanyTier"
                    name="contract_tier"
                    required
                    onchange="suggestTierSla(this.value, 'addCompanySla')"
                    class="w-full bg-[#070b14] border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500"
                >
                    <option value="Gold">Gold (Enterprise 24/7)</option>
                    <option value="Silver" selected>Silver (Business Priority)</option>
                    <option value="Bronze">Bronze (Standard SLA)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">SLA Response Time (Minutes)</label>
                <input
                    id="addCompanySla"
                    type="number"
                    name="sla_response_minutes"
                    min="5"
                    max="10080"
                    value="120"
                    required
                    class="w-full bg-[#070b14] border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500"
                >
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-slate-800">
                <button type="button" onclick="closeAddCompanyModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-400 hover:text-white border border-slate-800 cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold bg-blue-600 hover:bg-blue-500 text-white shadow-lg shadow-blue-600/20 cursor-pointer">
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
    class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-sm items-center justify-center p-4"
>
    <div class="w-full max-w-md bg-[#0d1322] border border-slate-800 rounded-2xl shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-800 bg-[#0b101d] flex items-center justify-between">
            <h3 class="text-sm font-bold text-white">Edit Company Contract</h3>
            <button type="button" onclick="closeEditCompanyModal()" class="text-slate-400 hover:text-white transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="editCompanyForm" method="POST" action="" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Company Name</label>
                <input
                    id="editCompanyName"
                    type="text"
                    name="name"
                    required
                    class="w-full bg-[#070b14] border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500"
                >
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Contract Tier</label>
                <select
                    id="editCompanyTier"
                    name="contract_tier"
                    required
                    class="w-full bg-[#070b14] border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500"
                >
                    <option value="Gold">Gold</option>
                    <option value="Silver">Silver</option>
                    <option value="Bronze">Bronze</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">SLA Response Time (Minutes)</label>
                <input
                    id="editCompanySla"
                    type="number"
                    name="sla_response_minutes"
                    min="5"
                    max="10080"
                    required
                    class="w-full bg-[#070b14] border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500"
                >
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-slate-800">
                <button type="button" onclick="closeEditCompanyModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-400 hover:text-white border border-slate-800 cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold bg-blue-600 hover:bg-blue-500 text-white shadow-lg shadow-blue-600/20 cursor-pointer">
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
