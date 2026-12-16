@php
    $statCards = [
        [
            'value' => (int) ($stats['jobs'] ?? 0),
            'label' => 'Active Job Vacancies',
            'icon' => 'fa-solid fa-briefcase',
            'href' => route('jobs.index'),
            'border' => 'border-blue-200/80 hover:border-blue-400',
            'glow' => 'hover:shadow-[0_18px_40px_rgba(37,99,235,0.12)]',
            'iconBox' => 'border-blue-200 bg-blue-50 text-blue-600 shadow-[0_6px_18px_rgba(37,99,235,0.14)]',
            'bottomLine' => 'from-transparent via-blue-500/80 to-transparent',
            'ambient' => 'from-blue-50/70',
        ],
        [
            'value' => (int) ($stats['companies'] ?? 0),
            'label' => 'Hiring Companies',
            'icon' => 'fa-solid fa-building',
            'href' => route('companies.index'),
            'border' => 'border-violet-200/80 hover:border-violet-400',
            'glow' => 'hover:shadow-[0_18px_40px_rgba(124,58,237,0.12)]',
            'iconBox' => 'border-violet-200 bg-violet-50 text-violet-600 shadow-[0_6px_18px_rgba(124,58,237,0.14)]',
            'bottomLine' => 'from-transparent via-violet-500/80 to-transparent',
            'ambient' => 'from-violet-50/70',
        ],
        [
            'value' => (int) ($stats['categories'] ?? 0),
            'label' => 'Job Categories',
            'icon' => 'fa-solid fa-layer-group',
            'href' => route('jobs.index'),
            'border' => 'border-cyan-200/80 hover:border-cyan-400',
            'glow' => 'hover:shadow-[0_18px_40px_rgba(8,145,178,0.12)]',
            'iconBox' => 'border-cyan-200 bg-cyan-50 text-cyan-600 shadow-[0_6px_18px_rgba(8,145,178,0.14)]',
            'bottomLine' => 'from-transparent via-cyan-500/80 to-transparent',
            'ambient' => 'from-cyan-50/70',
        ],
        [
            'value' => (int) ($stats['applicants'] ?? 0),
            'label' => 'Registered Applicants',
            'icon' => 'fa-solid fa-users',
            'href' => route('register', ['role' => 'applicant']),
            'border' => 'border-sky-200/80 hover:border-sky-400',
            'glow' => 'hover:shadow-[0_18px_40px_rgba(2,132,199,0.12)]',
            'iconBox' => 'border-sky-200 bg-sky-50 text-sky-600 shadow-[0_6px_18px_rgba(2,132,199,0.14)]',
            'bottomLine' => 'from-transparent via-sky-500/80 to-transparent',
            'ambient' => 'from-sky-50/70',
        ],
    ];
@endphp

<section id="ecosystemStats" class="relative overflow-hidden border-b border-[#edf1f6] bg-white py-14 sm:py-16">
    {{-- Subtle architectural grid & soft pastel glows --}}
    <div aria-hidden="true"
         class="pointer-events-none absolute inset-0 [background-image:linear-gradient(to_right,rgba(23,105,232,0.035)_1px,transparent_1px),linear-gradient(to_bottom,rgba(23,105,232,0.035)_1px,transparent_1px)] [background-size:48px_48px]"></div>
    <div aria-hidden="true"
         class="pointer-events-none absolute -left-24 -top-20 h-72 w-72 rounded-full bg-[radial-gradient(circle,rgba(56,189,248,0.10)_0%,transparent_70%)] blur-2xl"></div>
    <div aria-hidden="true"
         class="pointer-events-none absolute -bottom-24 -right-20 h-80 w-80 rounded-full bg-[radial-gradient(circle,rgba(99,102,241,0.10)_0%,transparent_70%)] blur-2xl"></div>

    <div class="container relative z-10">
        {{-- Section Header --}}
        <div class="mb-9 text-center">
            <h2 class="font-head text-2xl font-extrabold tracking-tight text-[#112340] sm:text-3xl">
                Our Growing
                <span class="bg-linear-to-r from-[#2563eb] via-[#1769e8] to-[#0ea5e9] bg-clip-text text-transparent">
                    Career Ecosystem
                </span>
            </h2>
            <p class="mt-2 text-xs font-medium text-[#60728b] sm:text-sm">
                Connecting ambitious professionals with top employers in real-time
            </p>
        </div>

        {{-- 4 Elevated Stat Cards --}}
        <div class="mx-auto grid max-w-5xl grid-cols-2 gap-4 sm:gap-5 lg:grid-cols-4">
            @foreach ($statCards as $card)
                <a href="{{ $card['href'] }}"
                   class="group relative flex flex-col items-center overflow-hidden rounded-2xl border bg-white/90 px-4 py-7 text-center shadow-[0_8px_24px_rgba(17,35,64,0.04)] backdrop-blur-xs transition-all duration-300 hover:-translate-y-1 {{ $card['border'] }} {{ $card['glow'] }}">
                    {{-- Subtle inner top-to-bottom pastel tint --}}
                    <div aria-hidden="true"
                         class="pointer-events-none absolute inset-0 bg-linear-to-b {{ $card['ambient'] }} via-transparent to-transparent opacity-50 transition-opacity duration-300 group-hover:opacity-100"></div>

                    {{-- Icon Badge --}}
                    <span class="relative z-10 grid h-13 w-13 place-items-center rounded-2xl border text-lg transition-transform duration-300 group-hover:scale-110 {{ $card['iconBox'] }}">
                        <i class="{{ $card['icon'] }}"></i>
                    </span>

                    {{-- Animated Counter --}}
                    <strong class="relative z-10 mt-4 block font-head text-3xl font-extrabold tracking-tight text-[#112340] sm:text-[34px]">
                        <span data-stat-count="{{ $card['value'] }}">{{ $card['value'] }}</span><span class="text-brand">+</span>
                    </strong>

                    {{-- Label --}}
                    <small class="relative z-10 mt-1 block text-xs font-semibold text-[#5a6b84] sm:text-[12.5px]">
                        {{ $card['label'] }}
                    </small>

                    {{-- Bottom Accent Line --}}
                    <span aria-hidden="true"
                          class="pointer-events-none absolute inset-x-6 bottom-0 h-[2px] bg-linear-to-r {{ $card['bottomLine'] }} opacity-60 transition-opacity duration-300 group-hover:opacity-100"></span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<script>
    (() => {
        const section = document.getElementById('ecosystemStats');
        if (!section || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        const counters = Array.from(section.querySelectorAll('[data-stat-count]'));
        if (!counters.length) return;

        let started = false;
        const animateCounters = () => {
            if (started) return;
            started = true;

            const duration = 900;
            const start = performance.now();

            function tick(now) {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);

                for (const el of counters) {
                    const target = parseInt(el.dataset.statCount || '0', 10);
                    el.textContent = Math.round(target * eased).toLocaleString();
                }

                if (progress < 1) {
                    requestAnimationFrame(tick);
                }
            }

            requestAnimationFrame(tick);
        };

        const observer = new IntersectionObserver((entries) => {
            if (entries.some(e => e.isIntersecting)) {
                animateCounters();
                observer.disconnect();
            }
        }, { threshold: 0.25 });

        observer.observe(section);
    })();
</script>
