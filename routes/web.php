<?php

use App\Http\Controllers\Admin\AdminApplicantController;
use App\Http\Controllers\Admin\AdminApplicationController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminCompanyController;
use App\Http\Controllers\Admin\AdminEventController;
use App\Http\Controllers\Admin\AdminJobController;
use App\Http\Controllers\Admin\AdminLocationController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ApplicantAuthController;
use App\Http\Controllers\ApplicantCvController;
use App\Http\Controllers\ApplicantDashboardController;
use App\Http\Controllers\CompanyAuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\JobController;
use App\Http\Middleware\EnsurePanelAuthenticated;
use App\Models\Location;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/search', [JobController::class, 'search'])->name('jobs.search');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');
Route::get('/jobs/{job}/apply', [JobApplicationController::class, 'create'])->name('jobs.apply.create');
Route::post('/jobs/{job}/apply', [JobApplicationController::class, 'store'])->name('jobs.apply');

Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('companies.show');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');

// Unified Public Sign In & Create Account (Role-Switched UI)
Route::get('/login', function () {
    if (session()->has('applicant_id')) {
        return redirect()->route('applicant.dashboard');
    }
    if (session()->has('company_id') || session()->has('admin_user_id')) {
        return redirect()->route('admin.dashboard');
    }

    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    if (session()->has('applicant_id')) {
        return redirect()->route('applicant.dashboard');
    }
    if (session()->has('company_id') || session()->has('admin_user_id')) {
        return redirect()->route('admin.dashboard');
    }

    $locations = Location::where('STATUS', 'active')
        ->orderBy('LOCATION')
        ->get(['LOCATIONID', 'LOCATION']);

    return view('auth.register', compact('locations'));
})->name('register');

// Job Seeker (Applicant) Auth & Dashboard Actions
Route::prefix('applicant')->name('applicant.')->group(function () {
    Route::get('/register', fn () => redirect()->route('register', ['role' => 'applicant']))->name('register');
    Route::post('/register', [ApplicantAuthController::class, 'register'])->name('register.store');
    Route::get('/login', fn () => redirect()->route('login', ['role' => 'applicant']))->name('login');
    Route::post('/login', [ApplicantAuthController::class, 'login'])->name('login.attempt');
    Route::post('/logout', [ApplicantAuthController::class, 'logout'])->name('logout');

    // Candidate Dashboard, Profile Update & CV Download
    Route::get('/dashboard', [ApplicantDashboardController::class, 'index'])->name('dashboard');
    Route::put('/profile', [ApplicantDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::get('/applications/{application}/cv', [ApplicantDashboardController::class, 'downloadCv'])->name('applications.cv');

    // Candidate CV Builder (Multi-CV Profiles)
    Route::get('/cv', [ApplicantCvController::class, 'index'])->name('cv.index');
    Route::get('/cv/create', [ApplicantCvController::class, 'create'])->name('cv.create');
    Route::get('/cv/{cvId}/edit', [ApplicantCvController::class, 'edit'])->name('cv.edit');
    Route::post('/cv', [ApplicantCvController::class, 'store'])->name('cv.store');
    Route::post('/cv/{cvId}/clone', [ApplicantCvController::class, 'clone'])->name('cv.clone');
    Route::patch('/cv/{cvId}/default', [ApplicantCvController::class, 'setDefault'])->name('cv.default');
    Route::post('/cv/parse', [ApplicantCvController::class, 'parse'])->name('cv.parse');
    Route::delete('/cv/{cvId}', [ApplicantCvController::class, 'destroy'])->name('cv.destroy');
});

// Employer (Company) Auth Actions
Route::prefix('company')->name('company.')->group(function () {
    Route::get('/register', fn () => redirect()->route('register', ['role' => 'company']))->name('register');
    Route::post('/register', [CompanyAuthController::class, 'register'])->name('register.store');
    Route::get('/login', fn () => redirect()->route('login', ['role' => 'company']))->name('login');
    Route::post('/login', [CompanyAuthController::class, 'login'])->name('login.attempt');
    Route::post('/logout', [CompanyAuthController::class, 'logout'])->name('logout');
});

// Dedicated Admin Login & Logout
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.attempt');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
});

