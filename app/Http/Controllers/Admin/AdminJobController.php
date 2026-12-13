<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Company;
use App\Models\Job;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;

class AdminJobController extends Controller
{
    public function index(Request $request)
    {
        $companyId = session('company_id');

        $query = Job::with('company')
            ->withCount('registrations')
            ->when($companyId, fn ($q) => $q->where('COMPANYID', $companyId));

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('OCCUPATIONTITLE', 'like', "%{$search}%")
                  ->orWhere('CATEGORY', 'like', "%{$search}%")
                  ->orWhere('LOCATION', 'like', "%{$search}%")
                  ->orWhere('EXPERIENCE', 'like', "%{$search}%")
                  ->orWhere('SECTOR_VACANCY', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            if (in_array($status, ['active', 'deactive'], true)) {
                $query->where('JOBSTATUS', $status);
            }
        }

        if (!$companyId && $filterCompany = $request->query('company_id')) {
            $query->where('COMPANYID', $filterCompany);
        }

        $jobs = $query->orderByDesc('DATEPOSTED')->orderByDesc('JOBID')->paginate(12)->withQueryString();
        $companies = !$companyId ? Company::orderBy('COMPANYNAME')->get() : collect();

        return view('admin.jobs.index', compact('jobs', 'companies'));
    }

