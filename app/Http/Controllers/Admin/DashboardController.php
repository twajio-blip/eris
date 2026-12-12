<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\Category;
use App\Models\Company;
use App\Models\Employee;
use App\Models\ErisUser;
use App\Models\Job;
use App\Models\JobRegistration;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $companyId = session('company_id');

        $jobsQuery = Job::with('company')
            ->when($companyId, fn ($q) => $q->where('COMPANYID', $companyId));

        $applicationsQuery = JobRegistration::with(['job', 'company'])
            ->when($companyId, fn ($q) => $q->where('COMPANYID', $companyId));

        $counts = [
            'companies'    => $companyId ? 1 : Company::count(),
            'jobs'         => (clone $jobsQuery)->count(),
            'categories'   => Category::count(),
            'applicants'   => $companyId
                ? (clone $applicationsQuery)->distinct('APPLICANTID')->count('APPLICANTID')
                : Applicant::count(),
            'employees'    => $companyId
                ? Employee::where('COMPANYID', $companyId)->count()
                : Employee::count(),
            'applications' => (clone $applicationsQuery)->count(),
            'users'        => $companyId ? 0 : ErisUser::count(),
        ];

        $recentJobs = (clone $jobsQuery)
            ->orderByDesc('DATEPOSTED')
            ->limit(5)
            ->get();

        $recentApplications = (clone $applicationsQuery)
            ->orderByDesc('REGISTRATIONDATE')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('counts', 'recentJobs', 'recentApplications'));
    }
}