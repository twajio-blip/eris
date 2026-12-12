@extends('layouts.admin')

@php
    $isCompany = session()->has('company_id');
@endphp

@section('title', ($company->exists ? ($isCompany ? 'Edit My Company' : 'Edit Company') : 'Create Company') . ' — ERIS')
@section('page_title', $company->exists ? ($isCompany ? 'Edit My Company' : 'Edit Company') : 'Create Company')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="mb-4">
        <a href="{{ route('admin.companies.index') }}" class="text-xs font-bold text-brand hover:text-brand-dark">
            <i class="fa-solid fa-arrow-left mr-1"></i> {{ $isCompany ? 'Back to My Company' : 'Back to Companies' }}
        </a>
    </div>

    <form action="{{ $company->exists ? route('admin.companies.update', $company) : route('admin.companies.store') }}"
          method="POST"
          class="rounded-2xl border border-[#e9eef6] bg-white p-6 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
        @csrf
        @if ($company->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company Name *</label>
                <input type="text" name="COMPANYNAME" value="{{ old('COMPANYNAME', $company->COMPANYNAME) }}" required
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('COMPANYNAME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company Email</label>
                <input type="email" name="COMPANYEMAIL" value="{{ old('COMPANYEMAIL', $company->COMPANYEMAIL) }}"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('COMPANYEMAIL') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Contact Number *</label>
                <input type="text" name="COMPANYCONTACTNO" value="{{ old('COMPANYCONTACTNO', $company->COMPANYCONTACTNO) }}" required
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('COMPANYCONTACTNO') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            @if (!$isCompany)
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Status *</label>
                    <select name="COMPANYSTATUS"
                            class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm font-semibold text-ink outline-none focus:border-brand">
                        <option value="active" @selected(old('COMPANYSTATUS', $company->COMPANYSTATUS) === 'active')>Active</option>
                        <option value="inactive" @selected(old('COMPANYSTATUS', $company->COMPANYSTATUS) === 'inactive')>Inactive</option>
                        <option value="pending" @selected(old('COMPANYSTATUS', $company->COMPANYSTATUS) === 'pending')>Pending</option>
                    </select>
                    @error('COMPANYSTATUS') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            @endif

            <div class="{{ $isCompany ? 'sm:col-span-2' : '' }}">
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">
                    Login Password {{ $company->exists ? '(Leave blank to keep)' : '' }}
                </label>
                <input type="password" name="COMPANYPASSWORD"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('COMPANYPASSWORD') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Business Address *</label>
                <input type="text" name="COMPANYADDRESS" value="{{ old('COMPANYADDRESS', $company->COMPANYADDRESS) }}" required
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('COMPANYADDRESS') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company Mission / About</label>
                <textarea name="COMPANYMISSION" rows="3"
                          class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">{{ old('COMPANYMISSION', $company->COMPANYMISSION) }}</textarea>
                @error('COMPANYMISSION') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-2.5">
            <a href="{{ route('admin.companies.index') }}"
               class="rounded-full border border-line px-5 py-2 text-xs font-bold text-muted hover:bg-slate-50">
                Cancel
            </a>
            <button type="submit"
                    class="cursor-pointer rounded-full bg-brand px-6 py-2 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] hover:bg-brand-dark">
                {{ $company->exists ? 'Update Company' : 'Create Company' }}
            </button>
        </div>
    </form>
</div>
@endsection