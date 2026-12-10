@extends('layouts.app')

@section('title', $job->OCCUPATIONTITLE . ' — ERIS')

@section('content')
<section class="section-pad jobs-section">
    <div class="container">
        <div class="mb-4">
            <a href="{{ route('jobs.index') }}" class="text-link"><i class="fa-solid fa-arrow-left me-1"></i> Back to All Jobs</a>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="job-card">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                        <div>
                            <span class="job-type mb-2 d-inline-block">{{ $job->CATEGORY }}</span>
                            <h1 class="h2 fw-bold mb-1">{{ $job->OCCUPATIONTITLE }}</h1>
                            <div class="text-muted">
                                <i class="fa-solid fa-building me-1"></i> {{ $job->company->COMPANYNAME ?? 'Unknown Company' }}
                                @if (!empty($job->company?->COMPANYADDRESS))
                                    · <i class="fa-solid fa-location-dot ms-2 me-1"></i> {{ $job->company->COMPANYADDRESS }}
                                @endif
                            </div>
                        </div>
                        <div class="text-lg-end">
                            <div class="fs-4 fw-bold text-primary">{{ number_format($job->SALARIES, 0) }}</div>
                            <small class="text-muted">Salary</small>
                        </div>
                    </div>

                    <hr>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6 col-md-3">
                            <small class="text-muted d-block">Vacancies</small>
                            <strong>{{ $job->REQ_NO_EMPLOYEES }}</strong>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <small class="text-muted d-block">Duration</small>
                            <strong>{{ $job->DURATION_EMPLOYEMENT }}</strong>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <small class="text-muted d-block">Preferred Sex</small>
                            <strong>{{ $job->PREFEREDSEX }}</strong>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <small class="text-muted d-block">Date Posted</small>
                            <strong>{{ $job->DATEPOSTED?->format('M d, Y') ?? 'N/A' }}</strong>
                        </div>
                    </div>

                    <h5 class="fw-bold">Job Description</h5>
                    <p class="text-secondary" style="white-space: pre-line;">{{ $job->JOBDESCRIPTION }}</p>

                    <h5 class="fw-bold mt-4">Qualifications &amp; Work Experience</h5>
                    <p class="text-secondary" style="white-space: pre-line;">{{ $job->QUALIFICATION_WORKEXPERIENCE }}</p>

                    @if (!empty($job->SECTOR_VACANCY))
                        <h5 class="fw-bold mt-4">Sector / Vacancy</h5>
                        <p class="text-secondary">{{ $job->SECTOR_VACANCY }}</p>
                    @endif
                </div>
            </div>

            <div class="col-lg-4">
                <div class="job-card mb-4">
                    <h5 class="fw-bold mb-3">About the Company</h5>
                    <p class="fw-semibold mb-1">{{ $job->company->COMPANYNAME ?? 'Unknown Company' }}</p>
                    @if (!empty($job->company?->COMPANYADDRESS))
                        <p class="small text-muted mb-1"><i class="fa-solid fa-location-dot me-1"></i> {{ $job->company->COMPANYADDRESS }}</p>
                    @endif
                    @if (!empty($job->company?->COMPANYCONTACTNO))
                        <p class="small text-muted mb-3"><i class="fa-solid fa-phone me-1"></i> {{ $job->company->COMPANYCONTACTNO }}</p>
                    @endif
                    @if (!empty($job->company?->COMPANYMISSION))
                        <p class="small text-secondary mb-3">{{ $job->company->COMPANYMISSION }}</p>
                    @endif
                    <a href="{{ route('jobs.index', ['company' => $job->COMPANYID]) }}" class="btn btn-outline-primary w-100 rounded-pill">
                        More Jobs at This Company
                    </a>
                </div>

                @if ($relatedJobs->isNotEmpty())
                    <div class="job-card">
                        <h5 class="fw-bold mb-3">Related Jobs</h5>
                        @foreach ($relatedJobs as $related)
                            <div class="py-2 border-bottom">
                                <a href="{{ route('jobs.show', $related) }}" class="fw-semibold d-block">{{ $related->OCCUPATIONTITLE }}</a>
                                <small class="text-muted">{{ $related->company->COMPANYNAME ?? '' }}</small>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
