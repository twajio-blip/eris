<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Job;
use App\Models\JobRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AdminApplicationController extends Controller
{
    public function index(Request $request)
    {
        $companyId = session('company_id');

        $query = JobRegistration::with(['applicant', 'job', 'company', 'attachment'])
            ->when($companyId, fn ($q) => $q->where('COMPANYID', $companyId));

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('APPLICANT', 'like', "%{$search}%")
                  ->orWhere('REMARKS', 'like', "%{$search}%")
                  ->orWhereHas('applicant', function ($aq) use ($search) {
                      $aq->where('FNAME', 'like', "%{$search}%")
                         ->orWhere('LNAME', 'like', "%{$search}%")
                         ->orWhere('EMAILADDRESS', 'like', "%{$search}%")
                         ->orWhere('CONTACTNO', 'like', "%{$search}%");
                  })
                  ->orWhereHas('job', fn ($jq) => $jq->where('OCCUPATIONTITLE', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->query('status')) {
            if ($status === 'pending') {
                $query->where('PENDINGAPPLICATION', true);
            } elseif ($status === 'reviewed') {
                $query->where('PENDINGAPPLICATION', false);
            }
        }

        if (!$companyId && $filterCompany = $request->query('company_id')) {
            $query->where('COMPANYID', $filterCompany);
        }

        if ($filterJob = $request->query('job_id')) {
            $query->where('JOBID', $filterJob);
        }

        $applications = $query
            ->orderByDesc('PENDINGAPPLICATION')
            ->orderByDesc('REGISTRATIONDATE')
            ->orderByDesc('REGISTRATIONID')
            ->paginate(15)
            ->withQueryString();

        $companies = !$companyId ? Company::orderBy('COMPANYNAME')->get() : collect();
        $jobs = Job::when($companyId, fn ($q) => $q->where('COMPANYID', $companyId))
            ->orderBy('OCCUPATIONTITLE')
            ->get(['JOBID', 'OCCUPATIONTITLE']);

        return view('admin.applications.index', compact('applications', 'companies', 'jobs'));
    }

    public function show(JobRegistration $application)
    {
        $this->authorizeApplication($application);

        if (!$application->HVIEW) {
            $application->HVIEW = true;
            $application->save();
        }

        $application->load(['applicant', 'job', 'company', 'attachment', 'latestAttachment']);

        return view('admin.applications.show', compact('application'));
    }

    public function downloadCv(Request $request, JobRegistration $application): BinaryFileResponse|RedirectResponse
    {
        $this->authorizeApplication($application);

        $cv = $application->attachment ?? $application->latestAttachment;

        if (!$cv || empty($cv->FILE_LOCATION)) {
            return Redirect::back()->withErrors(['cv' => 'No CV file is attached to this application.']);
        }

        $normalized = ltrim(str_replace('\\', '/', (string) $cv->FILE_LOCATION), '/');
        $publicDiskPath = preg_replace('#^(public/)?storage/#', '', $normalized);
        $downloadName = $cv->FILE_NAME ?: basename($publicDiskPath ?: $normalized);
        $inline = $request->boolean('inline');

        // 1. Check Laravel public disk (storage/app/public/...)
        if ($publicDiskPath !== '' && Storage::disk('public')->exists($publicDiskPath)) {
            $fullPath = Storage::disk('public')->path($publicDiskPath);

            return $inline
                ? response()->file($fullPath)
                : response()->download($fullPath, $downloadName);
        }

        // 2. Check cv/ subfolder on public disk by filename
        $cvFolderPath = 'cv/' . basename($publicDiskPath ?: $normalized);
        if (Storage::disk('public')->exists($cvFolderPath)) {
            $fullPath = Storage::disk('public')->path($cvFolderPath);

            return $inline
                ? response()->file($fullPath)
                : response()->download($fullPath, $downloadName);
        }

        // 3. Check legacy public/ directory path (e.g., public/photos/...)
        $publicPath = public_path($normalized);
        if (is_file($publicPath)) {
            return $inline
                ? response()->file($publicPath)
                : response()->download($publicPath, $downloadName);
        }

        return Redirect::back()->withErrors(['cv' => 'The CV file could not be found on the server.']);
    }

    public function update(Request $request, JobRegistration $application): RedirectResponse
    {
        $this->authorizeApplication($application);

        $validated = $request->validate([
            'decision' => 'required|in:pending,approved,rejected',
            'REMARKS'  => 'nullable|string|max:1000',
        ]);

        if ($validated['decision'] === 'pending') {
            $application->PENDINGAPPLICATION = true;
            $application->DATETIMEAPPROVED   = '1970-01-01 00:00:00';
            $application->REMARKS            = $validated['REMARKS'] ?: 'Pending review';
        } elseif ($validated['decision'] === 'approved') {
            $application->PENDINGAPPLICATION = false;
            $application->DATETIMEAPPROVED   = now();
            $application->REMARKS            = $validated['REMARKS'] ?: 'Approved for interview';
        } else {
            $application->PENDINGAPPLICATION = false;
            $application->DATETIMEAPPROVED   = '1970-01-01 00:00:00';
            $application->REMARKS            = $validated['REMARKS'] ?: 'Application declined';
        }

        $application->HVIEW = true;
        $application->save();

        return Redirect::route('admin.applications.show', $application)
            ->with('success', 'Application status and remarks updated.');
    }

    public function destroy(JobRegistration $application): RedirectResponse
    {
        $this->authorizeApplication($application);

        $application->delete();

        return Redirect::route('admin.applications.index')
            ->with('success', 'Application record deleted.');
    }

    private function authorizeApplication(JobRegistration $application): void
    {
        $companyId = session('company_id');

        if ($companyId && (int) $application->COMPANYID !== (int) $companyId) {
            abort(403, 'You are not authorized to access this application.');
        }
    }
}