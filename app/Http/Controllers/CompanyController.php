<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(): View
    {
        $companies = Company::active()
            ->withCount(['jobs' => fn ($q) => $q->visibleOnPortal()])
            ->orderBy('COMPANYNAME')
            ->get();

        return view('companies.index', compact('companies'));
    }
}
