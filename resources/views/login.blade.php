<!DOCTYPE html>
<html lang="en" style="color-scheme: dark;">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Desk - Portal Login</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=3">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Inter', 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #0E1B22 0%, #12232D 48%, #162B36 100%);
        }
        h1, h2, h3 {
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        @keyframes nxAuroraOne {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
                opacity: 0.85;
            }
            33% {
                transform: translate3d(55px, 32px, 0) scale(1.09);
                opacity: 1;
            }
            66% {
                transform: translate3d(-24px, 46px, 0) scale(0.96);
                opacity: 0.9;
            }
        }
        @keyframes nxAuroraTwo {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
                opacity: 0.8;
            }
            40% {
                transform: translate3d(-50px, 28px, 0) scale(1.08);
                opacity: 0.95;
            }
            75% {
                transform: translate3d(28px, -30px, 0) scale(0.97);
                opacity: 0.85;
            }
        }
        @keyframes nxAuroraThree {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
                opacity: 0.75;
            }
            50% {
                transform: translate3d(38px, -36px, 0) scale(1.1);
                opacity: 0.95;
            }
        }
        @keyframes nxCardReveal {
            from {
                opacity: 0;
                transform: translateY(10px) scale(0.99);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .nx-aurora-1 {
            animation: nxAuroraOne 18s ease-in-out infinite;
            will-change: transform, opacity;
        }
        .nx-aurora-2 {
            animation: nxAuroraTwo 22s ease-in-out infinite;
            will-change: transform, opacity;
        }
        .nx-aurora-3 {
            animation: nxAuroraThree 24s ease-in-out infinite;
            will-change: transform, opacity;
        }
        .nx-login-card {
            animation: nxCardReveal 380ms cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        @media (prefers-reduced-motion: reduce) {
            .nx-aurora-1, .nx-aurora-2, .nx-aurora-3, .nx-login-card {
                animation: none !important;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-[#101E25] text-[#E2ECEF] antialiased selection:bg-teal-400/25 selection:text-white flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Layer 1: Slow-Drifting Petrol-Teal, Deep Cyan & Brushed-Silver Aurora Orbs -->
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden" aria-hidden="true">
        <div class="nx-aurora-1 absolute -top-32 -left-24 w-[44rem] h-[44rem] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(45, 212, 191, 0.22) 0%, rgba(13, 148, 136, 0.08) 46%, transparent 72%);"></div>
        <div class="nx-aurora-2 absolute -top-24 -right-20 w-[40rem] h-[40rem] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(203, 213, 225, 0.16) 0%, rgba(56, 189, 248, 0.08) 48%, transparent 72%);"></div>
        <div class="nx-aurora-3 absolute -bottom-36 left-1/4 w-[46rem] h-[34rem] rounded-full blur-3xl" style="background: radial-gradient(circle, rgba(6, 182, 212, 0.17) 0%, rgba(20, 184, 166, 0.06) 50%, transparent 74%);"></div>
    </div>

    <!-- Layer 2: Subtle Interconnected Silver-Teal Network Mesh Canvas -->
    <canvas id="nxNetworkCanvas" class="fixed inset-0 z-0 pointer-events-none opacity-[0.18]" aria-hidden="true"></canvas>

    <!-- Centered Frosted Dusk Petrol-Glass Auth Card -->
    <div class="nx-login-card relative z-10 w-full max-w-md bg-[#162933]/72 backdrop-blur-2xl border border-white/15 ring-1 ring-inset ring-white/[0.08] rounded-2xl p-8 shadow-[0_24px_70px_rgba(0,0,0,0.45)]">
        <div class="text-center mb-7">
            <div class="inline-flex items-center justify-center gap-3.5 mb-4">
                @include('partials.nx-logo', ['class' => 'w-12 h-12 drop-shadow-[0_10px_24px_rgba(20,184,166,0.28)]'])
                <div class="text-left leading-tight">
                    <span class="block text-xl font-extrabold tracking-tight text-[#F8FAFC]">Nexus Desk</span>
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-teal-300 mt-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#5EEAD4]"></span>
                        Enterprise ITSM &amp; CMDB
                    </span>
                </div>
            </div>

            <h1 class="text-2xl font-bold text-[#F8FAFC] tracking-tight">Sign in to Nexus Desk</h1>
            <p class="text-sm text-[#94AEB8] mt-1">Authenticate with your organization credentials</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 p-3.5 rounded-xl bg-rose-400/14 border border-rose-400/30 text-rose-300 text-sm flex items-center gap-2.5">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-2">Email Address</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    required
                    placeholder="e.g., yourname@organization.com"
                    value="{{ old('email') }}"
                    class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl px-4 py-3 text-sm text-slate-100 placeholder:text-slate-400/75 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                >
                <span class="text-xs text-[#94AEB8] mt-1.5 block">Enter the registered email provided by your IT department.</span>
            </div>

            <!-- Password Field with Pre-Rendered Lucide Eye Toggle -->
            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[#94AEB8] mb-2">Password</label>
                <div class="relative">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        required
                        placeholder="Enter your password"
                        class="w-full bg-[#0F1F27]/90 border border-white/15 rounded-xl pl-4 pr-11 py-3 text-sm text-slate-100 placeholder:text-slate-400/75 focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20 transition"
                    >

                    <button
                        type="button"
                        id="passwordToggleBtn"
                        onclick="togglePassword()"
                        aria-label="Toggle password visibility"
                        class="absolute right-3 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-[#94AEB8] hover:text-teal-200 hover:bg-white/[0.07] transition focus:outline-none focus:ring-2 focus:ring-teal-400/30 cursor-pointer"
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
                class="w-full bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-[#071A1E] font-semibold py-3 rounded-xl text-sm shadow-lg shadow-teal-950/30 transition-all duration-200 hover:-translate-y-[1px] active:translate-y-0 cursor-pointer flex items-center justify-center gap-2"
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

        // Lightweight 60fps Silver-Teal Enterprise Network Flow (respects prefers-reduced-motion)
        (function initNexusNetworkCanvas() {
            const canvas = document.getElementById('nxNetworkCanvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            if (!ctx) return;

            const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let width = 0;
            let height = 0;
            let nodes = [];
            let rafId = null;

            function resize() {
                const dpr = Math.min(window.devicePixelRatio || 1, 2);
                width = window.innerWidth;
                height = window.innerHeight;
                canvas.width = Math.floor(width * dpr);
                canvas.height = Math.floor(height * dpr);
                canvas.style.width = width + 'px';
                canvas.style.height = height + 'px';
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

                const count = Math.max(22, Math.min(44, Math.floor((width * height) / 36000)));
                nodes = [];
                for (let i = 0; i < count; i++) {
                    nodes.push({
                        x: Math.random() * width,
                        y: Math.random() * height,
                        vx: (Math.random() - 0.5) * 0.28,
                        vy: (Math.random() - 0.5) * 0.28,
                        r: 1.3 + Math.random() * 1.5,
                        teal: i % 3 === 0
                    });
                }
            }

            function drawFrame(stepPositions) {
                ctx.clearRect(0, 0, width, height);
                const maxDist = 175;

                for (let i = 0; i < nodes.length; i++) {
                    const a = nodes[i];
                    if (stepPositions) {
                        a.x += a.vx;
                        a.y += a.vy;
                        if (a.x < -20) a.x = width + 20;
                        if (a.x > width + 20) a.x = -20;
                        if (a.y < -20) a.y = height + 20;
                        if (a.y > height + 20) a.y = -20;
                    }

                    for (let j = i + 1; j < nodes.length; j++) {
                        const b = nodes[j];
                        const dx = a.x - b.x;
                        const dy = a.y - b.y;
                        const distSq = dx * dx + dy * dy;
                        if (distSq < maxDist * maxDist) {
                            const alpha = (1 - Math.sqrt(distSq) / maxDist) * 0.55;
                            ctx.strokeStyle = (a.teal || b.teal)
                                ? 'rgba(94, 234, 212, ' + alpha.toFixed(3) + ')'
                                : 'rgba(226, 232, 240, ' + (alpha * 0.8).toFixed(3) + ')';
                            ctx.lineWidth = 0.85;
                            ctx.beginPath();
                            ctx.moveTo(a.x, a.y);
                            ctx.lineTo(b.x, b.y);
                            ctx.stroke();
                        }
                    }
                }

                for (let i = 0; i < nodes.length; i++) {
                    const n = nodes[i];
                    ctx.fillStyle = n.teal ? 'rgba(94, 234, 212, 0.85)' : 'rgba(226, 232, 240, 0.72)';
                    ctx.beginPath();
                    ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
                    ctx.fill();
                }
            }

            function tick() {
                if (!document.hidden) {
                    drawFrame(true);
                }
                rafId = window.requestAnimationFrame(tick);
            }

            resize();
            window.addEventListener('resize', function () {
                resize();
                if (reduceMotion) drawFrame(false);
            });

            if (reduceMotion) {
                drawFrame(false);
            } else {
                tick();
            }
        })();
    </script>
</body>

</html>
