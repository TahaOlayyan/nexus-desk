<!DOCTYPE html>
<html lang="en" style="color-scheme: dark;">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Desk - Portal Login</title>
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
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        .font-mono {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;
        }
    </style>
</head>

<body class="min-h-screen bg-[#061116] text-[#E2E8F0] antialiased selection:bg-teal-500/30 selection:text-teal-100 flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Living Petrol Ambient Mesh -->
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden" aria-hidden="true">
        <div class="absolute -top-32 -left-24 w-[44rem] h-[44rem] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(20, 184, 166, 0.16) 0%, rgba(13, 74, 84, 0.07) 48%, transparent 72%);"></div>
        <div class="absolute -top-20 right-0 w-[38rem] h-[38rem] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(148, 163, 184, 0.09) 0%, rgba(56, 189, 248, 0.05) 45%, transparent 72%);"></div>
        <div class="absolute -bottom-32 left-1/3 w-[44rem] h-[30rem] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(13, 74, 84, 0.14) 0%, transparent 70%);"></div>
    </div>

    <!-- Centered Frosted Petrol-Glass Auth Card -->
    <div class="relative z-10 w-full max-w-md bg-[#0B1C23]/75 backdrop-blur-2xl border border-slate-200/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl p-8 shadow-2xl">
        <div class="text-center mb-7">
            <div class="inline-flex items-center justify-center gap-3.5 mb-4">
                <svg class="w-12 h-12 shrink-0 drop-shadow-[0_10px_24px_rgba(20,184,166,0.28)]" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <defs>
                        <linearGradient id="nx-bg-login" x1="4" y1="4" x2="60" y2="60" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#08242C"/>
                            <stop offset="52%" stop-color="#0D4A54"/>
                            <stop offset="100%" stop-color="#14B8A6"/>
                        </linearGradient>
                        <linearGradient id="nx-sheen-login" x1="32" y1="2" x2="32" y2="34" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#F8FAFC" stop-opacity="0.20"/>
                            <stop offset="100%" stop-color="#F8FAFC" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <rect x="2" y="2" width="60" height="60" rx="16" fill="url(#nx-bg-login)"/>
                    <path d="M18 3.5H46C53.732 3.5 60 9.768 60 17.5V27C48 31.5 16 31.5 4 27V17.5C4 9.768 10.268 3.5 18 3.5Z" fill="url(#nx-sheen-login)"/>
                    <rect x="2.75" y="2.75" width="58.5" height="58.5" rx="15.25" stroke="#E2E8F0" stroke-opacity="0.24" stroke-width="1.5"/>
                    <path d="M11 45V19H16.4L25 34.8V19H30V45H24.6L16 29.2V45H11Z" fill="#F8FAFC"/>
                    <path d="M34 19H39.8L43.5 26.3L47.2 19H53L46.4 32L53 45H47.2L43.5 37.7L39.8 45H34L40.6 32L34 19Z" fill="#5EEAD4"/>
                </svg>
                <div class="text-left">
                    <span class="block text-xl font-extrabold tracking-tight text-[#F8FAFC] leading-none">Nexus Desk</span>
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-teal-300 mt-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-teal-400"></span>
                        Enterprise ITSM &amp; CMDB
                    </span>
                </div>
            </div>

            <h1 class="text-2xl font-bold text-[#F8FAFC] tracking-tight">Sign in to Nexus Desk</h1>
            <p class="text-sm text-[#94A3B8] mt-1">Authenticate with your organization credentials</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 p-3.5 rounded-xl bg-rose-500/15 border border-rose-400/30 text-rose-300 text-sm flex items-center gap-2.5">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 text-rose-300"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-2">Email Address</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    required
                    placeholder="e.g., yourname@organization.com"
                    value="{{ old('email') }}"
                    class="w-full bg-[#061015] border border-slate-300/15 rounded-xl px-4 py-3 text-sm text-[#F1F5F9] placeholder:text-slate-500 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
                <span class="text-xs text-[#94A3B8] mt-1.5 block">Enter the registered email provided by your IT department.</span>
            </div>

            <!-- Password Field with Mandatory Pre-Rendered Lucide Eye Toggle -->
            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-2">Password</label>
                <div class="relative">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        required
                        placeholder="Enter your password"
                        class="w-full bg-[#061015] border border-slate-300/15 rounded-xl pl-4 pr-11 py-3 text-sm text-[#F1F5F9] placeholder:text-slate-500 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >

                    <button
                        type="button"
                        id="passwordToggleBtn"
                        onclick="togglePassword()"
                        aria-label="Toggle password visibility"
                        class="absolute right-3 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-slate-400 hover:text-teal-300 hover:bg-white/[0.05] transition focus:outline-none focus:ring-2 focus:ring-teal-400/30 cursor-pointer"
                    >
                        <i data-lucide="eye" id="passwordEyeIcon" class="w-4 h-4"></i>
                        <i data-lucide="eye-off" id="passwordEyeOffIcon" class="w-4 h-4 hidden"></i>
                    </button>
                </div>

                @error('password')
                    <p class="text-rose-300 text-xs mt-2 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-500 hover:to-emerald-500 text-white font-semibold py-3 rounded-xl text-sm transition shadow-lg shadow-teal-950/50 border border-teal-400/25 cursor-pointer flex items-center justify-center gap-2"
            >
                <span>Sign In</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </form>
    </div>

    <script>
        lucide.createIcons();

        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('passwordEyeIcon');
            const eyeOffIcon = document.getElementById('passwordEyeOffIcon');

            if (!passwordInput) return;

            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';

            if (eyeIcon && eyeOffIcon) {
                eyeIcon.classList.toggle('hidden', isHidden);
                eyeOffIcon.classList.toggle('hidden', !isHidden);
            }
        }
    </script>
</body>

</html>
