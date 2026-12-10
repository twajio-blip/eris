<section class="section-pad">
    <div class="container">
        <div class="section-heading">
            <div class="section-kicker">TRUSTED EMPLOYERS</div>
            <h2>Top <span>Hiring Companies</span></h2>
            <p>Explore organizations actively recruiting across multiple industries.</p>
        </div>
        <div class="company-grid">
            @forelse ($companies as $company)
                <a href="{{ route('jobs.index', ['company' => $company->COMPANYID]) }}" class="company-logo text-center px-2">
                    <b>{{ $company->COMPANYNAME }}</b>
                </a>
            @empty
                <div class="no-results w-100">No companies available yet.</div>
            @endforelse
        </div>
    </div>
</section>
