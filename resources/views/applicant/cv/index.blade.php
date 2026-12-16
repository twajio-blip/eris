@extends('layouts.app')

@section('title', 'My CV — ERIS')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
    @if (session('success'))
        <div class="mb-6 flex items-center gap-2.5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            <i class="fa-solid fa-circle-check text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (!$cv)
        {{-- Empty State when no CV created yet --}}
        <div class="flex flex-col items-center justify-center rounded-3xl border border-dashed border-[#cfdcf0] bg-white px-6 py-16 text-center shadow-[0_12px_32px_rgba(19,43,80,0.04)] sm:py-24">
            <div class="mb-5 grid h-16 w-16 place-items-center rounded-2xl bg-brand-soft text-2xl text-brand ring-1 ring-brand/15">
                <i class="fa-regular fa-file-lines"></i>
            </div>
            <h1 class="font-head text-2xl font-extrabold text-[#152b4b]">No CV Created Yet</h1>
            <p class="mt-2 max-w-md text-sm leading-relaxed text-muted">
                Build a clean, professional CV with our live split-screen editor. Your dashboard profile info will auto-fill automatically, or you can upload an existing PDF / DOC CV to parse and edit.
            </p>

            <a href="{{ route('applicant.cv.create') }}"
               class="mt-7 inline-flex items-center gap-2 rounded-full bg-brand px-6 py-3 text-sm font-bold text-white shadow-[0_10px_24px_rgba(23,105,232,0.28)] transition hover:bg-brand-dark">
                <i class="fa-solid fa-plus"></i>
                <span>Create New CV</span>
            </a>
        </div>
    @else
        {{-- Saved CV Summary Card --}}
        <div class="rounded-3xl border border-[#e5ecf6] bg-white p-6 shadow-[0_12px_32px_rgba(19,43,80,0.05)] sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-line pb-6">
                <div class="flex items-center gap-4">
                    <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-linear-to-br from-[#267df3] to-[#0753c9] text-xl text-white shadow-md shadow-brand/20">
                        <i class="fa-solid fa-file-lines"></i>
                    </span>
                    <div>
                        <span class="inline-block rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-emerald-700">
                            Saved CV • {{ ucfirst($cv['template'] ?? 'modern') }} Template
                        </span>
                        <h1 class="mt-1 font-head text-xl font-extrabold text-[#152b4b] sm:text-2xl">
                            {{ $cv['full_name'] ?? $applicant->USERNAME }}
                        </h1>
                        <p class="mt-0.5 text-xs text-muted">
                            {{ $cv['headline'] ?: 'Candidate CV' }}
                            @if (!empty($cv['updated_at']))
                                • Last updated {{ \Carbon\Carbon::parse($cv['updated_at'])->diffForHumans() }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('applicant.cv.create') }}"
                       class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark">
                        <i class="fa-solid fa-pen-to-square"></i>
                        <span>Open Live Editor / Download PDF</span>
                    </a>

                    <form action="{{ route('applicant.cv.destroy') }}" method="POST"
                          onsubmit="return confirm('Delete your saved CV?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 px-4 py-2.5 text-xs font-bold text-rose-600 transition hover:bg-rose-100">
                            <i class="fa-regular fa-trash-can"></i>
                            <span>Delete</span>
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-[#edf2f8] bg-[#fafcff] p-4">
                    <div class="text-[11px] font-extrabold uppercase tracking-wider text-muted">Contact</div>
                    <div class="mt-1.5 text-xs font-semibold text-[#152b4b]">{{ $cv['email'] ?: '—' }}</div>
                    <div class="mt-0.5 text-xs text-muted">{{ $cv['phone'] ?: '—' }}</div>
                </div>
                <div class="rounded-2xl border border-[#edf2f8] bg-[#fafcff] p-4">
                    <div class="text-[11px] font-extrabold uppercase tracking-wider text-muted">Experience Entries</div>
                    <div class="mt-1.5 font-head text-2xl font-extrabold text-[#152b4b]">{{ count($cv['experience'] ?? []) }}</div>
                </div>
                <div class="rounded-2xl border border-[#edf2f8] bg-[#fafcff] p-4">
                    <div class="text-[11px] font-extrabold uppercase tracking-wider text-muted">Education Entries</div>
                    <div class="mt-1.5 font-head text-2xl font-extrabold text-[#152b4b]">{{ count($cv['education'] ?? []) }}</div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
