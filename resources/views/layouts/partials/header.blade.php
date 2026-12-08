<header class="site-header sticky-top">
    <nav class="navbar navbar-expand-xl container py-3">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
            <span class="brand-mark"><i class="fa-solid fa-bolt"></i></span>
            <span class="brand-name">eris<span>jobs</span><small>BE SKILLED, GET HIRED</small></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto align-items-xl-center gap-xl-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#recent-jobs">Find Jobs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#companies">Companies</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#categories">Categories</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#events">Events</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#about">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#contact">Contact</a>
                </li>
            </ul>
            <div class="nav-actions d-flex align-items-center gap-3 mt-3 mt-xl-0">
                <a class="btn btn-login" href="#">Log in</a>
                <a class="btn btn-primary rounded-pill px-4" href="#">Get Started</a>
            </div>
        </div>
    </nav>
</header>
