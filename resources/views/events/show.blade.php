@extends('layouts.app')

@section('title', $event->TITLE . ' — ERIS')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<style>
    .event-richtext.ql-editor {
        padding: 0;
        overflow-y: visible;
        height: auto;
        font-family: inherit;
        font-size: 0.925rem;
        line-height: 1.75;
        color: #2b3c56;
    }
    .event-richtext.ql-editor h1 {
        font-size: 1.75em;
        font-weight: 800;
        color: #112340;
        margin: 0.8em 0 0.4em;
        line-height: 1.25;
    }
    .event-richtext.ql-editor h2 {
        font-size: 1.4em;
        font-weight: 800;
        color: #152b4b;
        margin: 0.8em 0 0.4em;
        line-height: 1.3;
    }
    .event-richtext.ql-editor h3 {
        font-size: 1.17em;
        font-weight: 700;
        color: #152b4b;
        margin: 0.7em 0 0.35em;
        line-height: 1.35;
    }
    .event-richtext.ql-editor h4 {
        font-size: 1em;
        font-weight: 700;
        color: #152b4b;
        margin: 0.6em 0 0.3em;
    }
    .event-richtext.ql-editor p {
        margin-bottom: 0.75em;
    }
    .event-richtext.ql-editor p:last-child {
        margin-bottom: 0;
    }
    .event-richtext.ql-editor a {
        color: #1769e8;
        text-decoration: underline;
    }
    .event-richtext.ql-editor blockquote {
        border-left: 4px solid #1769e8;
        background: #f8fbff;
        padding: 0.65rem 1rem;
        margin: 1rem 0;
        border-radius: 0 0.5rem 0.5rem 0;
        color: #3a4b66;
    }
    .event-richtext.ql-editor img {
        max-width: 100%;
        height: auto;
        border-radius: 0.75rem;
        margin: 0.75rem 0;
    }
    .event-richtext.ql-editor ul,
    .event-richtext.ql-editor ol {
        margin: 0.5rem 0 0.85rem;
    }
    .event-richtext.ql-editor pre.ql-syntax,
    .event-richtext.ql-editor pre {
        background: #0f172a;
        color: #e2e8f0;
        padding: 0.9rem 1rem;
        border-radius: 0.75rem;
        overflow-x: auto;
        margin: 0.85rem 0;
        font-size: 0.85em;
    }
    .event-richtext.ql-editor table {
        width: 100%;
        border-collapse: collapse;
        margin: 1rem 0;
    }
    .event-richtext.ql-editor th,
    .event-richtext.ql-editor td {
        border: 1px solid #dce4f0;
        padding: 0.5rem 0.75rem;
    }
    .event-richtext.ql-editor th {
        background: #f8fbff;
        font-weight: 700;
    }
</style>
@endpush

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

    $categoryUpper = strtoupper($event->CATEGORY ?: 'Event');
    $categoryIcon = match (strtolower((string) $event->CATEGORY)) {
        'bootcamp' => 'fa-bolt',
        'workshop' => 'fa-screwdriver-wrench',
        'job fair' => 'fa-briefcase',
        'course'   => 'fa-graduation-cap',
        default    => 'fa-bookmark',
    };

    $rawDescription = (string) ($event->DESCRIPTION ?? '');
    $isHtmlDescription = $rawDescription !== strip_tags($rawDescription);
    $safeDescription = $rawDescription;
    if ($isHtmlDescription) {
        $safeDescription = preg_replace('#<(script|style|iframe|object|embed|form|input|button|textarea|select|meta|link|base)\b[^>]*>.*?</\1>#is', '', $safeDescription) ?? $safeDescription;
        $safeDescription = preg_replace('#<(script|style|iframe|object|embed|form|input|button|textarea|select|meta|link|base)\b[^>]*\/?>#is', '', $safeDescription) ?? $safeDescription;
        $safeDescription = preg_replace('#\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)#i', '', $safeDescription) ?? $safeDescription;
        $safeDescription = preg_replace('#\s+(href|src)\s*=\s*(["\'])\s*(?:javascript|vbscript|data:(?!image/))\s*:.*?\2#i', ' $1=$2#$2', $safeDescription) ?? $safeDescription;
    }
