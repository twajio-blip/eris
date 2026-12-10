<footer id="contact" class="bg-[linear-gradient(135deg,#0b162d_0%,#0d1d3a_60%,#10254a_100%)] pb-[26px] pt-[68px] text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Main Footer Grid --}}
        <div class="grid grid-cols-2 gap-x-6 gap-y-12 pb-[46px] lg:grid-cols-12">

            {{-- Column 1: Brand & Contact Info --}}
            <div class="col-span-2 lg:col-span-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-white">
                    <span class="grid h-[39px] w-[39px] place-items-center rounded-[12px] bg-[linear-gradient(135deg,#267df3,#0753c9)] text-[19px] text-white shadow-[0_7px_16px_#1769e833]">
                        <i class="fa-solid fa-bolt"></i>
                    </span>
                    <span class="font-head text-[22px] font-extrabold leading-none tracking-[-1px] text-white">
                        eris<span class="text-brand">jobs</span>
                        <small class="mt-1 block font-sans text-[8px] font-bold tracking-[1.5px] text-[#7b8aa2]">
                            CV ADVERTISING
                        </small>
                    </span>
                </a>

                <p class="mb-[22px] mt-4 max-w-[280px] text-[12px] leading-[1.75] text-[#93a5c0]">
                    Connecting talent with top opportunities worldwide. Find jobs, build your career, hire top talent.
                </p>

                <div class="max-w-[270px] text-[12px] leading-[1.7] text-[#a5b4ca]">
                    <strong class="mb-2 block text-white">Our Contact</strong>
                    <div class="mb-2 flex items-start gap-2.5 text-[#9fb1cb]">
                        <i class="fa-solid fa-location-dot mt-1 w-[14px] text-[#7c93b5]"></i>
                        <span>JC Main Road, Near Silnile Tower,<br>New York US, Pin-21542</span>
                    </div>
                    <div class="mb-2 flex items-start gap-2.5 text-[#9fb1cb]">
                        <i class="fa-solid fa-phone mt-1 w-[14px] text-[#7c93b5]"></i>
                        <span>01911403919</span>
                    </div>
                    <div class="mb-2 flex items-start gap-2.5 text-[#9fb1cb]">
                        <i class="fa-solid fa-envelope mt-1 w-[14px] text-[#7c93b5]"></i>
                        <span>info@cvadvertising.com</span>
                    </div>
                </div>
            </div>

            {{-- Column 2: Quick Links --}}
            <div class="col-span-1 lg:col-span-2">
                <h5 class="mb-[18px] mt-1.5 font-head text-[13px] font-bold text-white">Quick Links</h5>
                <ul class="m-0 list-none space-y-[11px] p-0">
                    <li><a href="{{ route('home') }}" class="text-[12px] text-[#9eb0ca] transition-colors duration-200 hover:text-white">Home</a></li>
                    <li><a href="{{ route('companies.index') }}" class="text-[12px] text-[#9eb0ca] transition-colors duration-200 hover:text-white">Company</a></li>
                    <li><a href="{{ route('jobs.index') }}" class="text-[12px] text-[#9eb0ca] transition-colors duration-200 hover:text-white">Hiring</a></li>
                    <li><a href="{{ route('about') }}" class="text-[12px] text-[#9eb0ca] transition-colors duration-200 hover:text-white">About us</a></li>
                    <li><a href="{{ route('contact') }}" class="text-[12px] text-[#9eb0ca] transition-colors duration-200 hover:text-white">Contact us</a></li>
                </ul>
            </div>

            {{-- Column 3: Latest Jobs --}}
            <div class="col-span-1 lg:col-span-3">
                <h5 class="mb-[18px] mt-1.5 font-head text-[13px] font-bold text-white">Latest Jobs</h5>
                <ul class="m-0 list-none space-y-[11px] p-0">
                    @forelse ($footerLatestJobs ?? [] as $job)
                        <li>
                            <a href="{{ route('jobs.show', $job->JOBID) }}"
                               class="text-[12px] text-[#9eb0ca] transition-colors duration-200 hover:text-white">
                                {{ $job->COMPANYNAME }} &bull; {{ $job->OCCUPATIONTITLE }}
                            </a>
                        </li>
                    @empty
                        <li><span class="text-xs text-muted">No jobs posted yet.</span></li>
                    @endforelse
                </ul>
                <a href="{{ route('jobs.index') }}"
                   class="mt-2 inline-block text-[12px] font-bold text-[#5b9dff] transition-colors hover:text-[#8abaff]">
                    Browse All Openings <i class="fa-solid fa-arrow-right ml-1"></i>
                </a>
            </div>

            {{-- Column 4: Stay Connected / Newsletter --}}
            <div class="col-span-2 lg:col-span-3">
                <h5 class="mb-[18px] mt-1.5 font-head text-[13px] font-bold text-white">Stay Connected</h5>
                <p class="mb-4 text-[12px] leading-[1.65] text-[#9eb0ca]">
                    Subscribe to our newsletter for the latest job openings and career resources.
                </p>
                <form action="#" method="GET" onsubmit="event.preventDefault();"
                      class="flex items-center gap-1.5 rounded-[10px] border border-white/[0.14] bg-white/[0.06] p-1">
                    <input type="email"
                           placeholder="Enter your email address"
                           aria-label="Email address"
                           class="min-w-0 flex-1 border-0 bg-transparent px-2.5 py-2 text-[12px] text-white placeholder-[#7d90ad] outline-none">
                    <button type="submit"
                            class="cursor-pointer whitespace-nowrap rounded-lg border-0 bg-brand px-[14px] py-2 text-[11px] font-bold text-white transition-colors duration-200 hover:bg-brand-dark">
                        Subscribe <i class="fa-solid fa-arrow-right ml-1"></i>
                    </button>
                </form>
                <small class="mt-2.5 block text-[10px] text-[#798ca8]">
                    Join 15,000+ candidates receiving weekly alerts.
                </small>
            </div>
        </div>

        {{-- Footer Bottom Bar --}}
        <div class="flex flex-col flex-wrap items-center justify-between gap-[15px] border-t border-white/[0.09] pt-[22px] text-[11px] text-[#7e90aa] md:flex-row">
            <span>&copy; {{ date('Y') }} CV Advertising. All rights reserved.</span>

            <div class="flex items-center gap-2.5">
                <a href="#" class="text-[#8b9db7] transition-colors hover:text-white">Privacy Policy</a>
                <span>&bull;</span>
                <a href="#" class="text-[#8b9db7] transition-colors hover:text-white">Terms &amp; Conditions</a>
            </div>

            <div class="flex gap-[9px]">
                <a href="#" aria-label="Facebook"
                   class="grid h-8 w-8 place-items-center rounded-full border border-white/[0.12] bg-white/[0.06] text-[12px] text-[#c1d0e4] transition-all duration-200 hover:border-brand hover:bg-brand hover:text-white">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
                <a href="#" aria-label="Twitter"
                   class="grid h-8 w-8 place-items-center rounded-full border border-white/[0.12] bg-white/[0.06] text-[12px] text-[#c1d0e4] transition-all duration-200 hover:border-brand hover:bg-brand hover:text-white">
                    <i class="fa-brands fa-x-twitter"></i>
                </a>
                <a href="#" aria-label="LinkedIn"
                   class="grid h-8 w-8 place-items-center rounded-full border border-white/[0.12] bg-white/[0.06] text-[12px] text-[#c1d0e4] transition-all duration-200 hover:border-brand hover:bg-brand hover:text-white">
                    <i class="fa-brands fa-linkedin-in"></i>
                </a>
                <a href="#" aria-label="Pinterest"
                   class="grid h-8 w-8 place-items-center rounded-full border border-white/[0.12] bg-white/[0.06] text-[12px] text-[#c1d0e4] transition-all duration-200 hover:border-brand hover:bg-brand hover:text-white">
                    <i class="fa-brands fa-pinterest-p"></i>
                </a>
            </div>
        </div>
    </div>
</footer>