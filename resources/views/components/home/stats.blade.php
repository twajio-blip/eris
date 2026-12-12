<section class="border-b border-[#edf1f6] bg-white py-[27px]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-6 text-center md:grid-cols-4">
            <div class="border-r border-[#edf1f6] md:last:border-r-0">
                <div class="mb-2 text-brand"><i class="fa-solid fa-briefcase"></i></div>
                <strong class="block font-head text-[27px] font-extrabold text-[#19385f]">{{ $stats['jobs'] }}<span class="text-brand">+</span></strong>
                <small class="text-[11px] font-semibold text-[#8390a2]">Active Job Vacancies</small>
            </div>
            <div class="border-r border-[#edf1f6] md:last:border-r-0">
                <div class="mb-2 text-brand"><i class="fa-solid fa-building"></i></div>
                <strong class="block font-head text-[27px] font-extrabold text-[#19385f]">{{ $stats['companies'] }}<span class="text-brand">+</span></strong>
                <small class="text-[11px] font-semibold text-[#8390a2]">Hiring Companies</small>
            </div>
            <div class="border-r border-[#edf1f6] md:last:border-r-0">
                <div class="mb-2 text-brand"><i class="fa-solid fa-layer-group"></i></div>
                <strong class="block font-head text-[27px] font-extrabold text-[#19385f]">{{ $stats['categories'] }}<span class="text-brand">+</span></strong>
                <small class="text-[11px] font-semibold text-[#8390a2]">Job Categories</small>
            </div>
            <div>
                <div class="mb-2 text-brand"><i class="fa-solid fa-users"></i></div>
                <strong class="block font-head text-[27px] font-extrabold text-[#19385f]">{{ $stats['applicants'] }}<span class="text-brand">+</span></strong>
                <small class="text-[11px] font-semibold text-[#8390a2]">Registered Applicants</small>
            </div>
        </div>
    </div>
</section>
