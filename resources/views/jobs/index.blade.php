@extends('layouts.app')

@section('title', 'Hiring Now — ERIS')

@section('content')
<section class="bg-[#f8faff] bg-[linear-gradient(to_right,rgba(23,105,232,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(23,105,232,0.03)_1px,transparent_1px)] bg-[size:42px_42px] pt-28 pb-[58px] md:pt-32 md:pb-[68px] lg:pt-36 lg:pb-[85px]">
    <div class="container">
        {{-- Section Header Row --}}
        <div class="mb-[34px] block items-end justify-between gap-[15px] min-[421px]:flex md:items-end">
            <div>
                <div class="text-[11px] font-extrabold tracking-[1.8px] text-brand">
                    CAREER OPPORTUNITIES
                </div>
                <h2 class="my-[11px] font-head text-[29px] font-extrabold tracking-[-1.4px] text-[#142b4d] md:text-[clamp(28px,3vw,38px)]">
                    All Open <span class="text-brand">Vacancies</span>
                </h2>
                <p class="m-0 text-[14px] text-[#8290a3]">
                    Filter by keyword, company, or category to find your next role.
                </p>
            </div>

            <a href="{{ route('jobs.search') }}"
               class="group mt-[15px] inline-block whitespace-nowrap text-[11px] font-extrabold text-brand min-[421px]:mt-5 md:mt-0 md:text-[13px]">
                Advance Search
                <i class="fa-solid fa-sliders ml-[5px] transition-transform duration-200 group-hover:translate-x-1"></i>
            </a>
        </div>

        {{-- Full-Width Filter Bar --}}
        <form action="{{ route('jobs.index') }}" method="GET"
              class="mb-12 w-full rounded-[18px] border border-[#e6edf8] bg-white p-[9px] shadow-[0_20px_55px_rgba(23,70,140,0.1)]">
            <div class="grid grid-cols-1 items-center min-[421px]:grid-cols-2 md:grid-cols-[1.3fr_1fr_1fr_auto]">
                {{-- Keyword Input --}}
                <div class="flex min-w-0 items-center gap-[11px] border-b border-[#edf0f5] px-[14px] py-[9px] md:border-b-0 md:border-r">
                    <i class="fa-solid fa-magnifying-glass text-[16px] text-brand"></i>
                    <span class="block min-w-0 w-full">
                        <small class="mb-[3px] block text-[9px] font-extrabold tracking-[1px] text-[#93a0b2]">
                            KEYWORD
                        </small>
                        <input type="text"
                               name="q"
                               placeholder="Title, description, company..."
                               value="{{ request('q') }}"
                               class="w-full min-w-0 border-0 bg-transparent font-sans text-[12px] font-semibold text-[#273a57] placeholder-[#9ba7b7] outline-none">
                    </span>
                </div>

                {{-- Company Select --}}
                <div class="flex min-w-0 items-center gap-[11px] border-b border-[#edf0f5] px-[14px] py-[9px] min-[421px]:border-r-0 md:border-b-0 md:border-r">
                    <i class="fa-solid fa-building text-[16px] text-brand"></i>
                    <span class="block min-w-0 w-full">
                        <small class="mb-[3px] block text-[9px] font-extrabold tracking-[1px] text-[#93a0b2]">
                            COMPANY
                        </small>
                        <select name="company"
                                class="w-full min-w-0 border-0 bg-transparent font-sans text-[12px] font-semibold text-[#273a57] outline-none">
                            <option value="">All Companies</option>
                            @foreach ($companies as $company)
                                <option value="{{ $company->COMPANYID }}" @selected((string) request('company') === (string) $company->COMPANYID)>
                                    {{ $company->COMPANYNAME }}
                                </option>
                            @endforeach
                        </select>
                    </span>
                </div>

                {{-- Category Select --}}
                <div class="flex min-w-0 items-center gap-[11px] border-b border-[#edf0f5] px-[14px] py-[9px] min-[421px]:border-b-0">
                    <i class="fa-solid fa-layer-group text-[16px] text-brand"></i>
                    <span class="block min-w-0 w-full">
                        <small class="mb-[3px] block text-[9px] font-extrabold tracking-[1px] text-[#93a0b2]">
                            CATEGORY
                        </small>
                        <select name="category"
                                class="w-full min-w-0 border-0 bg-transparent font-sans text-[12px] font-semibold text-[#273a57] outline-none">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->CATEGORY }}" @selected(request('category') === $category->CATEGORY)>
                                    {{ $category->CATEGORY }}
                                </option>
                            @endforeach
                        </select>
                    </span>
                </div>

                {{-- Submit Button --}}
                <button type="submit"
                        class="mt-2 inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-[12px] bg-brand px-[10px] py-[12px] text-[13px] font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark min-[421px]:m-[7px] md:m-0 md:px-[20px] md:py-[14px]">
                    Filter Jobs
                </button>
            </div>
        </form>

        {{-- Jobs Grid --}}
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($jobs as $job)
                <div class="group flex h-full flex-col rounded-[16px] border border-[#e9eef6] bg-white px-6 py-[22px] shadow-[0_8px_24px_rgba(19,43,80,0.04)] transition-[transform,box-shadow,border-color] duration-200 hover:-translate-y-1 hover:border-[#cfe0ff] hover:shadow-[0_18px_40px_rgba(23,70,140,0.1)]">
                    {{-- Top Row: Company Avatar & Category Pill --}}
                    <div class="mb-[18px] flex items-center justify-between gap-3">
                        <div class="grid h-[38px] w-[38px] shrink-0 place-items-center rounded-[10px] bg-[#e8f1ff] font-head text-[13px] font-extrabold text-[#286bd4]">
                            {{ strtoupper(substr($job->company->COMPANYNAME ?? 'ER', 0, 2)) }}
                        </div>
                        <div class="flex flex-wrap items-center justify-end gap-1.5">
                            @if (in_array($job->JOBID, $appliedJobIds ?? []))
                                <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[10px] font-extrabold text-emerald-700">
                                    <i class="fa-solid fa-circle-check mr-1"></i> Already Applied
                                </span>
                            @endif
                            <span class="rounded-full border border-[#d1f2e4] bg-[#e8f8f1] px-[10px] py-1 text-[11px] font-bold text-[#15976b]">
                                {{ $job->CATEGORY }}
                            </span>
                        </div>
                    </div>

                    {{-- Job Title & Company Location --}}
                    <h3 class="mb-1.5 mt-0 font-head text-[18px] font-bold text-[#152b4b]">
                        {{ $job->OCCUPATIONTITLE }}
                    </h3>
                    <div class="mb-4 text-[12px] text-[#7b899d]">
                        <i class="fa-solid fa-building mr-1"></i>
                        {{ $job->company->COMPANYNAME ?? 'Unknown Company' }}
                        @if (!empty($job->company?->COMPANYADDRESS))
                            · {{ $job->company->COMPANYADDRESS }}
                        @endif
                    </div>

                    {{-- Meta Chips --}}
                    <div class="mt-auto flex flex-wrap gap-2 border-b border-[#eff2f6] pb-[18px] text-[11px] font-semibold text-[#55657d]">
                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-[#f4f6fa] px-[10px] py-[5px]">
                            <i class="fa-solid fa-users text-brand"></i> {{ $job->REQ_NO_EMPLOYEES }} Needed
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-[#f4f6fa] px-[10px] py-[5px]">
                            <i class="fa-solid fa-clock text-brand"></i> {{ $job->DURATION_EMPLOYEMENT }}
                        </span>
                        @if ($job->DATEPOSTED)
                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-[#f4f6fa] px-[10px] py-[5px]">
                                <i class="fa-regular fa-calendar text-brand"></i> {{ $job->DATEPOSTED->format('M d, Y') }}
                            </span>
                        @endif
                    </div>

                    {{-- Bottom Row: Salary & View Details Link --}}
                    <div class="flex items-center justify-between pt-4">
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
                        No jobs matched your criteria.
                        <a href="{{ route('jobs.index') }}" class="font-semibold text-brand hover:underline">Reset filters</a>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-12 flex justify-center">
            {{ $jobs->links() }}
        </div>
    </div>
</section>
@endsection