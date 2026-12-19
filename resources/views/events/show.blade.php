@extends('layouts.app')

@section('title', $event->TITLE . ' — ERIS')

@section('content')
@php
    $isFree = ($event->IS_FREE ?? true) || empty($event->FEE);
    $feeLabel = $isFree ? 'Free' : '৳' . number_format((int) $event->FEE);
    $contactValue = trim((string) ($event->CONTACT ?? ''));
    $contactHref = null;
    if ($contactValue !== '') {
        if (filter_var($contactValue, FILTER_VALIDATE_EMAIL)) {
            $contactHref = 'mailto:' . $contactValue;
        } elseif (preg_match('/^\+?[\d\s\-()]{6,}$/', $contactValue)) {
            $contactHref = 'tel:' . preg_replace('/[^\d+]/', '', $contactValue);
        }
    }
@endphp

<section class="bg-[#f7faff] bg-[linear-gradient(to_right,rgba(23,105,232,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(23,105,232,0.03)_1px,transparent_1px)] bg-[size:44px_44px] py-10 md:py-14">
    <div class="container max-w-6xl">
        {{-- Top Breadcrumb --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('events.index') }}"
               class="inline-flex items-center gap-2 rounded-full border border-[#dce4f0] bg-white px-4 py-1.5 text-xs font-extrabold text-[#152b4b] shadow-2xs transition hover:border-brand hover:text-brand">
                <i class="fa-solid fa-arrow-left text-brand"></i>
                <span>Back to All Events</span>
            </a>

            <div class="hidden items-center gap-2 text-xs text-muted sm:flex">
                <a href="{{ route('home') }}" class="hover:text-brand">Home</a>
                <span>/</span>
                <a href="{{ route('events.index') }}" class="hover:text-brand">Events</a>
                <span>/</span>
                <span class="max-w-[220px] truncate font-semibold text-[#152b4b]">{{ $event->TITLE }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-7 lg:grid-cols-12">
            {{-- LEFT COLUMN: Modern Event / Course Details --}}
            <div class="space-y-6 lg:col-span-8">
                {{-- Header & Quick Facts Card --}}
                <div class="overflow-hidden rounded-3xl border border-[#e3ebf7] bg-white p-6 shadow-[0_12px_32px_rgba(19,43,80,0.05)] sm:p-8">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-soft px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-brand">
                            <i class="fa-solid fa-bookmark text-[10px]"></i>
                            {{ $event->CATEGORY ?: 'Event' }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-emerald-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            Open / Active
                        </span>
                    </div>

                    <h1 class="mt-4 font-head text-2xl font-extrabold leading-tight tracking-tight text-[#112340] sm:text-3xl">
                        {{ $event->TITLE }}
                    </h1>

                    @if ($event->SUMMARY)
                        <p class="mt-3 text-sm font-medium leading-relaxed text-[#52627a] sm:text-[15px]">
                            {{ $event->SUMMARY }}
                        </p>
                    @endif

                    {{-- 4-Tile Structured Meta Strip --}}
                    <div class="mt-6 grid grid-cols-2 gap-3 border-t border-[#edf2f8] pt-6 sm:grid-cols-4">
                        <div class="rounded-2xl border border-[#edf2f8] bg-[#fafcff] p-3.5">
                            <div class="text-[10px] font-extrabold uppercase tracking-wider text-muted">Start Date</div>
                            <div class="mt-1 font-head text-xs font-extrabold text-[#152b4b] sm:text-[13px]">
                                {{ $event->EVENT_DATE ? $event->EVENT_DATE->format('M d, Y') : 'To be announced' }}
                            </div>
                            @if ($event->EVENT_DATE)
                                <div class="mt-0.5 text-[10.5px] text-muted">{{ $event->EVENT_DATE->format('h:i A') }}</div>
                            @endif
                        </div>

                        <div class="rounded-2xl border border-[#edf2f8] bg-[#fafcff] p-3.5">
                            <div class="text-[10px] font-extrabold uppercase tracking-wider text-muted">End / Deadline</div>
                            <div class="mt-1 font-head text-xs font-extrabold text-[#152b4b] sm:text-[13px]">
                                {{ $event->END_DATE ? $event->END_DATE->format('M d, Y') : 'Ongoing' }}
                            </div>
                            @if ($event->END_DATE)
                                <div class="mt-0.5 text-[10.5px] text-muted">{{ $event->END_DATE->format('h:i A') }}</div>
                            @endif
                        </div>

                        <div class="rounded-2xl border border-[#edf2f8] bg-[#fafcff] p-3.5">
                            <div class="text-[10px] font-extrabold uppercase tracking-wider text-muted">Venue / Mode</div>
                            <div class="mt-1 truncate font-head text-xs font-extrabold text-[#152b4b] sm:text-[13px]" title="{{ $event->LOCATION ?: 'Online / Nationwide' }}">
                                {{ $event->LOCATION ?: 'Online / Nationwide' }}
                            </div>
                            <div class="mt-0.5 text-[10.5px] text-muted">Location</div>
                        </div>

                        <div class="rounded-2xl border border-[#edf2f8] bg-[#fafcff] p-3.5">
                            <div class="text-[10px] font-extrabold uppercase tracking-wider text-muted">Fee</div>
                            <div class="mt-1 font-head text-xs font-extrabold {{ $isFree ? 'text-emerald-600' : 'text-brand' }} sm:text-[13px]">
                                {{ $feeLabel }}
                            </div>
                            <div class="mt-0.5 text-[10.5px] text-muted">{{ $isFree ? 'No cost' : 'Bangladeshi Taka' }}</div>
                        </div>
                    </div>
                </div>

                {{-- Full Details / Circular Notice Card --}}
                @if ($event->DESCRIPTION)
                    <div class="rounded-3xl border border-[#e3ebf7] bg-white p-6 shadow-[0_12px_32px_rgba(19,43,80,0.05)] sm:p-8">
                        <div class="mb-4 flex items-center gap-2.5 border-b border-[#edf2f8] pb-4">
                            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-soft text-sm text-brand">
                                <i class="fa-regular fa-file-lines"></i>
                            </span>
                            <div>
                                <div class="text-[10px] font-extrabold uppercase tracking-widest text-brand">Full Information</div>
                                <h2 class="font-head text-base font-extrabold text-[#152b4b]">Overview &amp; Schedule Details</h2>
                            </div>
                        </div>

                        <div class="whitespace-pre-line text-sm leading-7 text-[#2b3c56]">
                            {{ $event->DESCRIPTION }}
                        </div>

                        <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-[#edf2f8] pt-4 text-xs text-muted">
                            <span>
                                <i class="fa-regular fa-clock mr-1 text-brand/70"></i>
                                Published {{ $event->CREATED_AT ? $event->CREATED_AT->format('M d, Y') : 'Recently' }}
                            </span>
                            <a href="{{ route('jobs.index') }}" class="font-bold text-brand hover:underline">
                                Explore Open Vacancies <i class="fa-solid fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            {{-- RIGHT COLUMN: Image + Fee + Contact Card, then More Events Below --}}
            <div class="space-y-6 lg:col-span-4">
                {{-- Top Right Summary Card (Image + Fee + Contact, NO login block) --}}
                <div class="overflow-hidden rounded-3xl border border-[#dce6f7] bg-white shadow-[0_16px_38px_rgba(19,43,80,0.08)]">
                    {{-- Main Event Image --}}
                    @if (!empty($event->IMAGE_PATH))
                        <div class="aspect-[16/10] w-full overflow-hidden bg-slate-100">
                            <img src="{{ asset($event->IMAGE_PATH) }}"
                                 alt="{{ $event->TITLE }}"
                                 class="h-full w-full object-cover">
                        </div>
                    @else
                        <div class="flex aspect-[16/10] w-full flex-col items-center justify-center bg-linear-to-br from-[#0f2d68] via-[#1769e8] to-[#0ea5e9] p-6 text-center text-white">
                            <span class="grid h-14 w-14 place-items-center rounded-2xl bg-white/15 text-2xl backdrop-blur-xs">
                                <i class="fa-solid fa-calendar-check"></i>
                            </span>
                            <span class="mt-3 text-xs font-extrabold uppercase tracking-widest text-blue-100">
                                {{ $event->CATEGORY ?: 'Event & Circular' }}
                            </span>
                        </div>
                    @endif

                    {{-- Fee & Contact Body --}}
                    <div class="p-6">
                        <div class="text-[10.5px] font-extrabold uppercase tracking-[1.4px] text-muted">
                            {{ $event->CATEGORY === 'Course' ? 'Course Fee' : 'Registration Fee' }}
                        </div>

                        <div class="mt-1 flex items-baseline gap-2">
                            @if ($isFree)
                                <span class="font-head text-3xl font-extrabold tracking-tight text-emerald-600">Free</span>
                                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">Open Access</span>
                            @else
                                <span class="font-head text-3xl font-extrabold tracking-tight text-[#112340]">
                                    ৳{{ number_format((int) $event->FEE) }}
                                </span>
                                <span class="text-xs font-semibold text-muted">BDT</span>
                            @endif
                        </div>

                        @if ($contactValue !== '')
                            <div class="mt-5 rounded-2xl border border-[#e3ebf7] bg-[#f8fbff] p-3.5">
                                <div class="text-[10px] font-extrabold uppercase tracking-wider text-muted">Questions? Contact</div>
                                @if ($contactHref)
                                    <a href="{{ $contactHref }}"
                                       class="mt-1 inline-flex items-center gap-2 text-sm font-extrabold text-brand hover:underline">
                                        <i class="fa-solid {{ str_starts_with($contactHref, 'mailto:') ? 'fa-envelope' : 'fa-phone' }} text-xs"></i>
                                        <span>{{ $contactValue }}</span>
                                    </a>
                                @else
                                    <div class="mt-1 flex items-center gap-2 text-sm font-extrabold text-[#152b4b]">
                                        <i class="fa-solid fa-headset text-xs text-brand"></i>
                                        <span>{{ $contactValue }}</span>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                {{-- More Events & Circulars (Below Image & Money Card) --}}
                <div class="rounded-3xl border border-[#e3ebf7] bg-white p-6 shadow-[0_12px_32px_rgba(19,43,80,0.05)]">
                    <div class="mb-4 flex items-center justify-between">
                        <h2 class="font-head text-base font-extrabold text-[#152b4b]">More Events &amp; Circulars</h2>
                        <a href="{{ route('events.index') }}" class="text-xs font-bold text-brand hover:underline">View All</a>
                    </div>

                    <div class="divide-y divide-[#edf2f8]">
                        @forelse ($relatedEvents as $related)
                            @php
                                $relFree = ($related->IS_FREE ?? true) || empty($related->FEE);
                            @endphp
                            <a href="{{ route('events.show', $related) }}" class="group flex items-start gap-3 py-3.5 first:pt-0 last:pb-0">
                                <span class="grid h-11 w-11 shrink-0 place-items-center overflow-hidden rounded-xl border border-[#e3ebf7] bg-brand-soft text-brand">
                                    @if (!empty($related->IMAGE_PATH))
                                        <img src="{{ asset($related->IMAGE_PATH) }}" alt="{{ $related->TITLE }}" class="h-full w-full object-cover">
                                    @else
                                        <i class="fa-regular fa-calendar-days text-sm"></i>
                                    @endif
                                </span>

                                <div class="min-w-0 flex-1">
                                    <div class="truncate text-sm font-bold text-[#152b4b] transition group-hover:text-brand">
                                        {{ $related->TITLE }}
                                    </div>
                                    <div class="mt-1 flex flex-wrap items-center gap-2 text-[11px] text-muted">
                                        <span>{{ $related->CATEGORY ?: 'Event' }}</span>
                                        @if ($related->EVENT_DATE)
                                            <span>• {{ $related->EVENT_DATE->format('M d, Y') }}</span>
                                        @endif
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $relFree ? 'bg-emerald-50 text-emerald-700' : 'bg-brand-soft text-brand' }}">
                                            {{ $relFree ? 'Free' : '৳' . number_format((int) $related->FEE) }}
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <p class="text-xs text-muted">No other active events right now.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
