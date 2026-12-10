@extends('layouts.app')

@section('title', 'Hiring Now — ERIS')

@section('content')
<section class="section-pad jobs-section">
    <div class="container">
        <div class="section-heading-row">
            <div>
                <div class="section-kicker">CAREER OPPORTUNITIES</div>
                <h2>All Open <span>Vacancies</span></h2>
                <p>Filter by keyword, company, or category to find your next role.</p>
            </div>
            <a href="{{ route('jobs.search') }}" class="text-link">Advance Search <i class="fa-solid fa-sliders"></i></a>
        </div>

        <form action="{{ route('jobs.index') }}" method="GET" class="search-card mb-5 mw-100">
            <div class="search-grid">
                <div class="search-field">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>
                        <small>KEYWORD</small>
                        <input type="text" name="q" placeholder="Title, description, company..." value="{{ request('q') }}">
                    </span>
                </div>
                <div class="search-field">
                    <i class="fa-solid fa-building"></i>
                    <span>
                        <small>COMPANY</small>
                        <select name="company">
                            <option value="">All Companies</option>
                            @foreach ($companies as $company)
                                <option value="{{ $company->COMPANYID }}" @selected((string) request('company') === (string) $company->COMPANYID)>
                                    {{ $company->COMPANYNAME }}
                                </option>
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
                                <option value="{{ $category->CATEGORY }}" @selected(request('category') === $category->CATEGORY)>
                                    {{ $category->CATEGORY }}
                                </option>
                            @endforeach
                        </select>
                    </span>
                </div>
                <button type="submit" class="btn btn-primary search-button">Filter Jobs</button>
            </div>
        </form>

        <div class="row g-4">
            @forelse ($jobs as $job)
                <div class="col-md-6 col-lg-4">
                    <div class="job-card d-flex flex-column">
                        <div class="job-card-top">
                            <div class="company-avatar avatar-blue">{{ strtoupper(substr($job->company->COMPANYNAME ?? 'ER', 0, 2)) }}</div>
                            <span class="job-type">{{ $job->CATEGORY }}</span>
                        </div>
                        <h3>{{ $job->OCCUPATIONTITLE }}</h3>
                        <div class="company-name">
                            <i class="fa-solid fa-building me-1"></i>
                            {{ $job->company->COMPANYNAME ?? 'Unknown Company' }}
                            @if (!empty($job->company?->COMPANYADDRESS))
                                · {{ $job->company->COMPANYADDRESS }}
                            @endif
                        </div>
                        <div class="job-meta mt-auto">
                            <span><i class="fa-solid fa-users"></i> {{ $job->REQ_NO_EMPLOYEES }} Needed</span>
                            <span><i class="fa-solid fa-clock"></i> {{ $job->DURATION_EMPLOYEMENT }}</span>
                            @if ($job->DATEPOSTED)
                                <span><i class="fa-regular fa-calendar"></i> {{ $job->DATEPOSTED->format('M d, Y') }}</span>
                            @endif
                        </div>
                        <div class="job-card-bottom">
                            <strong>{{ number_format($job->SALARIES, 0) }} <small>/ salary</small></strong>
                            <a href="{{ route('jobs.show', $job) }}">View Details <i class="fa-solid fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="no-results">No jobs matched your criteria. <a href="{{ route('jobs.index') }}">Reset filters</a></div>
                </div>
            @endforelse
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $jobs->links() }}
        </div>
    </div>
</section>
@endsection
