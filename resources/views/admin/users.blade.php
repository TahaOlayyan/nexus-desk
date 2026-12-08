@extends('layouts.admin')

@section('title', 'Users & Field Technicians')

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
            <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]">Users &amp; Field Technicians</h1>
            <p class="text-sm text-[#94AEB8] mt-1">Role-based access control, technician workload monitoring, and tenant user provisioning</p>
        </div>

        <button
            type="button"
            onclick="openCreateUserModal()"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] text-sm font-semibold shadow-lg shadow-teal-950/30 transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0 cursor-pointer"
        >
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Create User Account</span>
        </button>
    </div>

    <!-- Role Breakdown Strip -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="nx-fade-up nx-stagger-1 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-4 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:border-teal-300/25 hover:-translate-y-[2px] transition-all duration-200 flex items-center justify-between">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8]">Administrators</span>
                <div class="text-2xl font-bold font-mono tabular-nums text-[#F8FAFC] mt-1">{{ $users->where('role', 'admin')->count() }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-white/[0.07] border border-white/12 flex items-center justify-center text-slate-200">
                <i data-lucide="shield-check" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="nx-fade-up nx-stagger-2 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-4 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:border-teal-300/25 hover:-translate-y-[2px] transition-all duration-200 flex items-center justify-between">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8]">Field Technicians</span>
                <div class="text-2xl font-bold font-mono tabular-nums text-[#F8FAFC] mt-1">{{ $users->where('role', 'tech')->count() }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-teal-400/14 border border-teal-400/30 flex items-center justify-center text-teal-200">
                <i data-lucide="wrench" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="nx-fade-up nx-stagger-3 bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-4 shadow-[0_10px_32px_rgba(4,12,17,0.28)] hover:border-teal-300/25 hover:-translate-y-[2px] transition-all duration-200 flex items-center justify-between">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#94AEB8]">Tenant Clients</span>
                <div class="text-2xl font-bold font-mono tabular-nums text-[#F8FAFC] mt-1">{{ $users->where('role', 'client')->count() }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-sky-400/12 border border-sky-400/25 flex items-center justify-center text-sky-300">
                <i data-lucide="building" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Directory Table -->
    <section class="bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl overflow-hidden shadow-[0_10px_32px_rgba(4,12,17,0.28)]">
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/75 flex items-center justify-between">
            <h2 class="text-sm font-bold text-[#F8FAFC]">Identity &amp; Access Directory (<span class="font-mono tabular-nums">{{ $users->count() }}</span>)</h2>
            <span class="text-xs text-[#94AEB8]">Live RBAC &amp; technician capacity</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#12232C]/90 text-slate-300/80 text-[11px] font-semibold uppercase tracking-wider border-b border-white/10">
                    <tr>
                        <th class="px-6 py-3.5">Full Name</th>
                        <th class="px-6 py-3.5">Email</th>
                        <th class="px-6 py-3.5">Role</th>
                        <th class="px-6 py-3.5">Company</th>
                        <th class="px-6 py-3.5">Workload / Availability</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.07] text-[#E2ECEF]">
                    @forelse($users as $account)
                        @php
                            $isSelf = $account->id === Auth::id();

                            $roleLabel = match ($account->role) {
                                'admin' => 'Admin',
                                'tech'  => 'Tech',
                                default => 'Client',
                            };
                        @endphp
                        <tr class="hover:bg-teal-300/[0.06] transition-colors duration-150">
                            <!-- Full Name -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    @if($account->avatar)
                                        <img src="{{ asset('storage/' . $account->avatar) }}" alt="{{ $account->name }}" class="w-9 h-9 rounded-xl object-cover border border-white/20 shrink-0">
                                    @else
                                        <div class="w-9 h-9 rounded-xl bg-white/[0.07] border border-white/12 flex items-center justify-center text-xs font-bold text-slate-200 uppercase shrink-0">
                                            {{ substr($account->name, 0, 2) }}
                                        </div>
                                    @endif

                                    <div>
                                        <div class="font-semibold text-[#F8FAFC] flex items-center gap-2">
                                            <span>{{ $account->name }}</span>
                                            @if($isSelf)
                                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-teal-400/14 text-teal-200 border border-teal-400/30">
                                                    You
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Email -->
                            <td class="px-6 py-4 whitespace-nowrap text-[#94AEB8] font-mono text-xs">
                                {{ $account->email }}
                            </td>

                            <!-- Role Badge (Brushed Silver Metadata Tag) -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-white/[0.07] text-slate-200 border border-white/12">
                                    {{ $roleLabel }}
                                </span>
                            </td>

                            <!-- Company -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($account->company)
                                    <span class="font-medium text-[#E2ECEF]">{{ $account->company->name }}</span>
                                @else
                                    <span class="text-xs font-medium text-[#94AEB8]">Nexus Internal</span>
                                @endif
                            </td>

                            <!-- Workload / Availability -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($account->role === 'tech')
                                    @if($account->activeTicket)
                                        @php
                                            $busyTicketCode = 'TCK-' . str_pad((string) $account->activeTicket->id, 4, '0', STR_PAD_LEFT);
                                        @endphp
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md font-mono tabular-nums text-xs font-semibold bg-amber-400/12 text-amber-300 border border-amber-400/25">
                                            <span class="nx-pulse-amber w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                            Busy — {{ $busyTicketCode }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-400/12 text-emerald-300 border border-emerald-400/25">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                            Available
                                        </span>
                                    @endif
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-400/12 text-emerald-300 border border-emerald-400/25">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                        Active
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <button
                                        type="button"
                                        onclick="openEditUserModal(this)"
                                        data-id="{{ $account->id }}"
                                        data-name="{{ $account->name }}"
                                        data-email="{{ $account->email }}"
                                        data-role="{{ $account->role }}"
                                        data-company-id="{{ $account->company_id ?? '' }}"
                                        data-is-self="{{ $isSelf ? '1' : '0' }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition-all duration-200 cursor-pointer"
                                    >
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                        <span>Edit</span>
                                    </button>

                                    @if($isSelf)
                                        <span
                                            title="You cannot delete your own administrator account"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl text-xs font-semibold bg-white/[0.04] text-[#94AEB8]/60 border border-white/10 cursor-not-allowed select-none"
                                        >
                                            <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                                            <span>Protected</span>
                                        </span>
                                    @else
                                        <form
                                            action="{{ route('admin.users.destroy', $account->id) }}"
                                            method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Permanently delete user account {{ addslashes($account->name) }}?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl text-xs font-semibold bg-rose-400/14 hover:bg-rose-500 text-rose-300 hover:text-white border border-rose-400/30 transition-all duration-200 cursor-pointer"
                                            >
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                <span>Delete</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-[#94AEB8]">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- Create User Account Modal -->
<div
    id="createUserModal"
    onclick="if (event.target === this) closeCreateUserModal()"
    class="hidden fixed inset-0 z-50 bg-[#081318]/65 backdrop-blur-sm items-center justify-center p-4"
>
    <div class="nx-modal-panel w-full max-w-lg bg-[#152832]/95 backdrop-blur-2xl border border-white/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-[0_24px_64px_rgba(0,0,0,0.5)] overflow-hidden">
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/90 flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#F8FAFC]">Create User Account</h3>
            <button type="button" onclick="closeCreateUserModal()" class="p-1.5 rounded-lg text-slate-300/80 hover:text-white hover:bg-white/[0.08] transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Full Name</label>
                    <input
                        type="text"
                        name="name"
                        required
                        placeholder="e.g., Rami Al-Khatib"
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 placeholder:text-slate-400/75 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Email Address</label>
                    <input
                        type="email"
                        name="email"
                        required
                        placeholder="user@organization.com"
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 placeholder:text-slate-400/75 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">System Role</label>
                    <select
                        id="createUserRole"
                        name="role"
                        required
                        onchange="toggleCompanyField('createUserRole', 'createCompanyGroup', 'createUserCompany')"
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                        <option value="tech" selected>Field Technician (Tech)</option>
                        <option value="client">Tenant Client (Client)</option>
                        <option value="admin">System Administrator (Admin)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Password</label>
                    <input
                        type="password"
                        name="password"
                        minlength="8"
                        required
                        placeholder="Min. 8 characters"
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 placeholder:text-slate-400/75 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                </div>
            </div>

            <div id="createCompanyGroup" class="hidden">
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">
                    Assigned Tenant Company <span class="text-rose-300">*</span>
                </label>
                <select
                    id="createUserCompany"
                    name="company_id"
                    class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
                    <option value="">Select tenant organization...</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}">{{ $company->name }} ({{ $company->contract_tier }})</option>
                    @endforeach
                </select>
            </div>

            <div id="createInternalHint" class="p-3 rounded-xl bg-[#0F1F27]/80 border border-white/10 text-xs text-[#94AEB8]">
                Internal <strong class="text-[#F8FAFC]">Admin</strong> and <strong class="text-[#F8FAFC]">Tech</strong> roles operate under <strong class="text-teal-300">Nexus Internal</strong> (company_id = null).
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-white/10">
                <button type="button" onclick="closeCreateUserModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition-all duration-200 cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] shadow-lg shadow-teal-950/30 transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0 cursor-pointer">
                    Create Account
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit User Account Modal -->
<div
    id="editUserModal"
    onclick="if (event.target === this) closeEditUserModal()"
    class="hidden fixed inset-0 z-50 bg-[#081318]/65 backdrop-blur-sm items-center justify-center p-4"
>
    <div class="nx-modal-panel w-full max-w-lg bg-[#152832]/95 backdrop-blur-2xl border border-white/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-[0_24px_64px_rgba(0,0,0,0.5)] overflow-hidden">
        <div class="px-6 py-4 border-b border-white/10 bg-[#12232C]/90 flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#F8FAFC]">Edit User Account</h3>
            <button type="button" onclick="closeEditUserModal()" class="p-1.5 rounded-lg text-slate-300/80 hover:text-white hover:bg-white/[0.08] transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="editUserForm" method="POST" action="" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Full Name</label>
                    <input
                        id="editUserName"
                        type="text"
                        name="name"
                        required
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Email Address</label>
                    <input
                        id="editUserEmail"
                        type="email"
                        name="email"
                        required
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">System Role</label>
                    <select
                        id="editUserRole"
                        name="role"
                        required
                        onchange="toggleCompanyField('editUserRole', 'editCompanyGroup', 'editUserCompany')"
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                        <option value="admin">Admin</option>
                        <option value="tech">Tech</option>
                        <option value="client">Client</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">New Password (Optional)</label>
                    <input
                        type="password"
                        name="password"
                        minlength="8"
                        placeholder="Leave blank to keep current"
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 placeholder:text-slate-400/75 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                </div>
            </div>

            <div id="editCompanyGroup" class="hidden">
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">
                    Assigned Tenant Company <span class="text-rose-300">*</span>
                </label>
                <select
                    id="editUserCompany"
                    name="company_id"
                    class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
                    <option value="">Select tenant organization...</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}">{{ $company->name }} ({{ $company->contract_tier }})</option>
                    @endforeach
                </select>
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-white/10">
                <button type="button" onclick="closeEditUserModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 transition-all duration-200 cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] shadow-lg shadow-teal-950/30 transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0 cursor-pointer">
                    Update Account
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const updateUserRouteTemplate = @json(route('admin.users.update', ['user' => '__USER_ID__']));

    function toggleCompanyField(roleSelectId, groupWrapperId, companySelectId) {
        const role = document.getElementById(roleSelectId).value;
        const wrapper = document.getElementById(groupWrapperId);
        const companySelect = document.getElementById(companySelectId);
        const createHint = document.getElementById('createInternalHint');

        if (role === 'client') {
            wrapper.classList.remove('hidden');
            companySelect.required = true;
            if (roleSelectId === 'createUserRole' && createHint) {
                createHint.classList.add('hidden');
            }
        } else {
            wrapper.classList.add('hidden');
            companySelect.required = false;
            companySelect.value = '';
            if (roleSelectId === 'createUserRole' && createHint) {
                createHint.classList.remove('hidden');
            }
        }
    }

    function openCreateUserModal() {
        const modal = document.getElementById('createUserModal');
        toggleCompanyField('createUserRole', 'createCompanyGroup', 'createUserCompany');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeCreateUserModal() {
        const modal = document.getElementById('createUserModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openEditUserModal(btn) {
        const modal = document.getElementById('editUserModal');
        const form = document.getElementById('editUserForm');
        const id = btn.getAttribute('data-id');
        const role = btn.getAttribute('data-role');
        const companyId = btn.getAttribute('data-company-id');

        form.action = updateUserRouteTemplate.replace('__USER_ID__', encodeURIComponent(id));
        document.getElementById('editUserName').value = btn.getAttribute('data-name');
        document.getElementById('editUserEmail').value = btn.getAttribute('data-email');
        document.getElementById('editUserRole').value = role;

        toggleCompanyField('editUserRole', 'editCompanyGroup', 'editUserCompany');
        if (role === 'client' && companyId) {
            document.getElementById('editUserCompany').value = companyId;
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditUserModal() {
        const modal = document.getElementById('editUserModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeCreateUserModal();
            closeEditUserModal();
        }
    });
</script>
@endpush
