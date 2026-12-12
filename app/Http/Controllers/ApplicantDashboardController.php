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
        if (!$applicant) {
            return redirect()->route('login', ['role' => 'applicant'])
                ->withErrors(['USERNAME' => 'Please sign in to access your applicant dashboard.']);
        }

        $registrations = JobRegistration::with(['job', 'company', 'attachment'])
            ->where('APPLICANTID', $applicant->APPLICANTID)
            ->orderByDesc('REGISTRATIONDATE')
            ->orderByDesc('REGISTRATIONID')
            ->get();

        $stats = [
            'total'    => $registrations->count(),
            'pending'  => $registrations->where('PENDINGAPPLICATION', 1)->count(),
            'approved' => $registrations->filter(fn ($r) => !(bool) $r->PENDINGAPPLICATION && $r->DATETIMEAPPROVED !== null)->count(),
            'declined' => $registrations->filter(fn ($r) => !(bool) $r->PENDINGAPPLICATION && $r->DATETIMEAPPROVED === null)->count(),
        ];

        return view('applicant.dashboard', compact('applicant', 'registrations', 'stats'));
    }

    public function updateProfile(Request $request)
    {
        $applicant = $this->currentApplicant();
        if (!$applicant) {
            return redirect()->route('login', ['role' => 'applicant']);
        }

        $validated = $request->validate([
            'FNAME'        => 'required|string|max:90',
            'MNAME'        => 'nullable|string|max:90',
            'LNAME'        => 'required|string|max:90',
            'EMAILADDRESS' => 'required|email|max:90|unique:tblapplicants,EMAILADDRESS,' . $applicant->APPLICANTID . ',APPLICANTID',
            'CONTACTNO'    => 'required|string|max:90',
            'SEX'          => 'required|in:Male,Female,Other',
            'CIVILSTATUS'  => 'required|string|max:90',
            'BIRTHDATE'    => 'required|date|before:today',
            'BIRTHPLACE'   => 'nullable|string|max:255',
            'DEGREE'       => 'required|string|max:255',
            'NATIONALID'   => 'nullable|string|max:255',
            'ADDRESS'      => 'required|string|max:255',
            'PASS'         => 'nullable|string|min:6|max:255|confirmed',
        ]);

        $validated['AGE'] = Carbon::parse($validated['BIRTHDATE'])->age;
        $validated['MNAME'] = $validated['MNAME'] ?? '';
        $validated['BIRTHPLACE'] = $validated['BIRTHPLACE'] ?? '';
        $validated['NATIONALID'] = $validated['NATIONALID'] ?? '';

        if (!empty($validated['PASS'])) {
            $validated['PASS'] = Hash::make($validated['PASS']);
        } else {
            unset($validated['PASS']);
        }

        $applicant->update($validated);

        session([
            'applicant_name' => trim($applicant->FNAME . ' ' . $applicant->LNAME),
        ]);

        return back()->with('success', 'Your profile has been updated.');
    }

    public function downloadCv(JobRegistration $application)
    {
        $applicant = $this->currentApplicant();
        if (!$applicant || (int) $application->APPLICANTID !== (int) $applicant->APPLICANTID) {
            abort(403, 'Unauthorized access to this CV.');
        }

        $attachment = $application->attachment;
        if (!$attachment || empty($attachment->FILE_LOCATION)) {
            return back()->withErrors(['cv' => 'No CV file attached to this application.']);
        }

        $relativePath = ltrim(str_replace('storage/', '', $attachment->FILE_LOCATION), '/');

        if (!Storage::disk('public')->exists($relativePath)) {
            return back()->withErrors(['cv' => 'The CV file could not be found on the server.']);
        }

        return Storage::disk('public')->download($relativePath);
    }

    private function currentApplicant(): ?Applicant
    {
        $id = session('applicant_id');
        if (!$id) {
            return null;
        }

        $applicant = Applicant::find($id);
        if (!$applicant || ($applicant->APPLICANTSTATUS ?? 'active') === 'disabled') {
            session()->forget(['applicant_id', 'applicant_name']);
            return null;
        }

        return $applicant;
    }
}