// Protected Admin & Employer Panel
Route::prefix('admin')->name('admin.')->middleware(EnsurePanelAuthenticated::class)->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Companies
    Route::get('/companies', [AdminCompanyController::class, 'index'])->name('companies.index');
    Route::get('/companies/create', [AdminCompanyController::class, 'create'])->name('companies.create');
    Route::post('/companies', [AdminCompanyController::class, 'store'])->name('companies.store');
    Route::get('/companies/{company}/edit', [AdminCompanyController::class, 'edit'])->name('companies.edit');
    Route::put('/companies/{company}', [AdminCompanyController::class, 'update'])->name('companies.update');
    Route::delete('/companies/{company}', [AdminCompanyController::class, 'destroy'])->name('companies.destroy');
    Route::patch('/companies/{company}/approve', [AdminCompanyController::class, 'approve'])->name('companies.approve');
    Route::patch('/companies/{company}/toggle-status', [AdminCompanyController::class, 'toggleStatus'])->name('companies.toggle-status');
    Route::post('/companies/toggle-auto-accept', [AdminCompanyController::class, 'toggleAutoAccept'])->name('companies.toggle-auto-accept');

    // Vacancies
    Route::get('/jobs', [AdminJobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/create', [AdminJobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [AdminJobController::class, 'store'])->name('jobs.store');
    Route::get('/jobs/{job}/edit', [AdminJobController::class, 'edit'])->name('jobs.edit');
    Route::put('/jobs/{job}', [AdminJobController::class, 'update'])->name('jobs.update');
    Route::patch('/jobs/{job}/approve', [AdminJobController::class, 'approve'])->name('jobs.approve');
    Route::patch('/jobs/{job}/toggle-status', [AdminJobController::class, 'toggleStatus'])->name('jobs.toggle-status');
    Route::delete('/jobs/{job}', [AdminJobController::class, 'destroy'])->name('jobs.destroy');

    // Locations (Admin Only)
    Route::get('/locations', [AdminLocationController::class, 'index'])->name('locations.index');
    Route::post('/locations', [AdminLocationController::class, 'store'])->name('locations.store');
    Route::put('/locations/{location}', [AdminLocationController::class, 'update'])->name('locations.update');
    Route::patch('/locations/{location}/toggle-status', [AdminLocationController::class, 'toggleStatus'])->name('locations.toggle-status');
    Route::delete('/locations/{location}', [AdminLocationController::class, 'destroy'])->name('locations.destroy');

    // Events & Circulars (Admin Only)
    Route::get('/events', [AdminEventController::class, 'index'])->name('events.index');
    Route::get('/events/create', [AdminEventController::class, 'create'])->name('events.create');
    Route::post('/events', [AdminEventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}/edit', [AdminEventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [AdminEventController::class, 'update'])->name('events.update');
    Route::patch('/events/{event}/toggle-status', [AdminEventController::class, 'toggleStatus'])->name('events.toggle-status');
    Route::delete('/events/{event}', [AdminEventController::class, 'destroy'])->name('events.destroy');

    // Applications
    Route::get('/applications', [AdminApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}', [AdminApplicationController::class, 'show'])->name('applications.show');
    Route::get('/applications/{application}/cv', [AdminApplicationController::class, 'downloadCv'])->name('applications.cv');
    Route::put('/applications/{application}', [AdminApplicationController::class, 'update'])->name('applications.update');
    Route::delete('/applications/{application}', [AdminApplicationController::class, 'destroy'])->name('applications.destroy');

    // Categories (Admin Only)
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    // Applicants (Admin Only)
    Route::get('/applicants', [AdminApplicantController::class, 'index'])->name('applicants.index');
    Route::get('/applicants/{applicant}', [AdminApplicantController::class, 'show'])->name('applicants.show');
    Route::get('/applicants/{applicant}/edit', [AdminApplicantController::class, 'edit'])->name('applicants.edit');
    Route::put('/applicants/{applicant}', [AdminApplicantController::class, 'update'])->name('applicants.update');
    Route::patch('/applicants/{applicant}/toggle-status', [AdminApplicantController::class, 'toggleStatus'])->name('applicants.toggle-status');
    Route::delete('/applicants/{applicant}', [AdminApplicantController::class, 'destroy'])->name('applicants.destroy');

    // Admin Users (Admin Only)
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});
