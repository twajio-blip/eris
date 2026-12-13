<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;

class ApplicantAuthController extends Controller
{
    public function showRegister(): RedirectResponse
    {
        if (session()->has('applicant_id')) {
            return Redirect::route('applicant.dashboard');
        }

        return Redirect::route('register', ['role' => 'applicant']);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'FNAME'        => 'required|string|max:90',
            'MNAME'        => 'nullable|string|max:90',
            'LNAME'        => 'required|string|max:90',
            'USERNAME'     => 'required|string|max:90|unique:tblapplicants,USERNAME',
            'EMAILADDRESS' => 'required|email|max:90|unique:tblapplicants,EMAILADDRESS',
            'CONTACTNO'    => 'required|string|max:90',
            'SEX'          => 'required|in:Male,Female,Other',
            'CIVILSTATUS'  => 'required|string|max:90',
            'BIRTHDATE'    => 'required|date|before:today',
            'BIRTHPLACE'   => 'nullable|string|max:255',
            'DEGREE'       => 'required|string|max:255',
            'NATIONALID'   => 'nullable|string|max:255',
            'ADDRESS'        => 'required|string|max:255',
            'APPLICANTPHOTO' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'PASS'           => 'required|string|min:6|max:255|confirmed',
        ]);

        $photoPath = '';
        if ($request->hasFile('APPLICANTPHOTO')) {
            $storedPath = $request->file('APPLICANTPHOTO')->store('applicants', 'public');
            $photoPath = 'storage/' . $storedPath;
        }

        $applicant = Applicant::create([
            'FNAME'           => $validated['FNAME'],
            'MNAME'           => $validated['MNAME'] ?? '',
            'LNAME'           => $validated['LNAME'],
            'USERNAME'        => $validated['USERNAME'],
            'EMAILADDRESS'    => $validated['EMAILADDRESS'],
            'CONTACTNO'       => $validated['CONTACTNO'],
            'SEX'             => $validated['SEX'],
            'CIVILSTATUS'     => $validated['CIVILSTATUS'],
            'BIRTHDATE'       => $validated['BIRTHDATE'],
            'BIRTHPLACE'      => $validated['BIRTHPLACE'] ?? '',
            'AGE'             => Carbon::parse($validated['BIRTHDATE'])->age,
            'DEGREE'          => $validated['DEGREE'],
            'NATIONALID'      => $validated['NATIONALID'] ?? '',
            'ADDRESS'         => $validated['ADDRESS'],
            'APPLICANTPHOTO'  => $photoPath,
            'APPLICANTSTATUS' => 'active',
            'PASS'            => Hash::make($validated['PASS']),
        ]);

        $fullName = trim($applicant->FNAME . ' ' . $applicant->LNAME);

        $request->session()->forget(['company_id', 'company_name', 'admin_user_id', 'admin_user_name', 'admin_user_role']);
        $request->session()->put([
            'applicant_id'   => $applicant->APPLICANTID,
            'applicant_name' => $fullName ?: $applicant->USERNAME,
        ]);

        return Redirect::intended(route('applicant.dashboard'))
            ->with('success', 'Account created! Welcome to ERIS, ' . ($fullName ?: $applicant->USERNAME) . '.');
    }

    public function showLogin(): RedirectResponse
    {
        if (session()->has('applicant_id')) {
            return Redirect::route('applicant.dashboard');
        }

        return Redirect::route('login', ['role' => 'applicant']);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'USERNAME' => 'required|string',
            'PASS'     => 'required|string',
        ]);

        $applicant = Applicant::where('USERNAME', $credentials['USERNAME'])
            ->orWhere('EMAILADDRESS', $credentials['USERNAME'])
            ->first();

        if (!$applicant) {
            return Redirect::back()
                ->withErrors(['USERNAME' => 'Invalid username/email or password.'])
                ->withInput($request->only('USERNAME', 'auth_role'));
        }

        if (($applicant->APPLICANTSTATUS ?? 'active') === 'disabled') {
            return Redirect::back()
                ->withErrors(['USERNAME' => 'Your applicant account has been disabled. Please contact support.'])
                ->withInput($request->only('USERNAME', 'auth_role'));
        }

        $storedHash = (string) $applicant->PASS;
        $plainPass  = $credentials['PASS'];
        $isBcrypt   = str_starts_with($storedHash, '$2y$') || str_starts_with($storedHash, '$2b$');

        $validPassword = $isBcrypt
            ? Hash::check($plainPass, $storedHash)
            : (hash_equals($storedHash, sha1($plainPass))
                || hash_equals($storedHash, md5($plainPass))
                || hash_equals($storedHash, $plainPass));

        if (!$validPassword) {
            return Redirect::back()
                ->withErrors(['USERNAME' => 'Invalid username/email or password.'])
                ->withInput($request->only('USERNAME', 'auth_role'));
        }

        if (!$isBcrypt) {
            $applicant->PASS = Hash::make($plainPass);
            $applicant->save();
        }

        $fullName = trim($applicant->FNAME . ' ' . $applicant->LNAME);

        $request->session()->forget(['company_id', 'company_name', 'admin_user_id', 'admin_user_name', 'admin_user_role']);
        $request->session()->put([
            'applicant_id'   => $applicant->APPLICANTID,
            'applicant_name' => $fullName ?: $applicant->USERNAME,
        ]);

        return Redirect::intended(route('applicant.dashboard'))
            ->with('success', 'Welcome back, ' . ($fullName ?: $applicant->USERNAME) . '!');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['applicant_id', 'applicant_name']);

        return Redirect::route('home')->with('success', 'Signed out successfully.');
    }
}