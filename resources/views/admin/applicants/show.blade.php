@extends('layouts.admin')

@php
    $fullName = trim($applicant->FNAME . ' ' . ($applicant->MNAME ? $applicant->MNAME . ' ' : '') . $applicant->LNAME);
    $status = $applicant->APPLICANTSTATUS ?? 'active';
@endphp

@section('title', ($fullName ?: 'Applicant Profile') . ' — ERIS')
@section('page_title', 'Applicant Profile')

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.applicants.index') }}" class="text-xs font-bold text-brand hover:text-brand-dark">
            <i class="fa-solid fa-arrow-left mr-1"></i> Back to Applicants
        </a>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.applicants.edit', $applicant) }}"
               class="inline-flex items-center gap-1.5 rounded-full border border-line bg-white px-4 py-2 text-xs font-bold text-[#152b4b] transition hover:border-brand hover:text-brand">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Edit Profile</span>
            </a>

            <form action="{{ route('admin.applicants.toggle-status', $applicant) }}" method="POST" class="inline">
                @csrf
                @method('PATCH')
                <button type="submit"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border px-4 py-2 text-xs font-bold transition {{ $status === 'active' ? 'border-amber-200 bg-amber-50 text-amber-800 hover:bg-amber-100' : 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                    <i class="fa-solid {{ $status === 'active' ? 'fa-ban' : 'fa-circle-check' }}"></i>
                    <span>{{ $status === 'active' ? 'Disable Account' : 'Enable Account' }}</span>
                </button>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-5 flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            <span><i class="fa-solid fa-circle-check mr-2 text-emerald-600"></i> {{ session('success') }}</span>
        </div>
    @endif

    {{-- Personal Details Card --}}
    <div class="rounded-2xl border border-[#e9eef6] bg-white p-6 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-line pb-4">
            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-brand">Registered Candidate</span>
                <h2 class="mt-0.5 font-head text-xl font-extrabold text-[#152b4b]">{{ $fullName ?: 'Unnamed Applicant' }}</h2>
                @if ($applicant->DEGREE)
                    <p class="mt-0.5 text-xs font-semibold text-slate-600">{{ $applicant->DEGREE }}</p>
                @endif
            </div>

            @if ($status === 'active')
                <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">Active Account</span>
            @else
                <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-bold text-rose-700">Disabled Account</span>
            @endif
        </div>

        <dl class="mt-5 grid grid-cols-1 gap-4 text-xs sm:grid-cols-3">
            <div>
                <dt class="font-bold text-muted">Username</dt>
                <dd class="mt-0.5 font-semibold text-[#152b4b]">{{ $applicant->USERNAME ?: 'N/A' }}</dd>
            </div>
            <div>
                <dt class="font-bold text-muted">Email Address</dt>
                <dd class="mt-0.5 font-semibold text-[#152b4b]">{{ $applicant->EMAILADDRESS ?: 'N/A' }}</dd>
            </div>
            <div>
                <dt class="font-bold text-muted">Contact Number</dt>
                <dd class="mt-0.5 font-semibold text-[#152b4b]">{{ $applicant->CONTACTNO ?: 'N/A' }}</dd>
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
                <dt class="font-bold text-muted">National ID</dt>
                <dd class="mt-0.5 font-semibold text-[#152b4b]">{{ $applicant->NATIONALID ?: 'N/A' }}</dd>
            </div>
            <div>
                <dt class="font-bold text-muted">Birthplace</dt>
                <dd class="mt-0.5 font-semibold text-[#152b4b]">{{ $applicant->BIRTHPLACE ?: 'N/A' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="font-bold text-muted">Address</dt>
                <dd class="mt-0.5 font-semibold text-[#152b4b]">{{ $applicant->ADDRESS ?: 'N/A' }}</dd>
            </div>
        </dl>
    </div>

    {{-- Application History Card --}}
    <div class="mt-6 overflow-hidden rounded-2xl border border-[#e9eef6] bg-white shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
        <div class="border-b border-line px-6 py-4">
            <h3 class="font-head text-base font-extrabold text-[#152b4b]">
                Application History ({{ $applicant->registrations->count() }})
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-sm">
                <thead class="border-b border-line bg-slate-50/90 text-[11px] font-extrabold uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3">Vacancy</th>
                        <th class="px-5 py-3">Company</th>
                        <th class="px-5 py-3">Applied Date</th>
                        <th class="px-5 py-3">Status & Remarks</th>
                        <th class="px-5 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line text-ink">
                    @if ($applicant->registrations->isEmpty())
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-xs text-muted">
                                This applicant has not applied to any vacancies yet.
                            </td>
                        </tr>
                    @else
                        @foreach($applicant->registrations as $reg)
                            @php
                                $isPending = (bool) $reg->PENDINGAPPLICATION;
                                $isApproved = !$isPending && $reg->DATETIMEAPPROVED !== null;
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3 font-bold text-[#152b4b]">
                                    {{ $reg->job->OCCUPATIONTITLE ?? 'Deleted Vacancy' }}
                                </td>
                                <td class="px-5 py-3 text-xs font-semibold text-slate-700">
                                    {{ $reg->company->COMPANYNAME ?? 'N/A' }}
                                </td>
                                <td class="px-5 py-3 text-xs text-muted">
                                    {{ $reg->REGISTRATIONDATE?->format('M d, Y') ?? 'N/A' }}
                                </td>
                                <td class="px-5 py-3">
                                    @if ($isPending)
                                        <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800">Pending</span>
                                    @elseif ($isApproved)
                                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">Approved</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-bold text-rose-700">Declined</span>
                                    @endif

                                    @if ($reg->REMARKS)
                                        <div class="mt-1 max-w-xs truncate text-xs text-muted" title="{{ $reg->REMARKS }}">
                                            {{ $reg->REMARKS }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ route('admin.applications.show', $reg) }}"
                                       class="inline-flex items-center gap-1 rounded-lg border border-line px-2.5 py-1 text-xs font-bold text-brand hover:border-brand hover:bg-brand-soft/40">
                                        <span>Inspect</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection