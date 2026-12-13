<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;

class CompanyAuthController extends Controller
{
    public function showRegister(): RedirectResponse
    {
        return Redirect::route('register', ['role' => 'company']);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'COMPANYNAME'      => 'required|string|max:150',
            'COMPANYEMAIL'     => 'required|email|max:150|unique:tblcompany,COMPANYEMAIL',
            'COMPANYCONTACTNO' => 'required|string|max:50',
            'LOCATIONID'       => [
                'required',
                'integer',
                Rule::exists('tbllocation', 'LOCATIONID')->where('STATUS', 'active'),
            ],
            'COMPANYADDRESS'   => 'required|string|max:255',
            'COMPANYMISSION'   => 'nullable|string|max:1000',
            'COMPANYLOGO'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'COMPANYPASSWORD'  => 'required|string|min:6|confirmed',
        ], [
            'LOCATIONID.required' => 'Please select a company location.',
            'LOCATIONID.exists'   => 'The selected location is invalid or inactive.',
        ]);

        $logoPath = null;
        if ($request->hasFile('COMPANYLOGO')) {
            $storedPath = $request->file('COMPANYLOGO')->store('companies', 'public');
            $logoPath = 'storage/' . $storedPath;
        }

        $autoAccept = Setting::getValue('auto_accept_companies', '0') === '1';

        Company::create([
            'COMPANYNAME'      => $validated['COMPANYNAME'],
            'COMPANYEMAIL'     => $validated['COMPANYEMAIL'],
            'COMPANYCONTACTNO' => $validated['COMPANYCONTACTNO'],
            'LOCATIONID'       => $validated['LOCATIONID'],
            'COMPANYADDRESS'   => $validated['COMPANYADDRESS'],
            'COMPANYMISSION'   => $validated['COMPANYMISSION'] ?? '',
            'COMPANYLOGO'      => $logoPath,
            'COMPANYPASSWORD'  => Hash::make($validated['COMPANYPASSWORD']),
            'COMPANYSTATUS'    => $autoAccept ? 'active' : 'pending',
        ]);

        $message = $autoAccept
            ? 'Company account created and automatically approved! You can sign in now.'
            : 'Company account created! Your profile is currently pending admin approval.';

        return Redirect::route('login', ['role' => 'company'])->with('success', $message);
    }

    public function showLogin(): RedirectResponse
    {
        return Redirect::route('login', ['role' => 'company']);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'COMPANYEMAIL'    => 'required|email',
            'COMPANYPASSWORD' => 'required|string',
        ]);

        $company = Company::where('COMPANYEMAIL', $credentials['COMPANYEMAIL'])->first();

        if (!$company || !Hash::check($credentials['COMPANYPASSWORD'], $company->COMPANYPASSWORD)) {
            return Redirect::back()
                ->withErrors(['COMPANYEMAIL' => 'Invalid company email or password.'])
                ->withInput($request->only('COMPANYEMAIL', 'auth_role'));
        }

        if ($company->COMPANYSTATUS === 'pending') {
            return Redirect::back()
                ->withErrors(['COMPANYEMAIL' => 'Your company account is still pending admin approval.'])
                ->withInput($request->only('COMPANYEMAIL', 'auth_role'));
        }

        if ($company->COMPANYSTATUS === 'inactive') {
            return Redirect::back()
                ->withErrors(['COMPANYEMAIL' => 'Your company account is currently inactive. Contact support.'])
                ->withInput($request->only('COMPANYEMAIL', 'auth_role'));
        }

        $request->session()->forget(['applicant_id', 'applicant_name', 'admin_user_id', 'admin_user_name', 'admin_user_role']);

        $request->session()->put([
            'company_id'   => $company->COMPANYID,
            'company_name' => $company->COMPANYNAME,
        ]);

        return Redirect::route('admin.dashboard')->with('success', 'Welcome back, ' . $company->COMPANYNAME . '!');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['company_id', 'company_name']);

        return Redirect::route('home')->with('success', 'You have been signed out.');
    }
}