@extends('layouts.admin')

@section('title', 'Global Asset Inventory')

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
            <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]">Global Asset Inventory</h1>
            <p class="text-sm text-[#94A3B8] mt-1">Centralized CMDB registry tracking hardware, network, security, and software assets across all tenants</p>
        </div>

        <button
            type="button"
            onclick="openAddAssetModal()"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-500 hover:to-emerald-500 text-white text-sm font-semibold shadow-lg shadow-teal-950/50 border border-teal-400/25 transition cursor-pointer"
        >
            <i data-lucide="plus-circle" class="w-4 h-4"></i>
            <span>Register New Asset</span>
        </button>
    </div>

    <!-- Assets Table -->
    <section class="bg-[#0B1B22]/85 backdrop-blur-md border border-slate-300/10 ring-1 ring-inset ring-white/[0.04] rounded-2xl overflow-hidden shadow-[0_8px_30px_rgba(0,0,0,0.28)]">
        <div class="px-6 py-4 border-b border-slate-200/10 bg-[#08151B]/80 flex items-center justify-between">
            <h2 class="text-sm font-bold text-[#F8FAFC]">Provisioned Infrastructure (<span class="font-mono tabular-nums">{{ $assets->count() }}</span>)</h2>
            <span class="text-xs text-[#94A3B8]">Serial-verified CMDB</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#08151B] text-slate-400 text-[11px] font-semibold uppercase tracking-wider border-b border-slate-200/10">
                    <tr>
                        <th class="px-6 py-3.5">Serial Number</th>
                        <th class="px-6 py-3.5">Asset Name</th>
                        <th class="px-6 py-3.5">Owner Company</th>
                        <th class="px-6 py-3.5">Category</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/[0.07] text-[#E2E8F0]">
                    @forelse($assets as $asset)
                        @php
                            $normalizedStatus = match ($asset->status) {
                                'Active'            => 'Operational',
                                'Under Maintenance' => 'Maintenance',
                                'Retired'           => 'Faulty',
                                default             => $asset->status,
                            };

                            $statusBadge = match ($normalizedStatus) {
                                'Operational' => 'bg-emerald-500/15 text-emerald-300 border-emerald-400/30',
                                'Maintenance' => 'bg-amber-500/15 text-amber-300 border-amber-400/30',
                                'Faulty'      => 'bg-rose-500/15 text-rose-300 border-rose-400/30',
                                default       => 'bg-slate-400/15 text-slate-200 border-slate-300/25',
                            };

                            $categoryBadge = match ($asset->category) {
                                'Network'  => 'bg-teal-500/15 text-teal-200 border-teal-400/30',
                                'Hardware' => 'bg-slate-200/10 text-slate-200 border-slate-300/25',
                                'Security' => 'bg-cyan-500/15 text-cyan-200 border-cyan-400/30',
                                default    => 'bg-sky-500/15 text-sky-300 border-sky-400/30',
                            };
                        @endphp
                        <tr class="hover:bg-teal-400/[0.04] transition">
                            <td class="px-6 py-4 whitespace-nowrap font-mono tabular-nums text-xs font-semibold text-teal-300">
                                {{ $asset->serial_number }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-[#F8FAFC]">
                                {{ $asset->name }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-[#E2E8F0]">
                                {{ $asset->company?->name ?? 'Unassigned' }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold border {{ $categoryBadge }}">
                                    {{ $asset->category }}
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold border {{ $statusBadge }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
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
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/[0.06] hover:bg-white/[0.11] text-slate-200 hover:text-teal-200 border border-slate-300/15 hover:border-teal-400/30 transition cursor-pointer"
                                >
                                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                    <span>Edit</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-[#94A3B8]">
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
    class="hidden fixed inset-0 z-50 bg-[#03090C]/80 backdrop-blur-sm items-center justify-center p-4"
>
    <div class="w-full max-w-lg bg-[#0A1920]/95 backdrop-blur-2xl border border-slate-200/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200/10 bg-[#08151B]/90 flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#F8FAFC]">Register New Asset</h3>
            <button type="button" onclick="closeAddAssetModal()" class="p-1 rounded-lg text-slate-400 hover:text-white hover:bg-white/[0.06] transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form action="{{ route('admin.assets.store') }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Owner Company</label>
                <select
                    name="company_id"
                    required
                    class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-2.5 text-sm text-[#F1F5F9] focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
                    <option value="" disabled selected>Select tenant company...</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}">{{ $company->name }} ({{ $company->contract_tier }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Asset Name</label>
                    <input
                        type="text"
                        name="name"
                        required
                        placeholder="e.g., Palo Alto PA-3220"
                        class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-2.5 text-sm text-[#F1F5F9] placeholder:text-slate-500 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Serial Number</label>
                    <input
                        type="text"
                        name="serial_number"
                        required
                        placeholder="e.g., PA-3220-JO-09"
                        class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-2.5 text-sm font-mono tabular-nums text-teal-300 placeholder:text-slate-500 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Category</label>
                    <select
                        name="category"
                        required
                        class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-2.5 text-sm text-[#F1F5F9] focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                        <option value="Network">Network</option>
                        <option value="Hardware">Hardware</option>
                        <option value="Security">Security</option>
                        <option value="Software">Software</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Status</label>
                    <select
                        name="status"
                        required
                        class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-2.5 text-sm text-[#F1F5F9] focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                        <option value="Operational" selected>Operational</option>
                        <option value="Maintenance">Maintenance</option>
                        <option value="Faulty">Faulty</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-slate-200/10">
                <button type="button" onclick="closeAddAssetModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.06] hover:bg-white/[0.11] text-slate-200 border border-slate-300/15 transition cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-500 hover:to-emerald-500 text-white shadow-lg shadow-teal-950/50 border border-teal-400/25 transition cursor-pointer">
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
    class="hidden fixed inset-0 z-50 bg-[#03090C]/80 backdrop-blur-sm items-center justify-center p-4"
>
    <div class="w-full max-w-lg bg-[#0A1920]/95 backdrop-blur-2xl border border-slate-200/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200/10 bg-[#08151B]/90 flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#F8FAFC]">Edit Asset Details &amp; Status</h3>
            <button type="button" onclick="closeEditAssetModal()" class="p-1 rounded-lg text-slate-400 hover:text-white hover:bg-white/[0.06] transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="editAssetForm" method="POST" action="" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Owner Company</label>
                <select
                    id="editAssetCompany"
                    name="company_id"
                    required
                    class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-2.5 text-sm text-[#F1F5F9] focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}">{{ $company->name }} ({{ $company->contract_tier }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Asset Name</label>
                    <input
                        id="editAssetName"
                        type="text"
                        name="name"
                        required
                        class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-2.5 text-sm text-[#F1F5F9] focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Serial Number</label>
                    <input
                        id="editAssetSerial"
                        type="text"
                        name="serial_number"
                        required
                        class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-2.5 text-sm font-mono tabular-nums text-teal-300 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Category</label>
                    <select
                        id="editAssetCategory"
                        name="category"
                        required
                        class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-2.5 text-sm text-[#F1F5F9] focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                        <option value="Network">Network</option>
                        <option value="Hardware">Hardware</option>
                        <option value="Security">Security</option>
                        <option value="Software">Software</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Status</label>
                    <select
                        id="editAssetStatus"
                        name="status"
                        required
                        class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-2.5 text-sm text-[#F1F5F9] focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                        <option value="Operational">Operational</option>
                        <option value="Maintenance">Maintenance</option>
                        <option value="Faulty">Faulty</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-slate-200/10">
                <button type="button" onclick="closeEditAssetModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.06] hover:bg-white/[0.11] text-slate-200 border border-slate-300/15 transition cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-500 hover:to-emerald-500 text-white shadow-lg shadow-teal-950/50 border border-teal-400/25 transition cursor-pointer">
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
