<section class="py-[58px] md:py-[68px] lg:py-[85px]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Section Heading --}}
        <div class="mb-10 text-center">
            <div class="text-[11px] font-extrabold tracking-[1.8px] text-brand">
                TRUSTED EMPLOYERS
            </div>
            <h2 class="my-[11px] font-head text-[clamp(28px,3vw,38px)] font-extrabold tracking-[-1.4px] text-[#142b4d]">
                Top <span class="text-brand">Hiring Companies</span>
            </h2>
            <p class="m-0 text-[14px] text-[#8290a3]">
                Explore organizations actively recruiting across multiple industries.
            </p>
        </div>

        {{-- Company Logo Grid --}}
        <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-6">
            @forelse ($companies as $company)
                <a href="{{ route('jobs.index', ['company' => $company->COMPANYID]) }}"
                   class="flex items-center justify-center rounded-2xl border border-[#e9eef6] bg-white px-4 py-5 text-center shadow-[0_8px_24px_rgba(19,43,80,0.04)] transition-[transform,box-shadow,border-color,color] duration-200 hover:-translate-y-1 hover:border-[#cfe0ff] hover:text-brand hover:shadow-[0_16px_36px_rgba(23,70,140,0.1)]">
                    <b class="truncate font-head text-[14px] font-bold text-[#152b4b] transition-colors group-hover:text-brand">
                        {{ $company->COMPANYNAME }}
                    </b>
                </a>
            @empty
                <div class="col-span-full rounded-xl bg-white p-[30px] text-center text-muted">
                    No companies available yet.
                </div>
            @endforelse
        </div>
    </div>
</section>s