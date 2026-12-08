<!DOCTYPE html>
<html lang="en" style="color-scheme: dark;">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Desk — 403 Access Restricted</title>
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
        }
        h1, h2, h3 {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        }
        .font-mono {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;
        }
        @keyframes nxFadeUp {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .nx-fade-up {
            animation: nxFadeUp 320ms cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        @media (prefers-reduced-motion: reduce) {
            .nx-fade-up { animation: none !important; }
        }
    </style>
</head>

<body class="bg-[#101E25] text-[#E2ECEF] min-h-screen antialiased selection:bg-teal-400/25 selection:text-white flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Subtle Dusk Petrol Ambient Orbs -->
    <div class="fixed inset-0 -z-10 pointer-events-none overflow-hidden" aria-hidden="true">
        <div class="absolute -top-28 -left-24 w-[40rem] h-[40rem] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(45, 212, 191, 0.14) 0%, rgba(20, 184, 166, 0.05) 48%, transparent 72%);"></div>
        <div class="absolute -bottom-24 right-0 w-[36rem] h-[36rem] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(203, 213, 225, 0.11) 0%, rgba(56, 189, 248, 0.05) 48%, transparent 72%);"></div>
    </div>

    <!-- Frosted Dusk Petrol-Glass Error Card -->
    <main class="nx-fade-up relative z-10 w-full max-w-md bg-[#172B35]/82 backdrop-blur-2xl border border-white/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl p-8 shadow-[0_24px_64px_rgba(0,0,0,0.45)] text-center">
        <div class="flex items-center justify-center gap-3 mb-6">
            @include('partials.nx-logo', ['class' => 'w-10 h-10 drop-shadow-[0_6px_16px_rgba(20,184,166,0.24)]'])
            <div class="text-left leading-tight">
                <div class="text-base font-bold tracking-tight text-[#F8FAFC]">Nexus Desk</div>
                <div class="text-[11px] font-medium text-[#94AEB8]">Role-Based Access Guard</div>
            </div>
        </div>

        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-rose-400/14 text-rose-300 border border-rose-400/30 font-mono tabular-nums text-xs font-semibold mb-4">
            <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
            <span>HTTP 403 &bull; FORBIDDEN</span>
        </div>

        <h1 class="text-xl font-bold text-[#F8FAFC] tracking-tight">Access Restricted</h1>
        <p class="text-sm text-[#94AEB8] mt-2 leading-relaxed">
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

        <div class="mt-7 pt-5 border-t border-white/10 flex items-center justify-center gap-3">
            <a
                href="{{ $returnUrl }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs font-semibold bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] shadow-lg shadow-teal-950/30 transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0"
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
