@extends('layouts.admin')

@section('title', 'Dashboard — ERIS Admin')
@section('page_title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="fa-solid fa-building"></i></div>
            <div>
                <div class="fs-4 fw-bold">{{ $counts['companies'] }}</div>
                <div class="small text-muted">Companies</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="fa-solid fa-briefcase"></i></div>
            <div>
                <div class="fs-4 fw-bold">{{ $counts['jobs'] }}</div>
                <div class="small text-muted">Vacancies</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-info bg-opacity-10 text-info"><i class="fa-solid fa-layer-group"></i></div>
            <div>
                <div class="fs-4 fw-bold">{{ $counts['categories'] }}</div>
                <div class="small text-muted">Categories</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="fa-solid fa-users"></i></div>
            <div>
                <div class="fs-4 fw-bold">{{ $counts['applicants'] }}</div>
                <div class="small text-muted">Applicants</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-secondary bg-opacity-10 text-secondary"><i class="fa-solid fa-file-signature"></i></div>
            <div>
                <div class="fs-4 fw-bold">{{ $counts['applications'] }}</div>
                <div class="small text-muted">Applications</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="fa-solid fa-user-shield"></i></div>
            <div>
                <div class="fs-4 fw-bold">{{ $counts['users'] }}</div>
                <div class="small text-muted">Admin Users</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="stat-card">
            <h2 class="h6 fw-bold mb-3">Recent Job Vacancies</h2>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Company</th>
                            <th>Category</th>
                            <th>Needed</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentJobs as $job)
                            <tr>
                                <td class="fw-semibold">{{ $job->OCCUPATIONTITLE }}</td>
                                <td>{{ $job->company->COMPANYNAME ?? 'N/A' }}</td>
                                <td><span class="badge bg-primary bg-opacity-10 text-primary">{{ $job->CATEGORY }}</span></td>
                                <td>{{ $job->REQ_NO_EMPLOYEES }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">No job vacancies found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="stat-card">
            <h2 class="h6 fw-bold mb-3">Recent Applications</h2>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Applicant</th>
                            <th>Job</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentApplications as $application)
                            <tr>
                                <td class="fw-semibold">{{ $application->APPLICANT }}</td>
                                <td>{{ $application->job->OCCUPATIONTITLE ?? 'N/A' }}</td>
                                <td>{{ $application->REGISTRATIONDATE?->format('M d, Y') ?? 'N/A' }}</td>
                                <td>
                                    @if ($application->PENDINGAPPLICATION)
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @else
                                        <span class="badge bg-success">Reviewed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">No applications found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
