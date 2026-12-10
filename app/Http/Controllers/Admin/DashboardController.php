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
        $counts = [
            'companies' => Company::count(),
            'jobs' => Job::count(),
            'categories' => Category::count(),
            'applicants' => Applicant::count(),
            'employees' => Employee::count(),
            'applications' => JobRegistration::count(),
            'users' => ErisUser::count(),
        ];

        $recentJobs = Job::with('company')
            ->orderByDesc('DATEPOSTED')
            ->limit(5)
            ->get();

        $recentApplications = JobRegistration::with(['job', 'company'])
            ->orderByDesc('REGISTRATIONDATE')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('counts', 'recentJobs', 'recentApplications'));
    }
}
