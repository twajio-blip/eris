@extends('layouts.app')

@php
    $fullName = trim($applicant->FNAME . ' ' . ($applicant->MNAME ? $applicant->MNAME . ' ' : '') . $applicant->LNAME);
@endphp

@section('title', 'My Applications — ERIS')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
    {{-- Header Banner --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-3xl border border-[#e5ecf6] bg-white p-6 shadow-[0_12px_32px_rgba(19,43,80,0.05)]">
        <div class="flex items-center gap-4">
            <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-[#267df3] to-[#0753c9] text-xl font-extrabold text-white shadow-md shadow-brand/20">
                {{ strtoupper(substr($applicant->FNAME ?: 'A', 0, 1)) }}
            </span>
            <div>
                <span class="inline-block rounded-full bg-brand-soft px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-brand">
                    Candidate Workspace
                </span>
                <h1 class="mt-1 font-head text-xl font-extrabold text-[#152b4b] sm:text-2xl">
                    {{ $fullName ?: $applicant->USERNAME }}
                </h1>
                <p class="mt-0.5 text-xs text-muted">
                    {{ $applicant->DEGREE ?: 'Job Seeker' }}
                    @if ($applicant->EMAILADDRESS)
                        • {{ $applicant->EMAILADDRESS }}
                    @endif
                </p>
            </div>
        </div>

        <a href="{{ route('jobs.index') }}"
           class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark">
            <i class="fa-solid fa-magnifying-glass"></i>
            <span>Browse Open Jobs</span>
        </a>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            <i class="fa-solid fa-circle-check mr-2 text-emerald-600"></i> {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
            <i class="fa-solid fa-circle-exclamation mr-2 text-rose-600"></i> {{ $errors->first() }}
        </div>
    @endif

    {{-- Stat Cards --}}
    <div class="mb-8 grid grid-cols-2 gap-4 sm:grid-cols-4">
        <div class="rounded-2xl border border-[#e9eef6] bg-white p-4 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
            <span class="text-[11px] font-extrabold uppercase tracking-wider text-muted">Total Applied</span>
            <p class="mt-1 font-head text-2xl font-extrabold text-[#152b4b]">{{ $stats['total'] }}</p>
        </div>
        <div class="rounded-2xl border border-[#e9eef6] bg-white p-4 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
            <span class="text-[11px] font-extrabold uppercase tracking-wider text-amber-600">Pending Review</span>
            <p class="mt-1 font-head text-2xl font-extrabold text-amber-600">{{ $stats['pending'] }}</p>
        </div>
        <div class="rounded-2xl border border-[#e9eef6] bg-white p-4 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
            <span class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-600">Approved</span>
            <p class="mt-1 font-head text-2xl font-extrabold text-emerald-600">{{ $stats['approved'] }}</p>
        </div>
        <div class="rounded-2xl border border-[#e9eef6] bg-white p-4 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
            <span class="text-[11px] font-extrabold uppercase tracking-wider text-rose-600">Declined</span>
            <p class="mt-1 font-head text-2xl font-extrabold text-rose-600">{{ $stats['declined'] }}</p>
        </div>
    </div>

    {{-- Applications History Table --}}
    <div class="mb-8 overflow-hidden rounded-2xl border border-[#e9eef6] bg-white shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
        <div class="border-b border-line px-6 py-4">
            <h2 class="font-head text-base font-extrabold text-[#152b4b]">My Job Applications</h2>
            <p class="mt-0.5 text-xs text-muted">Track employer decisions, HR feedback, and submitted CVs.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-sm">
                <thead class="border-b border-line bg-slate-50/90 text-[11px] font-extrabold uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3">Position & Company</th>
                        <th class="px-5 py-3">Applied Date</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Employer Remarks</th>
                        <th class="px-5 py-3 text-right">Submitted CV</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line text-ink">
                    @if ($registrations->isEmpty())
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-muted">
                                You haven't applied to any vacancies yet.
                                <a href="{{ route('jobs.index') }}" class="ml-1 font-bold text-brand hover:underline">Explore open jobs</a>
                            </td>
                        </tr>
                    @else
                        @foreach($registrations as $reg)
                            @php
                                $isPending = $reg->isPending();
                                $isApproved = $reg->isApproved();
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    @if ($reg->job)
                                        <a href="{{ route('jobs.show', $reg->job) }}" class="font-bold text-[#152b4b] hover:text-brand">
                                            {{ $reg->job->OCCUPATIONTITLE }}
                                        </a>
                                    @else
                                        <span class="font-bold text-slate-500">Closed / Removed Vacancy</span>
                                    @endif
                                    <div class="mt-0.5 text-xs font-semibold text-muted">
                                        {{ $reg->company->COMPANYNAME ?? 'Company N/A' }}
                                    </div>
                                </td>

                                <td class="px-5 py-3.5 text-xs text-muted">
                                    {{ $reg->REGISTRATIONDATE?->format('M d, Y') ?? 'N/A' }}
                                </td>

                                <td class="px-5 py-3.5">
                                    @if ($isPending)
                                        <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800">
                                            Pending
                                        </span>
                                    @elseif ($isApproved)
                                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">
                                            Approved
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-bold text-rose-700">
                                            Declined
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-3.5 text-xs text-slate-600">
                                    {{ $reg->REMARKS ?: 'Awaiting employer review' }}
                                </td>

                                <td class="px-5 py-3.5 text-right">
                                    @if ($reg->attachment && $reg->attachment->FILE_LOCATION)
                                        <a href="{{ route('applicant.applications.cv', $reg) }}"
                                           class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-white px-3 py-1.5 text-xs font-bold text-brand transition hover:border-brand hover:bg-brand-soft/40">
                                            <i class="fa-solid fa-file-arrow-down"></i>
                                            <span>Download CV</span>
                                        </a>
                                    @else
                                        <span class="text-xs text-muted">No file</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    {{-- Candidate Profile Update Card --}}
    <form action="{{ route('applicant.profile.update') }}"
          method="POST"
          enctype="multipart/form-data"
          class="rounded-2xl border border-[#e9eef6] bg-white p-6 shadow-[0_8px_24px_rgba(19,43,80,0.04)] sm:p-8">
        @csrf
        @method('PUT')

        <h2 class="font-head text-base font-extrabold text-[#152b4b]">My Profile &amp; Account Security</h2>
        <p class="mt-0.5 text-xs text-muted">Keep your profile photo, contact details, and qualification current for employers.</p>

        {{-- Profile Photo --}}
        <div class="mt-6 flex flex-wrap items-center gap-4 rounded-xl border border-[#dce4f0] bg-[#fafcff] p-4">
            <div class="grid h-16 w-16 shrink-0 place-items-center overflow-hidden rounded-full border border-[#dce4f0] bg-white">
                @if (!empty($applicant->APPLICANTPHOTO))
                    <img id="applicant_edit_photo_preview"
                         src="{{ asset($applicant->APPLICANTPHOTO) }}"
                         alt="{{ $applicant->FNAME }}"
                         class="h-full w-full object-cover">
                    <i id="applicant_edit_photo_icon" class="fa-regular fa-user hidden text-xl text-slate-400"></i>
                @else
                    <img id="applicant_edit_photo_preview"
                         src=""
                         alt="Profile photo preview"
                         class="hidden h-full w-full object-cover">
                    <i id="applicant_edit_photo_icon" class="fa-regular fa-user text-xl text-slate-400"></i>
                @endif
            </div>

            <div class="min-w-0 flex-1 space-y-1.5">
                <label class="block text-xs font-bold text-[#152b4b]">Profile Photo (Optional)</label>
                <input type="file"
                       name="APPLICANTPHOTO"
                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                       onchange="previewApplicantPhoto(this)"
                       class="w-full cursor-pointer text-xs text-ink file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand-soft file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-brand hover:file:bg-blue-100">
                <p class="text-[11px] text-muted">JPG, PNG, or WEBP up to 3 MB.</p>

                @if (!empty($applicant->APPLICANTPHOTO))
                    <label class="inline-flex cursor-pointer items-center gap-1.5 text-xs font-semibold text-rose-600">
                        <input type="checkbox" name="remove_photo" value="1" class="rounded border-slate-300 text-rose-600">
                        <span>Remove current photo</span>
                    </label>
                @endif
                @error('APPLICANTPHOTO') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">First Name *</label>
                <input type="text" name="FNAME" value="{{ old('FNAME', $applicant->FNAME) }}" required maxlength="90"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Middle Name</label>
                <input type="text" name="MNAME" value="{{ old('MNAME', $applicant->MNAME) }}" maxlength="90"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Last Name *</label>
                <input type="text" name="LNAME" value="{{ old('LNAME', $applicant->LNAME) }}" required maxlength="90"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
            </div>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Username *</label>
                <input type="text" name="USERNAME" value="{{ old('USERNAME', $applicant->USERNAME) }}" required maxlength="90"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('USERNAME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Email Address *</label>
                <input type="email" name="EMAILADDRESS" value="{{ old('EMAILADDRESS', $applicant->EMAILADDRESS) }}" required maxlength="90"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Phone Number *</label>
                <input type="text" name="CONTACTNO" value="{{ old('CONTACTNO', $applicant->CONTACTNO) }}" required maxlength="90"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Gender *</label>
                <select name="SEX" required class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                    <option value="Male" @selected(old('SEX', $applicant->SEX) === 'Male')>Male</option>
                    <option value="Female" @selected(old('SEX', $applicant->SEX) === 'Female')>Female</option>
                    <option value="Other" @selected(old('SEX', $applicant->SEX) === 'Other')>Other</option>
                </select>
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Civil Status *</label>
                <select name="CIVILSTATUS" required class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                    <option value="Single" @selected(old('CIVILSTATUS', $applicant->CIVILSTATUS) === 'Single')>Single</option>
                    <option value="Married" @selected(old('CIVILSTATUS', $applicant->CIVILSTATUS) === 'Married')>Married</option>
                    <option value="Widowed" @selected(old('CIVILSTATUS', $applicant->CIVILSTATUS) === 'Widowed')>Widowed</option>
                </select>
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Date of Birth *</label>
                <input type="date" name="BIRTHDATE" value="{{ old('BIRTHDATE', $applicant->BIRTHDATE?->format('Y-m-d')) }}" required
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">National ID</label>
                <input type="text" name="NATIONALID" value="{{ old('NATIONALID', $applicant->NATIONALID) }}" maxlength="255"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Highest Qualification / Degree *</label>
                <input type="text" name="DEGREE" value="{{ old('DEGREE', $applicant->DEGREE) }}" required maxlength="255"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Present Address *</label>
                <input type="text" name="ADDRESS" value="{{ old('ADDRESS', $applicant->ADDRESS) }}" required maxlength="255"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
            </div>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 border-t border-line pt-5 sm:grid-cols-2">
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">New Password (Optional)</label>
                <input type="password" name="PASS" minlength="6" placeholder="Leave blank to keep current password"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Confirm New Password</label>
                <input type="password" name="PASS_confirmation" minlength="6" placeholder="Re-enter new password"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <button type="submit"
                    class="cursor-pointer rounded-full bg-brand px-6 py-2.5 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark">
                Save Profile Changes
            </button>
        </div>
    </form>
</div>

<script>
    function previewApplicantPhoto(input) {
        const preview = document.getElementById('applicant_edit_photo_preview');
        const icon = document.getElementById('applicant_edit_photo_icon');
        const file = input.files && input.files[0];
        if (!file || !preview || !icon) {
            return;
        }
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            icon.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
</script>
@endsection