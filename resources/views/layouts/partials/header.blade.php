<header class="site-header sticky-top">
    <div class="top-utility-bar d-none d-lg-block">
        <div class="container d-flex justify-content-between align-items-center py-2">
            <div class="top-contact d-flex align-items-center gap-4">
                <span><i class="fa-solid fa-phone me-1"></i> Tel No.: 01911403919</span>
                <a href="mailto:info@cvadvertising.com"><i class="fa-solid fa-envelope me-1"></i> Email: info@cvadvertising.com</a>
            </div>
            <div class="top-auth d-flex align-items-center gap-3">
                <a href="#"><i class="fa-solid fa-lock me-1"></i> For Employers Sign In</a>
                <span class="top-sep">|</span>
                <a href="#"><i class="fa-solid fa-building me-1"></i> Company Sign In</a>
                <span class="top-sep">|</span>
                <a href="#" class="fw-semibold text-primary"><i class="fa-solid fa-user-plus me-1"></i> Create Account</a>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-xl container py-3">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <span class="brand-mark"><i class="fa-solid fa-bolt"></i></span>
            <span class="brand-name">eris<span>jobs</span><small>CV ADVERTISING</small></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto align-items-xl-center gap-xl-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Job Search
                    </a>
                    <ul class="dropdown-menu shadow-sm border-0 rounded-4 p-2">
                        <li><a class="dropdown-item rounded-3" href="{{ route('jobs.search', ['mode' => 'advance']) }}">Advance Search</a></li>
                        <li><a class="dropdown-item rounded-3" href="{{ route('jobs.search', ['mode' => 'company']) }}">Job By Company</a></li>
                        <li><a class="dropdown-item rounded-3" href="{{ route('jobs.search', ['mode' => 'function']) }}">Job By Function</a></li>
                        <li><a class="dropdown-item rounded-3" href="{{ route('jobs.search', ['mode' => 'title']) }}">Job By Title</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Popular Jobs
                    </a>
                    <ul class="dropdown-menu shadow-sm border-0 rounded-4 p-2">
                        @forelse ($navCategories ?? [] as $category)
                            <li>
                                <a class="dropdown-item rounded-3" href="{{ route('jobs.index', ['category' => $category->CATEGORY]) }}">
                                    {{ $category->CATEGORY }} Jobs
                                </a>
                            </li>
                        @empty
                            <li><span class="dropdown-item-text text-muted small">No categories found</span></li>
                        @endforelse
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('companies.index') ? 'active' : '' }}" href="{{ route('companies.index') }}">Company</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('jobs.*') ? 'active' : '' }}" href="{{ route('jobs.index') }}">Hiring Now</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                </li>
            </ul>
            <div class="nav-actions d-flex align-items-center gap-2 mt-3 mt-xl-0 d-lg-none">
                <a class="btn btn-login btn-sm" href="#">Employers Sign In</a>
                <a class="btn btn-login btn-sm" href="#">Company Sign In</a>
                <a class="btn btn-primary btn-sm rounded-pill px-3" href="#">Create Account</a>
            </div>
        </div>
    </nav>
</header>
