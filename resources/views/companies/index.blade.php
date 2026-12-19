@extends('layouts.app')

@section('title', 'Hiring Companies — ERIS')

@section('content')
<section class="bg-[#f8faff] bg-[linear-gradient(to_right,rgba(23,105,232,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(23,105,232,0.03)_1px,transparent_1px)] bg-[size:42px_42px] pt-28 pb-[58px] md:pt-32 md:pb-[68px] lg:pt-36 lg:pb-[85px]">
    <div class="container">
        {{-- Section Header Row --}}
        <div class="mb-[34px] block items-end justify-between gap-[15px] min-[421px]:flex md:items-end">
            <div>
                <div class="text-[11px] font-extrabold tracking-[1.8px] text-brand">
                    TRUSTED EMPLOYERS
                </div>
                <h1 class="my-[11px] font-head text-[29px] font-extrabold tracking-[-1.4px] text-[#142b4d] md:text-[clamp(28px,3vw,38px)]">
                    Hiring <span class="text-brand">Companies</span>
                </h1>
                <p class="m-0 text-[14px] text-[#8290a3]">
                    Explore verified organizations actively recruiting across multiple industries.
                </p>
            </div>

            <a href="{{ route('jobs.index') }}"
               class="group mt-[15px] inline-block whitespace-nowrap text-[11px] font-extrabold text-brand min-[421px]:mt-5 md:mt-0 md:text-[13px]">
                Browse All Jobs
                <i class="fa-regular fa-circle-right ml-[5px] transition-transform duration-200 group-hover:translate-x-1"></i>
            </a>
        </div>

        {{-- Search Bar --}}
        <form action="{{ route('companies.index') }}" method="GET"
              class="mb-10 flex flex-col gap-3 rounded-[18px] border border-[#e6edf8] bg-white p-3 shadow-[0_20px_55px_rgba(23,70,140,0.08)] sm:flex-row sm:items-center">
            <div class="flex flex-1 items-center gap-3 px-3 py-1.5">
                <i class="fa-solid fa-magnifying-glass text-[15px] text-brand"></i>
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="Search company name or location..."
                       class="w-full border-0 bg-transparent font-sans text-[13px] font-semibold text-[#273a57] placeholder-[#9ba7b7] outline-none">
            </div>

            <div class="flex items-center gap-2">
                @if (request('q'))
                    <a href="{{ route('companies.index') }}"
                       class="inline-flex items-center justify-center rounded-[12px] border border-line px-4 py-2.5 text-xs font-bold text-muted transition hover:bg-slate-50">
                        Reset
                    </a>
                @endif
                <button type="submit"
                        class="inline-flex w-full cursor-pointer items-center justify-center rounded-[12px] bg-brand px-6 py-2.5 text-[13px] font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark sm:w-auto">
                    Find Companies
                </button>
            </div>
        </form>

        {{-- Companies Grid --}}
        @php
            $avatarThemes = [
                'bg-gradient-to-br from-[#2b8af7] to-[#0d5bd9]',
                'bg-gradient-to-br from-[#fb923c] to-[#ea580c]',
                'bg-gradient-to-br from-[#5b6ef5] to-[#3730a3]',
                'bg-gradient-to-br from-[#1b3668] to-[#0f1f3d]',
            ];
        @endphp

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($companies as $company)
                @php
                    $avatarClass = $avatarThemes[$loop->index % count($avatarThemes)];
                    $initials = strtoupper(substr($company->COMPANYNAME ?? 'ER', 0, 2));
                @endphp

                <a href="{{ route('companies.show', $company) }}" class="group flex h-full flex-col rounded-[16px] border border-[#e9eef6] bg-white px-6 py-[22px] shadow-[0_8px_24px_rgba(19,43,80,0.04)] transition-[transform,box-shadow,border-color] duration-200 hover:-translate-y-1 hover:border-[#cfe0ff] hover:shadow-[0_18px_40px_rgba(23,70,140,0.1)]">
                    {{-- Top Row: Avatar & Open Jobs Badge --}}
                    <div class="mb-4 flex items-center justify-between gap-3">
                        <div class="grid h-11 w-11 shrink-0 place-items-center overflow-hidden rounded-xl border border-[#e9eef6] font-head text-sm font-extrabold text-white {{ empty($company->COMPANYLOGO) ? $avatarClass : 'bg-white' }}">
                            @if (!empty($company->COMPANYLOGO))
                                <img src="{{ asset($company->COMPANYLOGO) }}" alt="{{ $company->COMPANYNAME }}" class="h-full w-full object-contain p-1">
                            @else
                                {{ $initials }}
                            @endif
                        </div>

                        <span class="rounded-full border border-[#dbe7ff] bg-[#eef4ff] px-3 py-1 text-[11px] font-bold text-brand">
                            {{ $company->jobs_count ?? $company->jobs()->count() }}
                            {{ \Illuminate\Support\Str::plural('Open Job', $company->jobs_count ?? $company->jobs()->count()) }}
                        </span>
                    </div>

                    {{-- Company Name --}}
                    <h2 class="mb-1.5 font-head text-[18px] font-bold text-[#152b4b]">
                        {{ $company->COMPANYNAME }}
                    </h2>

                    {{-- Location & Contact --}}
                    <div class="mb-3 space-y-1 text-[12px] text-[#7b899d]">
                        @if (!empty($company->COMPANYADDRESS))
                            <div>
                                <i class="fa-solid fa-location-dot mr-1.5 text-brand"></i>
                                {{ $company->COMPANYADDRESS }}
                            </div>
                        @endif
                        @if (!empty($company->COMPANYCONTACTNO))
                            <div>
                                <i class="fa-solid fa-phone mr-1.5 text-brand"></i>
                                {{ $company->COMPANYCONTACTNO }}
                            </div>
                        @endif
                    </div>

                    {{-- Mission / Description --}}
                    <p class="mb-5 text-[12px] leading-relaxed text-[#596b83]">
                        {{ \Illuminate\Support\Str::limit($company->COMPANYMISSION ?: 'Actively recruiting talented professionals across departments.', 110) }}
                    </p>

                    {{-- Bottom Action --}}
                    <div class="mt-auto flex items-center justify-between border-t border-[#eff2f6] pt-4">
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-[#15976b]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#15976b]"></span> Verified Employer
                        </span>

                        <span class="inline-flex items-center text-[12px] font-bold text-brand transition-colors group-hover:text-brand-dark">
                            View Company <i class="fa-solid fa-arrow-right ml-1"></i>
                        </span>
                    </div>
                </a>
            @empty
                <div class="col-span-full">
                    <div class="rounded-xl bg-white p-[30px] text-center text-muted">
                        No hiring companies found.
                        @if (request('q'))
                            <a href="{{ route('companies.index') }}" class="font-semibold text-brand hover:underline">Reset search</a>
                        @endif
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Pagination (if paginated) --}}
        @if ($companies instanceof \Illuminate\Contracts\Pagination\Paginator)
            <div class="mt-12 flex justify-center">
                {{ $companies->links() }}
            </div>
        @endif
    </div>
</section>
@endsection