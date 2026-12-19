@extends('layouts.app')

@section('title', 'Events & Circulars — ERIS')

@section('content')
<section class="bg-[#f8faff] bg-[linear-gradient(to_right,rgba(23,105,232,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(23,105,232,0.03)_1px,transparent_1px)] bg-[size:42px_42px] pt-28 pb-14 md:pt-32 md:pb-16 lg:pt-36 lg:pb-20">
    <div class="container">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <div class="text-[11px] font-extrabold tracking-[1.8px] text-brand">
                    NEWS &amp; ANNOUNCEMENTS
                </div>
                <h1 class="my-2.5 font-head text-[29px] font-extrabold tracking-[-1.4px] text-[#142b4d] md:text-[clamp(28px,3vw,38px)]">
                    Events &amp; <span class="text-brand">Circulars</span>
                </h1>
                <p class="m-0 text-[14px] text-[#8290a3]">
                    Stay updated with upcoming job fairs, recruitment drives, and official circulars.
                </p>
            </div>

            <a href="{{ route('jobs.index') }}"
               class="group inline-flex items-center gap-1.5 text-[13px] font-extrabold text-brand">
                <span>Browse Open Jobs</span>
                <i class="fa-regular fa-circle-right transition-transform duration-200 group-hover:translate-x-1"></i>
            </a>
        </div>

        {{-- Search & Category Filter --}}
        <form action="{{ route('events.index') }}" method="GET"
              class="mb-10 rounded-2xl border border-[#e6edf8] bg-white p-3 shadow-[0_12px_32px_rgba(19,43,80,0.05)]">
            <div class="grid grid-cols-1 gap-3 md:grid-cols-[1.5fr_1fr_auto]">
                <div class="flex items-center gap-2.5 rounded-xl border border-[#edf0f5] px-3.5 py-2.5">
                    <i class="fa-solid fa-magnifying-glass text-brand"></i>
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Search event title, circular, or location..."
                           class="w-full border-0 bg-transparent text-xs font-semibold text-[#273a57] placeholder-[#9ba7b7] outline-none">
                </div>

                <div class="flex items-center gap-2.5 rounded-xl border border-[#edf0f5] px-3.5 py-2.5">
                    <i class="fa-solid fa-tag text-brand"></i>
                    <select name="category" class="w-full border-0 bg-transparent text-xs font-semibold text-[#273a57] outline-none">
                        <option value="">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected(request('category') === $category)>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    @if (request()->hasAny(['q', 'category']))
                        <a href="{{ route('events.index') }}"
                           class="rounded-xl border border-line px-4 py-2.5 text-xs font-bold text-muted transition hover:bg-slate-50">
                            Reset
                        </a>
                    @endif
                    <button type="submit"
                            class="w-full cursor-pointer rounded-xl bg-brand px-5 py-2.5 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark md:w-auto">
                        Filter Events
                    </button>
                </div>
            </div>
        </form>

        {{-- Events Grid --}}
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($events as $event)
                <article class="flex h-full flex-col overflow-hidden rounded-2xl border border-[#e9eef6] bg-white shadow-[0_8px_24px_rgba(19,43,80,0.04)] transition duration-200 hover:-translate-y-1 hover:border-[#cfe0ff] hover:shadow-[0_18px_40px_rgba(23,70,140,0.1)]">
                    @if (!empty($event->IMAGE_PATH))
                        <a href="{{ route('events.show', $event) }}" class="block h-44 w-full overflow-hidden bg-slate-100">
                            <img src="{{ asset($event->IMAGE_PATH) }}" alt="{{ $event->TITLE }}" class="h-full w-full object-cover">
                        </a>
                    @else
                        <a href="{{ route('events.show', $event) }}"
                           class="flex h-44 w-full items-center justify-center bg-[linear-gradient(125deg,#102f69,#1769e8)] text-white">
                            <i class="fa-solid fa-calendar-days text-4xl opacity-80"></i>
                        </a>
                    @endif

                    <div class="flex flex-1 flex-col p-5">
                        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                            <span class="rounded-full bg-brand-soft px-2.5 py-1 text-[11px] font-bold text-brand">
                                {{ $event->CATEGORY ?: 'Event' }}
                            </span>
                            @if ($event->EVENT_DATE)
                                <span class="text-[11px] font-semibold text-muted">
                                    <i class="fa-regular fa-calendar mr-1"></i>{{ $event->EVENT_DATE->format('M d, Y') }}
                                </span>
                            @endif
                        </div>

                        <h2 class="mb-2 font-head text-[17px] font-bold leading-snug text-[#152b4b]">
                            <a href="{{ route('events.show', $event) }}" class="transition hover:text-brand">
                                {{ $event->TITLE }}
                            </a>
                        </h2>

                        @if ($event->SUMMARY)
                            <p class="mb-4 text-xs leading-relaxed text-[#6b7a90]">
                                {{ \Illuminate\Support\Str::limit($event->SUMMARY, 110) }}
                            </p>
                        @endif

                        <div class="mt-auto flex items-center justify-between border-t border-[#eff2f6] pt-4 text-xs">
                            <span class="truncate text-muted">
                                @if ($event->LOCATION)
                                    <i class="fa-solid fa-location-dot mr-1 text-brand/70"></i>{{ $event->LOCATION }}
                                @else
                                    <i class="fa-solid fa-bullhorn mr-1 text-brand/70"></i>Official Circular
                                @endif
                            </span>
                            <a href="{{ route('events.show', $event) }}" class="shrink-0 font-extrabold text-brand hover:underline">
                                View Details <i class="fa-solid fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-[#e9eef6] bg-white p-10 text-center text-sm text-muted">
                    No active events or circulars found.
                </div>
            @endforelse
        </div>

        <div class="mt-8 flex justify-center">
            {{ $events->links() }}
        </div>
    </div>
</section>
@endsection
