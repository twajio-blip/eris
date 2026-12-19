@extends('layouts.admin')

@section('title', ($event->exists ? 'Edit Event / Circular' : 'Create Event / Circular') . ' — ERIS')
@section('page_title', $event->exists ? 'Edit Event / Circular' : 'Create Event / Circular')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<style>
    .event-editor-wrap .ql-toolbar.ql-snow {
        border: 1px solid #dce4f0;
        border-top-left-radius: 0.75rem;
        border-top-right-radius: 0.75rem;
        background: #f8fbff;
        padding: 0.6rem 0.75rem;
        font-family: inherit;
    }
    .event-editor-wrap .ql-container.ql-snow {
        border: 1px solid #dce4f0;
        border-top: 0;
        border-bottom-left-radius: 0.75rem;
        border-bottom-right-radius: 0.75rem;
        background: #ffffff;
        font-family: inherit;
        font-size: 0.875rem;
        min-height: 280px;
    }
    .event-editor-wrap .ql-editor {
        min-height: 280px;
        line-height: 1.7;
        color: #2b3c56;
    }
    .event-editor-wrap .ql-editor.ql-blank::before {
        font-style: normal;
        color: #94a3b8;
    }
    .event-editor-wrap .ql-toolbar .ql-formats {
        margin-right: 10px;
        margin-bottom: 4px;
    }
