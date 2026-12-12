@extends('layouts.admin')

@section('title', 'Categories — ERIS')
@section('page_title', 'Job Categories')

@section('content')
@if (session('success'))
    <div class="mb-5 flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
        <span><i class="fa-solid fa-circle-check mr-2 text-emerald-600"></i> {{ session('success') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
        <i class="fa-solid fa-circle-exclamation mr-2 text-rose-600"></i> {{ $errors->first() }}
    </div>
@endif

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    {{-- Left Card: Add New Category --}}
    <div>
        <form action="{{ route('admin.categories.store') }}"
              method="POST"
              class="rounded-2xl border border-[#e9eef6] bg-white p-6 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
            @csrf

            <h2 class="font-head text-base font-extrabold text-[#152b4b]">Add Category</h2>
            <p class="mt-1 text-xs text-muted">Create a new classification for job vacancies.</p>

            <div class="mt-4">
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Category Name *</label>
                <input type="text"
                       name="CATEGORY"
                       value="{{ old('CATEGORY') }}"
                       required
                       maxlength="250"
                       placeholder="e.g. Information Technology"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
            </div>

            <button type="submit"
                    class="mt-4 inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-brand px-5 py-2.5 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark">
                <i class="fa-solid fa-plus"></i>
                <span>Save Category</span>
            </button>
        </form>
    </div>

    {{-- Right Table: Existing Categories --}}
    <div class="lg:col-span-2">
        {{-- Search Bar --}}
        <div class="mb-4 rounded-2xl border border-[#e9eef6] bg-white p-4 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
            <form method="GET" action="{{ route('admin.categories.index') }}" class="flex items-center gap-2.5">
                <div class="relative flex-1">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-muted"></i>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Search category name..."
                           class="w-full rounded-xl border border-[#dce4f0] bg-slate-50/60 py-2 pl-9 pr-3 text-xs font-medium text-ink outline-none transition focus:border-brand focus:bg-white">
                </div>

                <button type="submit"
                        class="cursor-pointer rounded-xl bg-slate-800 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-slate-900">
                    Search
                </button>

                @if (request('search'))
                    <a href="{{ route('admin.categories.index') }}"
                       class="rounded-xl border border-line px-3 py-2 text-xs font-semibold text-muted hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Categories List --}}
        <div class="overflow-hidden rounded-2xl border border-[#e9eef6] bg-white shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm">
                    <thead class="border-b border-line bg-slate-50/90 text-[11px] font-extrabold uppercase tracking-wider text-muted">
                        <tr>
                            <th class="px-4 py-3">Category Name</th>
                            <th class="px-4 py-3">Vacancies</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line text-ink">
                        @if ($categories->isEmpty())
                            <tr>
                                <td colspan="3" class="px-4 py-10 text-center text-sm text-muted">
                                    No categories found. Use the form on the left to add one.
                                </td>
                            </tr>
                        @else
                            @foreach($categories as $category)
                                @php
                                    $vacancyCount = $jobCounts[$category->CATEGORY] ?? 0;
                                @endphp
                                <tr class="transition-colors hover:bg-slate-50/70">
                                    <td class="px-4 py-3">
                                        {{-- Display Mode --}}
                                        <div id="cat-view-{{ $category->CATEGORYID }}" class="font-bold text-[#152b4b]">
                                            {{ $category->CATEGORY }}
                                        </div>

                                        {{-- Inline Edit Form --}}
                                        <form id="cat-edit-{{ $category->CATEGORYID }}"
                                              action="{{ route('admin.categories.update', $category) }}"
                                              method="POST"
                                              class="hidden items-center gap-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="text"
                                                   name="CATEGORY"
                                                   value="{{ $category->CATEGORY }}"
                                                   required
                                                   maxlength="250"
                                                   class="w-full rounded-lg border border-brand bg-white px-2.5 py-1.5 text-xs font-semibold text-ink outline-none">
                                            <button type="submit"
                                                    class="cursor-pointer rounded-lg bg-brand px-2.5 py-1.5 text-xs font-bold text-white hover:bg-brand-dark">
                                                Save
                                            </button>
                                            <button type="button"
                                                    onclick="toggleCategoryEdit({{ $category->CATEGORYID }}, false)"
                                                    class="cursor-pointer rounded-lg border border-line px-2.5 py-1.5 text-xs font-semibold text-muted hover:bg-slate-100">
                                                Cancel
                                            </button>
                                        </form>
                                    </td>

                                    <td class="px-4 py-3 text-xs">
                                        <span class="inline-flex rounded-full bg-brand-soft px-2.5 py-0.5 font-bold text-brand">
                                            {{ $vacancyCount }} {{ Str::plural('vacancy', $vacancyCount) }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3 text-right">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <button type="button"
                                                    onclick="toggleCategoryEdit({{ $category->CATEGORYID }}, true)"
                                                    title="Rename Category"
                                                    class="grid h-8 w-8 cursor-pointer place-items-center rounded-lg border border-line text-slate-600 transition hover:border-brand hover:text-brand">
                                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                                            </button>

                                            <form action="{{ route('admin.categories.destroy', $category) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Delete this category?');"
                                                  class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        title="Delete Category"
                                                        class="grid h-8 w-8 cursor-pointer place-items-center rounded-lg border border-rose-200 bg-rose-50 text-rose-600 transition hover:bg-rose-100">
                                                    <i class="fa-solid fa-trash text-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>

            @if ($categories->hasPages())
                <div class="border-t border-line px-4 py-3">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    function toggleCategoryEdit(id, editing) {
        const viewEl = document.getElementById('cat-view-' + id);
        const editEl = document.getElementById('cat-edit-' + id);

        if (editing) {
            viewEl.classList.add('hidden');
            editEl.classList.remove('hidden');
            editEl.classList.add('flex');
        } else {
            viewEl.classList.remove('hidden');
            editEl.classList.add('hidden');
            editEl.classList.remove('flex');
        }
    }
</script>
@endsection