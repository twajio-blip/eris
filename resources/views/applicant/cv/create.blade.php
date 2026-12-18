@extends('layouts.app')

@section('title', 'CV Builder — ERIS')

@push('styles')
<style>
    .cv-classic-latex {
        font-family: 'Latin Modern Roman', 'Computer Modern', Georgia, 'Times New Roman', Times, serif;
        color: #111111;
        font-size: 13.5px;
        line-height: 1.42;
    }
    .cv-classic-latex a {
        color: #002d6e;
        text-decoration: none;
    }
    .cv-classic-latex a:hover {
        text-decoration: underline;
    }
    .cv-classic-section-title {
        font-size: 15px;
        font-weight: 700;
        color: #111111;
        border-bottom: 1px solid #111111;
        padding-bottom: 2px;
        margin-top: 12px;
        margin-bottom: 6px;
    }
    .cv-classic-list {
        list-style: none;
        padding-left: 1.2em;
        margin: 2px 0 0 0;
    }
    .cv-classic-list li {
        position: relative;
        margin-bottom: 2px;
    }
    .cv-classic-list li::before {
        content: "–";
        position: absolute;
        left: -1.0em;
        color: #111111;
    }
    @media print {
        body * {
            visibility: hidden !important;
        }
        #cvA4Sheet,
        #cvA4Sheet * {
            visibility: visible !important;
        }
        #cvA4Sheet {
            position: fixed !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0.45in 0.55in !important;
            box-shadow: none !important;
            border: 0 !important;
            border-radius: 0 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>
@endpush

