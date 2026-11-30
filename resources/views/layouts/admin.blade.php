<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Desk - @yield('title', 'Admin Portal')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        @media print {
            body {
                background: #ffffff !important;
                color: #0f172a !important;
            }
            #adminSidebar,
            #adminSidebarBackdrop,
            #adminTopHeader,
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
                color: #0f172a !important;
                break-inside: avoid;
            }
            .print-text-dark {
                color: #0f172a !important;
            }
            .print-only {
                display: block !important;
            }
        }
    </style>
</head>

<body class="bg-[#06090f] text-slate-100 min-h-screen antialiased selection:bg-blue-600 selection:text-white">
    <div class="flex min-h-screen relative">

        <!-- Mobile Drawer Backdrop -->
        <div
            id="adminSidebarBackdrop"
            onclick="closeAdminSidebar()"
            class="fixed inset-0 z-40 bg-black/75 backdrop-blur-sm hidden lg:hidden transition-opacity"
        ></div>

        <!-- Collapsible Sidebar (Off-canvas on Mobile, Fixed w-64 on Desktop) -->
        <aside
            id="adminSidebar"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-[#0b101d] border-r border-slate-800 p-5 flex flex-col justify-between shrink-0 transform -translate-x-full lg:translate-x-0 lg:static lg:z-auto transition-transform duration-200 ease-out"
        >
            <div>
                <!-- Brand Header -->
                <div class="flex items-center justify-between gap-2 pb-5 border-b border-slate-800">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center font-extrabold text-sm text-white shadow-lg shadow-blue-600/25 tracking-tight">
                            ND
                        </div>
                        <div>
                            <strong class="block text-white text-base font-bold tracking-tight group-hover:text-blue-400 transition">
                                Nexus Desk
                            </strong>
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                Admin Portal
                            </span>
                        </div>
                    </a>

                    <button
                        type="button"
                        onclick="closeAdminSidebar()"
                        aria-label="Close menu"
                        class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800/60 transition cursor-pointer"
                    >
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Navigation Menu -->
                <div class="mt-6">
                    <span class="px-3 text-[10px] font-bold uppercase tracking-widest text-slate-500">
                        Command & Governance
                    </span>

                    <nav class="mt-2.5 flex flex-col gap-1.5">
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600/15 text-blue-400 border border-blue-500/25 shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/50 border border-transparent' }}"
                        >
                            <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i>
                            <span>Dashboard</span>
                        </a>

                        <a
                            href="{{ route('admin.companies.index') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.companies.*') ? 'bg-blue-600/15 text-blue-400 border border-blue-500/25 shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/50 border border-transparent' }}"
                        >
                            <i data-lucide="building-2" class="w-4 h-4 shrink-0"></i>
                            <span>Companies</span>
                        </a>

                        <a
                            href="{{ route('admin.assets.index') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.assets.*') ? 'bg-blue-600/15 text-blue-400 border border-blue-500/25 shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/50 border border-transparent' }}"
                        >
                            <i data-lucide="server" class="w-4 h-4 shrink-0"></i>
                            <span>Asset Inventory</span>
                        </a>

                        <a
                            href="{{ route('admin.users.index') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-blue-600/15 text-blue-400 border border-blue-500/25 shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/50 border border-transparent' }}"
                        >
                            <i data-lucide="users" class="w-4 h-4 shrink-0"></i>
                            <span>Users & Techs</span>
                        </a>

                        <a
                            href="{{ route('admin.sla.reports') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.sla.*') ? 'bg-blue-600/15 text-blue-400 border border-blue-500/25 shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/50 border border-transparent' }}"
                        >
                            <i data-lucide="bar-chart-3" class="w-4 h-4 shrink-0"></i>
                            <span>SLA Reports</span>
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Sign Out Form -->
            <div class="pt-4 border-t border-slate-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs font-semibold text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 border border-transparent hover:border-rose-500/20 transition cursor-pointer"
                    >
                        <i data-lucide="log-out" class="w-4 h-4 shrink-0"></i>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Column -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- Sticky Top Header -->
            <header id="adminTopHeader" class="sticky top-0 z-30 h-16 px-4 sm:px-6 lg:px-10 bg-[#0b101d]/85 backdrop-blur-md border-b border-slate-800 flex items-center justify-between gap-4 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        onclick="openAdminSidebar()"
                        aria-label="Open navigation menu"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl bg-[#0d1322] border border-slate-800 text-slate-300 hover:text-white transition cursor-pointer shrink-0"
                    >
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>

                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-indigo-500/10 border border-indigo-500/20 text-[11px] font-semibold text-indigo-300">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                            Multi-Tenant Control Plane
                        </span>
                        <span class="sm:hidden text-sm font-bold text-white truncate">Nexus Desk Admin</span>
                    </div>
                </div>

                <!-- Right Controls: Notification Bell + Admin Profile -->
                <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                    @include('partials.notification-bell')

                    <div class="h-7 w-px bg-slate-800 hidden sm:block"></div>

                    <div class="flex items-center gap-2.5">
                        @if(Auth::user()->avatar)
                            <img
                                src="{{ asset('storage/' . Auth::user()->avatar) }}"
                                alt="{{ Auth::user()->name }}"
                                class="w-9 h-9 rounded-xl object-cover border border-slate-700"
                            >
                        @else
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-600 to-blue-600 flex items-center justify-center text-xs font-bold text-white uppercase shadow-md shadow-indigo-950/50">
                                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                            </div>
                        @endif

                        <div class="hidden sm:block leading-tight">
                            <div class="text-xs font-semibold text-white max-w-[160px] truncate">
                                {{ Auth::user()->name }}
                            </div>
                            <div class="text-[11px] text-emerald-400 font-medium">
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
            if (sidebar) sidebar.classList.remove('-translate-x-full');
            if (backdrop) backdrop.classList.remove('hidden');
        }

        function closeAdminSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('adminSidebarBackdrop');
            if (sidebar) sidebar.classList.add('-translate-x-full');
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
