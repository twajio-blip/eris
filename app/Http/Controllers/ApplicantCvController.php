<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Services\CvParserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ApplicantCvController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $applicant = $this->currentApplicant();
        if (! $applicant) {
            return redirect()->route('login', ['role' => 'applicant'])
                ->withErrors(['USERNAME' => 'Please sign in to access your CV workspace.']);
        }

        $cv = $this->loadSavedCv($applicant->APPLICANTID);

        return view('applicant.cv.index', compact('applicant', 'cv'));
    }

    public function create(): View|RedirectResponse
    {
        $applicant = $this->currentApplicant();
        if (! $applicant) {
            return redirect()->route('login', ['role' => 'applicant'])
                ->withErrors(['USERNAME' => 'Please sign in to build your CV.']);
        }

        $savedCv = $this->loadSavedCv($applicant->APPLICANTID);
        $cv = $this->mergeWithProfile($savedCv, $applicant);

        return view('applicant.cv.create', compact('applicant', 'cv', 'savedCv'));
    }

    public function store(Request $request): RedirectResponse
    {
        $applicant = $this->currentApplicant();
        if (! $applicant) {
            return redirect()->route('login', ['role' => 'applicant']);
        }

        $validated = $request->validate([
            'template'                 => 'required|in:classic,modern,executive',
            'full_name'                => 'required|string|max:150',
            'headline'                 => 'nullable|string|max:150',
            'email'                    => 'nullable|email|max:120',
            'phone'                    => 'nullable|string|max:60',
            'address'                  => 'nullable|string|max:255',
            'portfolio_url'            => 'nullable|string|max:255',
            'github_url'               => 'nullable|string|max:255',
            'linkedin_url'             => 'nullable|string|max:255',
            'summary'                  => 'nullable|string|max:2500',
            'skills'                   => 'nullable|string|max:2000',
            'languages'                => 'nullable|string|max:500',
            'experience'               => 'nullable|array',
            'experience.*.role'        => 'nullable|string|max:150',
            'experience.*.company'     => 'nullable|string|max:150',
            'experience.*.period'      => 'nullable|string|max:80',
            'experience.*.description' => 'nullable|string|max:2000',
            'projects'                 => 'nullable|array',
            'projects.*.name'          => 'nullable|string|max:150',
            'projects.*.subtitle'      => 'nullable|string|max:150',
            'projects.*.url'           => 'nullable|string|max:255',
            'projects.*.url_label'     => 'nullable|string|max:80',
            'projects.*.description'   => 'nullable|string|max:2000',
            'education'                => 'nullable|array',
            'education.*.degree'       => 'nullable|string|max:180',
            'education.*.institution'  => 'nullable|string|max:180',
            'education.*.year'         => 'nullable|string|max:40',
            'education.*.result'       => 'nullable|string|max:60',
        ]);

        $validated['experience'] = array_values(array_filter(
            $validated['experience'] ?? [],
            fn ($item) => is_array($item) && (filled($item['role'] ?? null) || filled($item['company'] ?? null) || filled($item['description'] ?? null))
        ));

        $validated['projects'] = array_values(array_filter(
            $validated['projects'] ?? [],
            fn ($item) => is_array($item) && (filled($item['name'] ?? null) || filled($item['description'] ?? null))
        ));

        $validated['education'] = array_values(array_filter(
            $validated['education'] ?? [],
            fn ($item) => is_array($item) && (filled($item['degree'] ?? null) || filled($item['institution'] ?? null))
        ));

        $validated['updated_at'] = now()->toDateTimeString();

        Storage::disk('local')->put(
            $this->cvPath($applicant->APPLICANTID),
            json_encode($validated, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        return redirect()->route('applicant.cv.create')
            ->with('success', 'Your CV has been saved! You can continue editing or download it as PDF.');
    }

    public function parse(Request $request, CvParserService $parser): JsonResponse
    {
        $applicant = $this->currentApplicant();
        if (! $applicant) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $request->validate([
            'cv_file' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ], [
            'cv_file.required' => 'Please select a PDF, DOC, or DOCX CV file.',
            'cv_file.mimes'    => 'Only PDF, DOC, or DOCX files are supported.',
            'cv_file.max'      => 'CV file size must not exceed 5 MB.',
        ]);

        $parsed = $parser->parse($request->file('cv_file'));

        return response()->json([
            'status' => 'ok',
            'data'   => $parsed,
        ]);
    }

    public function destroy(): RedirectResponse
    {
        $applicant = $this->currentApplicant();
        if (! $applicant) {
            return redirect()->route('login', ['role' => 'applicant']);
        }

        Storage::disk('local')->delete($this->cvPath($applicant->APPLICANTID));

        return redirect()->route('applicant.cv.index')
            ->with('success', 'Saved CV removed.');
    }

    private function currentApplicant(): ?Applicant
    {
        $id = session('applicant_id');
        if (! $id) {
            return null;
        }

        $applicant = Applicant::find($id);
        if (! $applicant || ($applicant->APPLICANTSTATUS ?? 'active') === 'disabled') {
            session()->forget(['applicant_id', 'applicant_name']);

            return null;
        }

        return $applicant;
    }

    private function cvPath(int $applicantId): string
    {
        return "cvs/{$applicantId}.json";
    }

    /**
     * @return array<string, mixed>|null
     */
    private function loadSavedCv(int $applicantId): ?array
    {
        $path = $this->cvPath($applicantId);
        if (! Storage::disk('local')->exists($path)) {
            return null;
        }

        $decoded = json_decode(Storage::disk('local')->get($path), true);

        return is_array($decoded) ? $decoded : null;
    }

    /**
     * @param  array<string, mixed>|null  $savedCv
     * @return array<string, mixed>
     */
    private function mergeWithProfile(?array $savedCv, Applicant $applicant): array
    {
        $profileName = trim($applicant->FNAME . ' ' . ($applicant->MNAME ? $applicant->MNAME . ' ' : '') . $applicant->LNAME);
        if ($profileName === '') {
            $profileName = $applicant->USERNAME;
        }

        $profileEducation = [];
        if (is_array($applicant->EDUCATION_HISTORY)) {
            foreach ($applicant->EDUCATION_HISTORY as $item) {
                if (! is_array($item)) {
                    continue;
                }
                if (filled($item['degree'] ?? null) || filled($item['institution'] ?? null) || filled($item['level'] ?? null)) {
                    $profileEducation[] = [
                        'degree'      => trim(($item['level'] ?? '') . ($item['degree'] ? ' — ' . $item['degree'] : '')),
                        'institution' => $item['institution'] ?? '',
                        'year'        => $item['passing_year'] ?? '',
                        'result'      => $item['result'] ?? '',
                    ];
                }
            }
        }
        if (empty($profileEducation) && filled($applicant->DEGREE)) {
            $profileEducation[] = [
                'degree'      => $applicant->DEGREE,
                'institution' => '',
                'year'        => '',
                'result'      => '',
            ];
        }

        $profileExperience = [];
        if (filled($applicant->EXPERIENCE_SUMMARY)) {
            $profileExperience[] = [
                'role'        => $applicant->DEGREE ?: 'Professional Experience',
                'company'     => '',
                'period'      => '',
                'description' => $applicant->EXPERIENCE_SUMMARY,
            ];
        }

        $cv = $savedCv ?? [];

        return [
            'template'      => $cv['template'] ?? 'modern',
            'full_name'     => filled($cv['full_name'] ?? null) ? $cv['full_name'] : $profileName,
            'headline'      => filled($cv['headline'] ?? null) ? $cv['headline'] : ($applicant->DEGREE ?: ''),
            'email'         => filled($cv['email'] ?? null) ? $cv['email'] : ($applicant->EMAILADDRESS ?? ''),
            'phone'         => filled($cv['phone'] ?? null) ? $cv['phone'] : ($applicant->CONTACTNO ?? ''),
            'address'       => filled($cv['address'] ?? null) ? $cv['address'] : ($applicant->ADDRESS ?? ''),
            'portfolio_url' => filled($cv['portfolio_url'] ?? null) ? $cv['portfolio_url'] : ($applicant->PORTFOLIO_URL ?? ''),
            'github_url'    => $cv['github_url'] ?? '',
            'linkedin_url'  => $cv['linkedin_url'] ?? '',
            'summary'       => filled($cv['summary'] ?? null) ? $cv['summary'] : ($applicant->EXPERIENCE_SUMMARY ?? ''),
            'skills'        => filled($cv['skills'] ?? null) ? $cv['skills'] : ($applicant->SKILLS ?? ''),
            'languages'     => $cv['languages'] ?? '',
            'experience'    => ! empty($cv['experience']) ? $cv['experience'] : (! empty($profileExperience) ? $profileExperience : [['role' => '', 'company' => '', 'period' => '', 'description' => '']]),
            'projects'      => ! empty($cv['projects']) ? $cv['projects'] : [['name' => '', 'subtitle' => '', 'url' => '', 'url_label' => '', 'description' => '']],
            'education'     => ! empty($cv['education']) ? $cv['education'] : (! empty($profileEducation) ? $profileEducation : [['degree' => '', 'institution' => '', 'year' => '', 'result' => '']]),
        ];
    }
}
