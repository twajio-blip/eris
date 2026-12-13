@extends('layouts.admin')

@section('title', 'Events & Circulars — ERIS')
@section('page_title', 'Events & Job Circulars')

@section('content')
<div class="mx-auto max-w-6xl space-y-6">
    @if (session('success'))
    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-xs font-bold text-emerald-800">
        <i class="fa-solid fa-circle-check mr-1.5"></i> {{ session('success') }}
    </div>
    @endif

    @if ($errors->any())
    <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-3 text-xs font-bold text-rose-800">
        <i class="fa-solid fa-circle-exclamation mr-1.5"></i> {{ $errors->first() }}
    </div>
    @endif

    {{-- Header & Filters --}}
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#e9eef6] bg-white p-5 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
        <form method="GET" action="{{ route('admin.events.index') }}" class="flex flex-1 flex-wrap items-center gap-2.5">
            <input type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search title, summary, or location..."
                class="min-w-[220px] flex-1 rounded-xl border border-[#dce4f0] px-3.5 py-2 text-xs text-ink outline-none focus:border-brand">

            <select name="category"
                onchange="this.form.submit()"
                class="rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs font-semibold text-ink outline-none focus:border-brand">
                <option value="">All Types</option>
                @foreach (['Job Circular', 'Job Fair', 'Career Seminar', 'Recruitment Notice', 'Workshop'] as $type)
                <option value="{{ $type }}" @selected(request('category')===$type)>{{ $type }}</option>
                @endforeach
            </select>

            <select name="status"
                onchange="this.form.submit()"
                class="rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs font-semibold text-ink outline-none focus:border-brand">
                <option value="">All Status</option>
                <option value="active" @selected(request('status')==='active' )>Active</option>
                <option value="deactive" @selected(request('status')==='deactive' )>Deactive</option>
            </select>

            <button type="submit"
                class="cursor-pointer rounded-xl bg-slate-100 px-3.5 py-2 text-xs font-bold text-ink hover:bg-slate-200">
                Filter
            </button>

            @if (request()->hasAny(['search', 'category', 'status']))
            <a href="{{ route('admin.events.index') }}"
                class="rounded-xl border border-line px-3 py-2 text-xs font-bold text-muted hover:bg-slate-50">
                Reset
            </a>
            @endif
        </form>

        <a href="{{ route('admin.events.create') }}"
            class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] hover:bg-brand-dark">
            <i class="fa-solid fa-plus"></i>
            <span>Create Event / Circular</span>
        </a>
    </div>

    {{-- Events Table --}}
    <div class="overflow-hidden rounded-2xl border border-[#e9eef6] bg-white shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
        <div class="border-b border-line px-5 py-4">
            <h2 class="font-head text-sm font-extrabold text-[#142b4d]">
                Published Events &amp; Circulars ({{ $events->total() }})
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-line bg-slate-50/70 text-[11px] font-extrabold uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3">Event / Circular</th>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3">Location</th>
                        <th class="px-4 py-3">Date / Schedule</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($events as $event)
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                @if ($event->IMAGE_PATH)
                                <img src="{{ asset($event->IMAGE_PATH) }}"
                                    alt="{{ $event->TITLE }}"
                                    class="h-11 w-14 shrink-0 rounded-lg border border-line object-cover">
                                @else
                                <div class="grid h-11 w-14 shrink-0 place-items-center rounded-lg border border-line bg-brand/5 text-brand">
                                    <i class="fa-solid fa-bullhorn text-sm"></i>
                                </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="font-head text-sm font-extrabold text-[#142b4d]">
                                        {{ $event->TITLE }}
                                    </p>
                                    @if ($event->SUMMARY)
                                    <p class="mt-0.5 line-clamp-1 text-[11px] text-muted">
                                        {{ $event->SUMMARY }}
                                    </p>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <td class="px-4 py-3.5">
                            <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-[11px] font-bold text-brand">
                                {{ $event->CATEGORY }}
                            </span>
                        </td>

                        <td class="px-4 py-3.5 font-semibold text-ink">
                            {{ $event->LOCATION ?: 'Online / All Locations' }}
                        </td>

                        <td class="px-4 py-3.5 text-muted">
                            @if ($event->EVENT_DATE)
                            <div class="font-semibold text-ink">{{ $event->EVENT_DATE->format('d M Y, h:i A') }}</div>
                            @if ($event->END_DATE)
                            <div class="text-[11px]">to {{ $event->END_DATE->format('d M Y, h:i A') }}</div>
                            @endif
                            @else
                            <span>Posted {{ $event->CREATED_AT?->format('d M Y') }}</span>
                            @endif
                        </td>

                        <td class="px-4 py-3.5">
                            <form action="{{ route('admin.events.toggle-status', $event) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="cursor-pointer rounded-full px-2.5 py-1 text-[11px] font-bold {{ $event->STATUS === 'active' ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-amber-50 text-amber-700 hover:bg-amber-100' }}">
                                    {{ ucfirst($event->STATUS) }}
                                </button>
                            </form>
                        </td>

                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.events.edit', $event) }}"
                                    class="rounded-xl bg-brand/10 px-3 py-1.5 text-xs font-bold text-brand hover:bg-brand hover:text-white">
                                    Edit
                                </a>

                                <form action="{{ route('admin.events.destroy', $event) }}"
                                    method="POST"
                                    onsubmit="return confirm('Delete this event / circular?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="cursor-pointer rounded-xl border border-rose-200 px-2.5 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-50">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-xs text-muted">
                            No events or job circulars found. Click <strong>Create Event / Circular</strong> to add one.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($events->hasPages())
        <div class="border-t border-line px-5 py-3">
            {{ $events->links() }}
        </div>
        @endif
    </div>
</div>
@endsection