    public function create()
    {
        $companyId = session('company_id');
        $job = new Job([
            'JOBSTATUS'            => 'active',
            'REQ_NO_EMPLOYEES'     => 1,
            'SALARIES'             => 0,
            'IS_NEGOTIABLE'        => false,
            'LOCATION'             => '',
            'EXPERIENCE'           => '',
            'AGE_MIN'              => null,
            'AGE_MAX'              => null,
            'DURATION_EMPLOYEMENT' => 'Full-time',
            'PREFEREDSEX'          => 'Male/Female',
        ]);

        $companies = !$companyId ? Company::where('COMPANYSTATUS', 'active')->orderBy('COMPANYNAME')->get() : collect();
        $categories = Category::orderBy('CATEGORY')->get();
        $locations = Location::where('STATUS', 'active')->orderBy('LOCATION')->get();

        return view('admin.jobs.form', compact('job', 'companies', 'categories', 'locations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $companyId = session('company_id');

        $validated = $request->validate([
            'COMPANYID'                    => $companyId ? 'nullable' : 'required|exists:tblcompany,COMPANYID',
            'CATEGORY'                     => 'required|string|max:250',
            'OCCUPATIONTITLE'              => 'required|string|max:90',
            'REQ_NO_EMPLOYEES'             => 'required|integer|min:1|max:999',
            'SALARIES'                     => 'required|numeric|min:0',
            'IS_NEGOTIABLE'                => 'nullable|boolean',
            'LOCATION'                     => [
                'required',
                'string',
                'max:150',
                Rule::exists('tbllocation', 'LOCATION')->where('STATUS', 'active'),
            ],
            'EXPERIENCE'                   => 'nullable|string|max:255',
            'AGE_MIN'                      => 'nullable|integer|min:14|max:80',
            'AGE_MAX'                      => 'nullable|integer|min:14|max:80|gte:AGE_MIN',
            'DURATION_EMPLOYEMENT'         => 'required|string|max:90',
            'QUALIFICATION_WORKEXPERIENCE' => 'required|string',
            'JOBDESCRIPTION'               => 'required|string',
            'PREFEREDSEX'                  => 'required|string|max:30',
            'SECTOR_VACANCY'               => 'nullable|string',
            'JOBSTATUS'                    => 'required|in:active,deactive',
            'STARTTIME'                    => 'nullable|date',
            'DEADLINE'                     => 'nullable|date|after_or_equal:STARTTIME',
        ]);

        if ($companyId) {
            $validated['COMPANYID'] = $companyId;
        }

        $validated['IS_NEGOTIABLE'] = $request->boolean('IS_NEGOTIABLE');
        $validated['LOCATION'] = $validated['LOCATION'] ?? '';
        $validated['EXPERIENCE'] = $validated['EXPERIENCE'] ?? '';
        $validated['SECTOR_VACANCY'] = $validated['SECTOR_VACANCY'] ?? '';
        $validated['DATEPOSTED'] = now();

        Job::create($validated);

        return Redirect::route('admin.jobs.index')
            ->with('success', 'Vacancy posted successfully.');
    }

    public function edit(Job $job)
    {
        $this->authorizeJob($job);

        $companyId = session('company_id');
        $companies = !$companyId ? Company::orderBy('COMPANYNAME')->get() : collect();
        $categories = Category::orderBy('CATEGORY')->get();
        $locations = Location::where('STATUS', 'active')->orderBy('LOCATION')->get();

        return view('admin.jobs.form', compact('job', 'companies', 'categories', 'locations'));
    }

    public function update(Request $request, Job $job): RedirectResponse
    {
        $this->authorizeJob($job);

        $companyId = session('company_id');

        $validated = $request->validate([
            'COMPANYID'                    => $companyId ? 'nullable' : 'required|exists:tblcompany,COMPANYID',
            'CATEGORY'                     => 'required|string|max:250',
            'OCCUPATIONTITLE'              => 'required|string|max:90',
            'REQ_NO_EMPLOYEES'             => 'required|integer|min:1|max:999',
            'SALARIES'                     => 'required|numeric|min:0',
            'IS_NEGOTIABLE'                => 'nullable|boolean',
            'LOCATION'                     => [
                'required',
                'string',
                'max:150',
                Rule::exists('tbllocation', 'LOCATION')->where(
                    fn ($q) => $q->where('STATUS', 'active')->orWhere('LOCATION', $job->LOCATION)
                ),
            ],
            'EXPERIENCE'                   => 'nullable|string|max:255',
            'AGE_MIN'                      => 'nullable|integer|min:14|max:80',
            'AGE_MAX'                      => 'nullable|integer|min:14|max:80|gte:AGE_MIN',
            'DURATION_EMPLOYEMENT'         => 'required|string|max:90',
            'QUALIFICATION_WORKEXPERIENCE' => 'required|string',
            'JOBDESCRIPTION'               => 'required|string',
            'PREFEREDSEX'                  => 'required|string|max:30',
            'SECTOR_VACANCY'               => 'nullable|string',
            'JOBSTATUS'                    => 'required|in:active,deactive',
            'STARTTIME'                    => 'nullable|date',
            'DEADLINE'                     => 'nullable|date|after_or_equal:STARTTIME',
        ]);

        if ($companyId) {
            unset($validated['COMPANYID']);
        }

        $validated['IS_NEGOTIABLE'] = $request->boolean('IS_NEGOTIABLE');
        $validated['LOCATION'] = $validated['LOCATION'] ?? '';
        $validated['EXPERIENCE'] = $validated['EXPERIENCE'] ?? '';
        $validated['SECTOR_VACANCY'] = $validated['SECTOR_VACANCY'] ?? '';

        $job->update($validated);

        return Redirect::route('admin.jobs.index')
            ->with('success', 'Vacancy updated successfully.');
    }

    public function toggleStatus(Job $job): RedirectResponse
    {
        $this->authorizeJob($job);

        $job->JOBSTATUS = $job->JOBSTATUS === 'active' ? 'deactive' : 'active';
        $job->save();

        return Redirect::back()->with('success', "Vacancy status changed to {$job->JOBSTATUS}.");
    }

    public function destroy(Job $job): RedirectResponse
    {
        $this->authorizeJob($job);

        $job->delete();

        return Redirect::route('admin.jobs.index')
            ->with('success', 'Vacancy deleted successfully.');
    }

    private function authorizeJob(Job $job): void
    {
        $companyId = session('company_id');

        if ($companyId && (int) $job->COMPANYID !== (int) $companyId) {
            abort(403, 'You are not authorized to modify this vacancy.');
        }
    }
}