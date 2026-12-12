@extends('layouts.admin')

@php
    $fullName = trim($applicant->FNAME . ' ' . ($applicant->MNAME ? $applicant->MNAME . ' ' : '') .$applicant->LNAME);
    $status = old('APPLICANTSTATUS',$applicant->APPLICANTSTATUS ?? 'active');
@endphp

@section('title', 'Edit Applicant — ERIS')
@section('page_title', 'Edit Applicant')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="mb-4">
        <a href="{{ route('admin.applicants.show', $applicant) }}" class="text-xs font-bold text-brand hover:text-brand-dark">
            <i class="fa-solid fa-arrow-left mr-1"></i> Back to Applicant Profile
        </a>
    </div>

    <form action="{{ route('admin.applicants.update', $applicant) }}"
          method="POST"
          class="rounded-2xl border border-[#e9eef6] bg-white p-6 shadow-[0_8px_24px_rgba(19,43,80,0.04)] sm:p-8">
        @csrf
        @method('PUT')

        <h2 class="font-head text-lg font-extrabold text-[#152b4b]">Update Candidate Account</h2>
        <p class="mt-1 text-xs text-muted">Modify profile information, account status, or reset login credentials for {{ $fullName ?: 'this applicant' }}.</p>

        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">First Name *</label>
                <input type="text"
                       name="FNAME"
                       value="{{ old('FNAME', $applicant->FNAME) }}"
                       required
                       maxlength="90"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('FNAME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Middle Name</label>
                <input type="text"
                       name="MNAME"
                       value="{{ old('MNAME', $applicant->MNAME) }}"
                       maxlength="90"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('MNAME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Last Name *</label>
                <input type="text"
                       name="LNAME"
                       value="{{ old('LNAME', $applicant->LNAME) }}"
                       required
                       maxlength="90"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('LNAME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Username *</label>
                <input type="text"
                       name="USERNAME"
                       value="{{ old('USERNAME', $applicant->USERNAME) }}"
                       required
                       maxlength="90"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('USERNAME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Email Address *</label>
                <input type="email"
                       name="EMAILADDRESS"
                       value="{{ old('EMAILADDRESS', $applicant->EMAILADDRESS) }}"
                       required
                       maxlength="90"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('EMAILADDRESS') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Contact Number</label>
                <input type="text"
                       name="CONTACTNO"
                       value="{{ old('CONTACTNO', $applicant->CONTACTNO) }}"
                       maxlength="90"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('CONTACTNO') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">National ID</label>
                <input type="text"
                       name="NATIONALID"
                       value="{{ old('NATIONALID', $applicant->NATIONALID) }}"
                       maxlength="255"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('NATIONALID') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Gender</label>
                <select name="SEX"
                        class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                    <option value="">Select Gender</option>
                    <option value="Male" @selected(old('SEX', $applicant->SEX) === 'Male')>Male</option>
                    <option value="Female" @selected(old('SEX', $applicant->SEX) === 'Female')>Female</option>
                    <option value="Other" @selected(old('SEX', $applicant->SEX) === 'Other')>Other</option>
                </select>
                @error('SEX') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Civil Status</label>
                <select name="CIVILSTATUS"
                        class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                    <option value="">Select Status</option>
                    <option value="Single" @selected(old('CIVILSTATUS', $applicant->CIVILSTATUS) === 'Single')>Single</option>
                    <option value="Married" @selected(old('CIVILSTATUS', $applicant->CIVILSTATUS) === 'Married')>Married</option>
                    <option value="Widowed" @selected(old('CIVILSTATUS', $applicant->CIVILSTATUS) === 'Widowed')>Widowed</option>
                </select>
                @error('CIVILSTATUS') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Birthdate</label>
                <input type="date"
                       name="BIRTHDATE"
                       value="{{ old('BIRTHDATE', $applicant->BIRTHDATE?->format('Y-m-d')) }}"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('BIRTHDATE') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Birthplace</label>
                <input type="text"
                       name="BIRTHPLACE"
                       value="{{ old('BIRTHPLACE', $applicant->BIRTHPLACE) }}"
                       maxlength="255"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('BIRTHPLACE') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Highest Qualification / Degree</label>
                <input type="text"
                       name="DEGREE"
                       value="{{ old('DEGREE', $applicant->DEGREE) }}"
                       maxlength="255"
                       placeholder="e.g. B.Sc. in Computer Science & Engineering"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('DEGREE') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Full Address</label>
                <input type="text"
                       name="ADDRESS"
                       value="{{ old('ADDRESS', $applicant->ADDRESS) }}"
                       maxlength="255"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('ADDRESS') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Account Access & Password Reset --}}
        <div class="mt-6 border-t border-line pt-5">
            <h3 class="font-head text-sm font-extrabold text-[#152b4b]">Account Access & Security</h3>

            <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Account Status *</label>
                    <select name="APPLICANTSTATUS"
                            required
                            class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm font-semibold text-ink outline-none focus:border-brand">
                        <option value="active" @selected($status === 'active')>Active (Can Sign In & Apply)</option>
                        <option value="disabled" @selected($status === 'disabled')>Disabled (Access Blocked)</option>
                    </select>
                    @error('APPLICANTSTATUS') <p