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
            if (in_array($status, ['pending', 'active', 'deactive'], true)) {
                $query->where('JOBSTATUS', $status);
            }
        }

        if (! $companyId && $filterCompany = $request->query('company_id')) {
            $query->where('COMPANYID', $filterCompany);
        }

        $jobs = $query
            ->orderByRaw("CASE WHEN JOBSTATUS = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('DATEPOSTED')
            ->orderByDesc('JOBID')
            ->paginate(12)
            ->withQueryString();

        $companies = ! $companyId ? Company::orderBy('COMPANYNAME')->get() : collect();
        $pendingCount = Job::when($companyId, fn ($q) => $q->where('COMPANYID', $companyId))
            ->where('JOBSTATUS', 'pending')
            ->count();

        return view('admin.jobs.index', compact('jobs', 'companies', 'pendingCount'));
    }

    public function create()
    {
        $companyId = session('company_id');
        $job = new Job([
            'JOBSTATUS' => $companyId ? 'pending' : 'active',
            'REQ_NO_EMPLOYEES' => 1,
            'SALARIES' => 0,
            'IS_NEGOTIABLE' => false,
            'LOCATION' => '',
            'EXPERIENCE' => '',
            'AGE_MIN' => null,
            'AGE_MAX' => null,
            'DURATION_EMPLOYEMENT' => 'Full-time',
            'PREFEREDSEX' => 'Male/Female',
            'ALLOW_PORTAL_APPLY' => true,
        ]);

        $companies = ! $companyId ? Company::where('COMPANYSTATUS', 'active')->orderBy('COMPANYNAME')->get() : collect();
        $categories = Category::orderBy('CATEGORY')->get();
        $locations = Location::where('STATUS', 'active')->orderBy('LOCATION')->get();

        return view('admin.jobs.form', compact('job', 'companies', 'categories', 'locations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $companyId = session('company_id');

        $validated = $request->validate([
            'COMPANYID' => $companyId ? 'nullable' : 'required|exists:tblcompany,COMPANYID',
            'CATEGORY' => 'required|string|max:250',
            'OCCUPATIONTITLE' => 'required|string|max:90',
            'REQ_NO_EMPLOYEES' => 'required|integer|min:1|max:999',
            'SALARIES' => 'required|numeric|min:0',
            'IS_NEGOTIABLE' => 'nullable|boolean',
            'LOCATION' => [
                'required',
                'string',
                'max:150',
                Rule::exists('tbllocation', 'LOCATION')->where('STATUS', 'active'),
            ],
            'EXPERIENCE' => 'nullable|string|max:255',
            'AGE_MIN' => 'nullable|integer|min:14|max:80',
            'AGE_MAX' => 'nullable|integer|min:14|max:80|gte:AGE_MIN',
            'DURATION_EMPLOYEMENT' => 'required|string|max:90',
            'QUALIFICATION_WORKEXPERIENCE' => 'required|string',
            'JOBDESCRIPTION' => 'required|string',
            'PREFEREDSEX' => 'required|string|max:30',
            'SECTOR_VACANCY' => 'nullable|string',
            'JOBSTATUS' => $companyId ? 'nullable' : 'required|in:active,deactive,pending',
            'STARTTIME' => 'nullable|date',
            'DEADLINE' => 'nullable|date|after_or_equal:STARTTIME',
            'ALLOW_PORTAL_APPLY' => 'nullable|boolean',
            'APPLY_URL' => 'nullable|url|max:500',
            'APPLY_EMAIL' => 'nullable|email|max:150',
        ]);

        if ($redirect = $this->applyMethodGuard($request, $validated)) {
            return $redirect;
        }

        if ($companyId) {
            $validated['COMPANYID'] = $companyId;
            $validated['JOBSTATUS'] = 'pending';
        }

        $validated['IS_NEGOTIABLE'] = $request->boolean('IS_NEGOTIABLE');
        $validated['ALLOW_PORTAL_APPLY'] = $request->boolean('ALLOW_PORTAL_APPLY');
        $validated['APPLY_URL'] = $validated['APPLY_URL'] ?: null;
        $validated['APPLY_EMAIL'] = $validated['APPLY_EMAIL'] ?: null;
        $validated['LOCATION'] = $validated['LOCATION'] ?? '';
        $validated['EXPERIENCE'] = $validated['EXPERIENCE'] ?? '';
        $validated['SECTOR_VACANCY'] = $validated['SECTOR_VACANCY'] ?? '';
        $validated['DATEPOSTED'] = now();

        Job::create($validated);

        $message = $companyId
            ? 'Vacancy submitted! It is pending admin approval before appearing on the portal.'
            : 'Vacancy posted successfully.';

        return Redirect::route('admin.jobs.index')
            ->with('success', $message);
    }

    public function edit(Job $job)
    {
        $this->authorizeJob($job);

        $companyId = session('company_id');
        $companies = ! $companyId ? Company::orderBy('COMPANYNAME')->get() : collect();
        $categories = Category::orderBy('CATEGORY')->get();
        $locations = Location::where('STATUS', 'active')->orderBy('LOCATION')->get();

        return view('admin.jobs.form', compact('job', 'companies', 'categories', 'locations'));
    }

    public function update(Request $request, Job $job): RedirectResponse
    {
        $this->authorizeJob($job);

        $companyId = session('company_id');

        $validated = $request->validate([
            'COMPANYID' => $companyId ? 'nullable' : 'required|exists:tblcompany,COMPANYID',
            'CATEGORY' => 'required|string|max:250',
            'OCCUPATIONTITLE' => 'required|string|max:90',
            'REQ_NO_EMPLOYEES' => 'required|integer|min:1|max:999',
            'SALARIES' => 'required|numeric|min:0',
            'IS_NEGOTIABLE' => 'nullable|boolean',
            'LOCATION' => [
                'required',
                'string',
                'max:150',
                Rule::exists('tbllocation', 'LOCATION')->where(
                    fn ($q) => $q->where('STATUS', 'active')->orWhere('LOCATION', $job->LOCATION)
                ),
            ],
            'EXPERIENCE' => 'nullable|string|max:255',
            'AGE_MIN' => 'nullable|integer|min:14|max:80',
            'AGE_MAX' => 'nullable|integer|min:14|max:80|gte:AGE_MIN',
            'DURATION_EMPLOYEMENT' => 'required|string|max:90',
            'QUALIFICATION_WORKEXPERIENCE' => 'required|string',
            'JOBDESCRIPTION' => 'required|string',
            'PREFEREDSEX' => 'required|string|max:30',
            'SECTOR_VACANCY' => 'nullable|string',
            'JOBSTATUS' => ($companyId && $job->JOBSTATUS === 'pending')
                ? 'nullable'
                : 'required|in:active,deactive'.($companyId ? '' : ',pending'),
            'STARTTIME' => 'nullable|date',
            'DEADLINE' => 'nullable|date|after_or_equal:STARTTIME',
            'ALLOW_PORTAL_APPLY' => 'nullable|boolean',
            'APPLY_URL' => 'nullable|url|max:500',
            'APPLY_EMAIL' => 'nullable|email|max:150',
        ]);

        if ($redirect = $this->applyMethodGuard($request, $validated)) {
            return $redirect;
        }

        if ($companyId) {
            unset($validated['COMPANYID']);
            if ($job->JOBSTATUS === 'pending') {
                $validated['JOBSTATUS'] = 'pending';
            }
        }

        $validated['IS_NEGOTIABLE'] = $request->boolean('IS_NEGOTIABLE');
        $validated['ALLOW_PORTAL_APPLY'] = $request->boolean('ALLOW_PORTAL_APPLY');
        $validated['APPLY_URL'] = $validated['APPLY_URL'] ?: null;
        $validated['APPLY_EMAIL'] = $validated['APPLY_EMAIL'] ?: null;
        $validated['LOCATION'] = $validated['LOCATION'] ?? '';
        $validated['EXPERIENCE'] = $validated['EXPERIENCE'] ?? '';
        $validated['SECTOR_VACANCY'] = $validated['SECTOR_VACANCY'] ?? '';

        $job->update($validated);

        return Redirect::route('admin.jobs.index')
            ->with('success', 'Vacancy updated successfully.');
    }

    public function approve(Job $job): RedirectResponse
    {
        abort_if(session()->has('company_id'), 403, 'Only administrators can approve vacancies.');

        $job->update(['JOBSTATUS' => 'active']);

        return Redirect::back()->with('success', "Vacancy \"{$job->OCCUPATIONTITLE}\" has been approved and is now active.");
    }

    public function toggleStatus(Job $job): RedirectResponse
    {
        $this->authorizeJob($job);

        if ($job->JOBSTATUS === 'pending') {
            abort_if(session()->has('company_id'), 403, 'Pending vacancies must be approved by an administrator first.');
            $job->JOBSTATUS = 'active';
        } else {
            $job->JOBSTATUS = $job->JOBSTATUS === 'active' ? 'deactive' : 'active';
        }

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

    private function applyMethodGuard(Request $request, array $validated): ?RedirectResponse
    {
        $hasPortal = $request->boolean('ALLOW_PORTAL_APPLY');
        $hasUrl = filled($validated['APPLY_URL'] ?? null);
        $hasEmail = filled($validated['APPLY_EMAIL'] ?? null);

        if (! $hasPortal && ! $hasUrl && ! $hasEmail) {
            return Redirect::back()
                ->withInput()
                ->withErrors([
                    'ALLOW_PORTAL_APPLY' => 'Please enable at least one application method (ERIS Portal Apply, Company Apply Link, or Email).',
                ]);
        }

        return null;
    }

    private function authorizeJob(Job $job): void
    {
        $companyId = session('company_id');

        if ($companyId && (int) $job->COMPANYID !== (int) $companyId) {
            abort(403, 'You are not authorized to modify this vacancy.');
        }
    }
}
