@extends('layouts.app')

@section('title', 'Apply for ' . $job->OCCUPATIONTITLE . ' — ERIS')

@section('content')
@php
    $company = $job->company;
    $applicantName = trim($applicant->FNAME . ' ' . ($applicant->MNAME ? $applicant->MNAME . ' ' : '') . $applicant->LNAME);
@endphp

<section class="bg-[#f8faff] bg-[linear-gradient(to_right,rgba(23,105,232,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(23,105,232,0.03)_1px,transparent_1px)] bg-[size:42px_42px] pt-28 pb-12 md:pt-32 md:pb-16">
    <div class="container max-w-5xl">
        <div class="mb-6">
            <a href="{{ route('jobs.show', $job) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand hover:text-brand-dark">
                <i class="fa-solid fa-arrow-left"></i> Back to Vacancy Details
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                <i class="fa-solid fa-circle-exclamation mr-2 text-rose-600"></i> {{ $errors->first() }}
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            {{-- Left Column: Job Summary --}}
            <div class="lg:col-span-1">
                <div class="rounded-2xl border border-[#e6edf8] bg-white p-6 shadow-[0_12px_32px_rgba(23,70,140,0.06)]">
                    <span class="inline-block rounded-full bg-brand-soft px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-brand">
                        Job Summary
                    </span>

                    <h1 class="mt-2 font-head text-lg font-extrabold text-[#142b4d]">
                        {{ $job->OCCUPATIONTITLE }}
                    </h1>
                    <p class="mt-1 text-xs font-bold text-brand">
                        {{ $company->COMPANYNAME ?? 'Employer' }}
                    </p>

                    <dl class="mt-5 space-y-3 border-t border-line pt-4 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">Category</dt>
                            <dd class="font-bold text-[#152b4b]">{{ $job->CATEGORY }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">Job Type</dt>
                            <dd class="font-bold text-[#152b4b]">{{ $job->DURATION_EMPLOYEMENT ?: 'Full-time' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">Location</dt>
                            <dd class="text-right font-bold text-[#152b4b]">{{ $job->LOCATION ?: ($company->COMPANYADDRESS ?? 'Flexible') }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">Salary</dt>
                            <dd class="font-bold text-[#152b4b]">
                                {{ $job->IS_NEGOTIABLE ? 'Negotiable' : number_format((float) $job->SALARIES, 0) . ' / month' }}
                            </dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">Vacancies</dt>
                            <dd class="font-bold text-[#152b4b]">{{ $job->REQ_NO_EMPLOYEES }}</dd>
                        </div>
                        @if ($job->DEADLINE)
                            <div class="flex items-center justify-between gap-2">
                                <dt class="text-muted">Deadline</dt>
                                <dd class="font-bold text-rose-600">{{ $job->DEADLINE->format('M d, Y') }}</dd>
                            </div>
                        @endif
                    </dl>

                    @if (!empty($job->JOBDESCRIPTION))
                        <div class="mt-4 border-t border-line pt-4">
                            <h2 class="mb-1.5 text-[11px] font-extrabold uppercase tracking-wider text-muted">Role Overview</h2>
                            <p class="text-xs leading-relaxed text-[#52627a]">
                                {{ \Illuminate\Support\Str::limit($job->JOBDESCRIPTION, 240) }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Right Column: CV & Cover Letter Form --}}
            <div class="lg:col-span-2">
                <form action="{{ route('jobs.apply', $job) }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="rounded-2xl border border-[#e6edf8] bg-white p-6 shadow-[0_12px_32px_rgba(23,70,140,0.06)] sm:p-8">
                    @csrf

                    <div class="border-b border-line pb-4">
                        <span class="inline-block rounded-full bg-brand-soft px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-brand">
                            Submit Application
                        </span>
                        <h2 class="mt-1.5 font-head text-xl font-extrabold text-[#142b4d]">
                            Apply as {{ $applicantName ?: $applicant->USERNAME }}
                        </h2>
                        <p class="mt-0.5 text-xs text-muted">
                            Once submitted, your application is locked and cannot be edited. Review your CV and cover letter carefully.
                        </p>
                    </div>

                    <div class="mt-6 space-y-5">
                        @php
                            $hasSavedCvs = isset($cvs) && $cvs->isNotEmpty();
                            $initialCvSource = old('cv_source', $defaultCv ? 'default' : ($hasSavedCvs ? 'existing' : 'upload'));
                        @endphp

                        <div>
                            <label class="mb-2 block text-xs font-bold text-[#152b4b]">
                                Choose How to Submit Your CV *
                            </label>

                            <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                                {{-- Option 1: Send Default CV --}}
                                <label class="relative flex cursor-pointer flex-col justify-between rounded-2xl border border-[#dce4f0] bg-[#fafcff] p-3.5 transition has-[:checked]:border-brand has-[:checked]:bg-brand-soft/60 has-[:checked]:ring-2 has-[:checked]:ring-brand/15 {{ !$defaultCv ? 'opacity-55 cursor-not-allowed' : '' }}">
                                    <input type="radio"
                                           name="cv_source"
                                           value="default"
                                           class="sr-only"
                                           onchange="toggleCvSource('default')"
                                           @disabled(!$defaultCv)
                                           @checked($initialCvSource === 'default' && $defaultCv)>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="grid h-8 w-8 place-items-center rounded-xl bg-white text-brand shadow-2xs">
                                            <i class="fa-solid fa-star text-xs"></i>
                                        </span>
                                        <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[9.5px] font-extrabold uppercase text-emerald-700">Default</span>
                                    </div>
                                    <div class="mt-2.5">
                                        <div class="text-xs font-extrabold text-[#152b4b]">Send Default CV</div>
                                        <div class="mt-0.5 truncate text-[11px] text-muted">
                                            {{ $defaultCv ? ($defaultCv['title'] ?? 'Default CV') : 'No default CV set' }}
                                        </div>
                                    </div>
                                </label>

                                {{-- Option 2: Select from Existing CVs --}}
                                <label onclick="{{ $hasSavedCvs ? 'openExistingCvModal()' : '' }}"
                                       class="relative flex cursor-pointer flex-col justify-between rounded-2xl border border-[#dce4f0] bg-[#fafcff] p-3.5 transition has-[:checked]:border-brand has-[:checked]:bg-brand-soft/60 has-[:checked]:ring-2 has-[:checked]:ring-brand/15 {{ !$hasSavedCvs ? 'opacity-55 cursor-not-allowed' : '' }}">
                                    <input type="radio"
                                           name="cv_source"
                                           value="existing"
                                           class="sr-only"
                                           onchange="toggleCvSource('existing', true)"
                                           @disabled(!$hasSavedCvs)
                                           @checked($initialCvSource === 'existing' && $hasSavedCvs)>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="grid h-8 w-8 place-items-center rounded-xl bg-white text-brand shadow-2xs">
                                            <i class="fa-regular fa-folder-open text-xs"></i>
                                        </span>
                                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[9.5px] font-extrabold text-slate-600">{{ $hasSavedCvs ? $cvs->count() . ' Saved' : '0 Saved' }}</span>
                                    </div>
                                    <div class="mt-2.5">
                                        <div class="text-xs font-extrabold text-[#152b4b]">Select Existing CV</div>
                                        <div class="mt-0.5 text-[11px] text-muted">
                                            Choose from your CV cards
                                        </div>
                                    </div>
                                </label>

                                {{-- Option 3: Upload from PC --}}
                                <label class="relative flex cursor-pointer flex-col justify-between rounded-2xl border border-[#dce4f0] bg-[#fafcff] p-3.5 transition has-[:checked]:border-brand has-[:checked]:bg-brand-soft/60 has-[:checked]:ring-2 has-[:checked]:ring-brand/15">
                                    <input type="radio"
                                           name="cv_source"
                                           value="upload"
                                           class="sr-only"
                                           onchange="toggleCvSource('upload')"
                                           @checked($initialCvSource === 'upload')>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="grid h-8 w-8 place-items-center rounded-xl bg-white text-brand shadow-2xs">
                                            <i class="fa-solid fa-upload text-xs"></i>
                                        </span>
                                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[9.5px] font-extrabold text-slate-600">PDF / DOC</span>
                                    </div>
                                    <div class="mt-2.5">
                                        <div class="text-xs font-extrabold text-[#152b4b]">Upload from PC</div>
                                        <div class="mt-0.5 text-[11px] text-muted">
                                            Attach a file from device
                                        </div>
                                    </div>
                                </label>
                            </div>

                            {{-- Sub-panel: Default CV Preview --}}
                            @if ($defaultCv)
                                <div id="cvPanelDefault" class="mt-3 rounded-xl border border-emerald-200 bg-emerald-50/60 px-4 py-3 text-xs text-emerald-900">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <span class="font-extrabold">{{ $defaultCv['title'] ?? 'Default CV' }}</span>
                                            <span class="mx-1.5 text-emerald-400">•</span>
                                            <span class="font-semibold">{{ ucfirst($defaultCv['template'] ?? 'modern') }} Template</span>
                                        </div>
                                        <a href="{{ route('applicant.cv.edit', $defaultCv['id']) }}" target="_blank" class="font-bold text-brand hover:underline">
                                            Preview / Edit ↗
                                        </a>
                                    </div>
                                </div>
                            @endif

                            {{-- Sub-panel: Existing CV Selected Summary --}}
                            @if ($hasSavedCvs)
                                @php
                                    $selectedExistingId = old('existing_cv_id', $defaultCv['id'] ?? $cvs->first()['id'] ?? '');
                                    $selectedExistingCv = $cvs->firstWhere('id', $selectedExistingId) ?? $cvs->first();
                                @endphp
                                <div id="cvPanelExisting" class="mt-3 hidden rounded-xl border border-[#dce4f0] bg-[#fafcff] px-4 py-3">
                                    <input type="hidden" id="existing_cv_id" name="existing_cv_id" value="{{ $selectedExistingCv['id'] ?? '' }}">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="text-xs text-[#152b4b]">
                                            <span class="text-[10.5px] font-bold uppercase tracking-wider text-muted">Selected CV:</span>
                                            <span id="selectedExistingCvTitle" class="ml-1 font-extrabold">{{ $selectedExistingCv['title'] ?? 'My CV' }}</span>
                                            <span class="mx-1.5 text-slate-300">•</span>
                                            <span id="selectedExistingCvTemplate" class="font-semibold text-brand">{{ ucfirst($selectedExistingCv['template'] ?? 'modern') }} Template</span>
                                        </div>
                                        <button type="button"
                                                onclick="openExistingCvModal()"
                                                class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-[#cfe0fc] bg-white px-3.5 py-1.5 text-[11px] font-bold text-brand transition hover:bg-brand hover:text-white">
                                            <i class="fa-regular fa-rectangle-list"></i>
                                            <span>Choose CV Card</span>
                                        </button>
                                    </div>
                                    @error('existing_cv_id') <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                                </div>
                            @endif

                            {{-- Sub-panel: Upload from PC --}}
                            <div id="cvPanelUpload" class="mt-3 hidden">
                                <label for="cv" class="mb-1.5 block text-xs font-bold text-[#152b4b]">
                                    Upload CV / Resume (PDF, DOC, DOCX) *
                                </label>
                                <input type="file"
                                       id="cv"
                                       name="cv"
                                       accept=".pdf,.doc,.docx"
                                       class="w-full cursor-pointer rounded-xl border border-[#dce4f0] bg-slate-50/70 px-3.5 py-2.5 text-xs text-ink file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand file:px-3.5 file:py-1.5 file:text-xs file:font-bold file:text-white hover:file:bg-brand-dark">
                                <p class="mt-1 text-[11px] text-muted">Maximum file size: 5 MB.</p>
                                @error('cv') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            @error('cv_source') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="cover_letter" class="mb-1.5 block text-xs font-bold text-[#152b4b]">
                                Cover Letter *
                            </label>
                            <textarea id="cover_letter"
                                      name="cover_letter"
                                      rows="8"
                                      required
                                      minlength="20"
                                      maxlength="5000"
                                      placeholder="Introduce yourself, highlight relevant skills and experience, and explain why you are a great fit for {{ $job->OCCUPATIONTITLE }}..."
                                      class="w-full rounded-xl border border-[#dce4f0] px-4 py-3 text-sm leading-relaxed text-ink outline-none focus:border-brand">{{ old('cover_letter') }}</textarea>
                            <p class="mt-1 text-[11px] text-muted">Minimum 20 characters, up to 5,000 characters.</p>
                            @error('cover_letter') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mt-7 flex flex-wrap items-center justify-end gap-3 border-t border-line pt-5">
                        <a href="{{ route('jobs.show', $job) }}"
                           class="rounded-full border border-line px-5 py-2.5 text-xs font-bold text-muted transition hover:bg-slate-50">
                            Cancel
                        </a>
                        <button type="submit"
                                class="inline-flex cursor-pointer items-center gap-2 rounded-full bg-brand px-7 py-2.5 text-xs font-bold text-white shadow-[0_8px_18px_rgba(23,105,232,0.24)] transition hover:bg-brand-dark">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Submit Application</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

{{-- Modal: Select Existing CV as Cards --}}
@if (isset($cvs) && $cvs->isNotEmpty())
    <div id="existingCvModal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="existingCvModalTitle"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/55 p-4 backdrop-blur-xs"
         onclick="if (event.target === this) closeExistingCvModal();">
        <div class="flex max-h-[88vh] w-full max-w-4xl flex-col overflow-hidden rounded-3xl border border-[#dce4f0] bg-[#f8fbff] shadow-2xl">
            {{-- Modal Header --}}
            <div class="flex items-center justify-between border-b border-[#e5ecf6] bg-white px-6 py-4">
                <div>
                    <h3 id="existingCvModalTitle" class="font-head text-lg font-extrabold text-[#152b4b]">
                        Select a CV Profile
                    </h3>
                    <p class="text-xs text-muted">Click any CV card below to attach it to your application.</p>
                </div>
                <button type="button"
                        onclick="closeExistingCvModal()"
                        aria-label="Close modal"
                        class="grid h-9 w-9 cursor-pointer place-items-center rounded-full border border-[#dce4f0] bg-white text-slate-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            {{-- Modal Body: CV Cards Grid --}}
            <div class="overflow-y-auto p-5 sm:p-6">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($cvs as $saved)
                        @php
                            $tpl = $saved['template'] ?? 'modern';
                            $isDef = !empty($saved['is_default']);
                            $accentBar = $tpl === 'classic'
                                ? 'bg-[#111827]'
                                : ($tpl === 'executive' ? 'bg-linear-to-r from-[#0f172a] to-[#b45309]' : 'bg-linear-to-r from-[#267df3] to-[#0753c9]');
                            $tplBadge = $tpl === 'classic'
                                ? 'border-slate-300 bg-slate-100 text-slate-800'
                                : ($tpl === 'executive' ? 'border-amber-200 bg-amber-50 text-amber-800' : 'border-[#dbe7ff] bg-brand-soft text-brand');
                        @endphp
                        <button type="button"
                                data-cv-card-id="{{ $saved['id'] }}"
                                onclick='selectExistingCv(@json($saved["id"]), @json($saved["title"] ?? "My CV"), @json(ucfirst($tpl) . " Template"))'
                                class="cv-modal-card group relative flex cursor-pointer flex-col overflow-hidden rounded-2xl border border-[#dce4f0] bg-white text-left shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-brand hover:shadow-md">
                            <div class="h-1.5 w-full {{ $accentBar }}"></div>
                            <div class="flex flex-1 flex-col justify-between p-4">
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[9.5px] font-extrabold uppercase tracking-wider {{ $tplBadge }}">
                                            {{ ucfirst($tpl) }}
                                        </span>
                                        @if ($isDef)
                                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[9.5px] font-extrabold uppercase text-emerald-700">
                                                <i class="fa-solid fa-star text-[8px]"></i> Default
                                            </span>
                                        @endif
                                    </div>

                                    <div class="mt-2.5 font-head text-sm font-extrabold text-[#152b4b] group-hover:text-brand">
                                        {{ $saved['title'] ?? 'My CV' }}
                                    </div>
                                    <div class="mt-0.5 truncate text-[11px] font-medium text-muted">
                                        {{ $saved['full_name'] ?? $applicant->USERNAME }}
                                        @if (!empty($saved['headline']))
                                            • {{ $saved['headline'] }}
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-3.5 flex items-center justify-between border-t border-[#edf2f8] pt-2.5 text-[10.5px] text-muted">
                                    <span>{{ count($saved['experience'] ?? []) }} Exp • {{ count($saved['projects'] ?? []) }} Proj • {{ count($saved['education'] ?? []) }} Edu</span>
                                    <span class="cv-card-check hidden font-extrabold text-brand">
                                        <i class="fa-solid fa-circle-check"></i> Selected
                                    </span>
                                </div>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
    function toggleCvSource(source, openModalIfExisting = false) {
        const panelDefault = document.getElementById('cvPanelDefault');
        const panelExisting = document.getElementById('cvPanelExisting');
        const panelUpload = document.getElementById('cvPanelUpload');
        const fileInput = document.getElementById('cv');

        if (panelDefault) panelDefault.classList.toggle('hidden', source !== 'default');
        if (panelExisting) panelExisting.classList.toggle('hidden', source !== 'existing');
        if (panelUpload) panelUpload.classList.toggle('hidden', source !== 'upload');
        if (fileInput) fileInput.required = (source === 'upload');

        if (source === 'existing' && openModalIfExisting) {
            openExistingCvModal();
        }
    }

    function openExistingCvModal() {
        const modal = document.getElementById('existingCvModal');
        if (!modal) return;
        syncModalSelectedCard();
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeExistingCvModal() {
        const modal = document.getElementById('existingCvModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function selectExistingCv(id, title, templateLabel) {
        const input = document.getElementById('existing_cv_id');
        const titleEl = document.getElementById('selectedExistingCvTitle');
        const tplEl = document.getElementById('selectedExistingCvTemplate');

        if (input) input.value = id;
        if (titleEl) titleEl.textContent = title;
        if (tplEl) tplEl.textContent = templateLabel;

        syncModalSelectedCard();
        closeExistingCvModal();
    }

    function syncModalSelectedCard() {
        const selectedId = document.getElementById('existing_cv_id')?.value || '';
        document.querySelectorAll('.cv-modal-card').forEach(card => {
            const isSelected = card.dataset.cvCardId === selectedId;
            card.classList.toggle('border-brand', isSelected);
            card.classList.toggle('ring-2', isSelected);
            card.classList.toggle('ring-brand/20', isSelected);
            const badge = card.querySelector('.cv-card-check');
            if (badge) badge.classList.toggle('hidden', !isSelected);
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeExistingCvModal();
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        const checked = document.querySelector('input[name="cv_source"]:checked');
        toggleCvSource(checked ? checked.value : 'upload', false);
        syncModalSelectedCard();
    });
</script>
@endpush
