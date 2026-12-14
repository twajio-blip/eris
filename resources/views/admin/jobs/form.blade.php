@extends('layouts.admin')

@php
    $isCompany = session()->has('company_id');
@endphp

@section('title', ($job->exists ? 'Edit Vacancy' : 'Post Vacancy') . ' — ERIS')
@section('page_title', $job->exists ? 'Edit Vacancy' : 'Post Vacancy')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="mb-4">
        <a href="{{ route('admin.jobs.index') }}" class="text-xs font-bold text-brand hover:text-brand-dark">
            <i class="fa-solid fa-arrow-left mr-1"></i> Back to {{ $isCompany ? 'My Vacancies' : 'Vacancies' }}
        </a>
    </div>

    <form action="{{ $job->exists ? route('admin.jobs.update', $job) : route('admin.jobs.store') }}"
          method="POST"
          class="rounded-2xl border border-[#e9eef6] bg-white p-6 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
        @csrf
        @if ($job->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            {{-- Company Selector (Admin Only) --}}
            @if (!$isCompany)
                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company *</label>
                    <select name="COMPANYID" required
                            class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm font-semibold text-ink outline-none focus:border-brand">
                        <option value="">Select a Company</option>
                        @foreach ($companies as $comp)
                            <option value="{{ $comp->COMPANYID }}" @selected((string) old('COMPANYID', $job->COMPANYID) === (string) $comp->COMPANYID)>
                                {{ $comp->COMPANYNAME }}
                            </option>
                        @endforeach
                    </select>
                    @error('COMPANYID') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            @endif

            {{-- Occupation Title --}}
            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Occupation / Job Title *</label>
                <input type="text"
                       name="OCCUPATIONTITLE"
                       value="{{ old('OCCUPATIONTITLE', $job->OCCUPATIONTITLE) }}"
                       required
                       maxlength="90"
                       placeholder="e.g. Senior Laravel Developer"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('OCCUPATIONTITLE') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Category --}}
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Job Category *</label>
                <select name="CATEGORY" required
                        class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm font-semibold text-ink outline-none focus:border-brand">
                    <option value="">Select Category</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->CATEGORY }}" @selected(old('CATEGORY', $job->CATEGORY) === $cat->CATEGORY)>
                            {{ $cat->CATEGORY }}
                        </option>
                    @endforeach
                </select>
                @error('CATEGORY') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Status --}}
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Vacancy Status *</label>
                @if ($isCompany && (!$job->exists || $job->JOBSTATUS === 'pending'))
                    <div class="flex items-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-xs font-semibold text-amber-800">
                        <i class="fa-solid fa-clock"></i>
                        <span>Pending Admin Approval</span>
                    </div>
                    <p class="mt-1 text-[11px] text-muted">An administrator must approve this vacancy before it appears on the portal.</p>
                @else
                    <select name="JOBSTATUS" required
                            class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm font-semibold text-ink outline-none focus:border-brand">
                        <option value="active" @selected(old('JOBSTATUS', $job->JOBSTATUS ?? 'active') === 'active')>Active (Visible on Portal)</option>
                        <option value="deactive" @selected(old('JOBSTATUS', $job->JOBSTATUS) === 'deactive')>Deactive (Hidden)</option>
                        @if (!$isCompany)
                            <option value="pending" @selected(old('JOBSTATUS', $job->JOBSTATUS) === 'pending')>Pending Approval</option>
                        @endif
                    </select>
                    @error('JOBSTATUS') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                @endif
            </div>

            {{-- Job Location --}}
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Location *</label>
                @php
                    $selectedLocation = old('LOCATION', $job->LOCATION);
                @endphp
                <select name="LOCATION" required
                        class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm font-semibold text-ink outline-none focus:border-brand">
                    <option value="">Select Location</option>
                    @foreach ($locations as $loc)
                        <option value="{{ $loc->LOCATION }}" @selected($selectedLocation === $loc->LOCATION)>
                            {{ $loc->LOCATION }}
                        </option>
                    @endforeach
                    @if ($selectedLocation && !$locations->contains('LOCATION', $selectedLocation))
                        <option value="{{ $selectedLocation }}" selected>{{ $selectedLocation }} (Inactive)</option>
                    @endif
                </select>
                @error('LOCATION') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Required Experience --}}
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Experience Requirement</label>
                <input type="text"
                       name="EXPERIENCE"
                       value="{{ old('EXPERIENCE', $job->EXPERIENCE) }}"
                       maxlength="255"
                       placeholder="e.g. 2+ years in Laravel / Fresher"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('EXPERIENCE') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Preferred Age Range --}}
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Preferred Age (Min - Max)</label>
                <div class="grid grid-cols-2 gap-2.5">
                    <input type="number"
                           name="AGE_MIN"
                           value="{{ old('AGE_MIN', $job->AGE_MIN) }}"
                           min="14"
                           max="80"
                           placeholder="Min age (e.g. 22)"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                    <input type="number"
                           name="AGE_MAX"
                           value="{{ old('AGE_MAX', $job->AGE_MAX) }}"
                           min="14"
                           max="80"
                           placeholder="Max age (e.g. 35)"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                </div>
                @error('AGE_MIN') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                @error('AGE_MAX') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Preferred Sex --}}
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Preferred Gender *</label>
                @php
                    $selectedSex = old('PREFEREDSEX', $job->PREFEREDSEX ?? 'Male/Female');
                @endphp
                <select name="PREFEREDSEX" required
                        class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm font-semibold text-ink outline-none focus:border-brand">
                    <option value="Male/Female" @selected($selectedSex === 'Male/Female')>Male / Female (Any)</option>
                    <option value="Male" @selected($selectedSex === 'Male')>Male</option>
                    <option value="Female" @selected($selectedSex === 'Female')>Female</option>
                </select>
                @error('PREFEREDSEX') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Salary & Negotiable --}}
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Salary *</label>
                <input type="number"
                       step="0.01"
                       min="0"
                       name="SALARIES"
                       value="{{ old('SALARIES', $job->SALARIES ?? 0) }}"
                       required
                       placeholder="e.g. 45000 (0 if strictly negotiable)"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                <label class="mt-2 inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-[#152b4b]">
                    <input type="checkbox"
                           name="IS_NEGOTIABLE"
                           value="1"
                           @checked((bool) old('IS_NEGOTIABLE', $job->IS_NEGOTIABLE))
                           class="h-4 w-4 rounded border-[#dce4f0] text-brand focus:ring-brand">
                    <span>Salary is Negotiable</span>
                </label>
                @error('SALARIES') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                @error('IS_NEGOTIABLE') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Employment Type / Time --}}
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Employment Type / Time *</label>
                @php
                    $selectedDuration = old('DURATION_EMPLOYEMENT', $job->DURATION_EMPLOYEMENT);
                    $durationOptions = ['Full-time', 'Part-time', 'Contract', 'Internship', 'Remote'];
                @endphp
                <select name="DURATION_EMPLOYEMENT" required
                        class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm font-semibold text-ink outline-none focus:border-brand">
                    @foreach ($durationOptions as $opt)
                        <option value="{{ $opt }}" @selected($selectedDuration === $opt)>{{ $opt }}</option>
                    @endforeach
                    @if ($selectedDuration && !in_array($selectedDuration, $durationOptions, true))
                        <option value="{{ $selectedDuration }}" selected>{{ $selectedDuration }}</option>
                    @endif
                </select>
                @error('DURATION_EMPLOYEMENT') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Required Employees --}}
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Required No. of Employees *</label>
                <input type="number"
                       name="REQ_NO_EMPLOYEES"
                       value="{{ old('REQ_NO_EMPLOYEES', $job->REQ_NO_EMPLOYEES ?? 1) }}"
                       min="1"
                       max="999"
                       required
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('REQ_NO_EMPLOYEES') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Sector / Vacancy Note --}}
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Sector / Department Note</label>
                <input type="text"
                       name="SECTOR_VACANCY"
                       value="{{ old('SECTOR_VACANCY', $job->SECTOR_VACANCY) }}"
                       placeholder="e.g. Private Sector — Engineering"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('SECTOR_VACANCY') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Application Start Date & Time --}}
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Application Start Date &amp; Time</label>
                <input type="datetime-local"
                       name="STARTTIME"
                       value="{{ old('STARTTIME', $job->STARTTIME?->format('Y-m-d\TH:i')) }}"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                <p class="mt-1 text-[11px] text-muted">Leave blank to open immediately.</p>
                @error('STARTTIME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Application End Date & Time --}}
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Application End Date &amp; Time</label>
                <input type="datetime-local"
                       name="DEADLINE"
                       value="{{ old('DEADLINE', $job->DEADLINE?->format('Y-m-d\TH:i')) }}"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                <p class="mt-1 text-[11px] text-muted">Leave blank if there is no closing deadline.</p>
                @error('DEADLINE') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Qualification & Work Experience --}}
            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Qualification &amp; Work Experience *</label>
                <textarea name="QUALIFICATION_WORKEXPERIENCE"
                          rows="3"
                          required
                          placeholder="Required degree, skills, certifications, and years of experience..."
                          class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">{{ old('QUALIFICATION_WORKEXPERIENCE', $job->QUALIFICATION_WORKEXPERIENCE) }}</textarea>
                @error('QUALIFICATION_WORKEXPERIENCE') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Job Description --}}
            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Job Description &amp; Responsibilities *</label>
                <textarea name="JOBDESCRIPTION"
                          rows="4"
                          required
                          placeholder="Outline key responsibilities, daily tasks, and benefits..."
                          class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">{{ old('JOBDESCRIPTION', $job->JOBDESCRIPTION) }}</textarea>
                @error('JOBDESCRIPTION') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Application Methods (Portal / External Link / Email) --}}
            <div class="sm:col-span-2 rounded-2xl border border-[#dce4f0] bg-[#fafcff] p-4 sm:p-5">
                <div class="mb-3">
                    <h3 class="font-head text-sm font-extrabold text-[#152b4b]">Application Methods</h3>
                    <p class="text-xs text-muted">Choose how applicants can apply for this vacancy. You can keep any one or all three active.</p>
                </div>

                <div class="space-y-4">
                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-[#e3ebf6] bg-white p-3.5">
                        <input type="checkbox"
                               name="ALLOW_PORTAL_APPLY"
                               value="1"
                               @checked((bool) old('ALLOW_PORTAL_APPLY', $job->exists ? $job->allowsPortalApply() : true))
                               class="mt-0.5 h-4 w-4 rounded border-[#dce4f0] text-brand focus:ring-brand">
                        <div>
                            <span class="block text-xs font-bold text-[#152b4b]">Allow Apply via ERIS Portal</span>
                            <span class="block text-[11px] text-muted">Shows the standard Apply button so applicants submit their CV &amp; Cover Letter directly inside ERIS. Uncheck to hide it.</span>
                        </div>
                    </label>
                    @error('ALLOW_PORTAL_APPLY') <p class="text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company External Apply Link (Optional)</label>
                            <input type="url"
                                   name="APPLY_URL"
                                   value="{{ old('APPLY_URL', $job->APPLY_URL) }}"
                                   maxlength="500"
                                   placeholder="https://careers.company.com/apply/123"
                                   class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                            <p class="mt-1 text-[11px] text-muted">Shows an "Apply on Company Website" button.</p>
                            @error('APPLY_URL') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Apply via Email (Optional)</label>
                            <input type="email"
                                   name="APPLY_EMAIL"
                                   value="{{ old('APPLY_EMAIL', $job->APPLY_EMAIL) }}"
                                   maxlength="150"
                                   placeholder="hr@company.com"
                                   class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                            <p class="mt-1 text-[11px] text-muted">Instructs applicants to send their CV to this email.</p>
                            @error('APPLY_EMAIL') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-2.5">
            <a href="{{ route('admin.jobs.index') }}"
               class="rounded-full border border-line px-5 py-2 text-xs font-bold text-muted hover:bg-slate-50">
                Cancel
            </a>
            <button type="submit"
                    class="cursor-pointer rounded-full bg-brand px-6 py-2 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] hover:bg-brand-dark">
                {{ $job->exists ? 'Update Vacancy' : 'Publish Vacancy' }}
            </button>
        </div>
    </form>
</div>
@endsection