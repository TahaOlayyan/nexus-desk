<!DOCTYPE html>
<html lang="en" style="color-scheme: dark;">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Desk - @yield('title', 'Admin Portal')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=3">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Inter', 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(140deg, #101E25 0%, #13242D 52%, #152831 100%);
            background-attachment: fixed;
        }
        h1, h2, h3, h4 {
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        .font-mono {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }
        select option {
            background-color: #11222B;
            color: #F1F5F9;
        }
        select option:disabled {
            color: #647D87;
            background-color: #0D1A21;
        }

        /* Micro-Animations & Ambient Breathing */
        @keyframes nxFadeUp {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes nxModalIn {
            from {
                opacity: 0;
                transform: scale(0.97) translateY(4px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }
        @keyframes nxAmbientOrbA {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
                opacity: 0.9;
            }
            50% {
                transform: translate3d(32px, 22px, 0) scale(1.07);
                opacity: 1;
            }
        }
        @keyframes nxAmbientOrbB {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
                opacity: 0.85;
            }
            50% {
                transform: translate3d(-28px, 18px, 0) scale(1.06);
                opacity: 1;
            }
        }
        @keyframes nxPulseRing {
            0% {
                box-shadow: 0 0 0 0 rgba(251, 113, 133, 0.55);
            }
            70% {
                box-shadow: 0 0 0 6px rgba(251, 113, 133, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(251, 113, 133, 0);
            }
        }
        @keyframes nxPulseAmber {
            0% {
                box-shadow: 0 0 0 0 rgba(251, 191, 36, 0.55);
            }
            70% {
                box-shadow: 0 0 0 6px rgba(251, 191, 36, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(251, 191, 36, 0);
            }
        }

        main > * {
            animation: nxFadeUp 320ms cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .nx-fade-up {
            animation: nxFadeUp 320ms cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .nx-stagger-1 { animation-delay: 40ms; }
        .nx-stagger-2 { animation-delay: 85ms; }
        .nx-stagger-3 { animation-delay: 130ms; }
        .nx-stagger-4 { animation-delay: 175ms; }
        .nx-modal-panel {
            animation: nxModalIn 200ms ease-out both;
        }
        .nx-orb-a {
            animation: nxAmbientOrbA 20s ease-in-out infinite;
            will-change: transform, opacity;
        }
        .nx-orb-b {
            animation: nxAmbientOrbB 24s ease-in-out infinite;
            will-change: transform, opacity;
        }
        .nx-pulse-rose {
            animation: nxPulseRing 2.2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        .nx-pulse-amber {
            animation: nxPulseAmber 2.2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        @media print {
            @page { margin: 14mm; }
            html, body {
                background: #ffffff !important;
                color: #0f172a !important;
                color-scheme: light !important;
            }
            #adminSidebar,
            #adminSidebarBackdrop,
            #adminTopHeader,
            #duskAmbientOrbs,
            .no-print {
                display: none !important;
            }
            .flex { min-height: 0 !important; }
            main, main > * {
                padding: 0 !important;
                overflow: visible !important;
                animation: none !important;
                transform: none !important;
            }
            * {
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
                animation: none !important;
            }
            .print-card {
                background: #ffffff !important;
                border: 1px solid #cbd5e1 !important;
                box-shadow: none !important;
                color: #0f172a !important;
                break-inside: avoid;
            }
            .print-card thead {
                background: #f1f5f9 !important;
                color: #334155 !important;
                border-bottom: 1px solid #cbd5e1 !important;
            }
            .print-card thead th {
                color: #334155 !important;
            }
            .print-card tbody {
                color: #0f172a !important;
            }
            .print-card tbody tr {
                border-color: #e2e8f0 !important;
                background: #ffffff !important;
            }
            .print-text-dark {
                color: #0f172a !important;
            }
            .print-subtext {
                color: #475569 !important;
            }
            .print-badge {
                background: #f8fafc !important;
                color: #0f172a !important;
                border: 1px solid #94a3b8 !important;
                box-shadow: none !important;
            }
            .print-track {
                background: #e2e8f0 !important;
                border-color: #cbd5e1 !important;
            }
            .print-only {
                display: block !important;
            }
        }
    </style>
</head>

<body class="bg-[#101E25] text-[#E2ECEF] min-h-screen antialiased selection:bg-teal-400/25 selection:text-white">

    <!-- Subtle Breathing Petrol-Teal & Ice-Silver Ambient Glow Orbs -->
    <div id="duskAmbientOrbs" class="pointer-events-none fixed inset-0 -z-10 overflow-hidden no-print" aria-hidden="true">
        <div class="nx-orb-a absolute -top-28 -left-24 w-[42rem] h-[42rem] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(45, 212, 191, 0.14) 0%, rgba(20, 184, 166, 0.05) 48%, transparent 72%);"></div>
        <div class="nx-orb-b absolute -top-20 right-0 w-[38rem] h-[38rem] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(203, 213, 225, 0.11) 0%, rgba(56, 189, 248, 0.05) 48%, transparent 72%);"></div>
        <div class="absolute bottom-0 left-1/3 w-[44rem] h-[24rem] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(20, 184, 166, 0.08) 0%, transparent 70%);"></div>
    </div>

    <div class="relative z-10 flex min-h-screen">

        <!-- Mobile Drawer Backdrop -->
        <div
            id="adminSidebarBackdrop"
            onclick="closeAdminSidebar()"
            class="fixed inset-0 z-40 bg-[#081318]/65 backdrop-blur-sm hidden lg:hidden transition-opacity"
        ></div>

        <!-- Floating Dusk Petrol-Glass Sidebar -->
        <aside
            id="adminSidebar"
            class="fixed inset-y-0 left-0 z-50 w-64 m-3 rounded-2xl bg-[#182E38]/70 backdrop-blur-2xl border border-white/15 ring-1 ring-inset ring-white/10 shadow-[0_18px_45px_rgba(4,12,17,0.38)] p-5 flex flex-col justify-between shrink-0 transform -translate-x-[120%] lg:translate-x-0 lg:sticky lg:top-3 lg:h-[calc(100vh-1.5rem)] lg:z-30 transition-transform duration-200 ease-out"
        >
            <div class="overflow-y-auto">
                <!-- Brand Header -->
                <div class="flex items-center justify-between gap-2 pb-5 border-b border-white/10">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                        @include('partials.nx-logo', ['class' => 'w-9 h-9'])
                        <div class="leading-tight">
                            <strong class="block text-[#F8FAFC] text-base font-bold tracking-tight group-hover:text-teal-200 transition-colors">Nexus Desk</strong>
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-[#94AEB8]">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#5EEAD4]"></span>
                                Admin Portal
                            </span>
                        </div>
                    </a>

                    <button
                        type="button"
                        onclick="closeAdminSidebar()"
                        aria-label="Close menu"
                        class="lg:hidden p-1.5 rounded-xl text-slate-300/80 hover:text-white hover:bg-white/[0.08] transition cursor-pointer"
                    >
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Navigation Menu -->
                <div class="mt-6">
                    <span class="px-3 text-[10px] font-bold uppercase tracking-widest text-[#94AEB8]">
                        Command &amp; Governance
                    </span>

                    <nav class="mt-2.5 flex flex-col gap-1.5">
                        @php
                            $adminNav = [
                                ['route' => 'admin.dashboard',        'match' => 'admin.dashboard',        'icon' => 'layout-dashboard', 'label' => 'Dashboard'],
                                ['route' => 'admin.tickets.resolved', 'match' => 'admin.tickets.resolved', 'icon' => 'check-circle-2',   'label' => 'Resolved Archive'],
                                ['route' => 'admin.companies.index',  'match' => 'admin.companies.*',      'icon' => 'building-2',       'label' => 'Companies'],
                                ['route' => 'admin.assets.index',     'match' => 'admin.assets.*',         'icon' => 'server',           'label' => 'Asset Inventory'],
                                ['route' => 'admin.users.index',      'match' => 'admin.users.*',          'icon' => 'users',            'label' => 'Users & Techs'],
                                ['route' => 'admin.sla.reports',      'match' => 'admin.sla.*',            'icon' => 'bar-chart-3',      'label' => 'SLA Reports'],
                            ];
                        @endphp

                        @foreach($adminNav as $item)
                            @php $isActive = request()->routeIs($item['match']); @endphp
                            <a
                                href="{{ route($item['route']) }}"
                                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm {{ $isActive ? 'bg-gradient-to-r from-teal-400/20 to-white/10 text-white border border-teal-300/30 shadow-[0_0_20px_rgba(45,212,191,0.14)] font-semibold' : 'text-slate-300/80 hover:text-white hover:bg-white/[0.07] border border-transparent font-medium transition-all duration-200' }}"
                            >
                                <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0 {{ $isActive ? 'text-[#5EEAD4]' : '' }}"></i>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>
            </div>

            <!-- Sign Out Form -->
            <div class="pt-4 border-t border-white/10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs font-semibold text-slate-300/90 hover:text-rose-200 hover:bg-rose-400/12 border border-transparent hover:border-rose-400/25 transition-all duration-200 cursor-pointer"
                    >
                        <i data-lucide="log-out" class="w-4 h-4 shrink-0"></i>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Column -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- Sticky Frosted Topbar -->
            <header id="adminTopHeader" class="sticky top-0 z-30 h-16 px-4 sm:px-6 lg:px-10 bg-[#13252E]/65 backdrop-blur-xl border-b border-white/10 flex items-center justify-between gap-4 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        onclick="openAdminSidebar()"
                        aria-label="Open navigation menu"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white/[0.08] hover:bg-white/[0.14] border border-white/15 text-slate-100 transition-all duration-200 cursor-pointer shrink-0"
                    >
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>

                    <!-- Admin Portal Badge: Brushed Silver -->
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/[0.09] text-slate-100 border border-slate-200/25 text-[11px] font-semibold tracking-wide shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-200 shrink-0"></span>
                        <span class="truncate">Admin Portal &bull; Control Plane</span>
                    </span>
                </div>

                <!-- Right Controls: Notification Bell + Admin Profile -->
                <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                    @include('partials.notification-bell')

                    <div class="h-7 w-px bg-white/10 hidden sm:block"></div>

                    <div class="flex items-center gap-2.5">
                        @if(Auth::user()->avatar)
                            <img
                                src="{{ asset('storage/' . Auth::user()->avatar) }}"
                                alt="{{ Auth::user()->name }}"
                                class="w-9 h-9 rounded-xl object-cover border border-white/20"
                            >
                        @else
                            <div class="w-9 h-9 rounded-xl bg-white/[0.10] border border-white/20 flex items-center justify-center text-xs font-bold text-[#F8FAFC] uppercase shadow-sm">
                                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                            </div>
                        @endif

                        <div class="hidden sm:block leading-tight">
                            <div class="text-xs font-semibold text-[#F8FAFC] max-w-[160px] truncate">
                                {{ Auth::user()->name }}
                            </div>
                            <div class="text-[11px] text-[#94AEB8] font-medium">
                                System Administrator
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Body -->
            <main class="flex-1 p-4 sm:p-6 lg:p-10 overflow-x-hidden">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')

    <script>
        function openAdminSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('adminSidebarBackdrop');
            if (sidebar) sidebar.classList.remove('-translate-x-[120%]');
            if (backdrop) backdrop.classList.remove('hidden');
        }

        function closeAdminSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('adminSidebarBackdrop');
            if (sidebar) sidebar.classList.add('-translate-x-[120%]');
            if (backdrop) backdrop.classList.add('hidden');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeAdminSidebar();
            }
        });

        lucide.createIcons();
    </script>
    @include('partials.live-sync-poller')
</body>

</html>
