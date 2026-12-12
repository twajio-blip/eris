<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminApplicantController extends Controller
{
    public function index(Request $request)
    {
        $this->ensureAdmin();

        $query = Applicant::withCount('registrations');

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('FNAME', 'like', "%{$search}%")
                  ->orWhere('MNAME', 'like', "%{$search}%")
                  ->orWhere('LNAME', 'like', "%{$search}%")
                  ->orWhere('USERNAME', 'like', "%{$search}%")
                  ->orWhere('EMAILADDRESS', 'like', "%{$search}%")
                  ->orWhere('CONTACTNO', 'like', "%{$search}%")
                  ->orWhere('DEGREE', 'like', "%{$search}%")
                  ->orWhere('NATIONALID', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            if ($status === 'active') {
                $query->where(function ($q) {
                    $q->where('APPLICANTSTATUS', 'active')
                      ->orWhereNull('APPLICANTSTATUS');
                });
            } elseif ($status === 'disabled') {
                $query->where('APPLICANTSTATUS', 'disabled');
            }
        }

        $applicants = $query
            ->orderByDesc('APPLICANTID')
            ->paginate(15)
            ->withQueryString();

        return view('admin.applicants.index', compact('applicants'));
    }

    public function show(Applicant $applicant)
    {
        $this->ensureAdmin();

        $applicant->load([
            'registrations' => fn ($q) => $q->with(['job', 'company'])->orderByDesc('REGISTRATIONDATE')->orderByDesc('REGISTRATIONID'),
            'attachments'   => fn ($q) => $q->orderByDesc('ID'),
        ]);

        return view('admin.applicants.show', compact('applicant'));
    }

    public function edit(Applicant $applicant)
    {
        $this->ensureAdmin();

        return view('admin.applicants.edit', compact('applicant'));
    }

    public function update(Request $request, Applicant $applicant)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'FNAME'           => 'required|string|max:90',
            'MNAME'           => 'nullable|string|max:90',
            'LNAME'           => 'required|string|max:90',
            'USERNAME'        => 'required|string|max:90|unique:tblapplicants,USERNAME,' . $applicant->APPLICANTID . ',APPLICANTID',
            'EMAILADDRESS'    => 'required|email|max:90|unique:tblapplicants,EMAILADDRESS,' . $applicant->APPLICANTID . ',APPLICANTID',
            'CONTACTNO'       => 'nullable|string|max:90',
            'SEX'             => 'nullable|in:Male,Female,Other',
            'CIVILSTATUS'     => 'nullable|string|max:90',
            'BIRTHDATE'       => 'nullable|date|before:today',
            'BIRTHPLACE'      => 'nullable|string|max:255',
            'DEGREE'          => 'nullable|string|max:255',
            'NATIONALID'      => 'nullable|string|max:255',
            'ADDRESS'         => 'nullable|string|max:255',
            'APPLICANTSTATUS' => 'required|in:active,disabled',
            'PASS'            => 'nullable|string|min:6|max:255',
        ]);

        if (!empty($validated['BIRTHDATE'])) {
            $validated['AGE'] = Carbon::parse($validated['BIRTHDATE'])->age;
        }

        if (!empty($validated['PASS'])) {
            $validated['PASS'] = Hash::make($validated['PASS']);
        } else {
            unset($validated['PASS']);
        }

        $applicant->update($validated);

        return redirect()->route('admin.applicants.show', $applicant)
            ->with('success', 'Applicant profile updated successfully.');
    }

    public function toggleStatus(Applicant $applicant)
    {
        $this->ensureAdmin();

        $current = $applicant->APPLICANTSTATUS ?? 'active';
        $next = $current === 'active' ? 'disabled' : 'active';

        $applicant->update(['APPLICANTSTATUS' => $next]);

        return back()->with('success', "Applicant account marked as {$next}.");
    }

    public function destroy(Applicant $applicant)
    {
        $this->ensureAdmin();

        $applicant->registrations()->delete();
        $applicant->attachments()->delete();
        $applicant->delete();

        return redirect()->route('admin.applicants.index')
            ->with('success', 'Applicant account and related records deleted.');
    }

    private function ensureAdmin(): void
    {
        if (session()->has('company_id')) {
            abort(403, 'Only administrators can manage registered applicants.');
        }
    }
}