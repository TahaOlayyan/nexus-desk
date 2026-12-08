<!DOCTYPE html>
<html lang="en" style="color-scheme: dark;">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Desk — 403 Access Restricted</title>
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
        h1, h2, h3 {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        }
        .font-mono {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;
        }
    </style>
</head>

<body class="bg-[#061116] text-[#E2E8F0] min-h-screen antialiased selection:bg-teal-500/30 selection:text-teal-100 flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Living Petrol Ambient Mesh -->
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden" aria-hidden="true">
        <div class="absolute -top-32 -left-24 w-[38rem] h-[38rem] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(20, 184, 166, 0.16) 0%, rgba(13, 74, 84, 0.06) 48%, transparent 72%);"></div>
        <div class="absolute -bottom-24 right-0 w-[34rem] h-[34rem] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(148, 163, 184, 0.09) 0%, rgba(20, 184, 166, 0.05) 48%, transparent 72%);"></div>
    </div>

    <!-- Frosted Petrol-Glass Error Card -->
    <main class="relative z-10 w-full max-w-md bg-[#0B1C23]/80 backdrop-blur-2xl border border-slate-200/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl p-8 shadow-[0_24px_64px_rgba(0,0,0,0.55)] text-center">
        <div class="flex items-center justify-center gap-3 mb-6">
            <svg class="w-10 h-10 shrink-0 drop-shadow-[0_6px_16px_rgba(20,184,166,0.25)]" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <linearGradient id="nx-bg-403" x1="4" y1="4" x2="60" y2="60" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#08242C"/>
                        <stop offset="52%" stop-color="#0D4A54"/>
                        <stop offset="100%" stop-color="#14B8A6"/>
                    </linearGradient>
                    <linearGradient id="nx-sheen-403" x1="32" y1="2" x2="32" y2="34" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#F8FAFC" stop-opacity="0.20"/>
                        <stop offset="100%" stop-color="#F8FAFC" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <rect x="2" y="2" width="60" height="60" rx="16" fill="url(#nx-bg-403)"/>
                <path d="M18 3.5H46C53.732 3.5 60 9.768 60 17.5V27C48 31.5 16 31.5 4 27V17.5C4 9.768 10.268 3.5 18 3.5Z" fill="url(#nx-sheen-403)"/>
                <rect x="2.75" y="2.75" width="58.5" height="58.5" rx="15.25" stroke="#E2E8F0" stroke-opacity="0.24" stroke-width="1.5"/>
                <path d="M11 45V19H16.4L25 34.8V19H30V45H24.6L16 29.2V45H11Z" fill="#F8FAFC"/>
                <path d="M34 19H39.8L43.5 26.3L47.2 19H53L46.4 32L53 45H47.2L43.5 37.7L39.8 45H34L40.6 32L34 19Z" fill="#5EEAD4"/>
            </svg>
            <div class="text-left">
                <div class="text-base font-bold tracking-tight text-[#F8FAFC]">Nexus Desk</div>
                <div class="text-[11px] font-semibold text-[#94A3B8]">Zero-Trust RBAC Guard</div>
            </div>
        </div>

        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-rose-500/15 text-rose-300 border border-rose-400/30 font-mono tabular-nums text-xs font-semibold mb-4">
            <i data-lucide="shield-off" class="w-3.5 h-3.5"></i>
            <span>HTTP 403 &bull; FORBIDDEN</span>
        </div>

        <h1 class="text-xl font-bold text-[#F8FAFC] tracking-tight">Access Restricted</h1>
        <p class="text-sm text-[#94A3B8] mt-2 leading-relaxed">
            {{ isset($exception) && $exception->getMessage() ? $exception->getMessage() : 'Your current account role does not have permission to access this portal segment.' }}
        </p>

        @php
            $returnUrl = route('login');
            if (Auth::check()) {
                $returnUrl = match (Auth::user()->role) {
                    'admin' => route('admin.dashboard'),
                    'tech'  => route('tech.workspace'),
                    default => route('client.dashboard'),
                };
            }
        @endphp

        <div class="mt-7 pt-5 border-t border-slate-200/10 flex items-center justify-center gap-3">
            <a
                href="{{ $returnUrl }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs font-semibold bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-500 hover:to-emerald-500 text-white shadow-lg shadow-teal-950/50 border border-teal-400/25 transition"
            >
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>{{ Auth::check() ? 'Return to My Portal' : 'Back to Login' }}</span>
            </a>
        </div>
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>