</style>
@endpush

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="mb-4">
        <a href="{{ route('admin.events.index') }}" class="text-xs font-bold text-brand hover:text-brand-dark">
            <i class="fa-solid fa-arrow-left mr-1"></i> Back to Events &amp; Circulars
        </a>
    </div>

    <form action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="rounded-2xl border border-[#e9eef6] bg-white p-6 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
        @csrf
        @if ($event->exists)
        @method('PUT')
        @endif

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            {{-- Event / Circular Title --}}
            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Title *</label>
                <input type="text"
                    name="TITLE"
                    value="{{ old('TITLE', $event->TITLE) }}"
                    required
                    maxlength="200"
                    placeholder="e.g. National Tech Career Fair 2026 or Govt. IT Officer Circular"
                    class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('TITLE') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Category / Type --}}
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Type / Category *</label>
                @php
                $selectedCategory = old('CATEGORY', $event->CATEGORY ?? 'Job Circular');
                $eventTypes = ['Job Circular', 'Job Fair', 'Course', 'Career Seminar', 'Recruitment Notice', 'Workshop'];
                @endphp
                <select name="CATEGORY" required
                    class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm font-semibold text-ink outline-none focus:border-brand">
                    @foreach ($eventTypes as $type)
                    <option value="{{ $type }}" @selected($selectedCategory===$type)>{{ $type }}</option>
                    @endforeach
                    @if ($selectedCategory && !in_array($selectedCategory, $eventTypes, true))
                    <option value="{{ $selectedCategory }}" selected>{{ $selectedCategory }}</option>
                    @endif
                </select>
                @error('CATEGORY') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Status --}}
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Status *</label>
                <select name="STATUS" required
                    class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm font-semibold text-ink outline-none focus:border-brand">
                    <option value="active" @selected(old('STATUS', $event->STATUS ?? 'active') === 'active')>Active (Visible on Portal)</option>
                    <option value="deactive" @selected(old('STATUS', $event->STATUS) === 'deactive')>Deactive (Hidden)</option>
                </select>
                @error('STATUS') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Location --}}
            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Location / Venue</label>
                @php
                $selectedLocation = old('LOCATION', $event->LOCATION);
                @endphp
                <select name="LOCATION"
                    class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm font-semibold text-ink outline-none focus:border-brand">
                    <option value="">Online / Nationwide (No Specific Venue)</option>
                    @foreach ($locations as $loc)
                    <option value="{{ $loc->LOCATION }}" @selected($selectedLocation===$loc->LOCATION)>
                        {{ $loc->LOCATION }}
                    </option>
                    @endforeach
                    @if ($selectedLocation && !$locations->contains('LOCATION', $selectedLocation))
                    <option value="{{ $selectedLocation }}" selected>{{ $selectedLocation }}</option>
                    @endif
                </select>
                @error('LOCATION') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Fee Option (Free or Paid in TK) --}}
            @php
                $isFreeValue = (string) old('IS_FREE', ($event->IS_FREE ?? true) ? '1' : '0');
            @endphp
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Registration / Course Fee *</label>
                <div class="grid grid-cols-2 gap-2">
                    <label class="cursor-pointer">
                        <input type="radio" name="IS_FREE" value="1" class="peer sr-only" @checked($isFreeValue === '1') onchange="toggleEventFee()">
                        <span class="block rounded-xl border border-[#dce4f0] px-3 py-2.5 text-center text-xs font-bold text-[#52627a] transition peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700">
                            Free
                        </span>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="IS_FREE" value="0" class="peer sr-only" @checked($isFreeValue === '0') onchange="toggleEventFee()">
                        <span class="block rounded-xl border border-[#dce4f0] px-3 py-2.5 text-center text-xs font-bold text-[#52627a] transition peer-checked:border-brand peer-checked:bg-brand-soft peer-checked:text-brand">
                            Paid (৳ TK)
                        </span>
                    </label>
                </div>
                @error('IS_FREE') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Fee Amount (TK) --}}
            <div id="eventFeeAmountWrap" class="{{ $isFreeValue === '1' ? 'opacity-55' : '' }}">
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Fee Amount (৳ TK)</label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-extrabold text-[#152b4b]">৳</span>
                    <input type="number"
                        id="eventFeeInput"
                        name="FEE"
                        min="0"
                        max="1000000"
                        value="{{ old('FEE', $event->FEE) }}"
                        placeholder="e.g. 15000"
                        @disabled($isFreeValue === '1')
                        class="w-full rounded-xl border border-[#dce4f0] py-2.5 pl-8 pr-3.5 text-sm font-semibold text-ink outline-none focus:border-brand disabled:bg-slate-100">
                </div>
                @error('FEE') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Contact Info --}}
            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Contact Phone / Email (Optional)</label>
                <input type="text"
                    name="CONTACT"
                    value="{{ old('CONTACT', $event->CONTACT) }}"
                    maxlength="150"
                    placeholder="e.g. +880 1847-334766 or events@eris.com"
                    class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('CONTACT') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Start Date & Time --}}
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Event / Circular Start Date</label>
                <input type="datetime-local"
                    name="EVENT_DATE"
                    value="{{ old('EVENT_DATE', $event->EVENT_DATE?->format('Y-m-d\TH:i')) }}"
                    class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('EVENT_DATE') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- End Date & Time --}}
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">End Date / Application Deadline</label>
                <input type="datetime-local"
                    name="END_DATE"
                    value="{{ old('END_DATE', $event->END_DATE?->format('Y-m-d\TH:i')) }}"
                    class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('END_DATE') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Short Summary --}}
            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Short Summary (Shown on Cards)</label>
                <input type="text"
                    name="SUMMARY"
                    value="{{ old('SUMMARY', $event->SUMMARY) }}"
                    maxlength="300"
                    placeholder="Brief 1-2 line overview for home page and event cards..."
                    class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                @error('SUMMARY') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Banner / Circular Image --}}
            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Banner / Circular Image (Optional)</label>
                <input type="file"
                    name="image"
                    accept=".jpg,.jpeg,.png,.webp"
                    class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2 text-xs text-ink file:mr-3 file:rounded-lg file:border-0 file:bg-brand/10 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-brand hover:file:bg-brand/20">
                <p class="mt-1 text-[11px] text-muted">JPG, PNG, or WEBP up to 3 MB.</p>
                @error('image') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror

                @if ($event->IMAGE_PATH)
                <div class="mt-3 flex items-center gap-4 rounded-xl border border-line bg-slate-50/70 p-3">
                    <img src="{{ asset($event->IMAGE_PATH) }}"
                        alt="{{ $event->TITLE }}"
                        class="h-16 w-24 rounded-lg border border-line object-cover">
                    <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-rose-600">
                        <input type="checkbox" name="remove_image" value="1" class="h-4 w-4 rounded border-[#dce4f0]">
                        <span>Remove current image</span>
                    </label>
                </div>
                @endif
            </div>

            {{-- Full Description / Details (Rich Text Editor) --}}
            @php
                $rawDescription = old('DESCRIPTION', $event->DESCRIPTION ?? '');
                $hasHtmlDescription = $rawDescription !== strip_tags((string) $rawDescription);
                $initialEditorHtml = $rawDescription;
                if (!$hasHtmlDescription && trim((string) $rawDescription) !== '') {
                    $paragraphs = preg_split('/\r?\n\r?\n/', trim((string) $rawDescription)) ?: [];
                    $initialEditorHtml = collect($paragraphs)
                        ->map(fn ($p) => '<p>' . nl2br(e($p), false) . '</p>')
                        ->implode('');
                }
            @endphp
            <div class="sm:col-span-2">
                <div class="mb-1.5 flex flex-wrap items-center justify-between gap-2">
                    <label for="eventDescriptionInput" class="block text-xs font-bold text-[#152b4b]">
                        Full Details / Circular Notice *
                    </label>
                    <button type="button"
                        id="toggleHtmlSourceBtn"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-[#dce4f0] bg-slate-50 px-2.5 py-1 text-[11px] font-bold text-[#52627a] transition hover:border-brand hover:text-brand">
                        <i class="fa-solid fa-code text-[10px]"></i>
                        <span>HTML Source</span>
                    </button>
                </div>

                <div class="event-editor-wrap" id="eventVisualEditorWrap">
                    <div id="eventDescriptionEditor">{!! $initialEditorHtml !!}</div>
                </div>

                <textarea name="DESCRIPTION"
                    id="eventDescriptionInput"
                    rows="12"
                    placeholder="Write complete event schedule, instructions, eligibility, or circular details..."
                    class="hidden w-full rounded-xl border border-[#dce4f0] bg-slate-950 px-3.5 py-3 font-mono text-xs leading-relaxed text-slate-100 outline-none focus:border-brand">{{ $rawDescription }}</textarea>

                <p class="mt-1.5 text-[11px] text-muted">
                    Format headings, colors, highlights, lists, alignment, links, and images — it will appear exactly the same on the event details page.
                </p>
                @error('DESCRIPTION') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-2.5">
            <a href="{{ route('admin.events.index') }}"
                class="rounded-full border border-line px-5 py-2 text-xs font-bold text-muted hover:bg-slate-50">
                Cancel
            </a>
            <button type="submit"
                class="cursor-pointer rounded-full bg-brand px-6 py-2 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] hover:bg-brand-dark">
                {{ $event->exists ? 'Update Event' : 'Publish Event' }}
            </button>
        </div>
    </form>
</div>

<script>
    function toggleEventFee() {
        const isFree = document.querySelector('input[name="IS_FREE"]:checked')?.value === '1';
        const wrap = document.getElementById('eventFeeAmountWrap');
        const input = document.getElementById('eventFeeInput');
        if (wrap) wrap.classList.toggle('opacity-55', isFree);
        if (input) {
            input.disabled = isFree;
            input.required = !isFree;
            if (isFree) input.value = '';
        }
    }
    document.addEventListener('DOMContentLoaded', toggleEventFee);
</script>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const editorEl = document.getElementById('eventDescriptionEditor');
        const textarea = document.getElementById('eventDescriptionInput');
        const visualWrap = document.getElementById('eventVisualEditorWrap');
        const toggleBtn = document.getElementById('toggleHtmlSourceBtn');
        const form = textarea?.closest('form');

        if (!editorEl || !textarea || typeof Quill === 'undefined') {
            return;
        }

        const quill = new Quill(editorEl, {
            theme: 'snow',
            placeholder: 'Design your event description: headings, colors, highlights, lists, alignment, links, images...',
            modules: {
                toolbar: [
                    [{ font: [] }, { size: ['small', false, 'large', 'huge'] }],
                    [{ header: [1, 2, 3, 4, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ color: [] }, { background: [] }],
                    [{ script: 'sub' }, { script: 'super' }],
                    [{ list: 'ordered' }, { list: 'bullet' }, { list: 'check' }],
                    [{ indent: '-1' }, { indent: '+1' }],
                    [{ align: [] }],
                    ['blockquote', 'code-block'],
                    ['link', 'image'],
                    ['clean'],
                ],
            },
        });

        let isSourceMode = false;

        const syncToTextarea = () => {
            if (!isSourceMode) {
                const html = quill.root.innerHTML;
                textarea.value = html === '<p><br></p>' ? '' : html;
            }
        };

        quill.on('text-change', syncToTextarea);

        if (toggleBtn && visualWrap) {
            toggleBtn.addEventListener('click', () => {
                if (!isSourceMode) {
                    syncToTextarea();
                    visualWrap.classList.add('hidden');
                    textarea.classList.remove('hidden');
                    toggleBtn.innerHTML = '<i class="fa-solid fa-eye text-[10px]"></i><span>Visual Editor</span>';
                    isSourceMode = true;
                } else {
                    quill.clipboard.dangerouslyPasteHTML(textarea.value || '');
                    textarea.classList.add('hidden');
                    visualWrap.classList.remove('hidden');
                    toggleBtn.innerHTML = '<i class="fa-solid fa-code text-[10px]"></i><span>HTML Source</span>';
                    isSourceMode = false;
                }
            });
        }

        if (form) {
            form.addEventListener('submit', () => {
                syncToTextarea();
            });
        }
    });
</script>
@endpush
@endsection