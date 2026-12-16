@extends('layouts.app')

@section('title', $event->TITLE . ' — ERIS')

@section('content')
<section class="bg-[#f8faff] bg-[linear-gradient(to_right,rgba(23,105,232,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(23,105,232,0.03)_1px,transparent_1px)] bg-[size:42px_42px] py-12 md:py-16">
    <div class="container">
        <div class="mb-6">
            <a href="{{ route('events.index') }}" class="inline-flex items-center gap-1.5 text-xs font-extrabold text-brand hover:underline">
                <i class="fa-solid fa-arrow-left"></i> Back to All Events
            </a>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <div class="overflow-hidden rounded-2xl border border-[#e9eef6] bg-white shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
                    @if (!empty($event->IMAGE_PATH))
                        <div class="max-h-80 w-full overflow-hidden bg-slate-100">
                            <img src="{{ asset($event->IMAGE_PATH) }}" alt="{{ $event->TITLE }}" class="h-full w-full object-cover">
                        </div>
                    @endif

                    <div class="p-6 sm:p-8">
                        <div class="mb-3 flex flex-wrap items-center gap-2.5">
                            <span class="rounded-full bg-brand-soft px-3 py-1 text-xs font-bold text-brand">
                                {{ $event->CATEGORY ?: 'Event' }}
                            </span>
                            @if ($event->EVENT_DATE)
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-[#52627a]">
                                    <i class="fa-regular fa-calendar mr-1"></i>
                                    {{ $event->EVENT_DATE->format('M d, Y') }}
                                    @if ($event->END_DATE)
                                        – {{ $event->END_DATE->format('M d, Y') }}
                                    @endif
                                </span>
                            @endif
                            @if ($event->LOCATION)
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-[#52627a]">
                                    <i class="fa-solid fa-location-dot mr-1 text-brand"></i>{{ $event->LOCATION }}
                                </span>
                            @endif
                        </div>

                        <h1 class="font-head text-2xl font-extrabold text-[#152b4b] sm:text-3xl">
                            {{ $event->TITLE }}
                        </h1>

                        @if ($event->SUMMARY)
                            <p class="mt-3 text-sm font-medium leading-relaxed text-[#52627a]">
                                {{ $event->SUMMARY }}
                            </p>
                        @endif

                        @if ($event->DESCRIPTION)
                            <div class="mt-6 border-t border-line pt-6 text-sm leading-relaxed text-ink whitespace-pre-line">
                                {{ $event->DESCRIPTION }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4">
                <div class="rounded-2xl border border-[#e9eef6] bg-white p-6 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
                    <h2 class="mb-4 font-head text-base font-extrabold text-[#152b4b]">More Events &amp; Circulars</h2>
                    <div class="divide-y divide-line">
                        @forelse ($relatedEvents as $related)
                            <div class="py-3 first:pt-0 last:pb-0">
                                <a href="{{ route('events.show', $related) }}" class="block text-sm font-bold text-[#152b4b] transition hover:text-brand">
                                    {{ $related->TITLE }}
                                </a>
                                <div class="mt-1 flex items-center gap-3 text-[11px] text-muted">
                                    <span>{{ $related->CATEGORY ?: 'Event' }}</span>
                                    @if ($related->EVENT_DATE)
                                        <span>{{ $related->EVENT_DATE->format('M d, Y') }}</span>
                                    @endif
                                </div>
                            </div>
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
