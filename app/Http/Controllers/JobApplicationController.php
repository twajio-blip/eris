<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\AttachmentFile;
use App\Models\Job;
use App\Models\JobRegistration;
use App\Services\ApplicantCvStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class JobApplicationController extends Controller
{
    public function __construct(private readonly ApplicantCvStore $cvStore)
    {
    }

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

        $cvs = $this->cvStore->all($applicant->APPLICANTID);
        $defaultCv = $this->cvStore->getDefault($applicant->APPLICANTID);

        return view('jobs.apply', compact('job', 'applicant', 'cvs', 'defaultCv'));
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

        $cvSource = $request->input('cv_source', 'upload');

        $rules = [
            'cv_source' => 'required|in:default,existing,upload',
            'cover_letter' => 'required|string|min:20|max:5000',
        ];

        if ($cvSource === 'upload') {
            $rules['cv'] = 'required|file|mimes:pdf,doc,docx|max:5120';
        } elseif ($cvSource === 'existing') {
            $rules['existing_cv_id'] = 'required|string|max:80';
        }

        $validated = $request->validate($rules, [
            'cv.required' => 'Please attach your CV / Resume before submitting.',
            'cv.mimes' => 'CV must be a PDF, DOC, or DOCX file.',
            'cv.max' => 'CV file size must not exceed 5 MB.',
            'existing_cv_id.required' => 'Please select one of your saved CV profiles.',
            'cover_letter.required' => 'Please write a short cover letter explaining why you fit this role.',
            'cover_letter.min' => 'Your cover letter should be at least 20 characters.',
        ]);

        if ($cvSource === 'upload') {
            $storedPath = $validated['cv']->store('cv', 'public');
            $originalName = $validated['cv']->getClientOriginalName();
        } else {
            $selectedCv = $cvSource === 'default'
                ? $this->cvStore->getDefault($applicant->APPLICANTID)
                : $this->cvStore->find($applicant->APPLICANTID, (string) $request->input('existing_cv_id'));

            if (! $selectedCv) {
                return Redirect::back()
                    ->withInput()
                    ->withErrors(['cv_source' => 'The selected CV profile could not be found. Please choose another option or upload a file.']);
            }

            $html = view('applicant.cv.export-html', ['cv' => $selectedCv])->render();
            $slug = Str::slug($selectedCv['title'] ?: ($selectedCv['full_name'] ?? 'candidate')) ?: 'candidate';
            $storedPath = 'cv/' . $slug . '-' . $applicant->APPLICANTID . '-' . Str::random(6) . '.html';
            Storage::disk('public')->put($storedPath, $html);
            $originalName = $slug . '-cv.html';
        }

        $attachment = AttachmentFile::create([
            'JOBID' => $job->JOBID,
            'FILE_NAME' => $originalName,
            'FILE_LOCATION' => 'storage/' . $storedPath,
            'USERATTACHMENTID' => $applicant->APPLICANTID,
        ]);

        $attachment->update(['FILEID' => (string) $attachment->ID]);

        $fullName = trim($applicant->FNAME . ' ' . ($applicant->MNAME ? $applicant->MNAME . ' ' : '') . $applicant->LNAME);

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
            ->with('success', 'Application submitted for ' . $job->OCCUPATIONTITLE . '!');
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
