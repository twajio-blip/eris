<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\AttachmentFile;
use App\Models\Job;
use App\Models\JobRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class JobApplicationController extends Controller
{
    public function create(Job $job): View|RedirectResponse
    {
        $applicant = $this->authenticatedApplicant();
        if (! $applicant) {
            session()->put('url.intended', route('jobs.apply.create', $job));

            return Redirect::route('login', ['role' => 'applicant'])
                ->withErrors(['USERNAME' => 'Please sign in as an applicant to apply for this position.']);
        }

        $job->loadMissing('company.location');

        if (! $job->isVisibleOnPortal()) {
            return Redirect::route('jobs.show', $job)
                ->withErrors(['apply' => 'This vacancy is no longer accepting applications.']);
        }

        if (! $job->allowsPortalApply()) {
            return Redirect::route('jobs.show', $job)
                ->withErrors(['apply' => 'This vacancy accepts applications only via the employer’s external link or email.']);
        }

        $alreadyApplied = JobRegistration::where('JOBID', $job->JOBID)
            ->where('APPLICANTID', $applicant->APPLICANTID)
            ->exists();

        if ($alreadyApplied) {
            return Redirect::route('jobs.show', $job)
                ->withErrors(['apply' => 'You have already applied for this position and cannot edit your submission.']);
        }

        return view('jobs.apply', compact('job', 'applicant'));
    }

    public function store(Request $request, Job $job): RedirectResponse
    {
        $applicant = $this->authenticatedApplicant();
        if (! $applicant) {
            return Redirect::route('login', ['role' => 'applicant'])
                ->withErrors(['USERNAME' => 'Please sign in as an applicant to apply for this position.']);
        }

        $job->loadMissing('company');

        if (! $job->isVisibleOnPortal() || ! $job->allowsPortalApply()) {
            return Redirect::route('jobs.show', $job)
                ->withErrors(['apply' => 'This vacancy is no longer accepting portal applications.']);
        }

        $alreadyApplied = JobRegistration::where('JOBID', $job->JOBID)
            ->where('APPLICANTID', $applicant->APPLICANTID)
            ->exists();

        if ($alreadyApplied) {
            return Redirect::route('jobs.show', $job)
                ->withErrors(['apply' => 'You have already applied for this position.']);
        }

        $validated = $request->validate([
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'cover_letter' => 'required|string|min:20|max:5000',
        ], [
            'cv.required' => 'Please attach your CV / Resume before submitting.',
            'cv.mimes' => 'CV must be a PDF, DOC, or DOCX file.',
            'cv.max' => 'CV file size must not exceed 5 MB.',
            'cover_letter.required' => 'Please write a short cover letter explaining why you fit this role.',
            'cover_letter.min' => 'Your cover letter should be at least 20 characters.',
        ]);

        // Store file on public disk (storage/app/public/cv/...)
        $storedPath = $validated['cv']->store('cv', 'public');

        $attachment = AttachmentFile::create([
            'JOBID' => $job->JOBID,
            'FILE_NAME' => $validated['cv']->getClientOriginalName(),
            'FILE_LOCATION' => 'storage/'.$storedPath,
            'USERATTACHMENTID' => $applicant->APPLICANTID,
        ]);

        $attachment->update(['FILEID' => (string) $attachment->ID]);

        $fullName = trim($applicant->FNAME.' '.($applicant->MNAME ? $applicant->MNAME.' ' : '').$applicant->LNAME);

        JobRegistration::create([
            'COMPANYID' => $job->COMPANYID,
            'JOBID' => $job->JOBID,
            'APPLICANTID' => $applicant->APPLICANTID,
            'APPLICANT' => $fullName ?: $applicant->USERNAME,
            'REGISTRATIONDATE' => now()->toDateString(),
            'REMARKS' => '',
            'COVER_LETTER' => $validated['cover_letter'],
            'FILEID' => $attachment->ID,
            'PENDINGAPPLICATION' => 1,
            'HVIEW' => 0,
            'DATETIMEAPPROVED' => '1970-01-01 00:00:00',
        ]);

        return Redirect::route('jobs.show', $job)
            ->with('success', 'Application submitted for '.$job->OCCUPATIONTITLE.'!');
    }

    private function authenticatedApplicant(): ?Applicant
    {
        $applicantId = session('applicant_id');
        if (! $applicantId) {
            return null;
        }

        $applicant = Applicant::find($applicantId);
        if (! $applicant || ($applicant->APPLICANTSTATUS ?? 'active') === 'disabled') {
            session()->forget(['applicant_id', 'applicant_name']);

            return null;
        }

        return $applicant;
    }
}
