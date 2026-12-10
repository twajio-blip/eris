<section class="cta-section">
    <div class="container">
        @php
            $featuredJob = $latestJobs->first();
        @endphp
        <div class="cta-box">
            <div class="cta-grid-bg"></div>
            <div class="cta-glow-orb"></div>

            <div class="row align-items-center gy-4 w-100 position-relative" style="z-index: 2;">
                <div class="col-lg-7">
                    <div class="cta-kicker-pill">
                        <i class="fa-solid fa-bolt text-warning me-1"></i> START APPLYING TODAY
                    </div>
                    <h2>Ready to land your <span>next role?</span></h2>
                    <p>Explore all open vacancies or run an advanced search by company, function, or job title.</p>
                    <div class="cta-actions">
                        <a href="{{ route('jobs.index') }}" class="btn btn-light cta-btn-primary">
                            Browse All Jobs <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                        <a href="{{ route('jobs.search') }}" class="btn cta-btn-glass">
                            Advanced Search
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="cta-visual">
                        <div class="cta-orbit-ring"></div>
                        <div class="cta-portrait-wrap">
                            <img src="{{ asset('assets/images/cta-portrait.jpg') }}" alt="Candidate reviewing job matches on ERIS" class="cta-portrait">
                        </div>

                        <div class="cta-glass-card cta-card-job">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <b>{{ \Illuminate\Support\Str::limit($featuredJob->OCCUPATIONTITLE ?? 'Senior Product Designer', 24) }}</b>
                                    <small>{{ $featuredJob ? number_format($featuredJob->SALARIES, 0) . ' · ' . $featuredJob->CATEGORY : 'Remote · $135k+' }}</small>
                                </div>
                                <a href="{{ $featuredJob ? route('jobs.show', $featuredJob) : route('jobs.index') }}" class="btn btn-light btn-xs">Apply</a>
                            </div>
                        </div>

                        <div class="cta-glass-pill cta-pill-active">
                            <i class="fa-solid fa-briefcase text-info"></i>
                            <span>{{ $stats['jobs'] }}+ Active Jobs</span>
                        </div>

                        <div class="cta-glass-pill cta-pill-role">
                            <div>
                                <b>{{ $featuredJob->CATEGORY ?? 'Software Engineer' }}</b>
                                <small>{{ $featuredJob->JOBSTATUS ?: 'Full-time' }}</small>
                            </div>
                        </div>

                        <div class="cta-glass-pill cta-pill-match">
                            <span class="match-check"><i class="fa-solid fa-check"></i></span>
                            <div>
                                <small>Match Score</small>
                                <b>98%</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
