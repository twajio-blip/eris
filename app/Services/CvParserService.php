<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use ZipArchive;

class CvParserService
{
    /**
     * Extract text from an uploaded PDF, DOCX, or DOC file and map it into CV fields.
     *
     * @return array<string, mixed>
     */
    public function parse(UploadedFile $file): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $path = $file->getRealPath();

        if (!$path || !is_file($path)) {
            return ['raw_text' => ''];
        }

        $text = match ($ext) {
            'docx' => $this->extractDocxText($path),
            'pdf'  => $this->extractPdfText($path),
            'doc'  => $this->extractLegacyDocText($path),
            default => '',
        };

        $text = $this->normalizeText($text);

        return $this->extractFields($text);
    }

    private function extractDocxText(string $path): string
    {
        if (!class_exists(ZipArchive::class)) {
            return '';
        }

        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            return '';
        }

        $xml = $zip->getFromName('word/document.xml') ?: '';
        $zip->close();

        if ($xml === '') {
            return '';
        }

        // Preserve paragraph and line breaks before stripping XML tags
        $xml = str_replace(['</w:p>', '</w:tr>', '<w:br/>', '<w:br />'], "\n", $xml);
        $xml = str_replace('</w:tc>', ' | ', $xml);

        return html_entity_decode(strip_tags($xml), ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    private function extractPdfText(string $path): string
    {
        $content = file_get_contents($path);
        if ($content === false) {
            return '';
        }

        $chunks = [];

        if (preg_match_all('/stream\r?\n(.*?)\r?\nendstream/s', $content, $matches)) {
            foreach ($matches[1] as $stream) {
                $decoded = @gzuncompress($stream);
                if ($decoded === false) {
                    $decoded = @gzinflate($stream);
                }
                $target = $decoded !== false ? $decoded : $stream;

                if (str_contains($target, 'BT') && str_contains($target, 'ET')) {
                    $chunks[] = $this->extractPdfTextOperators($target);
                }
            }
        }

        return implode("\n", array_filter($chunks));
    }

    private function extractPdfTextOperators(string $stream): string
    {
        $lines = [];

        // Match text inside parentheses for Tj and TJ operators
        if (preg_match_all('/\(([^()]*)\)\s*Tj/s', $stream, $tjMatches)) {
            foreach ($tjMatches[1] as $t) {
                $lines[] = $this->unescapePdfString($t);
            }
        }

        if (preg_match_all('/\[(.*?)\]\s*TJ/s', $stream, $tjArrayMatches)) {
            foreach ($tjArrayMatches[1] as $arr) {
                if (preg_match_all('/\(([^()]*)\)/', $arr, $parts)) {
                    $lines[] = implode('', array_map([$this, 'unescapePdfString'], $parts[1]));
                }
            }
        }

        return implode("\n", $lines);
    }

    private function unescapePdfString(string $str): string
    {
        return str_replace(
            ['\\(', '\\)', '\\\\', '\\n', '\\r', '\\t'],
            ['(', ')', '\\', "\n", "\r", "\t"],
            $str
        );
    }

    private function extractLegacyDocText(string $path): string
    {
        $raw = file_get_contents($path);
        if ($raw === false) {
            return '';
        }

        // Extract printable ASCII/newline sequences from legacy binary .doc
        $clean = preg_replace('/[^\x20-\x7E\r\n]/', ' ', $raw) ?? '';
        $clean = preg_replace('/[ ]{3,}/', "\n", $clean) ?? '';

        return $clean;
    }

    private function normalizeText(string $text): string
    {
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $lines = array_map('trim', explode("\n", $text));
        $lines = array_values(array_filter($lines, fn ($l) => $l !== ''));

        return implode("\n", $lines);
    }

    /**
     * @return array<string, mixed>
     */
    private function extractFields(string $text): array
    {
        $lines = $text !== '' ? explode("\n", $text) : [];

        $email = '';
        if (preg_match('/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i', $text, $m)) {
            $email = $m[0];
        }

        $phone = '';
        if (preg_match('/(?:\+?\d[\d\s\-()]{7,18}\d)/', $text, $m)) {
            $phone = trim($m[0]);
        }

        $portfolioUrl = '';
        if (preg_match('/https?:\/\/[^\s,]+/i', $text, $m)) {
            $portfolioUrl = rtrim($m[0], '.)');
        }

        // Guess full name from the first short non-email/non-phone header line
        $fullName = '';
        foreach (array_slice($lines, 0, 5) as $line) {
            if (strlen($line) >= 3 && strlen($line) <= 60 && !str_contains($line, '@') && !preg_match('/\d{5,}/', $line)) {
                $fullName = $line;
                break;
            }
        }

        $sections = $this->splitSections($lines);

        $skills = $sections['skills'] ?? '';
        $summary = $sections['summary'] ?? '';
        $experienceText = $sections['experience'] ?? '';
        $educationText = $sections['education'] ?? '';

        return [
            'full_name'     => $fullName,
            'email'         => $email,
            'phone'         => $phone,
            'portfolio_url' => $portfolioUrl,
            'summary'       => $summary,
            'skills'        => $skills,
            'experience'    => $experienceText !== '' ? [['role' => '', 'company' => '', 'period' => '', 'description' => $experienceText]] : [],
            'education'     => $educationText !== '' ? [['degree' => $educationText, 'institution' => '', 'year' => '', 'result' => '']] : [],
            'raw_text'      => $text,
        ];
    }

    /**
     * @param  array<int, string>  $lines
     * @return array<string, string>
     */
    private function splitSections(array $lines): array
    {
        $map = [
            'summary'    => ['summary', 'profile', 'objective', 'about me', 'career objective'],
            'skills'     => ['skills', 'technical skills', 'core competencies', 'technologies'],
            'experience' => ['experience', 'work experience', 'employment history', 'work history'],
            'education'  => ['education', 'academic', 'qualifications', 'academic background'],
        ];

        $buckets = [];
        $current = null;

        foreach ($lines as $line) {
            $lower = strtolower(rtrim($line, ': '));
            $matched = null;

            if (strlen($lower) <= 32) {
                foreach ($map as $key => $keywords) {
                    if (in_array($lower, $keywords, true)) {
                        $matched = $key;
                        break;
                    }
                }
            }

            if ($matched !== null) {
                $current = $matched;
                $buckets[$current] ??= [];
                continue;
            }

            if ($current !== null) {
                $buckets[$current][] = $line;
            }
        }

        return array_map(fn ($arr) => implode("\n", $arr), $buckets);
    }
}
