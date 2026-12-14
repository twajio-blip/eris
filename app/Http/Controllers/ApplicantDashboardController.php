<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\JobRegistration;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ApplicantDashboardController extends Controller
{
    public function index()
    {
        $applicant = $this->currentApplicant();
        if (! $applicant) {
            return redirect()->route('login', ['role' => 'applicant'])
                ->withErrors(['USERNAME' => 'Please sign in to access your applicant dashboard.']);
        }

        $registrations = JobRegistration::with(['job', 'company', 'attachment'])
            ->where('APPLICANTID', $applicant->APPLICANTID)
            ->orderByDesc('REGISTRATIONDATE')
            ->orderByDesc('REGISTRATIONID')
            ->get();

        $stats = [
            'total' => $registrations->count(),
            'pending' => $registrations->filter(fn (JobRegistration $r) => $r->isPending())->count(),
            'approved' => $registrations->filter(fn (JobRegistration $r) => $r->isApproved())->count(),
            'declined' => $registrations->filter(fn (JobRegistration $r) => $r->isDeclined())->count(),
        ];

        $profileStrength = $applicant->profileStrength();

        return view('applicant.dashboard', compact('applicant', 'registrations', 'stats', 'profileStrength'));
    }

    public function updateProfile(Request $request)
    {
        $applicant = $this->currentApplicant();
        if (! $applicant) {
            return redirect()->route('login', ['role' => 'applicant']);
        }

        $validated = $request->validate([
            'FNAME' => 'required|string|max:90',
            'MNAME' => 'nullable|string|max:90',
            'LNAME' => 'required|string|max:90',
            'FATHER_NAME' => 'nullable|string|max:120',
            'MOTHER_NAME' => 'nullable|string|max:120',
            'USERNAME' => 'required|string|max:90|unique:tblapplicants,USERNAME,'.$applicant->APPLICANTID.',APPLICANTID',
            'EMAILADDRESS' => 'required|email|max:90|unique:tblapplicants,EMAILADDRESS,'.$applicant->APPLICANTID.',APPLICANTID',
            'CONTACTNO' => 'required|string|max:90',
            'EMERGENCY_CONTACT_NAME' => 'nullable|string|max:120',
            'EMERGENCY_CONTACT_NO' => 'nullable|string|max:50',
            'SEX' => 'required|in:Male,Female,Other',
            'CIVILSTATUS' => 'required|string|max:90',
            'RELIGION' => 'nullable|string|max:60',
            'BLOOD_GROUP' => 'nullable|string|max:10',
            'NATIONALITY' => 'nullable|string|max:80',
            'BIRTHDATE' => 'required|date|before:today',
            'BIRTHPLACE' => 'nullable|string|max:255',
            'DEGREE' => 'required|string|max:255',
            'NATIONALID' => 'nullable|string|max:255',
            'ADDRESS' => 'required|string|max:255',
            'PERMANENT_ADDRESS' => 'nullable|string|max:255',
            'SKILLS' => 'nullable|string|max:2000',
            'EXPERIENCE_SUMMARY' => 'nullable|string|max:3000',
            'PORTFOLIO_URL' => 'nullable|url|max:255',
            'education' => 'nullable|array',
            'education.*.level' => 'nullable|string|max:80',
            'education.*.degree' => 'nullable|string|max:150',
            'education.*.institution' => 'nullable|string|max:180',
            'education.*.board' => 'nullable|string|max:120',
            'education.*.passing_year' => 'nullable|string|max:20',
            'education.*.result' => 'nullable|string|max:50',
            'APPLICANTPHOTO' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'remove_photo' => 'nullable|boolean',
            'PASS' => 'nullable|string|min:6|max:255|confirmed',
        ]);

        if ($request->boolean('remove_photo') && ! empty($applicant->APPLICANTPHOTO)) {
            $this->deleteStoredPhoto($applicant->APPLICANTPHOTO);
            $validated['APPLICANTPHOTO'] = '';
        }

        if ($request->hasFile('APPLICANTPHOTO')) {
            if (! empty($applicant->APPLICANTPHOTO)) {
                $this->deleteStoredPhoto($applicant->APPLICANTPHOTO);
            }
            $storedPath = $request->file('APPLICANTPHOTO')->store('applicants', 'public');
            $validated['APPLICANTPHOTO'] = 'storage/'.$storedPath;
        } elseif (! $request->boolean('remove_photo')) {
            unset($validated['APPLICANTPHOTO']);
        }

        $educationEntries = collect($validated['education'] ?? [])
            ->map(fn ($row) => [
                'level' => trim((string) ($row['level'] ?? '')),
                'degree' => trim((string) ($row['degree'] ?? '')),
                'institution' => trim((string) ($row['institution'] ?? '')),
                'board' => trim((string) ($row['board'] ?? '')),
                'passing_year' => trim((string) ($row['passing_year'] ?? '')),
                'result' => trim((string) ($row['result'] ?? '')),
            ])
            ->filter(fn ($row) => implode('', $row) !== '')
            ->values()
            ->all();

        unset($validated['remove_photo'], $validated['education']);

        $validated['AGE'] = Carbon::parse($validated['BIRTHDATE'])->age;
        $validated['MNAME'] = $validated['MNAME'] ?? '';
        $validated['BIRTHPLACE'] = $validated['BIRTHPLACE'] ?? '';
        $validated['NATIONALID'] = $validated['NATIONALID'] ?? '';
        $validated['EDUCATION_HISTORY'] = $educationEntries;

        if (! empty($validated['PASS'])) {
            $validated['PASS'] = Hash::make($validated['PASS']);
        } else {
            unset($validated['PASS']);
        }

        $applicant->update($validated);

        session([
            'applicant_name' => trim($applicant->FNAME.' '.$applicant->LNAME),
        ]);

        $currentStep = max(1, min(4, (int) $request->input('active_step', 1)));
        $saveAction = $request->input('save_action', 'save');

        if ($saveAction === 'next') {
            return back()
                ->with('active_step', min(4, $currentStep + 1))
                ->with('success', 'Step '.$currentStep.' saved. Continue with the next section.');
        }

        if ($saveAction === 'complete') {
            return back()
                ->with('active_step', 4)
                ->with('view_full_profile', true)
                ->with('success', 'Profile saved! Here is your complete candidate profile.');
        }

        return back()
            ->with('active_step', $currentStep)
            ->with('success', 'Your profile has been updated.');
    }

    public function downloadCv(JobRegistration $application)
    {
        $applicant = $this->currentApplicant();
        if (! $applicant || (int) $application->APPLICANTID !== (int) $applicant->APPLICANTID) {
            abort(403, 'Unauthorized access to this CV.');
        }

        $attachment = $application->attachment ?? $application->latestAttachment;
        if (! $attachment || empty($attachment->FILE_LOCATION)) {
            return back()->withErrors(['cv' => 'No CV file attached to this application.']);
        }

        $relativePath = ltrim(str_replace('storage/', '', $attachment->FILE_LOCATION), '/');

        if (! Storage::disk('public')->exists($relativePath)) {
            return back()->withErrors(['cv' => 'The CV file could not be found on the server.']);
        }

        return Storage::disk('public')->download(
            $relativePath,
            $attachment->FILE_NAME ?: basename($relativePath)
        );
    }

    private function currentApplicant(): ?Applicant
    {
        $id = session('applicant_id');
        if (! $id) {
            return null;
        }

        $applicant = Applicant::find($id);
        if (! $applicant || ($applicant->APPLICANTSTATUS ?? 'active') === 'disabled') {
            session()->forget(['applicant_id', 'applicant_name']);

            return null;
        }

        return $applicant;
    }

    private function deleteStoredPhoto(string $photoPath): void
    {
        $relativePath = ltrim(str_replace('storage/', '', str_replace('\\', '/', $photoPath)), '/');

        if ($relativePath !== '' && Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }
    }
}
