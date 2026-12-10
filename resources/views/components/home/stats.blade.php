<section class="stats-strip">
    <div class="container position-relative">
        <div class="row text-center g-4">
            <div class="col-6 col-md-3 stat-item">
                <div class="stat-icon"><i class="fa-solid fa-briefcase"></i></div>
                <strong>{{ $stats['jobs'] }}<span>+</span></strong>
                <small>Active Job Vacancies</small>
            </div>
            <div class="col-6 col-md-3 stat-item">
                <div class="stat-icon"><i class="fa-solid fa-building"></i></div>
                <strong>{{ $stats['companies'] }}<span>+</span></strong>
                <small>Hiring Companies</small>
            </div>
            <div class="col-6 col-md-3 stat-item">
                <div class="stat-icon"><i class="fa-solid fa-layer-group"></i></div>
                <strong>{{ $stats['categories'] }}<span>+</span></strong>
                <small>Job Categories</small>
            </div>
            <div class="col-6 col-md-3 stat-item">
                <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                <strong>{{ $stats['applicants'] }}<span>+</span></strong>
                <small>Registered Applicants</small>
            </div>
        </div>
    </div>
</section>
