@extends('layouts.admin')

@section('title', 'Edit Admin User — ERIS')
@section('page_title', 'Edit Admin User')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="mb-4">
        <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-brand hover:text-brand-dark">
            <i class="fa-solid fa-arrow-left mr-1"></i> Back to Admin Users
        </a>
    </div>

    <form action="{{ route('admin.users.update', $user) }}"
          method="POST"
          class="rounded-2xl border border-[#e9eef6] bg-white p-6 shadow-[0_8px_24px_rgba(19,43,80,0.04)] sm:p-8">
        @csrf
        @method('PUT')

        <h2 class="font-head text-lg font-extrabold text-[#152b4b]">Update Panel Account</h2>
        <p class="mt-1 text-xs text-muted">Modify account details or reset the password for {{ $user->FULLNAME ?: $user->USERNAME }}.</p>

        <div class="mt-6 space-y-4">
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Full Name *</label>
                <input type="text"
                       name="FULLNAME"
                       value="{{ old('FULLNAME', $user->FULLNAME) }}"
                       required
                       maxlength="90"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('FULLNAME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Username *</label>
                    <input type="text"
                           name="USERNAME"
                           value="{{ old('USERNAME', $user->USERNAME) }}"
                           required
                           maxlength="90"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                    @error('USERNAME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Role *</label>
                    <select name="ROLE"
                            required
                            class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm font-semibold text-ink outline-none focus:border-brand">
                        <option value="Administrator" @selected(old('ROLE', $user->ROLE) === 'Administrator')>Administrator</option>
                        <option value="Staff" @selected(old('ROLE', $user->ROLE) === 'Staff')>Staff</option>
                    </select>
                    @error('ROLE') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="border-t border-line pt-4">
                <h3 class="font-head text-sm font-extrabold text-[#152b4b]">Reset Password</h3>
                <p class="mt-0.5 text-xs text-muted">Leave both fields blank to keep the existing password.</p>

                <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">New Password</label>
                        <input type="password"
                               name="PASS"
                               minlength="6"
                               placeholder="Minimum 6 characters"
                               class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                        @error('PASS') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Confirm New Password</label>
                        <input type="password"
                               name="PASS_confirmation"
                               minlength="6"
                               placeholder="Re-enter new password"
                               class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-3 border-t border-line pt-5">
            <a href="{{ route('admin.users.index') }}"
               class="rounded-full border border-line px-5 py-2.5 text-xs font-bold text-muted hover:bg-slate-50">
                Cancel
            </a>
            <button type="submit"
                    class="cursor-pointer rounded-full bg-brand px-6 py-2.5 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection