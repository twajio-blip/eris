@extends('layouts.app')

@section('title', 'My CVs — ERIS')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
    {{-- Page Header --}}
    <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 rounded-full bg-brand-soft px-3 py-1 text-[10.5px] font-extrabold uppercase tracking-wider text-brand">
                <i class="fa-regular fa-file-lines"></i>
                <span>CV Workspace</span>
            </div>
            <h1 class="mt-2 font-head text-2xl font-extrabold tracking-tight text-[#152b4b] sm:text-3xl">
                My CV Profiles
            </h1>
            <p class="mt-1 text-xs text-muted sm:text-sm">
                Create multiple tailored CVs, choose your default CV, or click any card to edit and download as PDF.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('applicant.dashboard') }}"
               class="inline-flex items-center gap-1.5 rounded-full border border-[#dce4f0] bg-white px-4 py-2 text-xs font-bold text-[#52627a] transition hover:border-brand hover:text-brand">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('applicant.cv.create') }}"
               class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-xs font-bold text-white shadow-[0_8px_20px_rgba(23,105,232,0.24)] transition hover:bg-brand-dark">
                <i class="fa-solid fa-plus"></i>
                <span>Create New CV</span>
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 flex items-center gap-2.5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            <i class="fa-solid fa-circle-check text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 flex items-center gap-2.5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
            <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    {{-- CV Cards Grid (Every CV as a clickable card + Add New Card at the end) --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($cvs as $cv)
            @php
                $tpl = $cv['template'] ?? 'modern';
                $isDefault = (bool) ($cv['is_default'] ?? false);
                $accentBar = $tpl === 'classic'
                    ? 'bg-[#111827]'
                    : ($tpl === 'executive' ? 'bg-linear-to-r from-[#0f172a] to-[#b45309]' : 'bg-linear-to-r from-[#267df3] to-[#0753c9]');
                $tplBadge = $tpl === 'classic'
                    ? 'border-slate-300 bg-slate-100 text-slate-800'
                    : ($tpl === 'executive' ? 'border-amber-200 bg-amber-50 text-amber-800' : 'border-[#dbe7ff] bg-brand-soft text-brand');
            @endphp

            <div onclick="window.location='{{ route('applicant.cv.edit', $cv['id']) }}'"
                 role="button"
                 tabindex="0"
                 onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); window.location='{{ route('applicant.cv.edit', $cv['id']) }}'; }"
                 class="group relative flex cursor-pointer flex-col justify-between overflow-hidden rounded-3xl border {{ $isDefault ? 'border-brand/50 ring-2 ring-brand/15' : 'border-[#e3ebf7]' }} bg-white shadow-[0_10px_28px_rgba(19,43,80,0.05)] transition-all duration-300 hover:-translate-y-1 hover:border-brand hover:shadow-[0_18px_38px_rgba(23,105,232,0.12)]">
                {{-- Top Template Accent Strip --}}
                <div class="h-1.5 w-full {{ $accentBar }}"></div>

                <div class="flex flex-1 flex-col justify-between p-5 sm:p-6">
                    <div>
                        {{-- Badges Row --}}
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider {{ $tplBadge }}">
                                {{ ucfirst($tpl) }}
                            </span>

                            @if ($isDefault)
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-emerald-700 ring-1 ring-emerald-200">
                                    <i class="fa-solid fa-star text-[9px] text-emerald-600"></i>
                                    Default CV
                                </span>
                            @else
                                <form action="{{ route('applicant.cv.default', $cv['id']) }}" method="POST" onclick="event.stopPropagation();">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="cursor-pointer rounded-full border border-[#dce4f0] bg-[#f8fafd] px-2.5 py-0.5 text-[10px] font-bold text-[#52627a] transition hover:border-brand hover:bg-brand-soft hover:text-brand">
                                        Set as Default
                                    </button>
                                </form>
                            @endif
                        </div>

                        {{-- Title & Candidate Headline --}}
                        <h2 class="mt-3.5 font-head text-lg font-extrabold text-[#152b4b] transition-colors group-hover:text-brand">
                            {{ $cv['title'] ?? 'My CV' }}
                        </h2>
                        <p class="mt-0.5 truncate text-xs font-semibold text-[#52627a]">
                            {{ $cv['full_name'] ?? $applicant->USERNAME }}
                            @if (!empty($cv['headline']))
                                <span class="text-slate-300">•</span> {{ $cv['headline'] }}
                            @endif
                        </p>

                        {{-- Mini Summary Preview --}}
                        <div class="mt-4 grid grid-cols-3 gap-2 rounded-2xl border border-[#edf2f8] bg-[#fafcff] p-3 text-center">
                            <div>
                                <div class="font-head text-sm font-extrabold text-[#152b4b]">{{ count($cv['experience'] ?? []) }}</div>
                                <div class="text-[10px] font-semibold text-muted">Experience</div>
                            </div>
                            <div class="border-x border-[#edf2f8]">
                                <div class="font-head text-sm font-extrabold text-[#152b4b]">{{ count($cv['projects'] ?? []) }}</div>
                                <div class="text-[10px] font-semibold text-muted">Projects</div>
                            </div>
                            <div>
                                <div class="font-head text-sm font-extrabold text-[#152b4b]">{{ count($cv['education'] ?? []) }}</div>
                                <div class="text-[10px] font-semibold text-muted">Education</div>
                            </div>
                        </div>
                    </div>

                    {{-- Card Footer --}}
                    <div class="mt-5 flex items-center justify-between border-t border-[#edf2f8] pt-3.5">
                        <span class="text-[11px] text-muted">
                            @if (!empty($cv['updated_at']))
                                Updated {{ \Carbon\Carbon::parse($cv['updated_at'])->diffForHumans() }}
                            @else
                                Ready to edit
                            @endif
                        </span>

                        <div class="flex items-center gap-1.5" onclick="event.stopPropagation();">
                            <a href="{{ route('applicant.cv.edit', $cv['id']) }}"
                               class="inline-flex items-center gap-1 rounded-full bg-brand-soft px-3 py-1.5 text-[11px] font-bold text-brand transition hover:bg-brand hover:text-white">
                                <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                                <span>Edit</span>
                            </a>

                            <form action="{{ route('applicant.cv.clone', $cv['id']) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        title="Clone CV"
                                        aria-label="Clone CV"
                                        class="inline-flex cursor-pointer items-center gap-1 rounded-full border border-[#dce4f0] bg-[#f8fafd] px-2.5 py-1.5 text-[11px] font-bold text-[#52627a] transition hover:border-brand hover:bg-brand-soft hover:text-brand">
                                    <i class="fa-regular fa-copy text-[10px]"></i>
                                    <span>Clone</span>
                                </button>
                            </form>

                            <form action="{{ route('applicant.cv.destroy', $cv['id']) }}" method="POST"
                                  onsubmit="return confirm('Delete this CV profile?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        aria-label="Delete CV"
                                        class="inline-flex cursor-pointer items-center justify-center rounded-full border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-[11px] font-bold text-rose-600 transition hover:bg-rose-100">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- Add New CV Card at the end of all CVs --}}
        <a href="{{ route('applicant.cv.create') }}"
           class="group flex min-h-[260px] flex-col items-center justify-center rounded-3xl border-2 border-dashed border-[#c7d7f0] bg-white/75 p-6 text-center transition-all duration-300 hover:-translate-y-1 hover:border-brand hover:bg-brand-soft/35 hover:shadow-[0_14px_30px_rgba(23,105,232,0.08)]">
            <span class="grid h-14 w-14 place-items-center rounded-2xl bg-brand-soft text-xl text-brand ring-1 ring-brand/15 transition-transform duration-300 group-hover:scale-110 group-hover:bg-brand group-hover:text-white">
                <i class="fa-solid fa-plus"></i>
            </span>
            <h2 class="mt-4 font-head text-base font-extrabold text-[#152b4b] group-hover:text-brand">
                Add New CV
            </h2>
            <p class="mt-1 max-w-[220px] text-xs leading-relaxed text-muted">
                Create another tailored CV profile or upload an existing PDF / DOC to parse.
            </p>
        </a>
    </div>
</div>
@endsection
