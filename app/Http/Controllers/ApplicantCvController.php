<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Services\ApplicantCvStore;
use App\Services\CvParserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicantCvController extends Controller
{
    public function __construct(private readonly ApplicantCvStore $cvStore)
    {
    }

    public function index(): View|RedirectResponse
    {
        $applicant = $this->currentApplicant();
        if (! $applicant) {
            return redirect()->route('login', ['role' => 'applicant'])
                ->withErrors(['USERNAME' => 'Please sign in to access your CV workspace.']);
        }

        $cvs = $this->cvStore->all($applicant->APPLICANTID);

        return view('applicant.cv.index', compact('applicant', 'cvs'));
    }

    public function create(): View|RedirectResponse
    {
        $applicant = $this->currentApplicant();
        if (! $applicant) {
            return redirect()->route('login', ['role' => 'applicant'])
                ->withErrors(['USERNAME' => 'Please sign in to build your CV.']);
        }

        $cv = $this->cvStore->mergeWithProfile(null, $applicant);
        $cvId = null;

        return view('applicant.cv.create', compact('applicant', 'cv', 'cvId'));
    }

    public function edit(string $cvId): View|RedirectResponse
    {
        $applicant = $this->currentApplicant();
        if (! $applicant) {
            return redirect()->route('login', ['role' => 'applicant'])
                ->withErrors(['USERNAME' => 'Please sign in to edit your CV.']);
        }

        $savedCv = $this->cvStore->find($applicant->APPLICANTID, $cvId);
        if (! $savedCv) {
            return redirect()->route('applicant.cv.index')
                ->withErrors(['cv' => 'The requested CV profile was not found.']);
        }

        $cv = $this->cvStore->mergeWithProfile($savedCv, $applicant);

        return view('applicant.cv.create', compact('applicant', 'cv', 'cvId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $applicant = $this->currentApplicant();
        if (! $applicant) {
            return redirect()->route('login', ['role' => 'applicant']);
        }

        $validated = $request->validate([
            'cv_id'                    => 'nullable|string|max:80',
            'title'                    => 'required|string|max:120',
            'is_default'               => 'nullable|boolean',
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

        $cvId = $validated['cv_id'] ?? null;
        unset($validated['cv_id']);

        $saved = $this->cvStore->save(
            $applicant->APPLICANTID,
            $validated,
            $cvId,
            $request->boolean('is_default')
        );

        return redirect()->route('applicant.cv.index')
            ->with('success', 'CV "' . $saved['title'] . '" saved successfully!');
    }

    public function clone(string $cvId): RedirectResponse
    {
        $applicant = $this->currentApplicant();
        if (! $applicant) {
            return redirect()->route('login', ['role' => 'applicant']);
        }

        $cloned = $this->cvStore->clone($applicant->APPLICANTID, $cvId);
        if (! $cloned) {
            return redirect()->route('applicant.cv.index')
                ->withErrors(['cv' => 'The CV profile you tried to clone was not found.']);
        }

        return redirect()->route('applicant.cv.edit', $cloned['id'])
            ->with('success', 'Cloned "' . $cloned['title'] . '"! You can now customize this copy.');
    }

    public function setDefault(string $cvId): RedirectResponse
    {
        $applicant = $this->currentApplicant();
        if (! $applicant) {
            return redirect()->route('login', ['role' => 'applicant']);
        }

        if (! $this->cvStore->setDefault($applicant->APPLICANTID, $cvId)) {
            return redirect()->route('applicant.cv.index')
                ->withErrors(['cv' => 'CV profile not found.']);
        }

        return redirect()->route('applicant.cv.index')
            ->with('success', 'Default CV updated.');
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

    public function destroy(string $cvId): RedirectResponse
    {
        $applicant = $this->currentApplicant();
        if (! $applicant) {
            return redirect()->route('login', ['role' => 'applicant']);
        }

        $this->cvStore->delete($applicant->APPLICANTID, $cvId);

        return redirect()->route('applicant.cv.index')
            ->with('success', 'CV profile removed.');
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
}
