<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Category;
use App\Models\Company;
use App\Models\Job;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $latestJobs = Job::with('company')
            ->visibleOnPortal()
            ->orderByDesc('DATEPOSTED')
            ->limit(6)
            ->get();

        $categories = Category::orderBy('CATEGORY')->get();

        $companies = Company::active()
            ->withCount(['jobs' => fn ($q) => $q->visibleOnPortal()])
            ->orderBy('COMPANYNAME')
            ->limit(6)
            ->get();

        $hiringCompanies = Company::active()
            ->whereHas('jobs', fn ($q) => $q->visibleOnPortal())
            ->withCount(['jobs' => fn ($q) => $q->visibleOnPortal()])
            ->orderBy('COMPANYNAME')
            ->get();

        $stats = [
            'jobs' => Job::visibleOnPortal()->count(),
            'companies' => Company::active()->count(),
            'categories' => Category::count(),
            'applicants' => Applicant::count(),
        ];

        return view('home', compact('latestJobs', 'categories', 'companies', 'hiringCompanies', 'stats'));
    }
}
