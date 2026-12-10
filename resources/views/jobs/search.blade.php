@extends('layouts.app')

@section('title', 'Advance Search — ERIS')

@section('content')
<section class="bg-[#f8faff] bg-[linear-gradient(to_right,rgba(23,105,232,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(23,105,232,0.03)_1px,transparent_1px)] bg-[size:42px_42px] py-[58px] md:py-[68px] lg:py-[85px]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Section Heading --}}
        <div class="mb-10 text-center">
            <div class="text-[11px] font-extrabold tracking-[1.8px] text-brand">
                TARGETED JOB SEARCH
            </div>
            <h2 class="my-[11px] font-head text-[clamp(28px,3vw,38px)] font-extrabold tracking-[-1.4px] text-[#142b4d]">
                @if ($mode === 'company')
                    Search Jobs by <span class="text-brand">Company</span>
                @elseif ($mode === 'function')
                    Search Jobs by <span class="text-brand">Function</span>
                @elseif ($mode === 'title')
                    Search Jobs by <span class="text-brand">Title</span>
                @else
                    Advance <span class="text-brand">Job Search</span>
                @endif
            </h2>
            <p class="m-0 text-[14px] text-[#8290a3]">
                Combine keyword, company, and job function filters to narrow down results.
            </p>
        </div>

        {{-- Search Form Card --}}
        <div class="mx-auto mb-12 max-w-3xl">
            <form action="{{ route('jobs.search') }}" method="GET"
                  class="rounded-[16px] border border-[#e9eef6] bg-white px-6 py-[22px] shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
                <input type="hidden" name="mode" value="{{ $mode }}">

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    {{-- Keyword Input --}}
                    <div class="md:col-span-2">
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">
                            Job Title / Keyword
                        </label>
                        <input type="text"
                               name="q"
                               placeholder="e.g. Accounting, Support, Engineer..."
                               value="{{ request('q') }}"
                               class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm font-medium text-[#273a57] placeholder-[#9ba7b7] outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/15">
                    </div>

                    {{-- Company Select --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">
                            Company
                        </label>
                        <select name="company"
                                class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm font-medium text-[#273a57] outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/15">
                            <option value="">Any Company</option>
                            @foreach ($companies as $company)
                                <option value="{{ $company->COMPANYID }}" @selected((string) request('company') === (string) $company->COMPANYID)>
                                    {{ $company->COMPANYNAME }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Category / Function Select --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">
                            Category / Function
                        </label>
                        <select name="category"
                                class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm font-medium text-[#273a57] outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/15">
                            <option value="">Any Function</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->CATEGORY }}" @selected(request('category') === $category->CATEGORY)>
                                    {{ $category->CATEGORY }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Actions --}}
                    <div class="mt-2 flex items-center justify-end gap-2.5 md:col-span-2">
                        <a href="{{ route('jobs.search', ['mode' => $mode]) }}"
                           class="inline-flex items-center justify-center rounded-full border border-[#e2e8f0] bg-slate-50 px-5 py-2 text-sm font-semibold text-[#52627a] transition hover:bg-slate-100">
                            Reset
                        </a>
                        <button type="submit"
                                class="inline-flex cursor-pointer items-center justify-center rounded-full bg-brand px-6 py-2 text-sm font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark">
                            Search Jobs
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Search Results --}}
        @if ($jobs !== null)
            <h4 class="mb-6 font-head text-lg font-extrabold text-[#142b4d]">
                Search Results ({{ $jobs->total() }})
            </h4>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($jobs as $job)
                    <div class="group flex h-full flex-col rounded-[16px] border border-[#e9eef6] bg-white px-6 py-[22px] shadow-[0_8px_24px_rgba(19,43,80,0.04)] transition-[transform,box-shadow,border-color] duration-200 hover:-translate-y-1 hover:border-[#cfe0ff] hover:shadow-[0_18px_40px_rgba(23,70,140,0.1)]">
                        <div class="mb-[18px] flex items-center justify-between gap-3">
                            <div class="grid h-[38px] w-[38px] shrink-0 place-items-center rounded-[10px] bg-[#f1edff] font-head text-[13px] font-extrabold text-[#8058ce]">
                                {{ strtoupper(substr($job->company->COMPANYNAME ?? 'ER', 0, 2)) }}
                            </div>
                            <span class="rounded-full border border-[#d1f2e4] bg-[#e8f8f1] px-[10px] py-1 text-[11px] font-bold text-[#15976b]">
                                {{ $job->CATEGORY }}
                            </span>
                        </div>

                        <h3 class="mb-1.5 mt-0 font-head text-[18px] font-bold text-[#152b4b]">
                            {{ $job->OCCUPATIONTITLE }}
                        </h3>
                        <div class="mb-4 text-[12px] text-[#7b899d]">
                            {{ $job->company->COMPANYNAME ?? 'Unknown Company' }}
                        </div>

                        <div class="mt-auto flex items-center justify-between border-t border-[#eff2f6] pt-4">
                            <strong class="font-head text-[16px] font-extrabold text-[#152b4b]">
                                {{ number_format($job->SALARIES, 0) }}
                                <small class="font-sans text-[12px] font-medium text-[#8491a3]">/ salary</small>
                            </strong>
                            <a href="{{ route('jobs.show', $job) }}"
                               class="inline-flex items-center text-[12px] font-bold text-brand transition-colors hover:text-brand-dark">
                                View Details <i class="fa-solid fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="rounded-xl bg-white p-[30px] text-center text-muted">
                            No jobs matched your search.
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-12 flex justify-center">
                {{ $jobs->links() }}
            </div>
        @endif
    </div>
</section>
@endsection