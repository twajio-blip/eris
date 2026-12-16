<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ERIS — Account')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes authMeshDriftA {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
                opacity: 0.55;
            }
            50% {
                transform: translate3d(32px, 24px, 0) scale(1.12);
                opacity: 0.78;
            }
        }

        @keyframes authMeshDriftB {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
                opacity: 0.45;
            }
            50% {
                transform: translate3d(-28px, -22px, 0) scale(1.1);
                opacity: 0.7;
            }
        }

        @keyframes authGridSweep {
            0% {
                transform: translate3d(-60%, -60%, 0) rotate(25deg);
                opacity: 0;
            }
            20% {
                opacity: 0.55;
            }
            80% {
                opacity: 0.55;
            }
            100% {
                transform: translate3d(140%, 140%, 0) rotate(25deg);
                opacity: 0;
            }
        }

        @keyframes authBokehRise {
            0% {
                transform: translate3d(0, 24px, 0) scale(0.92);
                opacity: 0;
            }
            20% {
                opacity: 0.38;
            }
            80% {
                opacity: 0.32;
            }
            100% {
                transform: translate3d(26px, -110px, 0) scale(1.08);
                opacity: 0;
            }
        }

        @keyframes authWaveFloatA {
            0%, 100% {
                transform: translate3d(0, 0, 0) scaleY(1);
            }
            50% {
                transform: translate3d(-3%, 14px, 0) scaleY(1.08);
            }
        }

        @keyframes authWaveFloatB {
            0%, 100% {
                transform: translate3d(0, 0, 0) scaleY(1);
            }
            50% {
                transform: translate3d(3%, -16px, 0) scaleY(0.94);
            }
        }

        @keyframes authHexDrift {
            0% {
                transform: translate3d(0, 30px, 0) rotate(0deg) scale(0.9);
                opacity: 0;
            }
            18% {
                opacity: 0.45;
            }
            82% {
                opacity: 0.35;
            }
            100% {
                transform: translate3d(34px, -160px, 0) rotate(32deg) scale(1.08);
                opacity: 0;
            }
        }

        .auth-mesh-a {
            animation: authMeshDriftA 14s ease-in-out infinite;
        }

        .auth-mesh-b {
            animation: authMeshDriftB 18s ease-in-out infinite;
        }

        .auth-bokeh {
            animation: authBokehRise 12s linear infinite;
        }

        .auth-wave-a {
            animation: authWaveFloatA 10s ease-in-out infinite;
        }

        .auth-wave-b {
            animation: authWaveFloatB 13s ease-in-out infinite;
        }

        .auth-hex {
            clip-path: polygon(50% 0%, 93% 25%, 93% 75%, 50% 100%, 7% 75%, 7% 25%);
            animation: authHexDrift 15s linear infinite;
        }

        @media (prefers-reduced-motion: reduce) {
            .auth-mesh-a,
            .auth-mesh-b,
            .auth-bokeh,
            .auth-wave-a,
            .auth-wave-b,
            .auth-hex {
                animation: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen bg-[#f4f7fc] text-ink antialiased">
    <div class="flex min-h-screen w-full flex-col lg:h-screen lg:flex-row lg:overflow-hidden">

        {{-- Left Brand & Ambient Animated Panel (Desktop) --}}
        <aside id="authHeroPanel" class="relative hidden flex-col justify-between overflow-hidden bg-[#07152e] p-8 text-white lg:flex lg:w-[44%] xl:w-[42%]">
            {{-- Animated Mesh Gradient Waves --}}
            <div id="authBrandBg" class="pointer-events-none absolute inset-0 bg-[linear-gradient(155deg,#07142c_0%,#0e2d68_52%,#1454c4_100%)] transition-opacity duration-500"></div>
            <div id="authBrandBgCompany" class="pointer-events-none absolute inset-0 bg-[linear-gradient(155deg,#1a103d_0%,#3b2899_52%,#6d28d9_100%)] opacity-0 transition-opacity duration-500"></div>

            {{-- Interactive Cursor Spotlight --}}
            <div id="authMouseGlow"
                 class="pointer-events-none absolute -left-44 -top-44 h-88 w-88 rounded-full bg-[radial-gradient(circle,rgba(94,224,255,0.22)_0%,rgba(56,189,248,0.08)_42%,transparent_72%)] opacity-0 blur-xl transition-opacity duration-300 will-change-transform"></div>

            <div class="pointer-events-none absolute inset-0 will-change-transform" data-parallax-depth="18">
                <div class="auth-mesh-a absolute -left-24 -top-24 h-96 w-96 rounded-full bg-[radial-gradient(circle,rgba(37,99,235,0.55)_0%,transparent_70%)] blur-2xl"></div>
            </div>
            <div class="pointer-events-none absolute inset-0 will-change-transform" data-parallax-depth="-24">
                <div class="auth-mesh-b absolute -bottom-24 -right-16 h-[28rem] w-[28rem] rounded-full bg-[radial-gradient(circle,rgba(94,224,255,0.34)_0%,rgba(23,105,232,0.22)_45%,transparent_72%)] blur-3xl"></div>
            </div>

            {{-- Flowing Translucent Cyan/Cobalt Silk Waves (SVG) --}}
            <div class="pointer-events-none absolute inset-0 will-change-transform" data-parallax-depth="26">
                <svg class="auth-wave-a absolute -bottom-12 -left-16 h-[78%] w-[135%] opacity-75"
                     viewBox="0 0 900 500" fill="none" preserveAspectRatio="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="erisWaveGrad1" x1="0%" y1="100%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="#1d4ed8" stop-opacity="0.15"/>
                            <stop offset="45%" stop-color="#2563eb" stop-opacity="0.48"/>
                            <stop offset="80%" stop-color="#38bdf8" stop-opacity="0.55"/>
                            <stop offset="100%" stop-color="#67e8f9" stop-opacity="0.2"/>
                        </linearGradient>
                        <linearGradient id="erisWaveGrad2" x1="0%" y1="100%" x2="100%" y2="10%">
                            <stop offset="0%" stop-color="#0ea5e9" stop-opacity="0.1"/>
                            <stop offset="50%" stop-color="#38bdf8" stop-opacity="0.4"/>
                            <stop offset="100%" stop-color="#818cf8" stop-opacity="0.15"/>
                        </linearGradient>
                    </defs>
                    <path d="M-40,390 C140,260 280,450 480,310 C670,175 760,260 940,110 L940,520 L-40,520 Z"
                          fill="url(#erisWaveGrad1)"/>
                    <path d="M-40,430 C160,315 310,475 510,340 C690,220 790,300 940,155 L940,520 L-40,520 Z"
                          fill="url(#erisWaveGrad2)"/>
                </svg>
            </div>

            <div class="pointer-events-none absolute inset-0 will-change-transform" data-parallax-depth="-18">
                <svg class="auth-wave-b absolute -bottom-8 -left-10 h-[72%] w-[130%] opacity-65 mix-blend-screen"
                     viewBox="0 0 900 500" fill="none" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M-40,360 C180,440 330,210 530,295 C710,370 800,145 940,95"
                          stroke="rgba(103,232,249,0.45)" stroke-width="2.5" stroke-linecap="round"/>
                    <path d="M-40,405 C190,465 350,255 550,330 C725,395 815,190 940,145"
                          stroke="rgba(56,189,248,0.3)" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </div>

            {{-- Floating Hexagonal Geometric Bokeh & Light Orbs --}}
            <div class="pointer-events-none absolute inset-0 overflow-hidden will-change-transform" data-parallax-depth="36">
                <span class="auth-hex absolute bottom-[18%] left-[12%] h-7 w-7 bg-cyan-300/25 backdrop-blur-[2px]" style="animation-delay: 0s;"></span>
                <span class="auth-hex absolute bottom-[26%] left-[72%] h-9 w-9 bg-sky-200/20 backdrop-blur-[2px]" style="animation-delay: 3s; animation-duration: 17s;"></span>
                <span class="auth-hex absolute bottom-[8%] left-[52%] h-5 w-5 bg-cyan-200/30" style="animation-delay: 6s; animation-duration: 13s;"></span>
                <span class="auth-hex absolute bottom-[40%] left-[84%] h-6 w-6 bg-blue-200/25" style="animation-delay: 9s; animation-duration: 16s;"></span>
                <span class="auth-bokeh absolute bottom-[12%] left-[22%] h-3 w-3 rounded-full bg-cyan-300/35 blur-[1px]" style="animation-delay: 0.5s;"></span>
                <span class="auth-bokeh absolute bottom-[22%] left-[64%] h-4 w-4 rounded-full bg-blue-300/30 blur-[2px]" style="animation-delay: 2.5s; animation-duration: 14s;"></span>
                <span class="auth-bokeh absolute bottom-[10%] left-[40%] h-2.5 w-2.5 rounded-full bg-white/30 blur-[1px]" style="animation-delay: 5s; animation-duration: 11s;"></span>
                <span class="auth-bokeh absolute bottom-[34%] left-[78%] h-5 w-5 rounded-full bg-cyan-200/25 blur-[2px]" style="animation-delay: 7s; animation-duration: 15s;"></span>
                <span class="auth-bokeh absolute bottom-[18%] left-[30%] h-3.5 w-3.5 rounded-full bg-sky-200/25 blur-[1px]" style="animation-delay: 4s; animation-duration: 13s;"></span>
            </div>

            {{-- Top-Left Clickable Logo -> Home (Static & Crisp) --}}
            <div class="relative z-10">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 transition opacity-95 hover:opacity-100">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-white text-lg text-brand shadow-lg shadow-black/20">
                        <i class="fa-solid fa-bolt"></i>
                    </span>
                    <span class="font-head text-[22px] font-extrabold leading-none tracking-tight text-white">
                        eris<span class="text-[#5ee0ff]">jobs</span>
                        <small class="mt-1 block font-sans text-[8px] font-bold tracking-[1.6px] text-slate-300">
                            CV ADVERTISING
                        </small>
                    </span>
                </a>
            </div>

            {{-- Static Foreground Copy & 3 Circular Icon Feature Rows --}}
            <div class="relative z-10 my-auto py-8">
                <h2 class="font-head text-3xl font-extrabold leading-tight tracking-tight text-white xl:text-4xl">
                    @yield('auth_hero_title', 'Start your career journey today.')
                </h2>
                <p class="mt-3 max-w-md text-sm leading-relaxed text-blue-100/90">
                    @yield('auth_hero_subtitle', 'Connect with verified employers, build your candidate profile, and track every application in one place.')
                </p>

                <ul class="mt-8 space-y-4">
                    <li class="flex items-center gap-3.5">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full border border-white/20 bg-white/10 text-sm text-[#5ee0ff]">
                            <i class="fa-solid fa-briefcase"></i>
                        </span>
                        <div>
                            <div class="text-sm font-bold text-white">10,000+ Active Jobs</div>
                            <div class="text-xs text-blue-200/85">Verified vacancies across top hiring companies</div>
                        </div>
                    </li>
                    <li class="flex items-center gap-3.5">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full border border-white/20 bg-white/10 text-sm text-[#5ee0ff]">
                            <i class="fa-solid fa-file-lines"></i>
                        </span>
                        <div>
                            <div class="text-sm font-bold text-white">Smart Profile &amp; CV Builder</div>
                            <div class="text-xs text-blue-200/85">Complete your profile once and apply in seconds</div>
                        </div>
                    </li>
                    <li class="flex items-center gap-3.5">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full border border-white/20 bg-white/10 text-sm text-[#5ee0ff]">
                            <i class="fa-solid fa-users"></i>
                        </span>
                        <div>
                            <div class="text-sm font-bold text-white">Trusted by 50K+ Users</div>
                            <div class="text-xs text-blue-200/85">Real-time status tracking for candidates &amp; employers</div>
                        </div>
                    </li>
                </ul>
            </div>

            {{-- Bottom Copyright (Static & Crisp) --}}
            <div class="relative z-10 text-xs text-blue-200/75">
                &copy; {{ date('Y') }} ERIS — CV Advertising. All rights reserved.
            </div>
        </aside>

        {{-- Right Form Panel --}}
        <main class="flex flex-1 flex-col bg-[#f4f7fc] px-4 py-4 sm:px-8 lg:overflow-y-auto lg:px-10 lg:py-4">
            {{-- Mobile Logo -> Home --}}
            <div class="mb-6 flex items-center justify-between lg:hidden">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-linear-to-br from-[#267df3] to-[#0753c9] text-base text-white shadow-md shadow-brand/20">
                        <i class="fa-solid fa-bolt"></i>
                    </span>
                    <span class="font-head text-[20px] font-extrabold leading-none tracking-tight text-[#152b4b]">
                        eris<span class="text-brand">jobs</span>
                        <small class="mt-0.5 block font-sans text-[7px] font-bold tracking-[1.5px] text-[#7b8aa2]">
                            CV ADVERTISING
                        </small>
                    </span>
                </a>
            </div>

            <div class="my-auto w-full">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        (() => {
            const panel = document.getElementById('authHeroPanel');
            if (!panel || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            const layers = Array.from(panel.querySelectorAll('[data-parallax-depth]')).map(el => ({
                el,
                depth: parseFloat(el.dataset.parallaxDepth) || 0,
            }));
            const glow = document.getElementById('authMouseGlow');

            let targetX = 0;
            let targetY = 0;
            let currentX = 0;
            let currentY = 0;
            let rafId = null;

            function animate() {
                currentX += (targetX - currentX) * 0.08;
                currentY += (targetY - currentY) * 0.08;

                for (const layer of layers) {
                    const tx = (currentX * layer.depth).toFixed(2);
                    const ty = (currentY * layer.depth).toFixed(2);
                    layer.el.style.transform = `translate3d(${tx}px, ${ty}px, 0)`;
                }

                if (Math.abs(targetX - currentX) > 0.001 || Math.abs(targetY - currentY) > 0.001) {
                    rafId = requestAnimationFrame(animate);
                } else {
                    rafId = null;
                }
            }

            function schedule() {
                if (!rafId) {
                    rafId = requestAnimationFrame(animate);
                }
            }

            window.addEventListener('mousemove', (e) => {
                targetX = (e.clientX / window.innerWidth) - 0.5;
                targetY = (e.clientY / window.innerHeight) - 0.5;
                schedule();

                if (glow) {
                    const rect = panel.getBoundingClientRect();
                    if (
                        e.clientX >= rect.left &&
                        e.clientX <= rect.right &&
                        e.clientY >= rect.top &&
                        e.clientY <= rect.bottom
                    ) {
                        glow.style.opacity = '1';
                        glow.style.transform = `translate3d(${e.clientX - rect.left}px, ${e.clientY - rect.top}px, 0)`;
                    } else {
                        glow.style.opacity = '0';
                    }
                }
            }, { passive: true });

            document.addEventListener('mouseleave', () => {
                targetX = 0;
                targetY = 0;
                if (glow) {
                    glow.style.opacity = '0';
                }
                schedule();
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
