<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\AttachmentFile;
use App\Models\Job;
use App\Models\JobRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class JobApplicationController extends Controller
{
    public function store(Request $request, Job $job): RedirectResponse
    {
        $applicantId = session('applicant_id');
        if (!$applicantId) {
            return Redirect::route('login', ['role' => 'applicant'])
                ->withErrors(['USERNAME' => 'Please sign in as a job seeker to apply for this position.']);
        }

        $applicant = Applicant::find($applicantId);
        if (!$applicant || ($applicant->APPLICANTSTATUS ?? 'active') === 'disabled') {
            $request->session()->forget(['applicant_id', 'applicant_name']);

            return Redirect::route('login', ['role' => 'applicant'])
                ->withErrors(['USERNAME' => 'Your applicant account is inactive.']);
        }

        $job->loadMissing('company');

        if (!$job->isVisibleOnPortal()) {
            return Redirect::back()->withErrors(['apply' => 'This vacancy is no longer accepting applications.']);
        }

        // Prevent duplicate applications to the same job
        $alreadyApplied = JobRegistration::where('JOBID', $job->JOBID)
            ->where('APPLICANTID', $applicant->APPLICANTID)
            ->exists();

        if ($alreadyApplied) {
            return Redirect::back()->withErrors(['apply' => 'You have already applied for this position.']);
        }

        $validated = $request->validate([
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ], [
            'cv.required' => 'Please attach your CV / Resume before submitting.',
            'cv.mimes'    => 'CV must be a PDF, DOC, or DOCX file.',
            'cv.max'      => 'CV file size must not exceed 5 MB.',
        ]);

        // Store file on public disk (storage/app/public/cv/...)
        $storedPath = $validated['cv']->store('cv', 'public');

        $attachment = AttachmentFile::create([
            'JOBID'            => $job->JOBID,
            'FILE_NAME'        => $validated['cv']->getClientOriginalName(),
            'FILE_LOCATION'    => 'storage/' . $storedPath,
            'USERATTACHMENTID' => $applicant->APPLICANTID,
        ]);

        $attachment->update(['FILEID' => (string) $attachment->ID]);

        $fullName = trim($applicant->FNAME . ' ' . ($applicant->MNAME ? $applicant->MNAME . ' ' : '') . $applicant->LNAME);

        JobRegistration::create([
            'COMPANYID'          => $job->COMPANYID,
            'JOBID'              => $job->JOBID,
            'APPLICANTID'        => $applicant->APPLICANTID,
            'APPLICANT'          => $fullName ?: $applicant->USERNAME,
            'REGISTRATIONDATE'   => now()->toDateString(),
            'REMARKS'            => '',
            'FILEID'             => $attachment->ID,
            'PENDINGAPPLICATION' => 1,
            'HVIEW'              => 0,
            'DATETIMEAPPROVED'   => '1970-01-01 00:00:00',
        ]);

        return Redirect::route('applicant.dashboard')
            ->with('success', 'Application submitted for ' . $job->OCCUPATIONTITLE . '!');
    }
}