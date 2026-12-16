<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Company;
use App\Models\Job;
use App\Models\JobRegistration;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobController extends Controller
{
    public function index(Request $request): View
    {
        $query = Job::with('company')->visibleOnPortal()->orderByDesc('DATEPOSTED');

        if ($request->filled('q')) {
            $term = $request->string('q')->trim();
            $query->where(function ($q) use ($term) {
                $q->where('OCCUPATIONTITLE', 'like', "%{$term}%")
                    ->orWhere('JOBDESCRIPTION', 'like', "%{$term}%")
                    ->orWhere('CATEGORY', 'like', "%{$term}%")
                    ->orWhereHas('company', fn ($c) => $c->where('COMPANYNAME', 'like', "%{$term}%"));
            });
        }

        if ($request->filled('category')) {
            $query->where('CATEGORY', $request->string('category')->trim());
        }

        if ($request->filled('company')) {
            $query->where('COMPANYID', $request->integer('company'));
        }

        if ($request->filled('location')) {
            $query->where('LOCATION', $request->string('location')->trim());
        }

        $jobs = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('CATEGORY')->get();
        $companies = Company::active()->orderBy('COMPANYNAME')->get();

        $appliedJobIds = session()->has('applicant_id')
            ? JobRegistration::where('APPLICANTID', session('applicant_id'))
                ->pluck('JOBID')
                ->all()
            : [];

        return view('jobs.index', compact('jobs', 'categories', 'companies', 'appliedJobIds'));
    }

    public function show(Job $job): View
    {
        $job->load('company');

        abort_unless($job->isVisibleOnPortal(), 404);

        $relatedJobs = Job::with('company')
            ->visibleOnPortal()
            ->where('CATEGORY', $job->CATEGORY)
            ->where('JOBID', '!=', $job->JOBID)
            ->orderByDesc('DATEPOSTED')
            ->limit(3)
            ->get();

        return view('jobs.show', compact('job', 'relatedJobs'));
    }

    public function search(Request $request): View
    {
        $mode = $request->string('mode', 'advance')->toString();
        $categories = Category::orderBy('CATEGORY')->get();
        $companies = Company::active()->orderBy('COMPANYNAME')->get();

        $jobs = null;
        if ($request->hasAny(['q', 'company', 'category'])) {
            $query = Job::with('company')->visibleOnPortal()->orderByDesc('DATEPOSTED');

            if ($request->filled('q')) {
                $term = $request->string('q')->trim();
                $query->where(function ($q) use ($term) {
                    $q->where('OCCUPATIONTITLE', 'like', "%{$term}%")
                        ->orWhere('JOBDESCRIPTION', 'like', "%{$term}%")
                        ->orWhere('QUALIFICATION_WORKEXPERIENCE', 'like', "%{$term}%");
                });
            }

            if ($request->filled('company')) {
                $query->where('COMPANYID', $request->integer('company'));
            }

            if ($request->filled('category')) {
                $query->where('CATEGORY', $request->string('category')->trim());
            }

            $jobs = $query->paginate(10)->withQueryString();
        }

        return view('jobs.search', compact('mode', 'categories', 'companies', 'jobs'));
    }
}
