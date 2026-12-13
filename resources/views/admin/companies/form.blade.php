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
          enctype="multipart/form-data"
          class="rounded-2xl border border-[#e9eef6] bg-white p-6 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
        @csrf
        @if ($company->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            {{-- Company Logo --}}
            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company Logo (Optional)</label>
                <div class="flex flex-wrap items-center gap-4 rounded-xl border border-[#dce4f0] bg-[#fafcff] p-3.5">
                    <div class="grid h-16 w-16 shrink-0 place-items-center overflow-hidden rounded-xl border border-[#dce4f0] bg-white">
                        @if (!empty($company->COMPANYLOGO))
                            <img id="company_edit_logo_preview"
                                 src="{{ asset($company->COMPANYLOGO) }}"
                                 alt="{{ $company->COMPANYNAME }}"
                                 class="h-full w-full object-cover">
                            <i id="company_edit_logo_icon" class="fa-solid fa-building hidden text-xl text-slate-400"></i>
                        @else
                            <img id="company_edit_logo_preview"
                                 src=""
                                 alt="Logo preview"
                                 class="hidden h-full w-full object-cover">
                            <i id="company_edit_logo_icon" class="fa-solid fa-building text-xl text-slate-400"></i>
                        @endif
                    </div>

                    <div class="min-w-0 flex-1 space-y-1.5">
                        <input type="file"
                               name="COMPANYLOGO"
                               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                               onchange="previewImageField(this, 'company_edit_logo_preview', 'company_edit_logo_icon')"
                               class="w-full cursor-pointer text-xs text-ink file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand-soft file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-brand hover:file:bg-blue-100">
                        <p class="text-[11px] text-muted">JPG, PNG, or WEBP up to 3 MB.</p>

                        @if (!empty($company->COMPANYLOGO))
                            <label class="inline-flex cursor-pointer items-center gap-1.5 text-xs font-semibold text-rose-600">
                                <input type="checkbox" name="remove_logo" value="1" class="rounded border-slate-300 text-rose-600">
                                <span>Remove current logo</span>
                            </label>
                        @endif
                    </div>
                </div>
                @error('COMPANYLOGO') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company Name *</label>
                <input type="text" name="COMPANYNAME" value="{{ old('COMPANYNAME', $company->COMPANYNAME) }}" required maxlength="150"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('COMPANYNAME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company Email {{ $isCompany ? '*' : '' }}</label>
                <input type="email" name="COMPANYEMAIL" value="{{ old('COMPANYEMAIL', $company->COMPANYEMAIL) }}" {{ $isCompany ? 'required' : '' }} maxlength="150"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('COMPANYEMAIL') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Contact Number *</label>
                <input type="text" name="COMPANYCONTACTNO" value="{{ old('COMPANYCONTACTNO', $company->COMPANYCONTACTNO) }}" required maxlength="50"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('COMPANYCONTACTNO') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company Location {{ $isCompany ? '*' : '' }}</label>
                <select name="LOCATIONID" {{ $isCompany ? 'required' : '' }}
                        class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm font-semibold text-ink outline-none focus:border-brand">
                    <option value="">Select Location</option>
                    @foreach ($locations as $loc)
                        <option value="{{ $loc->LOCATIONID }}" @selected((string) old('LOCATIONID', $company->LOCATIONID) === (string) $loc->LOCATIONID)>
                            {{ $loc->LOCATION }}
                        </option>
                    @endforeach
                </select>
                @error('LOCATIONID') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Business Address *</label>
                <input type="text" name="COMPANYADDRESS" value="{{ old('COMPANYADDRESS', $company->COMPANYADDRESS) }}" required maxlength="255"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('COMPANYADDRESS') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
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
                <input type="password" name="COMPANYPASSWORD" minlength="6"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('COMPANYPASSWORD') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company Mission / About</label>
                <textarea name="COMPANYMISSION" rows="3" maxlength="1000"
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

<script>
    function previewImageField(input, previewId, iconId) {
        const preview = document.getElementById(previewId);
        const icon = document.getElementById(iconId);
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
