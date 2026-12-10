<section class="section-pad jobs-section">
    <div class="container">
        <div class="section-heading-row">
            <div>
                <div class="kicker-pill mb-2"><i class="fa-solid fa-bolt me-1"></i> FRESH OPPORTUNITIES</div>
                <h2>Latest <span>Job Openings</span></h2>
                <p>Recently posted positions ready for your application.</p>
            </div>
            <a href="{{ route('jobs.index') }}" class="text-link">View All Jobs <i class="fa-regular fa-circle-right"></i></a>
        </div>

        <div class="row g-4">
            @php
                $avatarThemes = ['badge-sky', 'badge-orange', 'badge-indigo', 'badge-navy'];
                $categoryThemes = ['cat-pill-blue', 'cat-pill-amber', 'cat-pill-purple', 'cat-pill-purple'];
            @endphp
            @forelse ($latestJobs as $job)
                @php
                    $avatarClass = $avatarThemes[$loop->index % count($avatarThemes)];
                    $catClass = $categoryThemes[$loop->index % count($categoryThemes)];
                    $initials = strtoupper(substr($job->company->COMPANYNAME ?? 'ER', 0, 2));
                @endphp
                <div class="col-lg-6">
                    <div class="job-card d-flex flex-column">
                        <div class="job-card-top">
                            <div class="d-flex align-items-center gap-3">
                                <div class="company-avatar rounded-circle {{ $avatarClass }}">{{ $initials }}</div>
                                <div>
                                    <div class="job-company-label">{{ $job->company->COMPANYNAME ?? 'Unknown Company' }}</div>
                                    @if (!empty($job->company?->COMPANYADDRESS))
                                        <div class="job-company-loc"><i class="fa-solid fa-location-dot me-1"></i>{{ $job->company->COMPANYADDRESS }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="job-cat-pill {{ $catClass }}">{{ $job->CATEGORY }}</span>
                                <span class="job-status-pill">{{ $job->JOBSTATUS ?: 'Full-Time' }}</span>
                            </div>
                        </div>

                        <h3>{{ $job->OCCUPATIONTITLE }}</h3>
                        <div class="company-name">
                            {{ \Illuminate\Support\Str::limit($job->QUALIFICATION_WORKEXPERIENCE ?: $job->JOBDESCRIPTION, 60) }}
                        </div>

                        <div class="job-meta mt-auto">
                            <span class="meta-chip chip-blue">
                                <i class="fa-solid fa-users"></i> {{ $job->REQ_NO_EMPLOYEES }} {{ \Illuminate\Support\Str::plural('Position', $job->REQ_NO_EMPLOYEES) }} Needed
                            </span>
                            <span class="meta-chip chip-amber">
                                <i class="fa-regular fa-clock"></i> {{ $job->DURATION_EMPLOYEMENT }}
                            </span>
                            @if ($job->DATEPOSTED)
                                <span class="meta-chip chip-gray">
                                    <i class="fa-regular fa-calendar"></i> {{ $job->DATEPOSTED->format('M d, Y') }}
                                </span>
                            @endif
                        </div>

                        <div class="job-card-bottom">
                            <div class="d-flex align-items-center gap-2">
                                <strong>{{ number_format($job->SALARIES, 0) }} <small>/ salary</small></strong>
                                <span class="salary-period-pill">Monthly</span>
                            </div>
                            <a href="{{ route('jobs.show', $job) }}" class="job-details-btn">
                                View Details <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="no-results">No job openings posted yet.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>
