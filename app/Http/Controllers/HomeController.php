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
            ->orderByDesc('DATEPOSTED')
            ->limit(6)
            ->get();

        $categories = Category::orderBy('CATEGORY')->get();

        $companies = Company::withCount('jobs')
            ->orderBy('COMPANYNAME')
            ->limit(6)
            ->get();

        $stats = [
            'jobs' => Job::count(),
            'companies' => Company::count(),
            'categories' => Category::count(),
            'applicants' => Applicant::count(),
        ];

        return view('home', compact('latestJobs', 'categories', 'companies', 'stats'));
    }
}
