<?php

namespace App\Services;

use App\Models\Applicant;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ApplicantCvStore
{
    /**
     * Get all saved CV profiles for an applicant, migrating any legacy single-CV file.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function all(int $applicantId): Collection
    {
        $this->migrateLegacyIfNeeded($applicantId);

        $dir = $this->directory($applicantId);
        if (! Storage::disk('local')->exists($dir)) {
            return collect();
        }

        $files = Storage::disk('local')->files($dir);
        $items = collect();

        foreach ($files as $file) {
            if (! str_ends_with($file, '.json')) {
                continue;
            }

            $decoded = json_decode((string) Storage::disk('local')->get($file), true);
            if (! is_array($decoded)) {
                continue;
            }

            $id = $decoded['id'] ?? pathinfo($file, PATHINFO_FILENAME);
            $decoded['id'] = (string) $id;
            $decoded['title'] = filled($decoded['title'] ?? null) ? $decoded['title'] : ($decoded['headline'] ?: 'My CV');
            $decoded['is_default'] = (bool) ($decoded['is_default'] ?? false);
            $items->push($decoded);
        }

        // Sort default first, then newest updated_at
        $sorted = $items->sortByDesc(function (array $cv): string {
            $defaultFlag = $cv['is_default'] ? '1' : '0';
            $updated = $cv['updated_at'] ?? '1970-01-01 00:00:00';

            return "{$defaultFlag}_{$updated}";
        })->values();

        // Ensure at least one CV is marked default if any exist
        if ($sorted->isNotEmpty() && ! $sorted->contains(fn (array $cv) => $cv['is_default'])) {
            $firstId = $sorted->first()['id'];
            $this->setDefault($applicantId, $firstId);

            return $this->all($applicantId);
        }

        return $sorted;
    }

    /**
     * Find a specific CV profile by ID.
     *
     * @return array<string, mixed>|null
     */
    public function find(int $applicantId, string $cvId): ?array
    {
        $this->migrateLegacyIfNeeded($applicantId);

        $safeId = $this->sanitizeId($cvId);
        if ($safeId === '') {
            return null;
        }

        $path = $this->path($applicantId, $safeId);
        if (! Storage::disk('local')->exists($path)) {
            return null;
        }

        $decoded = json_decode((string) Storage::disk('local')->get($path), true);
        if (! is_array($decoded)) {
            return null;
        }

        $decoded['id'] = $safeId;
        $decoded['title'] = filled($decoded['title'] ?? null) ? $decoded['title'] : ($decoded['headline'] ?: 'My CV');
        $decoded['is_default'] = (bool) ($decoded['is_default'] ?? false);

        return $decoded;
    }

    /**
     * Get the applicant's default CV profile (or null if none exist).
     *
     * @return array<string, mixed>|null
     */
    public function getDefault(int $applicantId): ?array
    {
        $all = $this->all($applicantId);

        return $all->firstWhere('is_default', true) ?? $all->first();
    }

    /**
     * Save (create or update) a CV profile.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function save(int $applicantId, array $data, ?string $cvId = null, bool $makeDefault = false): array
    {
        $this->migrateLegacyIfNeeded($applicantId);

        $existing = $cvId ? $this->find($applicantId, $cvId) : null;
        $id = $existing ? $existing['id'] : ('cv_' . Str::lower(Str::random(10)));

        $allExisting = $this->all($applicantId);
        $shouldBeDefault = $makeDefault
            || ($existing['is_default'] ?? false)
            || $allExisting->isEmpty();

        $payload = array_merge($data, [
            'id' => $id,
            'title' => filled($data['title'] ?? null) ? trim((string) $data['title']) : ($data['headline'] ?: 'My CV'),
            'is_default' => $shouldBeDefault,
            'created_at' => $existing['created_at'] ?? now()->toDateTimeString(),
            'updated_at' => now()->toDateTimeString(),
        ]);

        Storage::disk('local')->put(
            $this->path($applicantId, $id),
            json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        if ($shouldBeDefault) {
            $this->setDefault($applicantId, $id);
        }

        return $this->find($applicantId, $id) ?? $payload;
    }

    /**
     * Mark a CV profile as the applicant's default CV.
     */
    public function setDefault(int $applicantId, string $cvId): bool
    {
        $safeId = $this->sanitizeId($cvId);
        $dir = $this->directory($applicantId);

        if (! Storage::disk('local')->exists($dir)) {
            return false;
        }

        $found = false;
        foreach (Storage::disk('local')->files($dir) as $file) {
            if (! str_ends_with($file, '.json')) {
                continue;
            }

            $decoded = json_decode((string) Storage::disk('local')->get($file), true);
            if (! is_array($decoded)) {
                continue;
            }

            $fileId = (string) ($decoded['id'] ?? pathinfo($file, PATHINFO_FILENAME));
            $isTarget = $fileId === $safeId;
            if ($isTarget) {
                $found = true;
            }

            $decoded['id'] = $fileId;
            $decoded['is_default'] = $isTarget;

            Storage::disk('local')->put(
                $file,
                json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );
        }

        return $found;
    }

    /**
     * Clone an existing CV profile as a new non-default copy.
     *
     * @return array<string, mixed>|null
     */
    public function clone(int $applicantId, string $cvId): ?array
    {
        $source = $this->find($applicantId, $cvId);
        if (! $source) {
            return null;
        }

        $copyData = $source;
        unset($copyData['id'], $copyData['created_at'], $copyData['updated_at']);
        $copyData['title'] = Str::limit(trim((string) ($source['title'] ?? 'My CV')), 110, '') . ' (Copy)';
        $copyData['is_default'] = false;

        return $this->save($applicantId, $copyData, null, false);
    }

    /**
     * Delete a CV profile and reassign default if needed.
     */
    public function delete(int $applicantId, string $cvId): bool
    {
        $safeId = $this->sanitizeId($cvId);
        $path = $this->path($applicantId, $safeId);

        if (! Storage::disk('local')->exists($path)) {
            return false;
        }

        $target = $this->find($applicantId, $safeId);
        Storage::disk('local')->delete($path);

        if ($target && ($target['is_default'] ?? false)) {
            $remaining = $this->all($applicantId);
            if ($remaining->isNotEmpty()) {
                $this->setDefault($applicantId, $remaining->first()['id']);
            }
        }

        return true;
    }

    /**
     * Build a CV form payload merged with the applicant's profile defaults.
     *
     * @param  array<string, mixed>|null  $savedCv
     * @return array<string, mixed>
     */
    public function mergeWithProfile(?array $savedCv, Applicant $applicant): array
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
                        'degree' => trim(($item['level'] ?? '') . ($item['degree'] ? ' — ' . $item['degree'] : '')),
                        'institution' => $item['institution'] ?? '',
                        'year' => $item['passing_year'] ?? '',
                        'result' => $item['result'] ?? '',
                    ];
                }
            }
        }
        if (empty($profileEducation) && filled($applicant->DEGREE)) {
            $profileEducation[] = [
                'degree' => $applicant->DEGREE,
                'institution' => '',
                'year' => '',
                'result' => '',
            ];
        }

        $profileExperience = [];
        if (filled($applicant->EXPERIENCE_SUMMARY)) {
            $profileExperience[] = [
                'role' => $applicant->DEGREE ?: 'Professional Experience',
                'company' => '',
                'period' => '',
                'description' => $applicant->EXPERIENCE_SUMMARY,
            ];
        }

        $cv = $savedCv ?? [];

        return [
            'id' => $cv['id'] ?? null,
            'title' => filled($cv['title'] ?? null) ? $cv['title'] : ($applicant->DEGREE ? $applicant->DEGREE . ' CV' : 'My CV'),
            'is_default' => (bool) ($cv['is_default'] ?? false),
            'template' => $cv['template'] ?? 'modern',
            'full_name' => filled($cv['full_name'] ?? null) ? $cv['full_name'] : $profileName,
            'headline' => filled($cv['headline'] ?? null) ? $cv['headline'] : ($applicant->DEGREE ?: ''),
            'email' => filled($cv['email'] ?? null) ? $cv['email'] : ($applicant->EMAILADDRESS ?? ''),
            'phone' => filled($cv['phone'] ?? null) ? $cv['phone'] : ($applicant->CONTACTNO ?? ''),
            'address' => filled($cv['address'] ?? null) ? $cv['address'] : ($applicant->ADDRESS ?? ''),
            'portfolio_url' => filled($cv['portfolio_url'] ?? null) ? $cv['portfolio_url'] : ($applicant->PORTFOLIO_URL ?? ''),
            'github_url' => $cv['github_url'] ?? '',
            'linkedin_url' => $cv['linkedin_url'] ?? '',
            'summary' => filled($cv['summary'] ?? null) ? $cv['summary'] : ($applicant->EXPERIENCE_SUMMARY ?? ''),
            'skills' => filled($cv['skills'] ?? null) ? $cv['skills'] : ($applicant->SKILLS ?? ''),
            'languages' => $cv['languages'] ?? '',
            'experience' => ! empty($cv['experience']) ? $cv['experience'] : (! empty($profileExperience) ? $profileExperience : [['role' => '', 'company' => '', 'period' => '', 'description' => '']]),
            'projects' => ! empty($cv['projects']) ? $cv['projects'] : [['name' => '', 'subtitle' => '', 'url' => '', 'url_label' => '', 'description' => '']],
            'education' => ! empty($cv['education']) ? $cv['education'] : (! empty($profileEducation) ? $profileEducation : [['degree' => '', 'institution' => '', 'year' => '', 'result' => '']]),
        ];
    }

    private function directory(int $applicantId): string
    {
        return "cvs/{$applicantId}";
    }

    private function path(int $applicantId, string $cvId): string
    {
        return "cvs/{$applicantId}/{$cvId}.json";
    }

    private function sanitizeId(string $cvId): string
    {
        return preg_replace('/[^a-zA-Z0-9_\-]/', '', $cvId) ?? '';
    }

    private function migrateLegacyIfNeeded(int $applicantId): void
    {
        $legacyPath = "cvs/{$applicantId}.json";
        if (! Storage::disk('local')->exists($legacyPath)) {
            return;
        }

        $dir = $this->directory($applicantId);
        $existingFiles = Storage::disk('local')->exists($dir)
            ? Storage::disk('local')->files($dir)
            : [];

        if (! empty($existingFiles)) {
            return;
        }

        $decoded = json_decode((string) Storage::disk('local')->get($legacyPath), true);
        if (! is_array($decoded)) {
            return;
        }

        $decoded['id'] = 'cv_default';
        $decoded['title'] = filled($decoded['title'] ?? null)
            ? $decoded['title']
            : (filled($decoded['headline'] ?? null) ? $decoded['headline'] : 'Primary CV');
        $decoded['is_default'] = true;
        $decoded['created_at'] = $decoded['created_at'] ?? ($decoded['updated_at'] ?? now()->toDateTimeString());
        $decoded['updated_at'] = $decoded['updated_at'] ?? now()->toDateTimeString();

        Storage::disk('local')->put(
            $this->path($applicantId, 'cv_default'),
            json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        Storage::disk('local')->delete($legacyPath);
    }
}
