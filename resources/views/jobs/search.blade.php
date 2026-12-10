@extends('layouts.app')

@section('title', 'Advance Search — ERIS')

@section('content')
<section class="section-pad jobs-section">
    <div class="container">
        <div class="section-heading">
            <div class="section-kicker">TARGETED JOB SEARCH</div>
            <h2>
                @if ($mode === 'company')
                    Search Jobs by <span>Company</span>
                @elseif ($mode === 'function')
                    Search Jobs by <span>Function</span>
                @elseif ($mode === 'title')
                    Search Jobs by <span>Title</span>
                @else
                    Advance <span>Job Search</span>
                @endif
            </h2>
            <p>Combine keyword, company, and job function filters to narrow down results.</p>
        </div>

        <div class="row justify-content-center mb-5">
            <div class="col-lg-8">
                <form action="{{ route('jobs.search') }}" method="GET" class="job-card">
                    <input type="hidden" name="mode" value="{{ $mode }}">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Job Title / Keyword</label>
                            <input type="text" name="q" class="form-control" placeholder="e.g. Accounting, Support, Engineer..." value="{{ request('q') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Company</label>
                            <select name="company" class="form-select">
                                <option value="">Any Company</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->COMPANYID }}" @selected((string) request('company') === (string) $company->COMPANYID)>
                                        {{ $company->COMPANYNAME }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Category / Function</label>
                            <select name="category" class="form-select">
                                <option value="">Any Function</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->CATEGORY }}" @selected(request('category') === $category->CATEGORY)>
                                        {{ $category->CATEGORY }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 text-end">
                            <a href="{{ route('jobs.search', ['mode' => $mode]) }}" class="btn btn-light me-2">Reset</a>
                            <button type="submit" class="btn btn-primary px-4 rounded-pill">Search Jobs</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if ($jobs !== null)
            <h4 class="fw-bold mb-4">Search Results ({{ $jobs->total() }})</h4>
            <div class="row g-4">
                @forelse ($jobs as $job)
                    <div class="col-md-6 col-lg-4">
                        <div class="job-card d-flex flex-column">
                            <div class="job-card-top">
                                <div class="company-avatar avatar-purple">{{ strtoupper(substr($job->company->COMPANYNAME ?? 'ER', 0, 2)) }}</div>
                                <span class="job-type">{{ $job->CATEGORY }}</span>
                            </div>
                            <h3>{{ $job->OCCUPATIONTITLE }}</h3>
                            <div class="company-name">{{ $job->company->COMPANYNAME ?? 'Unknown Company' }}</div>
                            <div class="job-card-bottom mt-auto">
                                <strong>{{ number_format($job->SALARIES, 0) }} <small>/ salary</small></strong>
                                <a href="{{ route('jobs.show', $job) }}">View Details <i class="fa-solid fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="no-results">No jobs matched your search.</div>
                    </div>
                @endforelse
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $jobs->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
