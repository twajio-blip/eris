<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(): View
    {
        $companies = Company::active()
            ->withCount(['jobs' => fn ($q) => $q->visibleOnPortal()])
            ->orderBy('COMPANYNAME')
            ->get();

        return view('companies.index', compact('companies'));
    }

    public function show(Company $company): View
    {
        abort_unless($company->COMPANYSTATUS === 'active', 404);

        $company->load('location');

        $totalActiveJobs = $company->jobs()->visibleOnPortal()->count();

        $jobs = $company->jobs()
            ->with('company')
            ->visibleOnPortal()
            ->orderByDesc('DATEPOSTED')
            ->orderByDesc('JOBID')
            ->limit(6)
            ->get();

        return view('companies.show', compact('company', 'jobs', 'totalActiveJobs'));
    }
}
