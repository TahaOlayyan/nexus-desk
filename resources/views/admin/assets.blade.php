@extends('layouts.admin')

@section('title', 'Global Asset Inventory')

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
            <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]">Global Asset Inventory</h1>
            <p class="text-sm text-[#94AEB8] mt-1">Centralized CMDB registry tracking hardware, network, security, and software assets across all tenants</p>
        </div>

        <button
            type="button"
            onclick="openAddAssetModal()"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] text-sm font-semibold shadow-lg shadow-teal-950/30 transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0 cursor-pointer"
        >
            <i data-lucide="plus-circle" class="w-4 h-4"></i>
            <span>Register New Asset</span>
        </button>
    </div>

    <!-- Assets Table -->
    <section class="bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl overflow-hidden shadow-[0_10px_32px_rgba(4,12,17,0.28)]">
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/75 flex items-center justify-between">
            <h2 class="text-sm font-bold text-[#F8FAFC]">Provisioned Infrastructure (<span class="font-mono tabular-nums">{{ $assets->count() }}</span>)</h2>
            <span class="text-xs text-[#94AEB8]">Serial-verified CMDB</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#12232C]/90 text-slate-300/80 text-[11px] font-semibold uppercase tracking-wider border-b border-white/10">
                    <tr>
                        <th class="px-6 py-3.5">Serial Number</th>
                        <th class="px-6 py-3.5">Asset Name</th>
                        <th class="px-6 py-3.5">Owner Company</th>
                        <th class="px-6 py-3.5">Category</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.07] text-[#E2ECEF]">
                    @forelse($assets as $asset)
                        @php
                            $normalizedStatus = match ($asset->status) {
                                'Active'            => 'Operational',
                                'Under Maintenance' => 'Maintenance',
                                'Retired'           => 'Faulty',
                                default             => $asset->status,
                            };

                            $statusMeta = match ($normalizedStatus) {
                                'Operational' => ['pill' => 'bg-emerald-400/12 text-emerald-300 border-emerald-400/25', 'dot' => 'bg-emerald-400'],
                                'Maintenance' => ['pill' => 'bg-amber-400/12 text-amber-300 border-amber-400/25',       'dot' => 'bg-amber-400'],
                                'Faulty'      => ['pill' => 'bg-rose-400/14 text-rose-300 border-rose-400/30',          'dot' => 'bg-rose-400'],
                                default       => ['pill' => 'bg-white/[0.07] text-slate-200 border-white/12',           'dot' => 'bg-slate-400'],
                            };
                        @endphp
                        <tr class="hover:bg-teal-300/[0.06] transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap font-mono tabular-nums text-xs font-semibold text-teal-200">
                                {{ $asset->serial_number }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-[#F8FAFC]">
                                {{ $asset->name }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-[#E2ECEF]">
                                {{ $asset->company?->name ?? 'Unassigned' }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-white/[0.07] text-slate-200 border border-white/12">
                                    {{ $asset->category }}
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold border {{ $statusMeta['pill'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $statusMeta['dot'] }}"></span>
                                    {{ $normalizedStatus }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <button
                                    type="button"
                                    onclick="openEditAssetModal(this)"
                                    data-id="{{ $asset->id }}"
                                    data-company-id="{{ $asset->company_id }}"
                                    data-name="{{ $asset->name }}"
                                    data-serial="{{ $asset->serial_number }}"
                                    data-category="{{ $asset->category }}"
                                    data-status="{{ $normalizedStatus }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition-all duration-200 cursor-pointer"
                                >
                                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                    <span>Edit</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-[#94AEB8]">
                                No assets registered in the global inventory yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- Register New Asset Modal -->
<div
    id="addAssetModal"
    onclick="if (event.target === this) closeAddAssetModal()"
    class="hidden fixed inset-0 z-50 bg-[#081318]/65 backdrop-blur-sm items-center justify-center p-4"
>
    <div class="nx-modal-panel w-full max-w-lg bg-[#152832]/95 backdrop-blur-2xl border border-white/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-[0_24px_64px_rgba(0,0,0,0.5)] overflow-hidden">
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/90 flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#F8FAFC]">Register New Asset</h3>
            <button type="button" onclick="closeAddAssetModal()" class="p-1.5 rounded-lg text-slate-300/80 hover:text-white hover:bg-white/[0.08] transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form action="{{ route('admin.assets.store') }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Owner Company</label>
                <select
                    name="company_id"
                    required
                    class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
                    <option value="" disabled selected>Select tenant company...</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}">{{ $company->name }} ({{ $company->contract_tier }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Asset Name</label>
                    <input
                        type="text"
                        name="name"
                        required
                        placeholder="e.g., Palo Alto PA-3220"
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 placeholder:text-slate-400/75 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Serial Number</label>
                    <input
                        type="text"
                        name="serial_number"
                        required
                        placeholder="e.g., PA-3220-JO-09"
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm font-mono tabular-nums text-teal-200 placeholder:text-slate-400/75 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Category</label>
                    <select
                        name="category"
                        required
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                        <option value="Network">Network</option>
                        <option value="Hardware">Hardware</option>
                        <option value="Security">Security</option>
                        <option value="Software">Software</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Status</label>
                    <select
                        name="status"
                        required
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                        <option value="Operational" selected>Operational</option>
                        <option value="Maintenance">Maintenance</option>
                        <option value="Faulty">Faulty</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-white/10">
                <button type="button" onclick="closeAddAssetModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition-all duration-200 cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] shadow-lg shadow-teal-950/30 transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0 cursor-pointer">
                    Register Asset
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Asset Modal -->
<div
    id="editAssetModal"
    onclick="if (event.target === this) closeEditAssetModal()"
    class="hidden fixed inset-0 z-50 bg-[#081318]/65 backdrop-blur-sm items-center justify-center p-4"
>
    <div class="nx-modal-panel w-full max-w-lg bg-[#152832]/95 backdrop-blur-2xl border border-white/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-[0_24px_64px_rgba(0,0,0,0.5)] overflow-hidden">
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/90 flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#F8FAFC]">Edit Asset Details &amp; Status</h3>
            <button type="button" onclick="closeEditAssetModal()" class="p-1.5 rounded-lg text-slate-300/80 hover:text-white hover:bg-white/[0.08] transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="editAssetForm" method="POST" action="" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Owner Company</label>
                <select
                    id="editAssetCompany"
                    name="company_id"
                    required
                    class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}">{{ $company->name }} ({{ $company->contract_tier }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Asset Name</label>
                    <input
                        id="editAssetName"
                        type="text"
                        name="name"
                        required
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Serial Number</label>
                    <input
                        id="editAssetSerial"
                        type="text"
                        name="serial_number"
                        required
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm font-mono tabular-nums text-teal-200 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Category</label>
                    <select
                        id="editAssetCategory"
                        name="category"
                        required
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                        <option value="Network">Network</option>
                        <option value="Hardware">Hardware</option>
                        <option value="Security">Security</option>
                        <option value="Software">Software</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Status</label>
                    <select
                        id="editAssetStatus"
                        name="status"
                        required
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                        <option value="Operational">Operational</option>
                        <option value="Maintenance">Maintenance</option>
                        <option value="Faulty">Faulty</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-white/10">
                <button type="button" onclick="closeEditAssetModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition-all duration-200 cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] shadow-lg shadow-teal-950/30 transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0 cursor-pointer">
                    Save Asset
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const updateAssetRouteTemplate = @json(route('admin.assets.update', ['asset' => '__ASSET_ID__']));

    function openAddAssetModal() {
        const modal = document.getElementById('addAssetModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeAddAssetModal() {
        const modal = document.getElementById('addAssetModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openEditAssetModal(btn) {
        const modal = document.getElementById('editAssetModal');
        const form = document.getElementById('editAssetForm');
        const id = btn.getAttribute('data-id');

        form.action = updateAssetRouteTemplate.replace('__ASSET_ID__', encodeURIComponent(id));
        document.getElementById('editAssetCompany').value = btn.getAttribute('data-company-id');
        document.getElementById('editAssetName').value = btn.getAttribute('data-name');
        document.getElementById('editAssetSerial').value = btn.getAttribute('data-serial');
        document.getElementById('editAssetCategory').value = btn.getAttribute('data-category');
        document.getElementById('editAssetStatus').value = btn.getAttribute('data-status');

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditAssetModal() {
        const modal = document.getElementById('editAssetModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeAddAssetModal();
            closeEditAssetModal();
        }
    });
</script>
@endpush
