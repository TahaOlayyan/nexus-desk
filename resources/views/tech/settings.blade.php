@extends('layouts.tech')

@section('title', 'Account Settings')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]">Account Settings</h1>
    <p class="text-sm text-[#94AEB8] mt-1">Manage your technician profile and security preferences</p>
</div>

@if(session('success'))
    <div class="mb-6 p-4 rounded-2xl bg-emerald-400/12 border border-emerald-400/25 text-emerald-300 text-sm flex items-center gap-2.5 shadow-lg backdrop-blur-xl max-w-2xl">
        <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if($errors->any())
    <div class="mb-6 p-4 rounded-2xl bg-rose-400/14 border border-rose-400/30 text-rose-300 text-sm flex flex-col gap-1 shadow-lg backdrop-blur-xl max-w-2xl">
        @foreach($errors->all() as $error)
            <div class="flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                <span>{{ $error }}</span>
            </div>
        @endforeach
    </div>
@endif

<div class="max-w-2xl bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl p-6 shadow-[0_10px_32px_rgba(4,12,17,0.28)] space-y-6">

    <!-- Form 1: Profile Picture Upload -->
    <div class="pb-6 border-b border-white/10">
        <h3 class="text-sm font-bold text-[#F8FAFC] mb-4">Profile Picture</h3>
        <form action="{{ route('tech.settings.avatar') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row sm:items-center gap-5">
            @csrf

            @if($user->avatar)
                <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="w-16 h-16 rounded-xl object-cover border border-white/20 shrink-0">
            @else
                <div class="w-16 h-16 rounded-xl bg-teal-400/14 border border-teal-400/30 flex items-center justify-center font-bold text-teal-200 text-xl uppercase shrink-0">
                    {{ substr($user->name, 0, 2) }}
                </div>
            @endif

            <div class="flex-1 min-w-0">
                <input
                    type="file"
                    name="avatar"
                    accept="image/*"
                    required
                    class="block w-full text-sm text-[#94AEB8] file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border file:border-white/15 file:text-xs file:font-semibold file:bg-white/[0.08] file:text-slate-100 hover:file:bg-white/[0.14] cursor-pointer transition"
                >
                <p class="text-xs text-[#94AEB8] mt-2">JPG, PNG or GIF. Max size 2MB.</p>
            </div>
            <button type="submit" class="bg-white/[0.08] hover:bg-white/[0.14] text-slate-100 border border-white/15 px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 cursor-pointer shrink-0">
                Upload
            </button>
        </form>
    </div>

    <!-- Form 2: Account Info & Change Password -->
    <form action="{{ route('tech.settings.password') }}" method="POST" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Full Name</label>
                <input type="text" value="{{ $user->name }}" readonly class="w-full bg-[#0F1F27]/55 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-[#94AEB8] cursor-not-allowed">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-1.5">Email Address</label>
                <input type="email" value="{{ $user->email }}" readonly class="w-full bg-[#0F1F27]/55 border border-white/10 rounded-xl px-4 py-2.5 text-sm font-mono text-[#94AEB8] cursor-not-allowed">
            </div>
        </div>

        <div class="pt-4 border-t border-white/10">
            <h3 class="text-sm font-bold text-[#F8FAFC] mb-4">Change Password</h3>
            <div class="space-y-4">
                <div>
                    <input
                        type="password"
                        name="current_password"
                        required
                        placeholder="Current Password"
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 placeholder:text-slate-400/75 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                </div>
                <div>
                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="New Password (min. 8 characters)"
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 placeholder:text-slate-400/75 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                </div>
                <div>
                    <input
                        type="password"
                        name="password_confirmation"
                        required
                        placeholder="Confirm New Password"
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-slate-100 placeholder:text-slate-400/75 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >
                </div>
            </div>
        </div>

        <div class="flex justify-end pt-4">
            <button type="submit" class="bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] font-semibold shadow-lg shadow-teal-950/30 px-5 py-2.5 rounded-xl text-sm transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0 cursor-pointer">
                Update Password
            </button>
        </div>
    </form>

</div>
@endsection
