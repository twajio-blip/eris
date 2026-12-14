@extends('layouts.admin')

@php
    $isCompany = session()->has('company_id');
    $applicant = $application->applicant;
    $fullName = $applicant
        ? trim($applicant->FNAME . ' ' . ($applicant->MNAME ? $applicant->MNAME . ' ' : '') . $applicant->LNAME)
        : ($application->APPLICANT ?: 'Unknown Applicant');

    $cv = $application->attachment ?? $application->latestAttachment;

    $isPending = $application->isPending();
    $isApproved = $application->isApproved();
    $currentDecision = $isPending ? 'pending' : ($isApproved ? 'approved' : 'rejected');
@endphp

@section('title', 'Review Application — ERIS')
@section('page_title', 'Review Application')

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="mb-4">
        <a href="{{ route('admin.applications.index') }}" class="text-xs font-bold text-brand hover:text-brand-dark">
            <i class="fa-solid fa-arrow-left mr-1"></i> Back to Applications
        </a>
    </div>

    @if (session('success'))
        <div class="mb-5 flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            <span><i class="fa-solid fa-circle-check mr-2 text-emerald-600"></i> {{ session('success') }}</span>
        </div>
    @endif

    @error('cv')
        <div class="mb-5 flex items-center justify-between rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
            <span><i class="fa-solid fa-circle-exclamation mr-2 text-rose-600"></i> {{ $message }}</span>
        </div>
    @enderror

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Left Column: Applicant & Vacancy Summary --}}
        <div class="space-y-6 lg:col-span-2">
            {{-- Applicant Details Card --}}
            <div class="rounded-2xl border border-[#e9eef6] bg-white p-6 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-line pb-4">
                    <div class="flex items-center gap-3.5">
                        <div class="grid h-14 w-14 shrink-0 place-items-center overflow-hidden rounded-2xl border border-[#dce4f0] bg-[#fafcff]">
                            @if (!empty($applicant?->APPLICANTPHOTO))
                                <img src="{{ asset($applicant->APPLICANTPHOTO) }}" alt="{{ $fullName }}" class="h-full w-full object-cover">
                            @else
                                <span class="font-head text-lg font-extrabold text-brand">{{ strtoupper(substr($fullName ?: 'A', 0, 1)) }}</span>
                            @endif
                        </div>

                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-brand">Applicant Profile</span>
                            <h2 class="mt-0.5 font-head text-xl font-extrabold text-[#152b4b]">{{ $fullName }}</h2>
                            @if ($applicant?->DEGREE)
                                <p class="mt-0.5 text-xs font-semibold text-slate-600">{{ $applicant->DEGREE }}</p>
                            @endif
                        </div>
                    </div>

                    @if ($isPending)
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800">Pending Review</span>
                    @elseif ($isApproved)
                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">Approved</span>
                    @else
                        <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-bold text-rose-700">Declined</span>
                    @endif
                </div>

                @if ($applicant)
                    {{-- Personal & Family Information --}}
                    <div class="mt-5">
                        <h3 class="mb-3 text-[11px] font-extrabold uppercase tracking-wider text-brand">Personal &amp; Family Information</h3>
                        <dl class="grid grid-cols-1 gap-4 text-xs sm:grid-cols-2">
                            <div>
                                <dt class="font-bold text-muted">Father's Name</dt>
                                <dd class="mt-0.5 font-semibold text-[#152b4b]">{{ $applicant->FATHER_NAME ?: 'N/A' }}</dd>
                            </div>
                            <div>
                                <dt class="font-bold text-muted">Mother's Name</dt>
                                <dd class="mt-0.5 font-semibold text-[#152b4b]">{{ $applicant->MOTHER_NAME ?: 'N/A' }}</dd>
                            </div>
                            <div>
                                <dt class="font-bold text-muted">Gender / Civil Status</dt>
                                <dd class="mt-0.5 font-semibold text-[#152b4b]">
                                    {{ $applicant->SEX ?: 'N/A' }} • {{ $applicant->CIVILSTATUS ?: 'N/A' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="font-bold text-muted">Age / Birthdate</dt>
                                <dd class="mt-0.5 font-semibold text-[#152b4b]">
                                    {{ $applicant->AGE ? $applicant->AGE . ' yrs' : 'N/A' }}
                                    @if ($applicant->BIRTHDATE)
                                        ({{ $applicant->BIRTHDATE->format('M d, Y') }})
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="font-bold text-muted">Religion</dt>
                                <dd class="mt-0.5 font-semibold text-[#152b4b]">{{ $applicant->RELIGION ?: 'N/A' }}</dd>
                            </div>
                            <div>
                                <dt class="font-bold text-muted">Blood Group</dt>
                                <dd class="mt-0.5 font-semibold text-[#152b4b]">{{ $applicant->BLOOD_GROUP ?: 'N/A' }}</dd>
                            </div>
                            <div>
                                <dt class="font-bold text-muted">Nationality</dt>
                                <dd class="mt-0.5 font-semibold text-[#152b4b]">{{ $applicant->NATIONALITY ?: 'N/A' }}</dd>
                            </div>
                            <div>
                                <dt class="font-bold text-muted">Birthplace</dt>
                                <dd class="mt-0.5 font-semibold text-[#152b4b]">{{ $applicant->BIRTHPLACE ?: 'N/A' }}</dd>
                            </div>
                            <div>
                                <dt class="font-bold text-muted">National ID</dt>
                                <dd class="mt-0.5 font-semibold text-[#152b4b]">{{ $applicant->NATIONALID ?: 'N/A' }}</dd>
                            </div>
                            <div>
                                <dt class="font-bold text-muted">Applied On</dt>
                                <dd class="mt-0.5 font-semibold text-[#152b4b]">{{ $application->REGISTRATIONDATE?->format('M d, Y') ?? 'N/A' }}</dd>
                            </div>
                        </dl>
                    </div>

                    {{-- Contact & Address Information --}}
                    <div class="mt-5 border-t border-line pt-5">
                        <h3 class="mb-3 text-[11px] font-extrabold uppercase tracking-wider text-brand">Contact &amp; Address Information</h3>
                        <dl class="grid grid-cols-1 gap-4 text-xs sm:grid-cols-2">
                            <div>
                                <dt class="font-bold text-muted">Email Address</dt>
                                <dd class="mt-0.5 font-semibold text-[#152b4b]">{{ $applicant->EMAILADDRESS ?: 'N/A' }}</dd>
                            </div>
                            <div>
                                <dt class="font-bold text-muted">Contact Number</dt>
                                <dd class="mt-0.5 font-semibold text-[#152b4b]">{{ $applicant->CONTACTNO ?: 'N/A' }}</dd>
                            </div>
                            <div>
                                <dt class="font-bold text-muted">Present Address</dt>
                                <dd class="mt-0.5 font-semibold text-[#152b4b]">{{ $applicant->ADDRESS ?: 'N/A' }}</dd>
                            </div>
                            <div>
                                <dt class="font-bold text-muted">Permanent Address</dt>
                                <dd class="mt-0.5 font-semibold text-[#152b4b]">{{ $applicant->PERMANENT_ADDRESS ?: 'N/A' }}</dd>
                            </div>
                            <div>
                                <dt class="font-bold text-muted">Emergency Contact Name</dt>
                                <dd class="mt-0.5 font-semibold text-[#152b4b]">{{ $applicant->EMERGENCY_CONTACT_NAME ?: 'N/A' }}</dd>
                            </div>
                            <div>
                                <dt class="font-bold text-muted">Emergency Contact Number</dt>
                                <dd class="mt-0.5 font-semibold text-[#152b4b]">{{ $applicant->EMERGENCY_CONTACT_NO ?: 'N/A' }}</dd>
                            </div>
                        </dl>
                    </div>

                    {{-- Full Education History --}}
                    <div class="mt-5 border-t border-line pt-5">
                        <h3 class="mb-3 text-[11px] font-extrabold uppercase tracking-wider text-brand">
                            Education History (Highest: {{ $applicant->DEGREE ?: 'N/A' }})
                        </h3>
                        @php $eduList = is_array($applicant->EDUCATION_HISTORY) ? $applicant->EDUCATION_HISTORY : []; @endphp
                        @if (!empty($eduList))
                            <div class="overflow-x-auto rounded-xl border border-[#e9eef6]">
                                <table class="w-full border-collapse text-left text-xs">
                                    <thead class="border-b border-line bg-slate-50 text-[10px] font-extrabold uppercase text-muted">
                                        <tr>
                                            <th class="px-3 py-2">Level</th>
                                            <th class="px-3 py-2">Degree / Major</th>
                                            <th class="px-3 py-2">Institution</th>
                                            <th class="px-3 py-2">Board / Univ.</th>
                                            <th class="px-3 py-2">Year</th>
                                            <th class="px-3 py-2">Result</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-line">
                                        @foreach ($eduList as $edu)
                                            <tr>
                                                <td class="px-3 py-2 font-bold text-[#152b4b]">{{ $edu['level'] ?: '—' }}</td>
                                                <td class="px-3 py-2">{{ $edu['degree'] ?: '—' }}</td>
                                                <td class="px-3 py-2">{{ $edu['institution'] ?: '—' }}</td>
                                                <td class="px-3 py-2">{{ $edu['board'] ?: '—' }}</td>
                                                <td class="px-3 py-2">{{ $edu['passing_year'] ?: '—' }}</td>
                                                <td class="px-3 py-2 font-semibold text-brand">{{ $edu['result'] ?: '—' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-xs text-muted">No detailed education records provided.</p>
                        @endif
                    </div>

                    {{-- Skills, Experience & Portfolio --}}
                    <div class="mt-5 border-t border-line pt-5">
                        <h3 class="mb-3 text-[11px] font-extrabold uppercase tracking-wider text-brand">Skills &amp; Experience</h3>
                        <dl class="space-y-3 text-xs">
                            <div>
                                <dt class="font-bold text-muted">Skills</dt>
                                <dd class="mt-0.5 whitespace-pre-line font-semibold text-[#152b4b]">{{ $applicant->SKILLS ?: 'N/A' }}</dd>
                            </div>
                            <div>
                                <dt class="font-bold text-muted">Experience Summary</dt>
                                <dd class="mt-0.5 whitespace-pre-line font-semibold text-[#152b4b]">{{ $applicant->EXPERIENCE_SUMMARY ?: 'N/A' }}</dd>
                            </div>
                            @if ($applicant->PORTFOLIO_URL)
                                <div>
                                    <dt class="font-bold text-muted">Portfolio / LinkedIn</dt>
                                    <dd class="mt-0.5">
                                        <a href="{{ $applicant->PORTFOLIO_URL }}" target="_blank" rel="noopener noreferrer" class="font-bold text-brand hover:underline">
                                            {{ $applicant->PORTFOLIO_URL }}
                                        </a>
                                    </dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                @else
                    <p class="mt-4 text-xs text-muted">Detailed applicant profile record was not found in <code>tblapplicants</code>.</p>
                @endif

                {{-- Attached CV / Resume --}}
                <div class="mt-5 border-t border-line pt-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[#dce4f0] bg-slate-50/80 p-3.5">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-soft text-brand">
                                <i class="fa-solid fa-file-pdf text-base"></i>
                            </span>
                            <div>
                                <div class="text-xs font-bold text-[#152b4b]">
                                    {{ $cv?->FILE_NAME ?: 'Resume / Curriculum Vitae' }}
                                </div>
                                <div class="text-[11px] text-muted">
                                    {{ $cv && $cv->FILE_LOCATION ? basename($cv->FILE_LOCATION) : 'No CV attached to this application' }}
                                </div>
                            </div>
                        </div>

                        @if ($cv && $cv->FILE_LOCATION)
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.applications.cv', ['application' => $application, 'inline' => 1]) }}"
                                   target="_blank"
                                   class="inline-flex items-center gap-1.5 rounded-lg border border-brand/30 bg-white px-3 py-1.5 text-xs font-bold text-brand transition hover:bg-brand-soft">
                                    <i class="fa-solid fa-up-right-from-square text-[11px]"></i>
                                    <span>View CV</span>
                                </a>

                                <a href="{{ route('admin.applications.cv', $application) }}"
                                   class="inline-flex items-center gap-1.5 rounded-lg bg-brand px-3 py-1.5 text-xs font-bold text-white transition hover:bg-brand-dark">
                                    <i class="fa-solid fa-download text-[11px]"></i>
                                    <span>Download</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Cover Letter --}}
                @if (!empty($application->COVER_LETTER))
                    <div class="mt-5 border-t border-line pt-4">
                        <h3 class="mb-2 text-[11px] font-extrabold uppercase tracking-wider text-brand">Cover Letter</h3>
                        <div class="whitespace-pre-line rounded-xl border border-[#e3ebf6] bg-[#fafcff] p-4 text-xs leading-relaxed text-[#334155]">{{ $application->COVER_LETTER }}</div>
                    </div>
                @endif
            </div>

            {{-- Applied Vacancy Card --}}
            <div class="rounded-2xl border border-[#e9eef6] bg-white p-6 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-brand">Applied Vacancy</span>
                <h3 class="mt-0.5 font-head text-lg font-extrabold text-[#152b4b]">
                    {{ $application->job->OCCUPATIONTITLE ?? 'Deleted Vacancy' }}
                </h3>

                @if ($application->job)
                    <div class="mt-2 flex flex-wrap items-center gap-2 text-xs">
                        <span class="rounded-full bg-brand-soft px-2.5 py-0.5 font-bold text-brand">
                            {{ $application->job->CATEGORY }}
                        </span>
                        <span class="font-semibold text-slate-700">{{ $application->job->DURATION_EMPLOYEMENT }}</span>
                        <span class="text-muted">• Salary: {{ number_format((float) $application->job->SALARIES, 2) }}</span>
                        @if (!$isCompany && $application->company)
                            <span class="text-muted">• {{ $application->company->COMPANYNAME }}</span>
                        @endif
                    </div>

                    @if ($application->job->QUALIFICATION_WORKEXPERIENCE)
                        <div class="mt-4 border-t border-line pt-3 text-xs">
                            <div class="font-bold text-[#152b4b]">Required Qualification & Experience</div>
                            <p class="mt-1 whitespace-pre-line text-slate-600">{{ $application->job->QUALIFICATION_WORKEXPERIENCE }}</p>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        {{-- Right Column: Decision & Remarks Form --}}
        <div>
            <form action="{{ route('admin.applications.update', $application) }}"
                  method="POST"
                  class="rounded-2xl border border-[#e9eef6] bg-white p-6 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
                @csrf
                @method('PUT')

                <h3 class="font-head text-base font-extrabold text-[#152b4b]">Application Decision</h3>
                <p class="mt-1 text-xs text-muted">Update status and leave feedback for the applicant.</p>

                <div class="mt-4 space-y-4">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Status *</label>
                        <select name="decision" required
                                class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm font-semibold text-ink outline-none focus:border-brand">
                            <option value="pending" @selected(old('decision', $currentDecision) === 'pending')>Pending Review</option>
                            <option value="approved" @selected(old('decision', $currentDecision) === 'approved')>Approve Application</option>
                            <option value="rejected" @selected(old('decision', $currentDecision) === 'rejected')>Decline Application</option>
                        </select>
                        @error('decision') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">HR / Employer Remarks</label>
                        <textarea name="REMARKS"
                                  rows="4"
                                  maxlength="1000"
                                  placeholder="e.g. Shortlisted for technical interview on Sunday at 11:00 AM..."
                                  class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">{{ old('REMARKS', $application->REMARKS) }}</textarea>
                        @error('REMARKS') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    @if ($isApproved)
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 px-3 py-2 text-[11px] font-semibold text-emerald-800">
                            Approved on {{ $application->DATETIMEAPPROVED->format('M d, Y h:i A') }}
                        </div>
                    @endif

                    <button type="submit"
                            class="w-full cursor-pointer rounded-full bg-brand px-5 py-2.5 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark">
                        Save Decision
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection