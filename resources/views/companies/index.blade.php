@extends('layouts.app')

@section('title', 'Companies — ERIS')

@section('content')
<section class="section-pad jobs-section">
    <div class="container">
        <div class="section-heading">
            <div class="section-kicker">PARTNER EMPLOYERS</div>
            <h2>Hiring <span>Companies</span></h2>
            <p>Browse registered companies and view their open positions.</p>
        </div>

        <div class="row g-4">
            @forelse ($companies as $company)
                <div class="col-md-6 col-lg-4">
                    <div class="job-card d-flex flex-column">
                        <div class="job-card-top">
                            <div class="company-avatar avatar-teal">{{ strtoupper(substr($company->COMPANYNAME, 0, 2)) }}</div>
                            <span class="job-type">{{ $company->jobs_count }} {{ \Illuminate\Support\Str::plural('Job', $company->jobs_count) }}</span>
                        </div>
                        <h3>{{ $company->COMPANYNAME }}</h3>
                        <div class="company-name">
                            <i class="fa-solid fa-location-dot me-1"></i> {{ $company->COMPANYADDRESS ?: 'Address not listed' }}
                        </div>
                        @if ($company->COMPANYCONTACTNO)
                            <p class="small text-muted mb-2"><i class="fa-solid fa-phone me-1"></i> {{ $company->COMPANYCONTACTNO }}</p>
                        @endif
                        @if ($company->COMPANYMISSION)
                            <p class="small text-secondary mb-3">{{ $company->COMPANYMISSION }}</p>
                        @endif
                        <div class="job-card-bottom mt-auto">
                            <span class="small text-muted">{{ $company->COMPANYSTATUS ?: 'Active' }}</span>
                            <a href="{{ route('jobs.index', ['company' => $company->COMPANYID]) }}">View Open Jobs <i class="fa-solid fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="no-results">No companies found.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
