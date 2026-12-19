@extends('layouts.app')

@section('title', 'About Us — ERIS')

@section('content')
<section class="pt-28 pb-[58px] md:pt-32 md:pb-[68px] lg:pt-36 lg:pb-[85px]">
    <div class="container">
        <div class="mx-auto max-w-3xl">
            <div class="text-[11px] font-extrabold tracking-[1.8px] text-brand">
                ABOUT ERIS
            </div>

            <h1 class="mb-3 mt-2.5 font-head text-[clamp(28px,3.5vw,40px)] font-extrabold leading-[1.15] tracking-[-1.2px] text-[#142b4d]">
                Connecting Skilled Talent with Hiring Employers
            </h1>

            <p class="text-[14px] leading-[1.8] text-[#7d8b9e]">
                ERIS (Employee Recruitment Information System) helps applicants discover verified openings across industries and apply directly to employers.
            </p>

            <ul class="my-[22px] list-none space-y-[13px] p-0">
                <li class="text-[13px] text-[#596b83]">
                    <i class="fa-solid fa-circle-check mr-[9px] text-[#20a978]"></i>
                    Browse active vacancies by category, company, or job title
                </li>
                <li class="text-[13px] text-[#596b83]">
                    <i class="fa-solid fa-circle-check mr-[9px] text-[#20a978]"></i>
                    Explore employer profiles and open positions
                </li>
                <li class="text-[13px] text-[#596b83]">
                    <i class="fa-solid fa-circle-check mr-[9px] text-[#20a978]"></i>
                    Streamlined application and recruitment workflow
                </li>
            </ul>

            <a href="{{ route('jobs.index') }}"
               class="inline-flex items-center justify-center rounded-full bg-brand px-6 py-2.5 text-sm font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark">
                Explore Open Jobs
            </a>
        </div>
    </div>
</section>
@endsection