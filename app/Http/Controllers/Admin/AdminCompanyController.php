<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Location;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminCompanyController extends Controller
{
    public function index(Request $request)
    {
        $companyId = session('company_id');

        if ($companyId) {
            $company = Company::with('location')
                ->withCount('jobs')
                ->findOrFail($companyId);

            return view('admin.companies.show', compact('company'));
        }

        $status = $request->query('status');

        $companies = Company::withCount('jobs')
            ->when($status, fn ($q) => $q->where('COMPANYSTATUS', $status))
            ->when($request->query('q'), function ($q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('COMPANYNAME', 'like', "%{$search}%")
                        ->orWhere('COMPANYEMAIL', 'like', "%{$search}%")
                        ->orWhere('COMPANYADDRESS', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("FIELD(COMPANYSTATUS, 'pending', 'active', 'inactive')")
            ->latest('COMPANYID')
            ->paginate(12)
            ->withQueryString();

        $counts = [
            'all' => Company::count(),
            'pending' => Company::where('COMPANYSTATUS', 'pending')->count(),
            'active' => Company::where('COMPANYSTATUS', 'active')->count(),
            'inactive' => Company::where('COMPANYSTATUS', 'inactive')->count(),
        ];

        $autoAccept = Setting::getValue('auto_accept_companies', '0') === '1';

        return view('admin.companies.index', compact('companies', 'counts', 'status', 'autoAccept'));
    }

    public function create()
    {
        abort_if(session()->has('company_id'), 403);

        $locations = Location::where('STATUS', 'active')->orderBy('LOCATION')->get(['LOCATIONID', 'LOCATION']);

        return view('admin.companies.form', [
            'company' => new Company(['COMPANYSTATUS' => 'active']),
            'locations' => $locations,
        ]);
    }

    public function store(Request $request)
    {
        abort_if(session()->has('company_id'), 403);

        $validated = $request->validate([
            'COMPANYNAME' => 'required|string|max:150',
            'COMPANYEMAIL' => 'nullable|email|max:150|unique:tblcompany,COMPANYEMAIL',
            'COMPANYCONTACTNO' => 'required|string|max:50',
            'LOCATIONID' => [
                'nullable',
                'integer',
                Rule::exists('tbllocation', 'LOCATIONID')->where('STATUS', 'active'),
            ],
            'COMPANYADDRESS' => 'required|string|max:255',
            'COMPANYMISSION' => 'nullable|string|max:1000',
            'COMPANYSTATUS' => 'required|in:active,inactive,pending',
            'COMPANYLOGO' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'COMPANYPASSWORD' => 'nullable|string|min:6',
        ]);

        if ($request->hasFile('COMPANYLOGO')) {
            $storedPath = $request->file('COMPANYLOGO')->store('companies', 'public');
            $validated['COMPANYLOGO'] = 'storage/'.$storedPath;
        } else {
            unset($validated['COMPANYLOGO']);
        }

        if (! empty($validated['COMPANYPASSWORD'])) {
            $validated['COMPANYPASSWORD'] = Hash::make($validated['COMPANYPASSWORD']);
        } else {
            unset($validated['COMPANYPASSWORD']);
        }

        $validated['COMPANYMISSION'] = $validated['COMPANYMISSION'] ?? '';

        Company::create($validated);

        return redirect()->route('admin.companies.index')->with('success', 'Company created successfully.');
    }

    public function edit(Company $company)
    {
        if (session()->has('company_id') && (int) session('company_id') !== (int) $company->COMPANYID) {
            abort(403);
        }

        $locations = Location::where('STATUS', 'active')
            ->when($company->LOCATIONID, fn ($q) => $q->orWhere('LOCATIONID', $company->LOCATIONID))
            ->orderBy('LOCATION')
            ->get(['LOCATIONID', 'LOCATION']);

        return view('admin.companies.form', compact('company', 'locations'));
    }

    public function update(Request $request, Company $company)
    {
        $isCompany = session()->has('company_id');

        if ($isCompany && (int) session('company_id') !== (int) $company->COMPANYID) {
            abort(403);
        }

        $rules = [
            'COMPANYNAME' => 'required|string|max:150',
            'COMPANYEMAIL' => 'nullable|email|max:150|unique:tblcompany,COMPANYEMAIL,'.$company->COMPANYID.',COMPANYID',
            'COMPANYCONTACTNO' => 'required|string|max:50',
            'LOCATIONID' => [
                $isCompany ? 'required' : 'nullable',
                'integer',
                Rule::exists('tbllocation', 'LOCATIONID')->where(
                    fn ($q) => $q->where('STATUS', 'active')->orWhere('LOCATIONID', $company->LOCATIONID)
                ),
            ],
            'COMPANYADDRESS' => 'required|string|max:255',
            'COMPANYMISSION' => 'nullable|string|max:1000',
            'COMPANYLOGO' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'remove_logo' => 'nullable|boolean',
            'COMPANYPASSWORD' => 'nullable|string|min:6',
        ];

        if (! $isCompany) {
            $rules['COMPANYSTATUS'] = 'required|in:active,inactive,pending';
        }

        $validated = $request->validate($rules);

        if ($request->boolean('remove_logo') && $company->COMPANYLOGO) {
            $this->deleteStoredLogo($company->COMPANYLOGO);
            $validated['COMPANYLOGO'] = null;
        }

        if ($request->hasFile('COMPANYLOGO')) {
            if ($company->COMPANYLOGO) {
                $this->deleteStoredLogo($company->COMPANYLOGO);
            }
            $storedPath = $request->file('COMPANYLOGO')->store('companies', 'public');
            $validated['COMPANYLOGO'] = 'storage/'.$storedPath;
        } elseif (! $request->boolean('remove_logo')) {
            unset($validated['COMPANYLOGO']);
        }

        unset($validated['remove_logo']);

        if (! empty($validated['COMPANYPASSWORD'])) {
            $validated['COMPANYPASSWORD'] = Hash::make($validated['COMPANYPASSWORD']);
        } else {
            unset($validated['COMPANYPASSWORD']);
        }

        $validated['COMPANYMISSION'] = $validated['COMPANYMISSION'] ?? '';

        $company->update($validated);

        if ($isCompany) {
            session(['company_name' => $company->COMPANYNAME]);
        }

        return redirect()->route('admin.companies.index')->with('success', 'Company updated successfully.');
    }

    public function approve(Company $company)
    {
        abort_if(session()->has('company_id'), 403);

        $company->update(['COMPANYSTATUS' => 'active']);

        return back()->with('success', "{$company->COMPANYNAME} has been approved and is now active.");
    }

    public function toggleStatus(Company $company)
    {
        abort_if(session()->has('company_id'), 403);

        $nextStatus = $company->COMPANYSTATUS === 'active' ? 'inactive' : 'active';
        $company->update(['COMPANYSTATUS' => $nextStatus]);

        return back()->with('success', "{$company->COMPANYNAME} status changed to {$nextStatus}.");
    }

    public function toggleAutoAccept()
    {
        abort_if(session()->has('company_id'), 403);

        $current = Setting::getValue('auto_accept_companies', '0') === '1';
        $next = $current ? '0' : '1';
        Setting::setValue('auto_accept_companies', $next);

        $msg = $next === '1'
            ? 'Auto-Accept Companies is now ENABLED. New companies will be active immediately.'
            : 'Auto-Accept Companies is now DISABLED. New companies will require admin approval.';

        return back()->with('success', $msg);
    }

    public function destroy(Company $company)
    {
        abort_if(session()->has('company_id'), 403);

        if ($company->COMPANYLOGO) {
            $this->deleteStoredLogo($company->COMPANYLOGO);
        }

        $company->delete();

        return redirect()->route('admin.companies.index')->with('success', 'Company deleted.');
    }

    private function deleteStoredLogo(string $logoPath): void
    {
        $relativePath = ltrim(str_replace('storage/', '', str_replace('\\', '/', $logoPath)), '/');

        if ($relativePath !== '' && Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }
    }
}
