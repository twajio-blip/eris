<section class="relative bg-white bg-[radial-gradient(rgba(23,105,232,0.12)_1px,transparent_1px)] bg-[size:22px_22px] py-[58px] md:py-[68px] lg:py-[85px]">
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Section Heading --}}
        <div class="mb-10 text-center">
            <div class="inline-flex items-center gap-[5px] rounded-full border border-[#dbe7ff] bg-[#eef4ff] px-[14px] py-[6px] text-[10px] font-extrabold tracking-[1.4px] text-brand">
                <i class="fa-solid fa-building mr-1"></i> TRUSTED EMPLOYERS
            </div>
            <h2 class="my-[11px] font-head text-[clamp(28px,3vw,38px)] font-extrabold tracking-[-1.4px] text-[#142b4d]">
                Top <span class="text-brand">Hiring Companies</span>
            </h2>
            <p class="m-0 text-[14px] text-[#8290a3]">
                Explore organizations actively recruiting across multiple industries.
            </p>
        </div>

        {{-- Company Grid (2 cols mobile, 3 cols tablet, 6 cols xl desktop) --}}
        <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-6">
            @php
                $badgeThemes = [
                    'bg-gradient-to-br from-[#2b8af7] to-[#0d5bd9]',
                    'bg-gradient-to-br from-[#24c6dc] to-[#1769e8]',
                    'bg-gradient-to-br from-[#1b3668] to-[#0f1f3d]',
                    'bg-gradient-to-br from-[#2d3748] to-[#1a202c]',
                    'bg-gradient-to-br from-[#3b82f6] to-[#1d4ed8]',
                    'bg-gradient-to-br from-[#5b6ef5] to-[#3730a3]',
                ];
            @endphp

            @forelse ($companies as $company)
                <a href="{{ route('jobs.index', ['company' => $company->COMPANYID]) }}"
                   class="flex flex-col rounded-[16px] border border-[#e9eef6] bg-white px-4 pb-[14px] pt-[18px] shadow-[0_8px_24px_rgba(19,43,80,0.04)] transition-[transform,box-shadow,border-color] duration-200 hover:-translate-y-[5px] hover:border-[#cfe0ff] hover:shadow-[0_16px_36px_rgba(23,70,140,0.1)]">
                    {{-- Company Initials Icon --}}
                    <div class="mb-[14px] grid h-[38px] w-[38px] place-items-center rounded-[10px] font-head text-[13px] font-extrabold text-white {{ $badgeThemes[$loop->index % count($badgeThemes)] }}">
                        {{ strtoupper(substr($company->COMPANYNAME, 0, 2)) }}
                    </div>

                    {{-- Company Name --}}
                    <h3 class="mb-1.5 truncate font-head text-[14px] font-bold text-[#152b4b]">
                        {{ $company->COMPANYNAME }}
                    </h3>

                    {{-- Status Tag --}}
                    <span class="mb-3 inline-block self-start rounded-[6px] bg-[#f4f7fb] px-2 py-[3px] text-[10px] font-semibold text-[#6b7a90]">
                        {{ $company->COMPANYSTATUS ?: 'Active Employer' }}
                    </span>

                    {{-- Open Jobs Count --}}
                    <div class="mb-[14px] flex items-center gap-1.5 text-[12px] font-bold text-[#1b3152]">
                        <i class="fa-solid fa-briefcase text-[11px] text-[#4b6587]"></i>
                        <span>{{ $company->jobs_count ?? 0 }} Open {{ \Illuminate\Support\Str::plural('Job', $company->jobs_count ?? 0) }}</span>
                    </div>

                    {{-- Card Footer --}}
                    <div class="mt-auto flex items-center justify-between gap-1.5 border-t border-[#f0f3f8] pt-[11px] text-[10px]">
                        <span class="truncate text-[#8896a8]">
                            <i class="fa-solid fa-location-dot mr-[3px]"></i>
                            {{ \Illuminate\Support\Str::limit($company->COMPANYADDRESS ?: 'Location', 14) }}
                        </span>
                        <span class="whitespace-nowrap font-bold text-brand">
                            View Jobs <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </div>
                </a>
            @empty
                <div class="col-span-full rounded-xl bg-white p-[30px] text-center text-muted">
                    No companies available yet.
                </div>
            @endforelse
        </div>

        {{-- View All Button --}}
        <div class="mt-12 text-center">
            <a href="{{ route('companies.index') }}"
               class="inline-flex items-center justify-center rounded-full bg-brand px-6 py-2.5 text-sm font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark">
                View All Companies <i class="fa-solid fa-arrow-right ml-1.5"></i>
            </a>
        </div>
    </div>
</section>