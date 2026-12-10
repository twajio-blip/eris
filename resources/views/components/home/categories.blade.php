<section class="section-pad category-section">
    <div class="container">
        <div class="section-heading">
            <div class="kicker-pill mb-2"><i class="fa-solid fa-layer-group me-1"></i> BROWSE BY SPECIALTY</div>
            <h2>Popular <span>Job Categories</span></h2>
            <p>Jump straight into roles matching your skills and experience.</p>
        </div>
    </div>

    @php
        $iconThemes = ['c-blue', 'c-orange', 'c-purple', 'c-green', 'c-pink', 'c-yellow', 'c-teal', 'c-indigo'];
    @endphp

    @if ($categories->isNotEmpty())
        <div class="category-marquee">
            <div class="category-track">
                @foreach (['first', 'duplicate'] as $pass)
                    @foreach ($categories as $category)
                        <a href="{{ route('jobs.index', ['category' => $category->CATEGORY]) }}"
                           class="category-card"
                           @if ($pass === 'duplicate') aria-hidden="true" tabindex="-1" @endif>
                            <div class="category-icon {{ $iconThemes[$loop->index % count($iconThemes)] }}">
                                <i class="fa-solid fa-briefcase"></i>
                            </div>
                            <b>{{ $category->CATEGORY }}</b>
                            <small>Browse jobs <i class="fa-solid fa-arrow-right"></i></small>
                        </a>
                    @endforeach
                @endforeach
            </div>
        </div>
    @else
        <div class="container">
            <div class="no-results">No categories found.</div>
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
