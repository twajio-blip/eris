<section class="hero-section">
    <div class="hero-grid-bg"></div>
    <div class="hero-glow glow-one"></div>
    <div class="hero-glow glow-two"></div>

    <div class="container position-relative">
        <div class="row align-items-center gy-5">
            <div class="col-lg-7">
                <h1>Your career.<br><span>Beyond a job.</span></h1>
                <p class="hero-copy">Search jobs from employers hiring now, explore top companies, and apply directly — all in one place.</p>

                <form action="{{ route('jobs.index') }}" method="GET" class="search-card">
                    <div class="search-grid">
                        <div class="search-field">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <span>
                                <small>KEYWORD OR TITLE</small>
                                <input type="text" name="q" placeholder="Job title, keyword, skill..." value="{{ request('q') }}">
                            </span>
                        </div>
                        <div class="search-field">
                            <i class="fa-solid fa-building"></i>
                            <span>
                                <small>COMPANY</small>
                                <select name="company">
                                    <option value="">All Companies</option>
                                    @foreach ($companies as $company)
                                        <option value="{{ $company->COMPANYID }}">{{ $company->COMPANYNAME }}</option>
                                    @endforeach
                                </select>
                            </span>
                        </div>
                        <div class="search-field">
                            <i class="fa-solid fa-layer-group"></i>
                            <span>
                                <small>CATEGORY</small>
                                <select name="category">
                                    <option value="">All Categories</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->CATEGORY }}">{{ $category->CATEGORY }}</option>
                                    @endforeach
                                </select>
                            </span>
                        </div>
                        <button type="submit" class="btn btn-primary search-button">
                            <i class="fa-solid fa-magnifying-glass me-1"></i> Find Jobs
                        </button>
                    </div>
                </form>

                @if ($categories->isNotEmpty())
                    <div class="trending">
                        <b>Popular:</b>
                        @foreach ($categories->take(5) as $category)
                            <a href="{{ route('jobs.index', ['category' => $category->CATEGORY]) }}">{{ $category->CATEGORY }}</a>
                        @endforeach
                    </div>
                @endif

                @if ($companies->isNotEmpty())
                    <div class="hero-trusted">
                        <span>Trusted by top hiring employers</span>
                        <div class="hero-trusted-logos">
                            @foreach ($companies->take(5) as $company)
                                <a href="{{ route('jobs.index', ['company' => $company->COMPANYID]) }}">
                                    <i class="fa-solid fa-building"></i> {{ $company->COMPANYNAME }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-lg-5">
                @php
                    $featuredJob = $latestJobs->first();
                @endphp
                <div class="hero-visual">
                    <div class="hero-orb orb-top"></div>
                    <div class="hero-orb orb-bottom"></div>
                    <div class="hero-orbit-ring"></div>

                    <div class="hero-portrait-wrap">
                        <img src="{{ asset('assets/images/hero-portrait.jpg') }}" alt="Professional exploring career opportunities on ERIS" class="hero-portrait">
                    </div>

                    <div class="hero-float-card float-job-card">
                        <div class="float-job-head">
                            <span class="float-brand-dot"><i class="fa-solid fa-briefcase"></i></span>
                            <div>
                                <b>{{ $featuredJob->OCCUPATIONTITLE ?? 'Senior Product Designer' }}</b>
                                <small>
                                    @if ($featuredJob)
                                        {{ number_format($featuredJob->SALARIES, 0) }} · {{ $featuredJob->CATEGORY }} · {{ $featuredJob->DURATION_EMPLOYEMENT }}
                                    @else
                                        $135,000 - $160,000 · Remote · Full-time
                                    @endif
                                </small>
                            </div>
                        </div>
                        <a href="{{ $featuredJob ? route('jobs.show', $featuredJob) : route('jobs.index') }}" class="btn btn-primary btn-sm w-100 rounded-3 mt-2">
                            Apply
                        </a>
                    </div>

                    <div class="hero-float-pill float-jobs-today">
                        <span class="pill-icon"><i class="fa-solid fa-briefcase"></i></span>
                        <b>{{ $stats['jobs'] }}+ New Jobs Today</b>
                    </div>

                    <div class="hero-float-pill float-match-score">
                        <span class="pill-icon pill-icon-soft"><i class="fa-solid fa-circle-check"></i></span>
                        <div>
                            <b>Match Score: 98%</b>
                            <small>{{ $featuredJob->CATEGORY ?? 'Software Engineer' }}</small>
                        </div>
                    </div>

                    <div class="hero-float-pill float-interview">
                        <span class="pill-icon pill-icon-soft"><i class="fa-regular fa-calendar-check"></i></span>
                        <b>Interview Scheduled</b>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
