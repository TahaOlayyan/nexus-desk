<!DOCTYPE html>
<html lang="en" style="color-scheme: dark;">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Desk - @yield('title', 'Admin Portal')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Inter', 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        h1, h2, h3, h4 {
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        .font-mono {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }
        select option {
            background-color: #08151B;
            color: #F1F5F9;
        }
        select option:disabled {
            color: #64748B;
        }

        @media print {
            html, body {
                background: #ffffff !important;
                color: #0f172a !important;
                color-scheme: light !important;
            }
            #adminSidebar,
            #adminSidebarBackdrop,
            #adminTopHeader,
            #petrolAmbientMesh,
            .no-print {
                display: none !important;
            }
            main {
                padding: 0 !important;
                overflow: visible !important;
            }
            .print-card {
                background: #ffffff !important;
                border: 1px solid #cbd5e1 !important;
                box-shadow: none !important;
                backdrop-filter: none !important;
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

<body class="bg-[#061116] text-[#E2E8F0] min-h-screen antialiased selection:bg-teal-500/30 selection:text-teal-100">

    <!-- Living Petrol Ambient Mesh -->
    <div id="petrolAmbientMesh" class="fixed inset-0 z-0 pointer-events-none overflow-hidden no-print" aria-hidden="true">
        <div class="absolute -top-28 -left-24 w-[42rem] h-[42rem] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(20, 184, 166, 0.14) 0%, rgba(13, 74, 84, 0.06) 45%, transparent 72%);"></div>
        <div class="absolute -top-24 right-0 w-[36rem] h-[36rem] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(148, 163, 184, 0.08) 0%, rgba(56, 189, 248, 0.04) 45%, transparent 72%);"></div>
        <div class="absolute bottom-0 left-1/3 w-[44rem] h-[26rem] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(13, 74, 84, 0.10) 0%, transparent 70%);"></div>
    </div>

    <div class="relative z-10 flex min-h-screen">

        <!-- Mobile Drawer Backdrop -->
        <div
            id="adminSidebarBackdrop"
            onclick="closeAdminSidebar()"
            class="fixed inset-0 z-40 bg-[#03090C]/80 backdrop-blur-sm hidden lg:hidden transition-opacity"
        ></div>

        <!-- Floating Glassy Sidebar -->
        <aside
            id="adminSidebar"
            class="fixed inset-y-0 left-0 z-50 w-64 m-3 rounded-2xl bg-[#0B1C23]/70 backdrop-blur-2xl border border-slate-200/10 ring-1 ring-inset ring-white/[0.06] shadow-[0_16px_48px_rgba(0,0,0,0.45)] p-5 flex flex-col justify-between shrink-0 transform -translate-x-[120%] lg:translate-x-0 lg:sticky lg:top-3 lg:h-[calc(100vh-1.5rem)] lg:z-30 transition-transform duration-200 ease-out"
        >
            <div class="overflow-y-auto">
                <!-- Brand Header -->
                <div class="flex items-center justify-between gap-2 pb-5 border-b border-slate-200/10">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                        <svg class="w-10 h-10 shrink-0 drop-shadow-[0_6px_16px_rgba(20,184,166,0.22)] transition-transform duration-200 group-hover:scale-[1.03]" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <defs>
                                <linearGradient id="nx-bg-admin" x1="4" y1="4" x2="60" y2="60" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#08242C"/>
                                    <stop offset="52%" stop-color="#0D4A54"/>
                                    <stop offset="100%" stop-color="#14B8A6"/>
                                </linearGradient>
                                <linearGradient id="nx-sheen-admin" x1="32" y1="2" x2="32" y2="34" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#F8FAFC" stop-opacity="0.20"/>
                                    <stop offset="100%" stop-color="#F8FAFC" stop-opacity="0"/>
                                </linearGradient>
                            </defs>
                            <rect x="2" y="2" width="60" height="60" rx="16" fill="url(#nx-bg-admin)"/>
                            <path d="M18 3.5H46C53.732 3.5 60 9.768 60 17.5V27C48 31.5 16 31.5 4 27V17.5C4 9.768 10.268 3.5 18 3.5Z" fill="url(#nx-sheen-admin)"/>
                            <rect x="2.75" y="2.75" width="58.5" height="58.5" rx="15.25" stroke="#E2E8F0" stroke-opacity="0.24" stroke-width="1.5"/>
                            <path d="M11 45V19H16.4L25 34.8V19H30V45H24.6L16 29.2V45H11Z" fill="#F8FAFC"/>
                            <path d="M34 19H39.8L43.5 26.3L47.2 19H53L46.4 32L53 45H47.2L43.5 37.7L39.8 45H34L40.6 32L34 19Z" fill="#5EEAD4"/>
                        </svg>
                        <div>
                            <strong class="block text-[#F8FAFC] text-base font-bold tracking-tight group-hover:text-teal-300 transition">
                                Nexus Desk
                            </strong>
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-slate-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-teal-400 animate-pulse"></span>
                                Admin Portal
                            </span>
                        </div>
                    </a>

                    <button
                        type="button"
                        onclick="closeAdminSidebar()"
                        aria-label="Close menu"
                        class="lg:hidden p-1.5 rounded-xl text-slate-400 hover:text-slate-100 hover:bg-white/[0.06] transition cursor-pointer"
                    >
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Navigation Menu -->
                <div class="mt-6">
                    <span class="px-3 text-[10px] font-bold uppercase tracking-widest text-[#94A3B8]">
                        Command &amp; Governance
                    </span>

                    <nav class="mt-2.5 flex flex-col gap-1.5">
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-teal-500/20 to-slate-200/10 text-teal-200 border border-teal-400/30 shadow-[0_0_20px_rgba(20,184,166,0.12)] font-semibold' : 'text-slate-400 hover:text-slate-100 hover:bg-white/[0.05] border border-transparent font-medium' }}"
                        >
                            <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-teal-300' : '' }}"></i>
                            <span>Dashboard</span>
                        </a>

                        <a
                            href="{{ route('admin.companies.index') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all {{ request()->routeIs('admin.companies.*') ? 'bg-gradient-to-r from-teal-500/20 to-slate-200/10 text-teal-200 border border-teal-400/30 shadow-[0_0_20px_rgba(20,184,166,0.12)] font-semibold' : 'text-slate-400 hover:text-slate-100 hover:bg-white/[0.05] border border-transparent font-medium' }}"
                        >
                            <i data-lucide="building-2" class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.companies.*') ? 'text-teal-300' : '' }}"></i>
                            <span>Companies</span>
                        </a>

                        <a
                            href="{{ route('admin.assets.index') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all {{ request()->routeIs('admin.assets.*') ? 'bg-gradient-to-r from-teal-500/20 to-slate-200/10 text-teal-200 border border-teal-400/30 shadow-[0_0_20px_rgba(20,184,166,0.12)] font-semibold' : 'text-slate-400 hover:text-slate-100 hover:bg-white/[0.05] border border-transparent font-medium' }}"
                        >
                            <i data-lucide="server" class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.assets.*') ? 'text-teal-300' : '' }}"></i>
                            <span>Asset Inventory</span>
                        </a>

                        <a
                            href="{{ route('admin.users.index') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all {{ request()->routeIs('admin.users.*') ? 'bg-gradient-to-r from-teal-500/20 to-slate-200/10 text-teal-200 border border-teal-400/30 shadow-[0_0_20px_rgba(20,184,166,0.12)] font-semibold' : 'text-slate-400 hover:text-slate-100 hover:bg-white/[0.05] border border-transparent font-medium' }}"
                        >
                            <i data-lucide="users" class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.users.*') ? 'text-teal-300' : '' }}"></i>
                            <span>Users &amp; Techs</span>
                        </a>

                        <a
                            href="{{ route('admin.sla.reports') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all {{ request()->routeIs('admin.sla.*') ? 'bg-gradient-to-r from-teal-500/20 to-slate-200/10 text-teal-200 border border-teal-400/30 shadow-[0_0_20px_rgba(20,184,166,0.12)] font-semibold' : 'text-slate-400 hover:text-slate-100 hover:bg-white/[0.05] border border-transparent font-medium' }}"
                        >
                            <i data-lucide="bar-chart-3" class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.sla.*') ? 'text-teal-300' : '' }}"></i>
                            <span>SLA Reports</span>
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Sign Out Form -->
            <div class="pt-4 border-t border-slate-200/10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs font-semibold text-rose-300 hover:bg-rose-500/15 hover:text-rose-200 border border-transparent hover:border-rose-400/30 transition cursor-pointer"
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
            <header id="adminTopHeader" class="sticky top-0 z-30 h-16 px-4 sm:px-6 lg:px-10 bg-[#09181F]/65 backdrop-blur-xl border-b border-slate-200/10 flex items-center justify-between gap-4 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        onclick="openAdminSidebar()"
                        aria-label="Open navigation menu"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white/[0.06] hover:bg-white/[0.11] border border-slate-300/15 text-slate-200 hover:text-white transition cursor-pointer shrink-0"
                    >
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>

                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-200/10 text-slate-100 border border-slate-300/25 text-[11px] font-semibold tracking-wide shadow-sm">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-teal-300 shrink-0"></i>
                            <span class="truncate">Admin Portal &bull; Control Plane</span>
                        </span>
                    </div>
                </div>

                <!-- Right Controls: Notification Bell + Admin Profile -->
                <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                    @include('partials.notification-bell')

                    <div class="h-7 w-px bg-slate-200/10 hidden sm:block"></div>

                    <div class="flex items-center gap-2.5">
                        @if(Auth::user()->avatar)
                            <img
                                src="{{ asset('storage/' . Auth::user()->avatar) }}"
                                alt="{{ Auth::user()->name }}"
                                class="w-9 h-9 rounded-xl object-cover border border-slate-300/25"
                            >
                        @else
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#0D4A54] to-teal-600 border border-teal-300/30 flex items-center justify-center text-xs font-bold text-[#F8FAFC] uppercase shadow-md shadow-teal-950/50">
                                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                            </div>
                        @endif

                        <div class="hidden sm:block leading-tight">
                            <div class="text-xs font-semibold text-[#F8FAFC] max-w-[160px] truncate">
                                {{ Auth::user()->name }}
                            </div>
                            <div class="text-[11px] text-teal-300 font-medium">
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
</body>

</html>
