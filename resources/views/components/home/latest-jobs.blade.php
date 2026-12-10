<section class="bg-[#f8faff] bg-[linear-gradient(to_right,rgba(23,105,232,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(23,105,232,0.03)_1px,transparent_1px)] bg-[size:42px_42px] py-[58px] md:py-[68px] lg:py-[85px]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Section Header Row --}}
        <div class="mb-[34px] block items-end justify-between gap-[15px] min-[421px]:flex md:items-end">
            <div>
                <div class="mb-2 inline-flex items-center gap-[5px] rounded-full border border-[#dbe7ff] bg-[#eef4ff] px-[14px] py-[6px] text-[10px] font-extrabold tracking-[1.4px] text-brand">
                    <i class="fa-solid fa-bolt mr-1"></i> FRESH OPPORTUNITIES
                </div>
                <h2 class="my-[11px] font-head text-[29px] font-extrabold tracking-[-1.4px] text-[#142b4d] md:text-[clamp(28px,3vw,38px)]">
                    Latest <span class="text-brand">Job Openings</span>
                </h2>
                <p class="m-0 text-[14px] text-[#8290a3]">
                    Recently posted positions ready for your application.
                </p>
            </div>

            <a href="{{ route('jobs.index') }}"
               class="group mt-[15px] inline-block whitespace-nowrap text-[11px] font-extrabold text-brand min-[421px]:mt-5 md:mt-0 md:text-[13px]">
                View All Jobs
                <i class="fa-regular fa-circle-right ml-[5px] transition-transform duration-200 group-hover:translate-x-1"></i>
            </a>
        </div>

        {{-- Jobs Grid --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            @php
                $avatarThemes = [
                    'bg-gradient-to-br from-[#2b8af7] to-[#0d5bd9]',
                    'bg-gradient-to-br from-[#fb923c] to-[#ea580c]',
                    'bg-gradient-to-br from-[#5b6ef5] to-[#3730a3]',
                    'bg-gradient-to-br from-[#1b3668] to-[#0f1f3d]',
                ];
                $categoryThemes = [
                    'bg-[#eaf2ff] text-[#1769e8]',
                    'bg-[#fff6df] text-[#b7791f]',
                    'bg-[#f3ecff] text-[#7c3aed]',
                    'bg-[#f3ecff] text-[#7c3aed]',
                ];
            @endphp

            @forelse ($latestJobs as $job)
                @php
                    $avatarClass = $avatarThemes[$loop->index % count($avatarThemes)];
                    $catClass = $categoryThemes[$loop->index % count($categoryThemes)];
                    $initials = strtoupper(substr($job->company->COMPANYNAME ?? 'ER', 0, 2));
                @endphp

                <div class="group flex h-full flex-col rounded-[16px] border border-[#e9eef6] bg-white px-6 py-[22px] shadow-[0_8px_24px_rgba(19,43,80,0.04)] transition-[transform,box-shadow,border-color] duration-200 hover:-translate-y-1 hover:border-[#cfe0ff] hover:shadow-[0_18px_40px_rgba(23,70,140,0.1)]">
                    {{-- Top Row: Company Info & Status Pills --}}
                    <div class="mb-[18px] flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="grid h-[38px] w-[38px] shrink-0 place-items-center rounded-full font-head text-[13px] font-extrabold text-white {{ $avatarClass }}">
                                {{ $initials }}
                            </div>
                            <div>
                                <div class="text-[14px] font-bold leading-[1.2] text-[#1e3352]">
                                    {{ $job->company->COMPANYNAME ?? 'Unknown Company' }}
                                </div>
                                @if (!empty($job->company?->COMPANYADDRESS))
                                    <div class="mt-[2px] text-[11px] text-[#8492a6]">
                                        <i class="fa-solid fa-location-dot mr-1"></i>{{ $job->company->COMPANYADDRESS }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full px-[10px] py-1 text-[11px] font-bold {{ $catClass }}">
                                {{ $job->CATEGORY }}
                            </span>
                            <span class="rounded-full border border-[#d1f2e4] bg-[#e8f8f1] px-[10px] py-1 text-[11px] font-bold text-[#15976b]">
                                {{ $job->JOBSTATUS ?: 'Full-Time' }}
                            </span>
                        </div>
                    </div>

                    {{-- Job Title & Description Snippet --}}
                    <h3 class="mb-1.5 mt-0 font-head text-[18px] font-bold text-[#152b4b]">
                        {{ $job->OCCUPATIONTITLE }}
                    </h3>
                    <div class="mb-4 text-[12px] text-[#7b899d]">
                        {{ \Illuminate\Support\Str::limit($job->QUALIFICATION_WORKEXPERIENCE ?: $job->JOBDESCRIPTION, 60) }}
                    </div>

                    {{-- Meta Chips --}}
                    <div class="mt-auto flex flex-wrap gap-2 border-b border-[#eff2f6] pb-[18px]">
                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-[#eef5ff] px-[10px] py-[5px] text-[11px] font-semibold text-[#1d64d8]">
                            <i class="fa-solid fa-users"></i> {{ $job->REQ_NO_EMPLOYEES }} {{ \Illuminate\Support\Str::plural('Position', $job->REQ_NO_EMPLOYEES) }} Needed
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-[#fff4e8] px-[10px] py-[5px] text-[11px] font-semibold text-[#b45309]">
                            <i class="fa-regular fa-clock"></i> {{ $job->DURATION_EMPLOYEMENT }}
                        </span>
                        @if ($job->DATEPOSTED)
                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-[#f4f6fa] px-[10px] py-[5px] text-[11px] font-semibold text-[#55657d]">
                                <i class="fa-regular fa-calendar"></i> {{ $job->DATEPOSTED->format('M d, Y') }}
                            </span>
                        @endif
                    </div>

                    {{-- Bottom Row: Salary & Action --}}
                    <div class="flex items-center justify-between pt-4">
                        <div class="flex items-center gap-2">
                            <strong class="font-head text-[16px] font-extrabold text-[#152b4b]">
                                {{ number_format($job->SALARIES, 0) }}
                                <small class="font-sans text-[12px] font-medium text-[#8491a3]">/ salary</small>
                            </strong>
                            <span class="rounded-[6px] bg-[#f3f6fb] px-2 py-[3px] text-[10px] font-semibold text-[#6b7a90]">
                                Monthly
                            </span>
                        </div>

                        <a href="{{ route('jobs.show', $job) }}"
                           class="inline-flex items-center rounded-[10px] border border-brand bg-brand px-4 py-2 text-[12px] font-bold text-white transition-colors duration-200 hover:border-brand-dark hover:bg-brand-dark group-hover:border-brand-dark group-hover:bg-brand-dark">
                            View Details <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="rounded-xl bg-white p-[30px] text-center text-muted">
                        No job openings posted yet.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>