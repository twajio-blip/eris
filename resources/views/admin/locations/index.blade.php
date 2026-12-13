@extends('layouts.admin')

@section('title', 'Locations — ERIS')
@section('page_title', 'Manage Locations')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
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

    {{-- Add New Location Card --}}
    <form action="{{ route('admin.locations.store') }}"
          method="POST"
          class="rounded-2xl border border-[#e9eef6] bg-white p-5 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
        @csrf
        <h2 class="mb-3 font-head text-sm font-extrabold text-[#142b4d]">Add New Location</h2>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-12">
            <div class="sm:col-span-6">
                <input type="text"
                       name="LOCATION"
                       value="{{ old('LOCATION') }}"
                       required
                       maxlength="150"
                       placeholder="e.g. Dhaka, Chattogram, Remote"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2 text-sm text-ink outline-none focus:border-brand">
            </div>
            <div class="sm:col-span-3">
                <select name="STATUS"
                        class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2 text-sm font-semibold text-ink outline-none focus:border-brand">
                    <option value="active" @selected(old('STATUS', 'active') === 'active')>Active</option>
                    <option value="deactive" @selected(old('STATUS') === 'deactive')>Deactive</option>
                </select>
            </div>
            <div class="sm:col-span-3">
                <button type="submit"
                        class="w-full cursor-pointer rounded-xl bg-brand px-4 py-2 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] hover:bg-brand-dark">
                    <i class="fa-solid fa-plus mr-1"></i> Add Location
                </button>
            </div>
        </div>
    </form>

    {{-- Locations Table --}}
    <div class="overflow-hidden rounded-2xl border border-[#e9eef6] bg-white shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-5 py-4">
            <h2 class="font-head text-sm font-extrabold text-[#142b4d]">All Locations ({{ $locations->total() }})</h2>
            <form method="GET" action="{{ route('admin.locations.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search location..."
                       class="rounded-xl border border-[#dce4f0] px-3 py-1.5 text-xs text-ink outline-none focus:border-brand">
                <select name="status"
                        onchange="this.form.submit()"
                        class="rounded-xl border border-[#dce4f0] bg-white px-3 py-1.5 text-xs font-semibold text-ink outline-none focus:border-brand">
                    <option value="">All Status</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="deactive" @selected(request('status') === 'deactive')>Deactive</option>
                </select>
                <button type="submit" class="cursor-pointer rounded-xl bg-slate-100 px-3 py-1.5 text-xs font-bold text-ink hover:bg-slate-200">
                    Filter
                </button>
            </form>
        </div>

        <div class="divide-y divide-line">
            @forelse ($locations as $loc)
                <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5">
                    <form action="{{ route('admin.locations.update', $loc) }}"
                          method="POST"
                          class="flex flex-1 flex-wrap items-center gap-2.5">
                        @csrf
                        @method('PUT')
                        <input type="text"
                               name="LOCATION"
                               value="{{ $loc->LOCATION }}"
                               required
                               maxlength="150"
                               class="min-w-[200px] flex-1 rounded-xl border border-[#dce4f0] px-3 py-1.5 text-sm font-semibold text-ink outline-none focus:border-brand">
                        <select name="STATUS"
                                class="rounded-xl border border-[#dce4f0] bg-white px-3 py-1.5 text-xs font-bold text-ink outline-none focus:border-brand">
                            <option value="active" @selected($loc->STATUS === 'active')>Active</option>
                            <option value="deactive" @selected($loc->STATUS === 'deactive')>Deactive</option>
                        </select>
                        <button type="submit"
                                class="cursor-pointer rounded-xl bg-brand/10 px-3.5 py-1.5 text-xs font-bold text-brand hover:bg-brand hover:text-white">
                            Save
                        </button>
                    </form>

                    <div class="flex items-center gap-2">
                        <form action="{{ route('admin.locations.toggle-status', $loc) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="cursor-pointer rounded-full px-2.5 py-1 text-[11px] font-bold {{ $loc->STATUS === 'active' ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-amber-50 text-amber-700 hover:bg-amber-100' }}">
                                {{ ucfirst($loc->STATUS) }}
                            </button>
                        </form>

                        <form action="{{ route('admin.locations.destroy', $loc) }}"
                              method="POST"
                              onsubmit="return confirm('Delete this location?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="cursor-pointer rounded-xl border border-rose-200 px-2.5 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-50">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="px-5 py-8 text-center text-xs text-muted">
                    No locations added yet. Add your first location above.
                </div>
            @endforelse
        </div>

        @if ($locations->hasPages())
            <div class="border-t border-line px-5 py-3">
                {{ $locations->links() }}
            </div>
        @endif
    </div>
</div>
@endsection