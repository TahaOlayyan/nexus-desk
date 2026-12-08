<!DOCTYPE html>
<html lang="en" style="color-scheme: dark;">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Desk - @yield('title', 'Client Portal')</title>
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
    </style>
</head>

<body class="bg-[#061116] text-[#E2E8F0] min-h-screen antialiased selection:bg-teal-500/30 selection:text-teal-100">

    <!-- Living Petrol Ambient Mesh -->
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden" aria-hidden="true">
        <div class="absolute -top-28 -left-24 w-[42rem] h-[42rem] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(20, 184, 166, 0.14) 0%, rgba(13, 74, 84, 0.06) 45%, transparent 72%);"></div>
        <div class="absolute -top-24 right-0 w-[36rem] h-[36rem] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(148, 163, 184, 0.08) 0%, rgba(56, 189, 248, 0.04) 45%, transparent 72%);"></div>
        <div class="absolute bottom-0 left-1/3 w-[44rem] h-[26rem] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(13, 74, 84, 0.10) 0%, transparent 70%);"></div>
    </div>

    <div class="relative z-10 flex min-h-screen">

        <!-- Mobile Drawer Backdrop -->
        <div
            id="clientSidebarBackdrop"
            onclick="closeClientSidebar()"
            class="fixed inset-0 z-40 bg-[#03090C]/80 backdrop-blur-sm hidden lg:hidden transition-opacity"
        ></div>

        <!-- Floating Glassy Sidebar -->
        <aside
            id="clientSidebar"
            class="fixed inset-y-0 left-0 z-50 w-64 m-3 rounded-2xl bg-[#0B1C23]/70 backdrop-blur-2xl border border-slate-200/10 ring-1 ring-inset ring-white/[0.06] shadow-[0_16px_48px_rgba(0,0,0,0.45)] p-5 flex flex-col justify-between shrink-0 transform -translate-x-[120%] lg:translate-x-0 lg:sticky lg:top-3 lg:h-[calc(100vh-1.5rem)] lg:z-30 transition-transform duration-200 ease-out"
        >
            <div class="overflow-y-auto">
                <!-- Brand Header -->
                <div class="flex items-center justify-between gap-2 pb-5 border-b border-slate-200/10">
                    <a href="{{ route('client.dashboard') }}" class="flex items-center gap-3 group">
                        <svg class="w-10 h-10 shrink-0 drop-shadow-[0_6px_16px_rgba(20,184,166,0.22)] transition-transform duration-200 group-hover:scale-[1.03]" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <defs>
                                <linearGradient id="nx-bg-client" x1="4" y1="4" x2="60" y2="60" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#08242C"/>
                                    <stop offset="52%" stop-color="#0D4A54"/>
                                    <stop offset="100%" stop-color="#14B8A6"/>
                                </linearGradient>
                                <linearGradient id="nx-sheen-client" x1="32" y1="2" x2="32" y2="34" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#F8FAFC" stop-opacity="0.20"/>
                                    <stop offset="100%" stop-color="#F8FAFC" stop-opacity="0"/>
                                </linearGradient>
                            </defs>
                            <rect x="2" y="2" width="60" height="60" rx="16" fill="url(#nx-bg-client)"/>
                            <path d="M18 3.5H46C53.732 3.5 60 9.768 60 17.5V27C48 31.5 16 31.5 4 27V17.5C4 9.768 10.268 3.5 18 3.5Z" fill="url(#nx-sheen-client)"/>
                            <rect x="2.75" y="2.75" width="58.5" height="58.5" rx="15.25" stroke="#E2E8F0" stroke-opacity="0.24" stroke-width="1.5"/>
                            <path d="M11 45V19H16.4L25 34.8V19H30V45H24.6L16 29.2V45H11Z" fill="#F8FAFC"/>
                            <path d="M34 19H39.8L43.5 26.3L47.2 19H53L46.4 32L53 45H47.2L43.5 37.7L39.8 45H34L40.6 32L34 19Z" fill="#5EEAD4"/>
                        </svg>
                        <div>
                            <strong class="block text-[#F8FAFC] text-base font-bold tracking-tight group-hover:text-teal-300 transition">
                                Nexus Desk
                            </strong>
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-sky-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-sky-400 animate-pulse"></span>
                                Client Portal
                            </span>
                        </div>
                    </a>

                    <button
                        type="button"
                        onclick="closeClientSidebar()"
                        aria-label="Close menu"
                        class="lg:hidden p-1.5 rounded-xl text-slate-400 hover:text-slate-100 hover:bg-white/[0.06] transition cursor-pointer"
                    >
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Dynamic Organization & Client User Card -->
                <div class="mt-4 flex items-center gap-3 px-3 py-2.5 bg-[#08151B]/80 rounded-xl border border-slate-200/10 ring-1 ring-inset ring-white/[0.03]">
                    @if(Auth::user()->avatar)
                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Profile" class="w-9 h-9 rounded-lg object-cover border border-slate-300/20 shrink-0">
                    @else
                        <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-[#0D4A54] to-teal-600 border border-teal-400/30 flex items-center justify-center text-xs font-bold text-white shadow-md shadow-teal-950/50 uppercase shrink-0">
                            {{ substr(Auth::user()->company->name ?? Auth::user()->name, 0, 2) }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <strong class="block text-[#F8FAFC] text-xs font-semibold tracking-tight truncate">{{ Auth::user()->company->name ?? 'Client Branch' }}</strong>
                        <span class="text-[11px] text-[#94A3B8] flex items-center gap-1.5 truncate mt-0.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
                            <span class="truncate">{{ Auth::user()->name }}</span>
                        </span>
                    </div>
                </div>

                <!-- Navigation -->
                <div class="mt-6">
                    <span class="px-3 text-[10px] font-bold uppercase tracking-widest text-[#94A3B8]">
                        Organization Desk
                    </span>

                    <nav class="mt-2.5 flex flex-col gap-1.5">
                        <a
                            href="{{ route('client.dashboard') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm whitespace-nowrap transition-all {{ request()->routeIs('client.dashboard') ? 'bg-gradient-to-r from-teal-500/20 to-slate-200/10 text-teal-200 border border-teal-400/30 shadow-[0_0_20px_rgba(20,184,166,0.12)] font-semibold' : 'text-slate-400 hover:text-slate-100 hover:bg-white/[0.05] border border-transparent font-medium' }}"
                        >
                            <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0 {{ request()->routeIs('client.dashboard') ? 'text-teal-300' : '' }}"></i>
                            <span>Dashboard</span>
                        </a>
                        <a
                            href="{{ route('client.assets') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm whitespace-nowrap transition-all {{ request()->routeIs('client.assets') ? 'bg-gradient-to-r from-teal-500/20 to-slate-200/10 text-teal-200 border border-teal-400/30 shadow-[0_0_20px_rgba(20,184,166,0.12)] font-semibold' : 'text-slate-400 hover:text-slate-100 hover:bg-white/[0.05] border border-transparent font-medium' }}"
                        >
                            <i data-lucide="server" class="w-4 h-4 shrink-0 {{ request()->routeIs('client.assets') ? 'text-teal-300' : '' }}"></i>
                            <span>My Assets</span>
                        </a>
                        <a
                            href="{{ route('client.settings') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm whitespace-nowrap transition-all {{ request()->routeIs('client.settings') ? 'bg-gradient-to-r from-teal-500/20 to-slate-200/10 text-teal-200 border border-teal-400/30 shadow-[0_0_20px_rgba(20,184,166,0.12)] font-semibold' : 'text-slate-400 hover:text-slate-100 hover:bg-white/[0.05] border border-transparent font-medium' }}"
                        >
                            <i data-lucide="settings" class="w-4 h-4 shrink-0 {{ request()->routeIs('client.settings') ? 'text-teal-300' : '' }}"></i>
                            <span>Settings</span>
                        </a>
                    </nav>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200/10">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs font-semibold text-rose-300 hover:bg-rose-500/15 hover:text-rose-200 border border-transparent hover:border-rose-400/30 transition cursor-pointer">
                        <i data-lucide="log-out" class="w-4 h-4 shrink-0"></i>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <!-- Sticky Frosted Topbar -->
            <header class="sticky top-0 z-30 h-16 px-4 sm:px-6 lg:px-10 bg-[#09181F]/65 backdrop-blur-xl border-b border-slate-200/10 flex items-center justify-between gap-4 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        onclick="openClientSidebar()"
                        aria-label="Open navigation menu"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white/[0.06] hover:bg-white/[0.11] border border-slate-300/15 text-slate-200 hover:text-white transition cursor-pointer shrink-0"
                    >
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>

                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-400/10 text-sky-300 border border-sky-400/25 text-[11px] font-semibold tracking-wide shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-400 animate-pulse shrink-0"></span>
                        <span class="truncate">Nexus Desk &bull; Client Portal</span>
                    </span>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    @include('partials.notification-bell')
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-10 overflow-x-hidden">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')

    <script>
        function openClientSidebar() {
            const sidebar = document.getElementById('clientSidebar');
            const backdrop = document.getElementById('clientSidebarBackdrop');
            if (sidebar) sidebar.classList.remove('-translate-x-[120%]');
            if (backdrop) backdrop.classList.remove('hidden');
        }

        function closeClientSidebar() {
            const sidebar = document.getElementById('clientSidebar');
            const backdrop = document.getElementById('clientSidebarBackdrop');
            if (sidebar) sidebar.classList.add('-translate-x-[120%]');
            if (backdrop) backdrop.classList.add('hidden');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeClientSidebar();
            }
        });

        lucide.createIcons();
    </script>
</body>

</html>
