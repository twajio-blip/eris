<section class="section-pad company-section">
    <div class="container position-relative">
        <div class="section-heading">
            <div class="kicker-pill"><i class="fa-solid fa-building me-1"></i> TRUSTED EMPLOYERS</div>
            <h2>Top <span>Hiring Companies</span></h2>
            <p>Explore organizations actively recruiting across multiple industries.</p>
        </div>

        <div class="company-grid">
            @php
                $badgeThemes = [
                    'badge-sky',
                    'badge-cyan',
                    'badge-navy',
                    'badge-slate',
                    'badge-blue',
                    'badge-indigo',
                ];
            @endphp
            @forelse ($companies as $company)
                <a href="{{ route('jobs.index', ['company' => $company->COMPANYID]) }}" class="company-card">
                    <div class="company-card-icon {{ $badgeThemes[$loop->index % count($badgeThemes)] }}">
                        {{ strtoupper(substr($company->COMPANYNAME, 0, 2)) }}
                    </div>
                    <h3>{{ $company->COMPANYNAME }}</h3>
                    <span class="company-card-tag">
                        {{ $company->COMPANYSTATUS ?: 'Active Employer' }}
                    </span>
                    <div class="company-card-jobs">
                        <i class="fa-solid fa-briefcase"></i>
                        <span>{{ $company->jobs_count ?? 0 }} Open {{ \Illuminate\Support\Str::plural('Job', $company->jobs_count ?? 0) }}</span>
                    </div>
                    <div class="company-card-foot">
                        <span class="company-card-loc">
                            <i class="fa-solid fa-location-dot"></i>
                            {{ \Illuminate\Support\Str::limit($company->COMPANYADDRESS ?: 'Location', 14) }}
                        </span>
                        <span class="company-card-link">View Jobs <i class="fa-solid fa-arrow-right"></i></span>
                    </div>
                </a>
            @empty
                <div class="no-results w-100">No companies available yet.</div>
            @endforelse
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('companies.index') }}" class="btn btn-primary rounded-pill px-4 py-2">
                View All Companies <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>