@section('content')
<div class="mx-auto max-w-[1440px] px-4 py-6 sm:px-6 lg:px-8">
    {{-- Top Toolbar --}}
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#e5ecf6] bg-white px-4 py-3 shadow-xs">
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('applicant.cv.index') }}"
               class="inline-flex items-center gap-1.5 rounded-xl border border-line px-3 py-2 text-xs font-bold text-[#52627a] transition hover:border-brand hover:text-brand">
                <i class="fa-solid fa-arrow-left"></i>
                <span>My CVs</span>
            </a>

            <div>
                <h1 class="font-head text-base font-extrabold text-[#152b4b] sm:text-lg">
                    {{ $cvId ? 'Edit CV: ' . ($cv['title'] ?? 'CV Profile') : 'Create New CV' }}
                </h1>
                <p class="text-[11px] text-muted">Edit on the left — live A4 preview updates on the right.</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            {{-- Upload Existing CV (PDF / DOC / DOCX) --}}
            <input type="file"
                   id="cvUploadInput"
                   accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                   class="sr-only">
            <button type="button"
                    id="cvUploadBtn"
                    onclick="document.getElementById('cvUploadInput').click()"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-[#dbe7ff] bg-brand-soft px-4 py-2 text-xs font-bold text-brand transition hover:bg-brand hover:text-white">
                <i class="fa-solid fa-file-arrow-up"></i>
                <span id="cvUploadLabel">Upload CV (PDF / DOC)</span>
            </button>

            <button type="button"
                    onclick="window.print()"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-[#dce4f0] bg-white px-4 py-2 text-xs font-bold text-[#152b4b] transition hover:border-brand hover:text-brand">
                <i class="fa-solid fa-file-pdf text-rose-500"></i>
                <span>Download PDF</span>
            </button>

            <button type="submit"
                    form="cvBuilderForm"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-brand px-5 py-2 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Save CV</span>
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 flex items-center gap-2 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800">
            <i class="fa-solid fa-circle-check text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 flex items-center gap-2 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-xs font-semibold text-rose-800">
            <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <div id="cvParseAlert" class="mb-4 hidden items-center gap-2 rounded-2xl border px-4 py-2.5 text-xs font-semibold"></div>

    {{-- Split Screen: Left Editor (5 cols) | Right Live A4 Preview (7 cols) --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

        {{-- LEFT PANE: Structured Editor --}}
        <form id="cvBuilderForm"
              action="{{ route('applicant.cv.store') }}"
              method="POST"
              class="space-y-4 lg:col-span-5 lg:max-h-[calc(100vh-170px)] lg:overflow-y-auto lg:pr-1">
            @csrf
            @if (!empty($cvId))
                <input type="hidden" name="cv_id" value="{{ $cvId }}">
            @endif

            {{-- CV Profile Name & Default Toggle --}}
            <div class="rounded-2xl border border-[#e5ecf6] bg-white p-4 shadow-2xs space-y-3">
                <div>
                    <label class="mb-1 block text-[11px] font-extrabold uppercase tracking-wider text-muted">CV Profile Name *</label>
                    <input type="text"
                           name="title"
                           required
                           maxlength="120"
                           value="{{ old('title', $cv['title'] ?? 'My CV') }}"
                           placeholder="e.g. Full-Stack Developer CV, Backend CV"
                           class="w-full rounded-xl border border-[#dce4f0] px-3 py-2 text-xs font-semibold text-ink outline-none focus:border-brand">
                </div>

                <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-[#152b4b]">
                    <input type="checkbox"
                           name="is_default"
                           value="1"
                           @checked(old('is_default', $cv['is_default'] ?? false))
                           class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-brand">
                    <span>Set as my Default CV (used for quick job applications)</span>
                </label>
            </div>

            {{-- Template Picker --}}
            <div class="rounded-2xl border border-[#e5ecf6] bg-white p-4 shadow-2xs">
                <label class="mb-2 block text-[11px] font-extrabold uppercase tracking-wider text-muted">Template Style</label>
                <div class="grid grid-cols-3 gap-2">
                    @foreach (['modern' => 'Modern', 'classic' => 'Classic', 'executive' => 'Executive'] as $key => $label)
                        <label class="cursor-pointer">
                            <input type="radio"
                                   name="template"
                                   value="{{ $key }}"
                                   class="peer sr-only"
                                   @checked(old('template', $cv['template'] ?? 'modern') === $key)
                                   onchange="renderCvPreview()">
                            <span class="block rounded-xl border border-[#dce4f0] px-3 py-2 text-center text-xs font-bold text-[#52627a] transition peer-checked:border-brand peer-checked:bg-brand-soft peer-checked:text-brand">
                                {{ $label }}
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Personal Info --}}
            <div class="rounded-2xl border border-[#e5ecf6] bg-white p-4 shadow-2xs space-y-3">
                <h2 class="font-head text-xs font-extrabold uppercase tracking-wider text-brand">1. Personal Information</h2>

                <div>
                    <label class="mb-1 block text-[11px] font-bold text-[#152b4b]">Full Name *</label>
                    <input type="text" id="cv_full_name" name="full_name" required
                           value="{{ old('full_name', $cv['full_name'] ?? '') }}"
                           oninput="renderCvPreview()"
                           class="w-full rounded-xl border border-[#dce4f0] px-3 py-2 text-xs text-ink outline-none focus:border-brand">
                </div>

                <div>
                    <label class="mb-1 block text-[11px] font-bold text-[#152b4b]">Professional Headline / Title</label>
                    <input type="text" id="cv_headline" name="headline"
                           value="{{ old('headline', $cv['headline'] ?? '') }}"
                           placeholder="e.g. Full-Stack Laravel Developer"
                           oninput="renderCvPreview()"
                           class="w-full rounded-xl border border-[#dce4f0] px-3 py-2 text-xs text-ink outline-none focus:border-brand">
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-[11px] font-bold text-[#152b4b]">Email</label>
                        <input type="email" id="cv_email" name="email"
                               value="{{ old('email', $cv['email'] ?? '') }}"
                               oninput="renderCvPreview()"
                               class="w-full rounded-xl border border-[#dce4f0] px-3 py-2 text-xs text-ink outline-none focus:border-brand">
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-bold text-[#152b4b]">Phone</label>
                        <input type="text" id="cv_phone" name="phone"
                               value="{{ old('phone', $cv['phone'] ?? '') }}"
                               oninput="renderCvPreview()"
                               class="w-full rounded-xl border border-[#dce4f0] px-3 py-2 text-xs text-ink outline-none focus:border-brand">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-[11px] font-bold text-[#152b4b]">Location / Address</label>
                        <input type="text" id="cv_address" name="address"
                               value="{{ old('address', $cv['address'] ?? '') }}"
                               oninput="renderCvPreview()"
                               class="w-full rounded-xl border border-[#dce4f0] px-3 py-2 text-xs text-ink outline-none focus:border-brand">
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-bold text-[#152b4b]">Portfolio / Website URL</label>
                        <input type="text" id="cv_portfolio" name="portfolio_url"
                               value="{{ old('portfolio_url', $cv['portfolio_url'] ?? '') }}"
                               placeholder="https://yoursite.com"
                               oninput="renderCvPreview()"
                               class="w-full rounded-xl border border-[#dce4f0] px-3 py-2 text-xs text-ink outline-none focus:border-brand">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-[11px] font-bold text-[#152b4b]">GitHub URL</label>
                        <input type="text" id="cv_github" name="github_url"
                               value="{{ old('github_url', $cv['github_url'] ?? '') }}"
                               placeholder="https://github.com/username"
                               oninput="renderCvPreview()"
                               class="w-full rounded-xl border border-[#dce4f0] px-3 py-2 text-xs text-ink outline-none focus:border-brand">
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-bold text-[#152b4b]">LinkedIn URL</label>
                        <input type="text" id="cv_linkedin" name="linkedin_url"
                               value="{{ old('linkedin_url', $cv['linkedin_url'] ?? '') }}"
                               placeholder="https://linkedin.com/in/username"
                               oninput="renderCvPreview()"
                               class="w-full rounded-xl border border-[#dce4f0] px-3 py-2 text-xs text-ink outline-none focus:border-brand">
                    </div>
                </div>
            </div>

            {{-- Summary --}}
            <div class="rounded-2xl border border-[#e5ecf6] bg-white p-4 shadow-2xs">
                <h2 class="mb-2 font-head text-xs font-extrabold uppercase tracking-wider text-brand">2. Professional Summary</h2>
                <textarea id="cv_summary" name="summary" rows="3"
                          placeholder="Brief 2-3 sentence overview of your strengths & goals..."
                          oninput="renderCvPreview()"
                          class="w-full rounded-xl border border-[#dce4f0] px-3 py-2 text-xs text-ink outline-none focus:border-brand">{{ old('summary', $cv['summary'] ?? '') }}</textarea>
            </div>

            {{-- Experience --}}
            <div class="rounded-2xl border border-[#e5ecf6] bg-white p-4 shadow-2xs">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="font-head text-xs font-extrabold uppercase tracking-wider text-brand">3. Work Experience</h2>
                    <button type="button" onclick="addCvExperienceRow()"
                            class="cursor-pointer rounded-full bg-brand-soft px-3 py-1 text-[11px] font-bold text-brand hover:bg-brand hover:text-white">
                        + Add
                    </button>
                </div>
                <div id="cvExperienceRows" class="space-y-3">
                    @foreach (old('experience', $cv['experience'] ?? [['role' => '', 'company' => '', 'period' => '', 'description' => '']]) as $idx => $exp)
                        <div class="cv-exp-row rounded-xl border border-[#e5ecf6] bg-[#fafcff] p-3 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-extrabold uppercase text-muted">Experience #{{ $idx + 1 }}</span>
                                <button type="button" onclick="removeCvRow(this, '.cv-exp-row')" class="cursor-pointer text-[11px] font-bold text-rose-600 hover:underline">Remove</button>
                            </div>
                            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                <input type="text" name="experience[{{ $idx }}][role]" value="{{ $exp['role'] ?? '' }}" placeholder="Job Title / Role" oninput="renderCvPreview()"
                                       class="exp-role w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
                                <input type="text" name="experience[{{ $idx }}][company]" value="{{ $exp['company'] ?? '' }}" placeholder="Company" oninput="renderCvPreview()"
                                       class="exp-company w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
                            </div>
                            <input type="text" name="experience[{{ $idx }}][period]" value="{{ $exp['period'] ?? '' }}" placeholder="e.g. Jan 2023 – Present" oninput="renderCvPreview()"
                                   class="exp-period w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
                            <textarea name="experience[{{ $idx }}][description]" rows="2" placeholder="Key achievements & responsibilities..." oninput="renderCvPreview()"
                                      class="exp-desc w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">{{ $exp['description'] ?? '' }}</textarea>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Projects --}}
            <div class="rounded-2xl border border-[#e5ecf6] bg-white p-4 shadow-2xs">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="font-head text-xs font-extrabold uppercase tracking-wider text-brand">4. Projects</h2>
                    <button type="button" onclick="addCvProjectRow()"
                            class="cursor-pointer rounded-full bg-brand-soft px-3 py-1 text-[11px] font-bold text-brand hover:bg-brand hover:text-white">
                        + Add
                    </button>
                </div>
                <div id="cvProjectRows" class="space-y-3">
                    @foreach (old('projects', $cv['projects'] ?? [['name' => '', 'subtitle' => '', 'url' => '', 'url_label' => '', 'description' => '']]) as $idx => $proj)
                        <div class="cv-proj-row rounded-xl border border-[#e5ecf6] bg-[#fafcff] p-3 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-extrabold uppercase text-muted">Project #{{ $idx + 1 }}</span>
                                <button type="button" onclick="removeCvRow(this, '.cv-proj-row')" class="cursor-pointer text-[11px] font-bold text-rose-600 hover:underline">Remove</button>
                            </div>
                            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                <input type="text" name="projects[{{ $idx }}][name]" value="{{ $proj['name'] ?? '' }}" placeholder="Project Name" oninput="renderCvPreview()"
                                       class="proj-name w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
                                <input type="text" name="projects[{{ $idx }}][subtitle]" value="{{ $proj['subtitle'] ?? '' }}" placeholder="e.g. Solo Client Project" oninput="renderCvPreview()"
                                       class="proj-subtitle w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
                            </div>
                            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                <input type="text" name="projects[{{ $idx }}][url_label]" value="{{ $proj['url_label'] ?? '' }}" placeholder="Link Label (e.g. Live Website)" oninput="renderCvPreview()"
                                       class="proj-url-label w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
                                <input type="text" name="projects[{{ $idx }}][url]" value="{{ $proj['url'] ?? '' }}" placeholder="https://..." oninput="renderCvPreview()"
                                       class="proj-url w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
                            </div>
                            <textarea name="projects[{{ $idx }}][description]" rows="2" placeholder="One bullet point per line..." oninput="renderCvPreview()"
                                      class="proj-desc w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">{{ $proj['description'] ?? '' }}</textarea>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Education --}}
            <div class="rounded-2xl border border-[#e5ecf6] bg-white p-4 shadow-2xs">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="font-head text-xs font-extrabold uppercase tracking-wider text-brand">5. Education</h2>
                    <button type="button" onclick="addCvEducationRow()"
                            class="cursor-pointer rounded-full bg-brand-soft px-3 py-1 text-[11px] font-bold text-brand hover:bg-brand hover:text-white">
                        + Add
                    </button>
                </div>
                <div id="cvEducationRows" class="space-y-3">
                    @foreach (old('education', $cv['education'] ?? [['degree' => '', 'institution' => '', 'year' => '', 'result' => '']]) as $idx => $edu)
                        <div class="cv-edu-row rounded-xl border border-[#e5ecf6] bg-[#fafcff] p-3 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-extrabold uppercase text-muted">Education #{{ $idx + 1 }}</span>
                                <button type="button" onclick="removeCvRow(this, '.cv-edu-row')" class="cursor-pointer text-[11px] font-bold text-rose-600 hover:underline">Remove</button>
                            </div>
                            <input type="text" name="education[{{ $idx }}][degree]" value="{{ $edu['degree'] ?? '' }}" placeholder="Degree / Major" oninput="renderCvPreview()"
                                   class="edu-degree w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
                            <input type="text" name="education[{{ $idx }}][institution]" value="{{ $edu['institution'] ?? '' }}" placeholder="University / School" oninput="renderCvPreview()"
                                   class="edu-institution w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
                            <div class="grid grid-cols-2 gap-2">
                                <input type="text" name="education[{{ $idx }}][year]" value="{{ $edu['year'] ?? '' }}" placeholder="Year (e.g. 2024)" oninput="renderCvPreview()"
                                       class="edu-year w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
                                <input type="text" name="education[{{ $idx }}][result]" value="{{ $edu['result'] ?? '' }}" placeholder="GPA / Grade" oninput="renderCvPreview()"
                                       class="edu-result w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Skills --}}
            <div class="rounded-2xl border border-[#e5ecf6] bg-white p-4 shadow-2xs">
                <h2 class="mb-1 font-head text-xs font-extrabold uppercase tracking-wider text-brand">6. Technical Skills</h2>
                <p class="mb-2 text-[10px] text-muted">Enter comma-separated skills, or one category per line (e.g. <code class="text-slate-700">Languages: PHP, JavaScript</code>) for structured Classic layout.</p>
                <textarea id="cv_skills" name="skills" rows="3"
                          placeholder="Languages: PHP, JavaScript, SQL&#10;Frontend: React, Tailwind CSS&#10;Backend: Laravel, REST APIs"
                          oninput="renderCvPreview()"
                          class="w-full rounded-xl border border-[#dce4f0] px-3 py-2 text-xs text-ink outline-none focus:border-brand">{{ old('skills', $cv['skills'] ?? '') }}</textarea>
            </div>

            {{-- Languages --}}
            <div class="rounded-2xl border border-[#e5ecf6] bg-white p-4 shadow-2xs">
                <h2 class="mb-2 font-head text-xs font-extrabold uppercase tracking-wider text-brand">7. Languages</h2>
                <input type="text" id="cv_languages" name="languages"
                       value="{{ old('languages', $cv['languages'] ?? '') }}"
                       placeholder="Bangla: Native, English: Conversational"
                       oninput="renderCvPreview()"
                       class="w-full rounded-xl border border-[#dce4f0] px-3 py-2 text-xs text-ink outline-none focus:border-brand">
            </div>
        </form>

        {{-- RIGHT PANE: Live A4 Preview --}}
        <div class="lg:col-span-7">
            <div class="rounded-2xl border border-[#dce4f0] bg-[#eef2f8] p-4 sm:p-6">
                <div id="cvA4Sheet"
                     class="mx-auto min-h-[820px] w-full max-w-[794px] rounded-xl bg-white p-8 text-[#1e293b] shadow-[0_18px_50px_rgba(15,35,70,0.12)] sm:p-10">
                    {{-- Dynamically rendered by renderCvPreview() --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let expIndex = {{ count(old('experience', $cv['experience'] ?? [1])) }};
    let projIndex = {{ count(old('projects', $cv['projects'] ?? [1])) }};
    let eduIndex = {{ count(old('education', $cv['education'] ?? [1])) }};

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function addCvExperienceRow(data = {}) {
        const container = document.getElementById('cvExperienceRows');
        const idx = expIndex++;
        const div = document.createElement('div');
        div.className = 'cv-exp-row rounded-xl border border-[#e5ecf6] bg-[#fafcff] p-3 space-y-2';
        div.innerHTML = `
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-extrabold uppercase text-muted">Experience #${idx + 1}</span>
                <button type="button" onclick="removeCvRow(this, '.cv-exp-row')" class="cursor-pointer text-[11px] font-bold text-rose-600 hover:underline">Remove</button>
            </div>
            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                <input type="text" name="experience[${idx}][role]" value="${escapeHtml(data.role)}" placeholder="Job Title / Role" oninput="renderCvPreview()" class="exp-role w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
                <input type="text" name="experience[${idx}][company]" value="${escapeHtml(data.company)}" placeholder="Company" oninput="renderCvPreview()" class="exp-company w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
            </div>
            <input type="text" name="experience[${idx}][period]" value="${escapeHtml(data.period)}" placeholder="e.g. Jan 2023 – Present" oninput="renderCvPreview()" class="exp-period w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
            <textarea name="experience[${idx}][description]" rows="2" placeholder="Key achievements & responsibilities..." oninput="renderCvPreview()" class="exp-desc w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">${escapeHtml(data.description)}</textarea>
        `;
        container.appendChild(div);
        renderCvPreview();
    }

    function addCvProjectRow(data = {}) {
        const container = document.getElementById('cvProjectRows');
        const idx = projIndex++;
        const div = document.createElement('div');
        div.className = 'cv-proj-row rounded-xl border border-[#e5ecf6] bg-[#fafcff] p-3 space-y-2';
        div.innerHTML = `
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-extrabold uppercase text-muted">Project #${idx + 1}</span>
                <button type="button" onclick="removeCvRow(this, '.cv-proj-row')" class="cursor-pointer text-[11px] font-bold text-rose-600 hover:underline">Remove</button>
            </div>
            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                <input type="text" name="projects[${idx}][name]" value="${escapeHtml(data.name)}" placeholder="Project Name" oninput="renderCvPreview()" class="proj-name w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
                <input type="text" name="projects[${idx}][subtitle]" value="${escapeHtml(data.subtitle)}" placeholder="e.g. Solo Client Project" oninput="renderCvPreview()" class="proj-subtitle w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
            </div>
            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                <input type="text" name="projects[${idx}][url_label]" value="${escapeHtml(data.url_label)}" placeholder="Link Label (e.g. Live Website)" oninput="renderCvPreview()" class="proj-url-label w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
                <input type="text" name="projects[${idx}][url]" value="${escapeHtml(data.url)}" placeholder="https://..." oninput="renderCvPreview()" class="proj-url w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
            </div>
            <textarea name="projects[${idx}][description]" rows="2" placeholder="One bullet point per line..." oninput="renderCvPreview()" class="proj-desc w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">${escapeHtml(data.description)}</textarea>
        `;
        container.appendChild(div);
        renderCvPreview();
    }

    function addCvEducationRow(data = {}) {
        const container = document.getElementById('cvEducationRows');
        const idx = eduIndex++;
        const div = document.createElement('div');
        div.className = 'cv-edu-row rounded-xl border border-[#e5ecf6] bg-[#fafcff] p-3 space-y-2';
        div.innerHTML = `
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-extrabold uppercase text-muted">Education #${idx + 1}</span>
                <button type="button" onclick="removeCvRow(this, '.cv-edu-row')" class="cursor-pointer text-[11px] font-bold text-rose-600 hover:underline">Remove</button>
            </div>
            <input type="text" name="education[${idx}][degree]" value="${escapeHtml(data.degree)}" placeholder="Degree / Major" oninput="renderCvPreview()" class="edu-degree w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
            <input type="text" name="education[${idx}][institution]" value="${escapeHtml(data.institution)}" placeholder="University / School" oninput="renderCvPreview()" class="edu-institution w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
            <div class="grid grid-cols-2 gap-2">
                <input type="text" name="education[${idx}][year]" value="${escapeHtml(data.year)}" placeholder="Year (e.g. 2024)" oninput="renderCvPreview()" class="edu-year w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
                <input type="text" name="education[${idx}][result]" value="${escapeHtml(data.result)}" placeholder="GPA / Grade" oninput="renderCvPreview()" class="edu-result w-full rounded-lg border border-[#dce4f0] bg-white px-2.5 py-1.5 text-xs outline-none focus:border-brand">
            </div>
        `;
        container.appendChild(div);
        renderCvPreview();
    }

    function removeCvRow(btn, selector) {
        const rows = document.querySelectorAll(selector);
        if (rows.length > 1) {
            btn.closest(selector).remove();
        } else {
            btn.closest(selector).querySelectorAll('input, textarea').forEach(el => { el.value = ''; });
        }
        renderCvPreview();
    }

    function toBulletLines(text) {
        return String(text || '')
            .split(/\r?\n/)
            .map(line => line.replace(/^[\s\-–•*]+/, '').trim())
            .filter(Boolean);
    }

    function safeHref(url) {
        const trimmed = String(url || '').trim();
        if (!trimmed) return '';
        return /^https?:\/\//i.test(trimmed) ? trimmed : `https://${trimmed}`;
    }

    function renderClassicLatexPreview(d) {
        const contactLine = [d.phone, d.email, d.address].filter(Boolean).map(c => escapeHtml(c)).join(' <span class="mx-1.5 text-slate-400">|</span> ');
        const links = [];
        if (d.github) links.push(`<a href="${escapeHtml(safeHref(d.github))}" target="_blank" rel="noopener">GitHub</a>`);
        if (d.linkedin) links.push(`<a href="${escapeHtml(safeHref(d.linkedin))}" target="_blank" rel="noopener">LinkedIn</a>`);
        if (d.portfolio) links.push(`<a href="${escapeHtml(safeHref(d.portfolio))}" target="_blank" rel="noopener">Portfolio</a>`);
        const linksLine = links.join(' <span class="mx-1.5 text-slate-400">|</span> ');

        // Technical Skills: support "Category: item1, item2" rows OR plain comma-separated list
        let skillsHtml = '';
        if (d.skillsRaw) {
            const skillLines = d.skillsRaw.split(/\r?\n/).map(l => l.trim()).filter(Boolean);
            const hasCategories = skillLines.some(l => l.includes(':'));
            if (hasCategories) {
                skillsHtml = `<table class="w-full border-collapse text-[13px]"><tbody>${
                    skillLines.map(line => {
                        const idx = line.indexOf(':');
                        if (idx > 0) {
                            const cat = line.slice(0, idx).trim();
                            const vals = line.slice(idx + 1).trim();
                            return `<tr><td class="w-[130px] align-top py-[1.5px] pr-3 font-bold">${escapeHtml(cat)}</td><td class="align-top py-[1.5px]">${escapeHtml(vals)}</td></tr>`;
                        }
                        return `<tr><td colspan="2" class="py-[1.5px]">${escapeHtml(line)}</td></tr>`;
                    }).join('')
                }</tbody></table>`;
            } else {
                skillsHtml = `<p class="text-[13px]">${escapeHtml(d.skills.join(', '))}</p>`;
            }
        }

        // Languages: support "Bangla: Native, English: Conversational"
        let languagesHtml = '';
        if (d.languages) {
            const parts = d.languages.split(/[,|\n]+/).map(p => p.trim()).filter(Boolean);
            languagesHtml = parts.map(part => {
                const idx = part.indexOf(':');
                if (idx > 0) {
                    return `<span><strong>${escapeHtml(part.slice(0, idx).trim())}:</strong> ${escapeHtml(part.slice(idx + 1).trim())}</span>`;
                }
                return `<span>${escapeHtml(part)}</span>`;
            }).join('<span class="inline-block w-7"></span>');
        }

        return `
            <div class="cv-classic-latex">
                <div class="text-center mb-3">
                    <h1 class="text-[24px] font-bold tracking-wide uppercase leading-tight">${escapeHtml(d.fullName)}</h1>
                    ${d.headline ? `<div class="mt-0.5 text-[14.5px]">${escapeHtml(d.headline)}</div>` : ''}
                    ${contactLine ? `<div class="mt-1.5 text-[12.5px]">${contactLine}</div>` : ''}
                    ${linksLine ? `<div class="mt-0.5 text-[12.5px]">${linksLine}</div>` : ''}
                </div>

                ${d.summary ? `
                    <div class="cv-classic-section-title">Professional Summary</div>
                    <p class="text-[13px] leading-[1.42] whitespace-pre-line">${escapeHtml(d.summary)}</p>
                ` : ''}

                ${skillsHtml ? `
                    <div class="cv-classic-section-title">Technical Skills</div>
                    ${skillsHtml}
                ` : ''}

                ${d.experiences.length ? `
                    <div class="cv-classic-section-title">Professional Experience</div>
                    <div class="space-y-2.5">
                        ${d.experiences.map(e => {
                            const bullets = toBulletLines(e.description);
                            const title = [e.role, e.company].filter(Boolean).join(', ');
                            return `
                                <div>
                                    <div class="flex items-baseline justify-between gap-4">
                                        <div class="font-bold text-[13.5px]">${escapeHtml(title || 'Role')}</div>
                                        ${e.period ? `<div class="italic text-[12.5px] shrink-0 text-right">${escapeHtml(e.period)}</div>` : ''}
                                    </div>
                                    ${bullets.length ? `<ul class="cv-classic-list text-[13px]">${bullets.map(b => `<li>${escapeHtml(b)}</li>`).join('')}</ul>` : ''}
                                </div>
                            `;
                        }).join('')}
                    </div>
                ` : ''}

                ${d.projects.length ? `
                    <div class="cv-classic-section-title">Projects</div>
                    <div class="space-y-2.5">
                        ${d.projects.map(p => {
                            const bullets = toBulletLines(p.description);
                            const linkText = p.url ? `<a href="${escapeHtml(safeHref(p.url))}" target="_blank" rel="noopener">${escapeHtml(p.url_label || 'Live Link')}</a>` : '';
                            return `
                                <div>
                                    <div class="flex items-baseline justify-between gap-4">
                                        <div class="text-[13.5px]">
                                            <span class="font-bold">${escapeHtml(p.name || 'Project')}</span>
                                            ${p.subtitle ? ` <span class="italic">— ${escapeHtml(p.subtitle)}</span>` : ''}
                                        </div>
                                        ${linkText ? `<div class="text-[12.5px] shrink-0 text-right">${linkText}</div>` : ''}
                                    </div>
                                    ${bullets.length ? `<ul class="cv-classic-list text-[13px]">${bullets.map(b => `<li>${escapeHtml(b)}</li>`).join('')}</ul>` : ''}
                                </div>
                            `;
                        }).join('')}
                    </div>
                ` : ''}

                ${d.educations.length ? `
                    <div class="cv-classic-section-title">Education</div>
                    <div class="space-y-2">
                        ${d.educations.map(ed => `
                            <div>
                                <div class="flex items-baseline justify-between gap-4">
                                    <div class="font-bold text-[13.5px]">${escapeHtml(ed.degree || 'Degree')}</div>
                                    ${ed.year ? `<div class="text-[12.5px] shrink-0 text-right">${escapeHtml(ed.year)}</div>` : ''}
                                </div>
                                ${(ed.institution || ed.result) ? `
                                    <div class="flex items-baseline justify-between gap-4 text-[13px]">
                                        <div>${escapeHtml(ed.institution)}</div>
                                        ${ed.result ? `<div class="shrink-0 text-right">${escapeHtml(ed.result)}</div>` : ''}
                                    </div>
                                ` : ''}
                            </div>
                        `).join('')}
                    </div>
                ` : ''}

                ${languagesHtml ? `
                    <div class="cv-classic-section-title">Languages</div>
                    <div class="text-[13px]">${languagesHtml}</div>
                ` : ''}
            </div>
        `;
    }

    function renderCvPreview() {
        const sheet = document.getElementById('cvA4Sheet');
        if (!sheet) return;

        const template = document.querySelector('input[name="template"]:checked')?.value || 'modern';
        const fullName = document.getElementById('cv_full_name')?.value.trim() || 'Your Full Name';
        const headline = document.getElementById('cv_headline')?.value.trim() || '';
        const email = document.getElementById('cv_email')?.value.trim() || '';
        const phone = document.getElementById('cv_phone')?.value.trim() || '';
        const address = document.getElementById('cv_address')?.value.trim() || '';
        const portfolio = document.getElementById('cv_portfolio')?.value.trim() || '';
        const github = document.getElementById('cv_github')?.value.trim() || '';
        const linkedin = document.getElementById('cv_linkedin')?.value.trim() || '';
        const summary = document.getElementById('cv_summary')?.value.trim() || '';
        const skillsRaw = document.getElementById('cv_skills')?.value.trim() || '';
        const languages = document.getElementById('cv_languages')?.value.trim() || '';

        const experiences = Array.from(document.querySelectorAll('.cv-exp-row')).map(row => ({
            role: row.querySelector('.exp-role')?.value.trim() || '',
            company: row.querySelector('.exp-company')?.value.trim() || '',
            period: row.querySelector('.exp-period')?.value.trim() || '',
            description: row.querySelector('.exp-desc')?.value.trim() || '',
        })).filter(e => e.role || e.company || e.description);

        const projects = Array.from(document.querySelectorAll('.cv-proj-row')).map(row => ({
            name: row.querySelector('.proj-name')?.value.trim() || '',
            subtitle: row.querySelector('.proj-subtitle')?.value.trim() || '',
            url_label: row.querySelector('.proj-url-label')?.value.trim() || '',
            url: row.querySelector('.proj-url')?.value.trim() || '',
            description: row.querySelector('.proj-desc')?.value.trim() || '',
        })).filter(p => p.name || p.description);

        const educations = Array.from(document.querySelectorAll('.cv-edu-row')).map(row => ({
            degree: row.querySelector('.edu-degree')?.value.trim() || '',
            institution: row.querySelector('.edu-institution')?.value.trim() || '',
            year: row.querySelector('.edu-year')?.value.trim() || '',
            result: row.querySelector('.edu-result')?.value.trim() || '',
        })).filter(e => e.degree || e.institution);

        const skills = skillsRaw ? skillsRaw.split(/[\n,]+/).map(s => s.trim()).filter(Boolean) : [];

        if (template === 'classic') {
            sheet.innerHTML = renderClassicLatexPreview({
                fullName, headline, email, phone, address, portfolio, github, linkedin,
                summary, skillsRaw, skills, languages, experiences, projects, educations
            });
            return;
        }

        const payload = {
            fullName, headline, email, phone, address, portfolio, github, linkedin,
            summary, skillsRaw, skills, languages, experiences, projects, educations
        };

        if (template === 'executive') {
            sheet.innerHTML = renderExecutivePreview(payload);
            return;
        }

        sheet.innerHTML = renderModernPreview(payload);
    }

    function parseCategorizedSkills(skillsRaw, fallbackSkills) {
        if (!skillsRaw) return [];
        const lines = skillsRaw.split(/\r?\n/).map(l => l.trim()).filter(Boolean);
        const hasCategories = lines.some(l => l.includes(':'));
        if (!hasCategories) {
            return [{ category: '', items: fallbackSkills }];
        }
        return lines.map(line => {
            const idx = line.indexOf(':');
            if (idx > 0) {
                return {
                    category: line.slice(0, idx).trim(),
                    items: line.slice(idx + 1).split(',').map(s => s.trim()).filter(Boolean),
                };
            }
            return { category: '', items: line.split(',').map(s => s.trim()).filter(Boolean) };
        }).filter(g => g.items.length);
    }

    function parseLanguagesList(languages) {
        if (!languages) return [];
        return languages.split(/[,|\n]+/).map(p => p.trim()).filter(Boolean).map(part => {
            const idx = part.indexOf(':');
            if (idx > 0) {
                return { name: part.slice(0, idx).trim(), level: part.slice(idx + 1).trim() };
            }
            return { name: part, level: '' };
        });
    }

    function renderModernPreview(d) {
        const contactItems = [
            d.phone ? `<span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-phone text-[10px] text-[#1769e8]"></i>${escapeHtml(d.phone)}</span>` : '',
            d.email ? `<span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-envelope text-[10px] text-[#1769e8]"></i>${escapeHtml(d.email)}</span>` : '',
            d.address ? `<span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-location-dot text-[10px] text-[#1769e8]"></i>${escapeHtml(d.address)}</span>` : '',
            d.github ? `<a href="${escapeHtml(safeHref(d.github))}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 font-semibold text-[#1769e8] hover:underline"><i class="fa-brands fa-github text-[10px]"></i>GitHub</a>` : '',
            d.linkedin ? `<a href="${escapeHtml(safeHref(d.linkedin))}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 font-semibold text-[#1769e8] hover:underline"><i class="fa-brands fa-linkedin text-[10px]"></i>LinkedIn</a>` : '',
            d.portfolio ? `<a href="${escapeHtml(safeHref(d.portfolio))}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 font-semibold text-[#1769e8] hover:underline"><i class="fa-solid fa-globe text-[10px]"></i>Portfolio</a>` : '',
        ].filter(Boolean);

        const skillGroups = parseCategorizedSkills(d.skillsRaw, d.skills);
        const langList = parseLanguagesList(d.languages);

        return `
            <div class="font-sans text-[#1e293b]">
                {{-- Modern Header Card --}}
                <div class="rounded-xl border border-[#dbe7ff] bg-linear-to-r from-[#f4f8ff] to-white px-6 py-5 border-l-4 border-l-[#1769e8]">
                    <h1 class="font-head text-[26px] font-extrabold tracking-tight text-[#0f172a] leading-tight">${escapeHtml(d.fullName)}</h1>
                    ${d.headline ? `<div class="mt-1 text-[13px] font-bold text-[#1769e8]">${escapeHtml(d.headline)}</div>` : ''}
                    ${contactItems.length ? `<div class="mt-3 flex flex-wrap gap-x-4 gap-y-1.5 text-[11px] text-slate-600">${contactItems.join('')}</div>` : ''}
                </div>

                {{-- 2-Column Modern Body --}}
                <div class="mt-5 grid grid-cols-12 gap-5">
                    {{-- Left Main Column (8 cols) --}}
                    <div class="col-span-8 space-y-5">
                        ${d.summary ? `
                            <section>
                                <div class="mb-2 flex items-center gap-2">
                                    <span class="h-3.5 w-1 rounded-full bg-[#1769e8]"></span>
                                    <h2 class="font-head text-[11px] font-extrabold uppercase tracking-widest text-[#0f172a]">Professional Summary</h2>
                                </div>
                                <p class="whitespace-pre-line text-[11.5px] leading-relaxed text-slate-600">${escapeHtml(d.summary)}</p>
                            </section>
                        ` : ''}

                        ${d.experiences.length ? `
                            <section>
                                <div class="mb-2.5 flex items-center gap-2">
                                    <span class="h-3.5 w-1 rounded-full bg-[#1769e8]"></span>
                                    <h2 class="font-head text-[11px] font-extrabold uppercase tracking-widest text-[#0f172a]">Work Experience</h2>
                                </div>
                                <div class="space-y-3.5 border-l-2 border-[#e2ecff] pl-3.5">
                                    ${d.experiences.map(e => {
                                        const bullets = toBulletLines(e.description);
                                        return `
                                            <div class="relative">
                                                <span class="absolute -left-[19px] top-1.5 h-2 w-2 rounded-full bg-[#1769e8] ring-2 ring-white"></span>
                                                <div class="flex flex-wrap items-baseline justify-between gap-2">
                                                    <div class="text-[12px] font-extrabold text-[#0f172a]">${escapeHtml(e.role || 'Role')}${e.company ? ` <span class="font-semibold text-[#1769e8]">• ${escapeHtml(e.company)}</span>` : ''}</div>
                                                    ${e.period ? `<span class="rounded-full bg-[#eef4ff] px-2 py-0.5 text-[10px] font-bold text-[#1769e8]">${escapeHtml(e.period)}</span>` : ''}
                                                </div>
                                                ${bullets.length ? `<ul class="mt-1.5 list-disc space-y-1 pl-4 text-[11px] leading-relaxed text-slate-600">${bullets.map(b => `<li>${escapeHtml(b)}</li>`).join('')}</ul>` : ''}
                                            </div>
                                        `;
                                    }).join('')}
                                </div>
                            </section>
                        ` : ''}

                        ${d.projects.length ? `
                            <section>
                                <div class="mb-2.5 flex items-center gap-2">
                                    <span class="h-3.5 w-1 rounded-full bg-[#1769e8]"></span>
                                    <h2 class="font-head text-[11px] font-extrabold uppercase tracking-widest text-[#0f172a]">Projects</h2>
                                </div>
                                <div class="space-y-2.5">
                                    ${d.projects.map(p => {
                                        const bullets = toBulletLines(p.description);
                                        return `
                                            <div class="rounded-lg border border-slate-100 bg-[#fafcff] p-2.5">
                                                <div class="flex flex-wrap items-baseline justify-between gap-2">
                                                    <div class="text-[12px] font-extrabold text-[#0f172a]">${escapeHtml(p.name || 'Project')}${p.subtitle ? ` <span class="font-medium text-slate-500">— ${escapeHtml(p.subtitle)}</span>` : ''}</div>
                                                    ${p.url ? `<a href="${escapeHtml(safeHref(p.url))}" target="_blank" rel="noopener" class="text-[10.5px] font-bold text-[#1769e8] hover:underline">${escapeHtml(p.url_label || 'Live Link')} ↗</a>` : ''}
                                                </div>
                                                ${bullets.length ? `<ul class="mt-1 list-disc space-y-0.5 pl-4 text-[11px] leading-relaxed text-slate-600">${bullets.map(b => `<li>${escapeHtml(b)}</li>`).join('')}</ul>` : ''}
                                            </div>
                                        `;
                                    }).join('')}
                                </div>
                            </section>
                        ` : ''}
                    </div>

                    {{-- Right Sidebar Column (4 cols) --}}
                    <div class="col-span-4 space-y-4">
                        ${skillGroups.length ? `
                            <section class="rounded-xl border border-[#e6eef9] bg-[#f8fafd] p-3.5">
                                <h2 class="mb-2.5 font-head text-[10.5px] font-extrabold uppercase tracking-widest text-[#1769e8]">Technical Skills</h2>
                                <div class="space-y-2.5">
                                    ${skillGroups.map(g => `
                                        <div>
                                            ${g.category ? `<div class="mb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">${escapeHtml(g.category)}</div>` : ''}
                                            <div class="flex flex-wrap gap-1">
                                                ${g.items.map(s => `<span class="rounded-md border border-[#dbe7ff] bg-white px-2 py-0.5 text-[10.5px] font-semibold text-slate-700">${escapeHtml(s)}</span>`).join('')}
                                            </div>
                                        </div>
                                    `).join('')}
                                </div>
                            </section>
                        ` : ''}

                        ${d.educations.length ? `
                            <section class="rounded-xl border border-[#e6eef9] bg-[#f8fafd] p-3.5">
                                <h2 class="mb-2.5 font-head text-[10.5px] font-extrabold uppercase tracking-widest text-[#1769e8]">Education</h2>
                                <div class="space-y-2.5">
                                    ${d.educations.map(ed => `
                                        <div class="border-b border-slate-200/70 pb-2 last:border-0 last:pb-0">
                                            <div class="text-[11.5px] font-extrabold text-[#0f172a] leading-snug">${escapeHtml(ed.degree || 'Degree')}</div>
                                            ${ed.institution ? `<div class="mt-0.5 text-[10.5px] text-slate-600">${escapeHtml(ed.institution)}</div>` : ''}
                                            <div class="mt-1 flex items-center justify-between text-[10px] text-slate-500">
                                                <span>${escapeHtml(ed.year)}</span>
                                                ${ed.result ? `<span class="rounded bg-white px-1.5 py-0.5 font-bold text-[#1769e8] border border-[#dbe7ff]">${escapeHtml(ed.result)}</span>` : ''}
                                            </div>
                                        </div>
                                    `).join('')}
                                </div>
                            </section>
                        ` : ''}

                        ${langList.length ? `
                            <section class="rounded-xl border border-[#e6eef9] bg-[#f8fafd] p-3.5">
                                <h2 class="mb-2 font-head text-[10.5px] font-extrabold uppercase tracking-widest text-[#1769e8]">Languages</h2>
                                <div class="space-y-1.5">
                                    ${langList.map(l => `
                                        <div class="flex items-center justify-between text-[11px]">
                                            <span class="font-bold text-[#0f172a]">${escapeHtml(l.name)}</span>
                                            ${l.level ? `<span class="text-slate-500">${escapeHtml(l.level)}</span>` : ''}
                                        </div>
                                    `).join('')}
                                </div>
                            </section>
                        ` : ''}
                    </div>
                </div>
            </div>
        `;
    }

    function renderExecutivePreview(d) {
        const contactItems = [
            d.phone ? escapeHtml(d.phone) : '',
            d.email ? escapeHtml(d.email) : '',
            d.address ? escapeHtml(d.address) : '',
        ].filter(Boolean);

        const links = [
            d.github ? `<a href="${escapeHtml(safeHref(d.github))}" target="_blank" rel="noopener" class="text-amber-300 hover:underline">GitHub</a>` : '',
            d.linkedin ? `<a href="${escapeHtml(safeHref(d.linkedin))}" target="_blank" rel="noopener" class="text-amber-300 hover:underline">LinkedIn</a>` : '',
            d.portfolio ? `<a href="${escapeHtml(safeHref(d.portfolio))}" target="_blank" rel="noopener" class="text-amber-300 hover:underline">Portfolio</a>` : '',
        ].filter(Boolean);

        const skillGroups = parseCategorizedSkills(d.skillsRaw, d.skills);
        const langList = parseLanguagesList(d.languages);

        return `
            <div class="font-sans text-[#1e293b]">
                {{-- Executive Dark Header --}}
                <div class="rounded-lg bg-[#0f172a] px-7 py-6 text-white">
                    <div class="flex flex-wrap items-end justify-between gap-3 border-b border-slate-700/80 pb-4">
                        <div>
                            <h1 class="font-head text-[26px] font-extrabold uppercase tracking-[0.06em] text-white leading-tight">${escapeHtml(d.fullName)}</h1>
                            ${d.headline ? `<div class="mt-1 text-[12.5px] font-semibold tracking-wide text-amber-300">${escapeHtml(d.headline)}</div>` : ''}
                        </div>
                        ${links.length ? `<div class="flex items-center gap-3 text-[11px] font-semibold">${links.join('<span class="text-slate-600">|</span>')}</div>` : ''}
                    </div>
                    ${contactItems.length ? `<div class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-[11px] text-slate-300">${contactItems.join('<span class="text-slate-600">•</span>')}</div>` : ''}
                </div>

                <div class="mt-5 space-y-5">
                    ${d.summary ? `
                        <section>
                            <h2 class="mb-2 border-b border-slate-300 pb-1 font-head text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#0f172a]">Executive Summary</h2>
                            <p class="border-l-2 border-amber-600 pl-3.5 whitespace-pre-line text-[11.5px] leading-relaxed text-slate-700">${escapeHtml(d.summary)}</p>
                        </section>
                    ` : ''}

                    ${skillGroups.length ? `
                        <section>
                            <h2 class="mb-2 border-b border-slate-300 pb-1 font-head text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#0f172a]">Core Competencies</h2>
                            <div class="grid grid-cols-1 gap-1.5 sm:grid-cols-2">
                                ${skillGroups.map(g => `
                                    <div class="text-[11px] leading-snug">
                                        ${g.category ? `<span class="font-extrabold text-[#0f172a]">${escapeHtml(g.category)}:</span> ` : ''}
                                        <span class="text-slate-700">${escapeHtml(g.items.join(', '))}</span>
                                    </div>
                                `).join('')}
                            </div>
                        </section>
                    ` : ''}

                    ${d.experiences.length ? `
                        <section>
                            <h2 class="mb-2.5 border-b border-slate-300 pb-1 font-head text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#0f172a]">Professional Experience</h2>
                            <div class="space-y-3.5">
                                ${d.experiences.map(e => {
                                    const bullets = toBulletLines(e.description);
                                    return `
                                        <div>
                                            <div class="flex flex-wrap items-baseline justify-between gap-2">
                                                <div class="text-[12.5px] font-extrabold text-[#0f172a]">${escapeHtml(e.role || 'Role')}${e.company ? ` <span class="font-semibold text-slate-600">| ${escapeHtml(e.company)}</span>` : ''}</div>
                                                ${e.period ? `<div class="text-[10.5px] font-bold uppercase tracking-wider text-amber-700">${escapeHtml(e.period)}</div>` : ''}
                                            </div>
                                            ${bullets.length ? `<ul class="mt-1.5 list-disc space-y-1 pl-4 text-[11.5px] leading-relaxed text-slate-700">${bullets.map(b => `<li>${escapeHtml(b)}</li>`).join('')}</ul>` : ''}
                                        </div>
                                    `;
                                }).join('')}
                            </div>
                        </section>
                    ` : ''}

                    ${d.projects.length ? `
                        <section>
                            <h2 class="mb-2.5 border-b border-slate-300 pb-1 font-head text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#0f172a]">Key Projects</h2>
                            <div class="space-y-2.5">
                                ${d.projects.map(p => {
                                    const bullets = toBulletLines(p.description);
                                    return `
                                        <div>
                                            <div class="flex flex-wrap items-baseline justify-between gap-2">
                                                <div class="text-[12px] font-extrabold text-[#0f172a]">${escapeHtml(p.name || 'Project')}${p.subtitle ? ` <span class="font-normal italic text-slate-600">— ${escapeHtml(p.subtitle)}</span>` : ''}</div>
                                                ${p.url ? `<a href="${escapeHtml(safeHref(p.url))}" target="_blank" rel="noopener" class="text-[10.5px] font-bold text-amber-700 hover:underline">${escapeHtml(p.url_label || 'Live Link')}</a>` : ''}
                                            </div>
                                            ${bullets.length ? `<ul class="mt-1 list-disc space-y-0.5 pl-4 text-[11.5px] leading-relaxed text-slate-700">${bullets.map(b => `<li>${escapeHtml(b)}</li>`).join('')}</ul>` : ''}
                                        </div>
                                    `;
                                }).join('')}
                            </div>
                        </section>
                    ` : ''}

                    ${(d.educations.length || langList.length) ? `
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-12">
                            ${d.educations.length ? `
                                <section class="${langList.length ? 'sm:col-span-8' : 'sm:col-span-12'}">
                                    <h2 class="mb-2 border-b border-slate-300 pb-1 font-head text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#0f172a]">Education</h2>
                                    <div class="space-y-2">
                                        ${d.educations.map(ed => `
                                            <div class="flex flex-wrap items-baseline justify-between gap-2">
                                                <div>
                                                    <div class="text-[12px] font-extrabold text-[#0f172a]">${escapeHtml(ed.degree || 'Degree')}</div>
                                                    ${ed.institution ? `<div class="text-[11px] text-slate-600">${escapeHtml(ed.institution)}</div>` : ''}
                                                </div>
                                                <div class="text-right text-[10.5px] text-slate-500">
                                                    ${ed.year ? `<span>${escapeHtml(ed.year)}</span>` : ''}
                                                    ${ed.result ? `<span class="ml-2 font-bold text-[#0f172a]">${escapeHtml(ed.result)}</span>` : ''}
                                                </div>
                                            </div>
                                        `).join('')}
                                    </div>
                                </section>
                            ` : ''}

                            ${langList.length ? `
                                <section class="sm:col-span-4">
                                    <h2 class="mb-2 border-b border-slate-300 pb-1 font-head text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#0f172a]">Languages</h2>
                                    <div class="space-y-1 text-[11px]">
                                        ${langList.map(l => `
                                            <div><span class="font-bold text-[#0f172a]">${escapeHtml(l.name)}:</span> <span class="text-slate-600">${escapeHtml(l.level)}</span></div>
                                        `).join('')}
                                    </div>
                                </section>
                            ` : ''}
                        </div>
                    ` : ''}
                </div>
            </div>
        `;
    }

    document.getElementById('cvUploadInput')?.addEventListener('change', async function () {
        const file = this.files && this.files[0];
        if (!file) return;

        const label = document.getElementById('cvUploadLabel');
        const alertBox = document.getElementById('cvParseAlert');
        const formData = new FormData();
        formData.append('cv_file', file);

        label.textContent = 'Analyzing CV...';

        try {
            const res = await fetch('{{ route('applicant.cv.parse') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: formData,
            });

            const json = await res.json();
            if (!res.ok) {
                throw new Error(json.message || 'Could not parse the uploaded CV.');
            }

            const d = json.data || {};
            if (d.full_name) document.getElementById('cv_full_name').value = d.full_name;
            if (d.email) document.getElementById('cv_email').value = d.email;
            if (d.phone) document.getElementById('cv_phone').value = d.phone;
            if (d.portfolio_url) document.getElementById('cv_portfolio').value = d.portfolio_url;
            if (d.summary) document.getElementById('cv_summary').value = d.summary;
            if (d.skills) document.getElementById('cv_skills').value = d.skills;

            if (Array.isArray(d.experience) && d.experience.length) {
                document.getElementById('cvExperienceRows').innerHTML = '';
                expIndex = 0;
                d.experience.forEach(item => addCvExperienceRow(item));
            }

            if (Array.isArray(d.education) && d.education.length) {
                document.getElementById('cvEducationRows').innerHTML = '';
                eduIndex = 0;
                d.education.forEach(item => addCvEducationRow(item));
            }

            renderCvPreview();
            alertBox.className = 'mb-4 flex items-center gap-2 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800';
            alertBox.innerHTML = '<i class="fa-solid fa-wand-magic-sparkles text-emerald-600"></i><span>CV analyzed and fields auto-filled! Review and save when ready.</span>';
        } catch (err) {
            alertBox.className = 'mb-4 flex items-center gap-2 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-xs font-semibold text-rose-800';
            alertBox.innerHTML = `<i class="fa-solid fa-circle-exclamation text-rose-600"></i><span>${escapeHtml(err.message)}</span>`;
        } finally {
            label.textContent = 'Upload CV (PDF / DOC)';
            this.value = '';
        }
    });

    document.addEventListener('DOMContentLoaded', renderCvPreview);
</script>
@endpush
