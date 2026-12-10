@extends('layouts.app')

@section('title', 'Contact Us — ERIS')

@section('content')
<section class="bg-[#f8faff] bg-[linear-gradient(to_right,rgba(23,105,232,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(23,105,232,0.03)_1px,transparent_1px)] bg-[size:42px_42px] py-[58px] md:py-[68px] lg:py-[85px]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl">
            <div class="rounded-[16px] border border-[#e9eef6] bg-white px-6 py-[22px] shadow-[0_8px_24px_rgba(19,43,80,0.04)] transition-[transform,box-shadow,border-color] duration-200 hover:-translate-y-1 hover:border-[#cfe0ff] hover:shadow-[0_18px_40px_rgba(23,70,140,0.1)]">
                <div class="text-[11px] font-extrabold tracking-[1.8px] text-brand">
                    GET IN TOUCH
                </div>

                <h1 class="mb-3 mt-2 font-head text-[clamp(28px,3.5vw,38px)] font-extrabold tracking-[-1.2px] text-[#142b4d]">
                    Contact Us
                </h1>

                <p class="mb-6 text-[14px] text-muted">
                    Have questions about job postings or employer accounts? Reach out to our team.
                </p>

                <div class="space-y-3.5 text-[14px] text-ink">
                    <div>
                        <strong class="font-bold text-[#152b4b]">
                            <i class="fa-solid fa-location-dot mr-2 text-brand"></i> Address:
                        </strong>
                        <span>JC Main Road, Near Silnile tower, Pin-21542 NewYork US.</span>
                    </div>

                    <div>
                        <strong class="font-bold text-[#152b4b]">
                            <i class="fa-solid fa-phone mr-2 text-brand"></i> Phone:
                        </strong>
                        <span>01911403919</span>
                    </div>

                    <div>
                        <strong class="font-bold text-[#152b4b]">
                            <i class="fa-solid fa-envelope mr-2 text-brand"></i> Email:
                        </strong>
                        <a href="mailto:info@cvadvertising.com" class="font-medium text-brand transition-colors hover:text-brand-dark">
                            info@cvadvertising.com
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection