@extends('layouts.app')

@section('title', 'Apply for ' . $job->OCCUPATIONTITLE . ' — ERIS')

@section('content')
@php
    $company = $job->company;
    $applicantName = trim($applicant->FNAME . ' ' . ($applicant->MNAME ? $applicant->MNAME . ' ' : '') . $applicant->LNAME);
@endphp

<section class="bg-[#f8faff] bg-[linear-gradient(to_right,rgba(23,105,232,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(23,105,232,0.03)_1px,transparent_1px)] bg-[size:42px_42px] py-12 md:py-16">
    <div class="container max-w-5xl">
        <div class="mb-6">
            <a href="{{ route('jobs.show', $job) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand hover:text-brand-dark">
                <i class="fa-solid fa-arrow-left"></i> Back to Vacancy Details
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                <i class="fa-solid fa-circle-exclamation mr-2 text-rose-600"></i> {{ $errors->first() }}
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            {{-- Left Column: Job Summary --}}
            <div class="lg:col-span-1">
                <div class="rounded-2xl border border-[#e6edf8] bg-white p-6 shadow-[0_12px_32px_rgba(23,70,140,0.06)]">
                    <span class="inline-block rounded-full bg-brand-soft px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-brand">
                        Job Summary
                    </span>

                    <h1 class="mt-2 font-head text-lg font-extrabold text-[#142b4d]">
                        {{ $job->OCCUPATIONTITLE }}
                    </h1>
                    <p class="mt-1 text-xs font-bold text-brand">
                        {{ $company->COMPANYNAME ?? 'Employer' }}
                    </p>

                    <dl class="mt-5 space-y-3 border-t border-line pt-4 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">Category</dt>
                            <dd class="font-bold text-[#152b4b]">{{ $job->CATEGORY }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">Job Type</dt>
                            <dd class="font-bold text-[#152b4b]">{{ $job->DURATION_EMPLOYEMENT ?: 'Full-time' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">Location</dt>
                            <dd class="text-right font-bold text-[#152b4b]">{{ $job->LOCATION ?: ($company->COMPANYADDRESS ?? 'Flexible') }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">Salary</dt>
                            <dd class="font-bold text-[#152b4b]">
                                {{ $job->IS_NEGOTIABLE ? 'Negotiable' : number_format((float) $job->SALARIES, 0) . ' / month' }}
                            </dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">Vacancies</dt>
                            <dd class="font-bold text-[#152b4b]">{{ $job->REQ_NO_EMPLOYEES }}</dd>
                        </div>
                        @if ($job->DEADLINE)
                            <div class="flex items-center justify-between gap-2">
                                <dt class="text-muted">Deadline</dt>
                                <dd class="font-bold text-rose-600">{{ $job->DEADLINE->format('M d, Y') }}</dd>
                            </div>
                        @endif
                    </dl>

                    @if (!empty($job->JOBDESCRIPTION))
                        <div class="mt-4 border-t border-line pt-4">
                            <h2 class="mb-1.5 text-[11px] font-extrabold uppercase tracking-wider text-muted">Role Overview</h2>
                            <p class="text-xs leading-relaxed text-[#52627a]">
                                {{ \Illuminate\Support\Str::limit($job->JOBDESCRIPTION, 240) }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Right Column: CV & Cover Letter Form --}}
            <div class="lg:col-span-2">
                <form action="{{ route('jobs.apply', $job) }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="rounded-2xl border border-[#e6edf8] bg-white p-6 shadow-[0_12px_32px_rgba(23,70,140,0.06)] sm:p-8">
                    @csrf

                    <div class="border-b border-line pb-4">
                        <span class="inline-block rounded-full bg-brand-soft px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-brand">
                            Submit Application
                        </span>
                        <h2 class="mt-1.5 font-head text-xl font-extrabold text-[#142b4d]">
                            Apply as {{ $applicantName ?: $applicant->USERNAME }}
                        </h2>
                        <p class="mt-0.5 text-xs text-muted">
                            Once submitted, your application is locked and cannot be edited. Review your CV and cover letter carefully.
                        </p>
                    </div>

                    <div class="mt-6 space-y-5">
                        <div>
                            <label for="cv" class="mb-1.5 block text-xs font-bold text-[#152b4b]">
                                Upload CV / Resume (PDF, DOC, DOCX) *
                            </label>
                            <input type="file"
                                   id="cv"
                                   name="cv"
                                   accept=".pdf,.doc,.docx"
                                   required
                                   class="w-full cursor-pointer rounded-xl border border-[#dce4f0] bg-slate-50/70 px-3.5 py-2.5 text-xs text-ink file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand file:px-3.5 file:py-1.5 file:text-xs file:font-bold file:text-white hover:file:bg-brand-dark">
                            <p class="mt-1 text-[11px] text-muted">Maximum file size: 5 MB.</p>
                            @error('cv') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="cover_letter" class="mb-1.5 block text-xs font-bold text-[#152b4b]">
                                Cover Letter *
                            </label>
                            <textarea id="cover_letter"
                                      name="cover_letter"
                                      rows="8"
                                      required
                                      minlength="20"
                                      maxlength="5000"
                                      placeholder="Introduce yourself, highlight relevant skills and experience, and explain why you are a great fit for {{ $job->OCCUPATIONTITLE }}..."
                                      class="w-full rounded-xl border border-[#dce4f0] px-4 py-3 text-sm leading-relaxed text-ink outline-none focus:border-brand">{{ old('cover_letter') }}</textarea>
                            <p class="mt-1 text-[11px] text-muted">Minimum 20 characters, up to 5,000 characters.</p>
                            @error('cover_letter') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mt-7 flex flex-wrap items-center justify-end gap-3 border-t border-line pt-5">
                        <a href="{{ route('jobs.show', $job) }}"
                           class="rounded-full border border-line px-5 py-2.5 text-xs font-bold text-muted transition hover:bg-slate-50">
                            Cancel
                        </a>
                        <button type="submit"
                                class="inline-flex cursor-pointer items-center gap-2 rounded-full bg-brand px-7 py-2.5 text-xs font-bold text-white shadow-[0_8px_18px_rgba(23,105,232,0.24)] transition hover:bg-brand-dark">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Submit Application</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