@endphp

<section class="bg-[#fbf7ec] bg-[linear-gradient(to_right,rgba(180,145,70,0.08)_1px,transparent_1px),linear-gradient(to_bottom,rgba(180,145,70,0.08)_1px,transparent_1px)] bg-[size:42px_42px] pt-28 pb-12 md:pt-32 md:pb-16">
    <div class="container max-w-6xl">
        {{-- Top Breadcrumb --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('events.index') }}"
               class="inline-flex items-center gap-2 rounded-full border border-[#dce4f0] bg-white px-4 py-1.5 text-xs font-extrabold text-[#152b4b] shadow-2xs transition hover:border-brand hover:text-brand">
                <i class="fa-solid fa-arrow-left text-brand"></i>
                <span>Back to All Events</span>
            </a>

            <div class="hidden items-center gap-2 text-xs text-muted sm:flex">
                <a href="{{ route('home') }}" class="transition hover:text-brand">Home</a>
                <span>/</span>
                <a href="{{ route('events.index') }}" class="transition hover:text-brand">Events</a>
                <span>/</span>
                <span class="max-w-[260px] truncate font-semibold text-[#152b4b]">{{ $event->TITLE }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 items-start gap-7 lg:grid-cols-12">
            {{-- LEFT COLUMN --}}
            <div class="space-y-6 lg:col-span-8">
                {{-- Header & Quick Facts Card --}}
                <div class="overflow-hidden rounded-3xl border border-[#e3ebf7] bg-white p-6 shadow-[0_12px_32px_rgba(19,43,80,0.05)] sm:p-8">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-emerald-700">
                            <i class="fa-solid {{ $categoryIcon }} text-[10px]"></i>
                            {{ $categoryUpper }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-600 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-white shadow-sm shadow-emerald-600/20">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-200"></span>
                            Open / Active
                        </span>
                    </div>

                    <h1 class="mt-4 font-head text-2xl font-extrabold leading-tight tracking-tight text-[#112340] sm:text-[32px]">
                        {{ $event->TITLE }}
                    </h1>

                    @if ($event->SUMMARY)
                        <p class="mt-3 text-sm leading-relaxed text-[#52627a] sm:text-[15px]">
                            {{ $event->SUMMARY }}
                        </p>
                    @endif

                    {{-- 4-Tile Structured Meta Strip --}}
                    <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        <div class="rounded-2xl border border-[#e8eef7] bg-[#fbfcfe] p-3.5">
                            <div class="flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-wider text-[#6e7e96]">
                                <i class="fa-regular fa-calendar text-[11px] text-slate-400"></i>
                                <span>Start Date</span>
                            </div>
                            <div class="mt-1.5 font-head text-[13px] font-extrabold text-[#152b4b]">
                                {{ $event->EVENT_DATE ? $event->EVENT_DATE->format('M d, Y') : 'TBA' }}
                            </div>
                            @if ($event->EVENT_DATE)
                                <div class="mt-0.5 text-[11px] text-muted">{{ $event->EVENT_DATE->format('h:i A') }}</div>
                            @endif
                        </div>

                        <div class="rounded-2xl border border-[#e8eef7] bg-[#fbfcfe] p-3.5">
                            <div class="flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-wider text-[#6e7e96]">
                                <i class="fa-regular fa-clock text-[11px] text-slate-400"></i>
                                <span>End / Deadline</span>
                            </div>
                            <div class="mt-1.5 font-head text-[13px] font-extrabold text-[#152b4b]">
                                {{ $event->END_DATE ? $event->END_DATE->format('M d, Y') : 'Ongoing' }}
                            </div>
                            @if ($event->END_DATE)
                                <div class="mt-0.5 text-[11px] text-muted">{{ $event->END_DATE->format('h:i A') }}</div>
                            @endif
                        </div>

                        <div class="rounded-2xl border border-[#e8eef7] bg-[#fbfcfe] p-3.5">
                            <div class="flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-wider text-[#6e7e96]">
                                <i class="fa-solid fa-location-dot text-[11px] text-slate-400"></i>
                                <span>Venue / Mode</span>
                            </div>
                            <div class="mt-1.5 line-clamp-2 font-head text-[13px] font-extrabold leading-snug text-[#152b4b]" title="{{ $event->LOCATION ?: 'Online / Nationwide' }}">
                                {{ $event->LOCATION ?: 'Online / Nationwide' }}
                            </div>
                            <div class="mt-0.5 text-[11px] text-muted">Location</div>
                        </div>

                        <div class="rounded-2xl border border-[#e8eef7] bg-[#fbfcfe] p-3.5">
                            <div class="flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-wider text-[#6e7e96]">
                                <i class="fa-solid fa-ticket text-[11px] text-slate-400"></i>
                                <span>Fee</span>
                            </div>
                            <div class="mt-1.5 font-head text-[14px] font-extrabold {{ $isFree ? 'text-emerald-600' : 'text-amber-600' }}">
                                {{ $feeLabel }}
                            </div>
                            <div class="mt-0.5 text-[11px] text-muted">{{ $isFree ? 'No cost' : 'Bangladeshi Taka' }}</div>
                        </div>
                    </div>
                </div>

                {{-- Overview & Schedule Details Card (Rendered Identical to Admin Editor) --}}
                @if (trim($rawDescription) !== '')
                    <div class="rounded-3xl border border-[#e3ebf7] bg-white p-6 shadow-[0_12px_32px_rgba(19,43,80,0.05)] sm:p-8">
                        <div class="mb-5 flex items-center gap-3 border-b border-[#edf2f8] pb-4">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-slate-100 text-sm text-[#152b4b]">
                                <i class="fa-regular fa-clipboard"></i>
                            </span>
                            <h2 class="font-head text-[17px] font-extrabold text-[#152b4b]">
                                Overview &amp; Schedule Details
                            </h2>
                        </div>

                        @if ($isHtmlDescription)
                            <div class="event-richtext ql-editor">
                                {!! $safeDescription !!}
                            </div>
                        @else
                            <div class="whitespace-pre-line text-sm leading-7 text-[#2b3c56]">{{ $rawDescription }}</div>
                        @endif

                        <div class="mt-7 flex flex-wrap items-center justify-between gap-3 border-t border-[#edf2f8] pt-4 text-xs text-muted">
                            <span class="inline-flex items-center gap-1.5">
                                <i class="fa-regular fa-clock text-slate-400"></i>
                                Published {{ $event->CREATED_AT ? $event->CREATED_AT->format('M d, Y') : 'Recently' }}
                            </span>
                            <a href="{{ route('jobs.index') }}" class="inline-flex items-center gap-1.5 font-extrabold text-brand transition hover:gap-2">
                                <span>Explore Open Vacancies</span>
                                <i class="fa-solid fa-arrow-right text-[11px]"></i>
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            {{-- RIGHT COLUMN --}}
            <div class="space-y-6 lg:sticky lg:top-24 lg:col-span-4">
                {{-- Top Right Summary Card (Framed Image + Fee + Action + Contact) --}}
                <div class="overflow-hidden rounded-3xl border border-[#e3ebf7] bg-white shadow-[0_14px_34px_rgba(19,43,80,0.07)]">
                    {{-- Framed Event Image with Floating Badge --}}
                    <div class="p-3 pb-0">
                        <div class="relative aspect-[16/10] w-full overflow-hidden rounded-2xl bg-slate-100">
                            @if (!empty($event->IMAGE_PATH))
                                <img src="{{ asset($event->IMAGE_PATH) }}"
                                     alt="{{ $event->TITLE }}"
                                     class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full w-full flex-col items-center justify-center bg-linear-to-br from-[#0f2d68] via-[#1769e8] to-[#0ea5e9] p-6 text-center text-white">
                                    <span class="grid h-14 w-14 place-items-center rounded-2xl bg-white/15 text-2xl backdrop-blur-xs">
                                        <i class="fa-solid fa-calendar-check"></i>
                                    </span>
                                    <span class="mt-3 text-xs font-extrabold uppercase tracking-widest text-blue-100">
                                        {{ $event->CATEGORY ?: 'Event & Circular' }}
                                    </span>
                                </div>
                            @endif

                            <span class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-[#0e1f3d]/75 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-white backdrop-blur-md">
                                <span class="h-1.5 w-1.5 rounded-full bg-rose-400"></span>
                                {{ $categoryUpper }}
                            </span>
                        </div>
                    </div>

                    {{-- Fee, CTA & Contact Body --}}
                    <div class="p-5 sm:p-6">
                        <div class="text-[10.5px] font-extrabold uppercase tracking-[1.4px] text-[#6e7e96]">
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
                                <span class="text-xs font-bold text-muted">BDT</span>
                            @endif
                        </div>

                        <a href="{{ $contactHref ?: route('contact') }}"
                           class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-sm font-extrabold text-white shadow-md shadow-emerald-500/25 transition hover:bg-emerald-600">
                            <span>Register Now</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                        <p class="mt-2.5 text-center text-[11px] font-medium text-muted">
                            Reserve Your Spot &bull; Limited Seats Available
                        </p>

                        @if ($contactValue !== '')
                            <div class="mt-5 flex items-center gap-3 rounded-2xl border border-[#e6edf8] bg-[#fbfcfe] px-4 py-3">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-white text-sm text-[#152b4b] shadow-2xs ring-1 ring-[#e6edf8]">
                                    <i class="fa-solid {{ $contactHref && str_starts_with($contactHref, 'mailto:') ? 'fa-envelope' : 'fa-phone' }}"></i>
                                </span>
                                <div class="min-w-0">
                                    <div class="text-[10px] font-extrabold uppercase tracking-wider text-muted">Questions? Contact:</div>
                                    @if ($contactHref)
                                        <a href="{{ $contactHref }}" class="block truncate text-sm font-extrabold text-[#152b4b] transition hover:text-brand">
                                            {{ $contactValue }}
                                        </a>
                                    @else
                                        <div class="truncate text-sm font-extrabold text-[#152b4b]">{{ $contactValue }}</div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- More Events & Circulars Card --}}
                <div class="rounded-3xl border border-[#e3ebf7] bg-white p-5 shadow-[0_12px_32px_rgba(19,43,80,0.05)] sm:p-6">
                    <div class="mb-4 flex items-center justify-between gap-2">
                        <h2 class="font-head text-[15px] font-extrabold text-[#152b4b]">More Events &amp; Circulars</h2>
                        <a href="{{ route('events.index') }}" class="inline-flex shrink-0 items-center gap-1 text-xs font-bold text-brand hover:underline">
                            <span>View All</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>

                    <div class="divide-y divide-[#edf2f8]">
                        @forelse ($relatedEvents as $related)
                            @php
                                $relFree = ($related->IS_FREE ?? true) || empty($related->FEE);
                            @endphp
                            <a href="{{ route('events.show', $related) }}" class="group flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                                <span class="grid h-11 w-11 shrink-0 place-items-center overflow-hidden rounded-xl border border-[#e3ebf7] bg-brand-soft text-brand">
                                    @if (!empty($related->IMAGE_PATH))
                                        <img src="{{ asset($related->IMAGE_PATH) }}" alt="{{ $related->TITLE }}" class="h-full w-full object-cover">
                                    @else
                                        <i class="fa-regular fa-calendar-days text-sm"></i>
                                    @endif
                                </span>

                                <div class="min-w-0 flex-1">
                                    <div class="truncate text-[13px] font-bold text-[#152b4b] transition group-hover:text-brand">
                                        {{ $related->TITLE }}
                                    </div>
                                    <div class="mt-0.5 flex flex-wrap items-center gap-1.5 text-[11px] text-muted">
                                        <span>{{ $related->CATEGORY ?: 'Event' }}</span>
                                        @if ($related->EVENT_DATE)
                                            <span>&bull; {{ $related->EVENT_DATE->format('M d, Y') }}</span>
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
