<section class="overflow-hidden bg-white py-[58px] md:py-[68px] lg:py-[85px]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Section Heading --}}
        <div class="mb-10 text-center">
            <div class="mb-2 inline-flex items-center gap-[5px] rounded-full border border-[#dbe7ff] bg-[#eef4ff] px-[14px] py-[6px] text-[10px] font-extrabold tracking-[1.4px] text-brand">
                <i class="fa-solid fa-layer-group mr-1"></i> BROWSE BY SPECIALTY
            </div>
            <h2 class="my-[11px] font-head text-[clamp(28px,3vw,38px)] font-extrabold tracking-[-1.4px] text-[#142b4d]">
                Popular <span class="text-brand">Job Categories</span>
            </h2>
            <p class="m-0 text-[14px] text-[#8290a3]">
                Jump straight into roles matching your skills and experience.
            </p>
        </div>
    </div>

    @php
        $iconThemes = [
            'bg-[#eaf2ff] text-[#286fe0]',
            'bg-[#fff1e7] text-[#e78b40]',
            'bg-[#f2edff] text-[#8a62d9]',
            'bg-[#e7f8ef] text-[#1b9c69]',
            'bg-[#fff0f4] text-[#e26b91]',
            'bg-[#fff8df] text-[#c3931e]',
            'bg-[#e5f8f6] text-[#179c91]',
            'bg-[#edf0ff] text-[#6573d6]',
        ];
    @endphp

    @if ($categories->isNotEmpty())
        <div class="category-marquee relative w-full overflow-hidden py-[18px] [mask-image:linear-gradient(to_right,transparent_0%,#000_9%,#000_91%,transparent_100%)] [-webkit-mask-image:linear-gradient(to_right,transparent_0%,#000_9%,#000_91%,transparent_100%)]">
            <div class="flex w-max items-stretch gap-[18px] [animation:categoryMarquee_32s_linear_infinite]">
                @foreach (['first', 'duplicate'] as $pass)
                    @foreach ($categories as $category)
                        <a href="{{ route('jobs.index', ['category' => $category->CATEGORY]) }}"
                           class="category-card flex w-[215px] shrink-0 flex-col rounded-[14px] border border-[#eaf0f7] bg-white px-[18px] py-[21px] transition-[transform,box-shadow,border-color] duration-200 hover:z-[2] hover:scale-[1.06] hover:border-[#cfe0ff] hover:shadow-[0_14px_32px_rgba(23,63,124,0.12)] [&.is-hovered]:z-[2] [&.is-hovered]:scale-[1.06] [&.is-hovered]:border-[#cfe0ff] [&.is-hovered]:shadow-[0_14px_32px_rgba(23,63,124,0.12)]"
                           @if ($pass === 'duplicate') aria-hidden="true" tabindex="-1" @endif>
                            <div class="mb-[18px] grid h-[42px] w-[42px] place-items-center rounded-[12px] text-[17px] {{ $iconThemes[$loop->index % count($iconThemes)] }}">
                                <i class="fa-solid fa-briefcase"></i>
                            </div>
                            <b class="font-head text-[13px] font-bold text-[#263b5a]">
                                {{ $category->CATEGORY }}
                            </b>
                            <small class="mt-2 text-[10px] text-[#8996a8]">
                                Browse jobs <i class="fa-solid fa-arrow-right ml-[3px] text-brand"></i>
                            </small>
                        </a>
                    @endforeach
                @endforeach
            </div>
        </div>
    @else
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl bg-white p-[30px] text-center text-muted">
                No categories found.
            </div>
        </div>
    @endif
</section>

@push('scripts')
<script>
(() => {
    const marquee = document.querySelector('.category-marquee');
    if (!marquee) return;

    let mouseX = null;
    let mouseY = null;
    let activeCard = null;
    let rafId = null;

    const updateHover = () => {
        rafId = null;
        if (mouseX === null || mouseY === null) return;

        const el = document.elementFromPoint(mouseX, mouseY);
        const card = el ? el.closest('.category-card') : null;

        if (card !== activeCard) {
            if (activeCard) activeCard.classList.remove('is-hovered');
            activeCard = card;
            if (activeCard) activeCard.classList.add('is-hovered');
        }

        if (mouseX !== null) {
            rafId = requestAnimationFrame(updateHover);
        }
    };

    marquee.addEventListener('mousemove', (e) => {
        mouseX = e.clientX;
        mouseY = e.clientY;
        if (!rafId) rafId = requestAnimationFrame(updateHover);
    });

    marquee.addEventListener('mouseleave', () => {
        mouseX = null;
        mouseY = null;
        if (rafId) {
            cancelAnimationFrame(rafId);
            rafId = null;
        }
        if (activeCard) {
            activeCard.classList.remove('is-hovered');
            activeCard = null;
        }
    });
})();
</script>
@endpush