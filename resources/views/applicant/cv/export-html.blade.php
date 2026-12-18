<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $cv['full_name'] ?? 'Candidate CV' }} — CV</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 28px;
            background: #f1f5f9;
            color: #1e293b;
            font-family: {{ ($cv['template'] ?? 'modern') === 'classic' ? "'Georgia', 'Times New Roman', serif" : "'Segoe UI', Arial, sans-serif" }};
            line-height: 1.48;
            font-size: 13.5px;
        }
        .sheet {
            max-width: 794px;
            margin: 0 auto;
            background: #ffffff;
            padding: 40px 44px;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        }
        a { color: {{ ($cv['template'] ?? 'modern') === 'classic' ? '#002d6e' : (($cv['template'] ?? 'modern') === 'executive' ? '#b45309' : '#1769e8') }}; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .header-classic { text-align: center; margin-bottom: 14px; }
        .header-classic h1 { margin: 0; font-size: 24px; text-transform: uppercase; letter-spacing: 0.04em; color: #111; }
        .header-modern { border-left: 4px solid #1769e8; background: #f4f8ff; padding: 18px 22px; border-radius: 8px; margin-bottom: 20px; }
        .header-modern h1 { margin: 0; font-size: 24px; color: #0f172a; }
        .header-executive { background: #0f172a; color: #ffffff; padding: 22px 26px; border-radius: 8px; margin-bottom: 20px; }
        .header-executive h1 { margin: 0; font-size: 24px; text-transform: uppercase; letter-spacing: 0.06em; color: #ffffff; }
        .header-executive a { color: #fcd34d; }
        .section-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: {{ ($cv['template'] ?? 'modern') === 'classic' ? '#111111' : (($cv['template'] ?? 'modern') === 'executive' ? '#0f172a' : '#1769e8') }};
            border-bottom: 1px solid {{ ($cv['template'] ?? 'modern') === 'classic' ? '#111111' : '#cbd5e1' }};
            padding-bottom: 3px;
            margin: 16px 0 8px;
        }
        .row-head { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; }
        .muted { color: #64748b; font-size: 12px; }
        ul { margin: 4px 0 8px 18px; padding: 0; }
        li { margin-bottom: 2px; }
        .skills-table { width: 100%; border-collapse: collapse; }
        .skills-table td { padding: 2px 0; vertical-align: top; }
        .skills-table td:first-child { width: 140px; font-weight: 700; padding-right: 12px; }
        @media print {
            body { background: #ffffff; padding: 0; }
            .sheet { box-shadow: none; padding: 0.4in 0.5in; max-width: 100%; }
        }
    </style>
</head>
<body>
@php
    $tpl = $cv['template'] ?? 'modern';
    $contacts = array_filter([$cv['phone'] ?? '', $cv['email'] ?? '', $cv['address'] ?? '']);
    $links = array_filter([
        !empty($cv['github_url']) ? ['label' => 'GitHub', 'url' => $cv['github_url']] : null,
        !empty($cv['linkedin_url']) ? ['label' => 'LinkedIn', 'url' => $cv['linkedin_url']] : null,
        !empty($cv['portfolio_url']) ? ['label' => 'Portfolio', 'url' => $cv['portfolio_url']] : null,
    ]);
    $headerClass = $tpl === 'classic' ? 'header-classic' : ($tpl === 'executive' ? 'header-executive' : 'header-modern');
@endphp
<div class="sheet">
    <div class="{{ $headerClass }}">
        <h1>{{ $cv['full_name'] ?? 'Candidate' }}</h1>
        @if (!empty($cv['headline']))
            <div style="margin-top:4px;font-weight:600;color:{{ $tpl === 'executive' ? '#fcd34d' : ($tpl === 'modern' ? '#1769e8' : '#334155') }};">
                {{ $cv['headline'] }}
            </div>
        @endif
        @if (!empty($contacts))
            <div style="margin-top:8px;font-size:12px;color:{{ $tpl === 'executive' ? '#cbd5e1' : '#475569' }};">
                {{ implode(' | ', $contacts) }}
            </div>
        @endif
        @if (!empty($links))
            <div style="margin-top:4px;font-size:12px;">
                @foreach ($links as $i => $lnk)
                    @if ($i > 0) <span style="margin:0 6px;color:#94a3b8;">|</span> @endif
                    <a href="{{ str_starts_with($lnk['url'], 'http') ? $lnk['url'] : 'https://' . $lnk['url'] }}" target="_blank" rel="noopener">{{ $lnk['label'] }}</a>
                @endforeach
            </div>
        @endif
    </div>

    @if (!empty($cv['summary']))
        <div class="section-title">Professional Summary</div>
        <p style="margin:0;white-space:pre-line;">{{ $cv['summary'] }}</p>
    @endif

    @if (!empty($cv['skills']))
        <div class="section-title">Technical Skills</div>
        @php
            $skillLines = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $cv['skills']))));
            $hasCat = collect($skillLines)->contains(fn ($l) => str_contains($l, ':'));
        @endphp
        @if ($hasCat)
            <table class="skills-table">
                @foreach ($skillLines as $line)
                    @if (str_contains($line, ':'))
                        @php [$cat, $vals] = explode(':', $line, 2); @endphp
                        <tr><td>{{ trim($cat) }}</td><td>{{ trim($vals) }}</td></tr>
                    @else
                        <tr><td colspan="2">{{ $line }}</td></tr>
                    @endif
                @endforeach
            </table>
        @else
            <p style="margin:0;">{{ $cv['skills'] }}</p>
        @endif
    @endif

    @if (!empty($cv['experience']))
        <div class="section-title">Professional Experience</div>
        @foreach ($cv['experience'] as $exp)
            <div style="margin-bottom:10px;">
                <div class="row-head">
                    <strong>{{ collect([$exp['role'] ?? '', $exp['company'] ?? ''])->filter()->implode(', ') ?: 'Role' }}</strong>
                    @if (!empty($exp['period'])) <span class="muted"><em>{{ $exp['period'] }}</em></span> @endif
                </div>
                @if (!empty($exp['description']))
                    <ul>
                        @foreach (array_filter(array_map(fn ($l) => trim(ltrim($l, "-–•* \t")), preg_split('/\r?\n/', (string) $exp['description']))) as $bullet)
                            <li>{{ $bullet }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endforeach
    @endif

    @if (!empty($cv['projects']))
        <div class="section-title">Projects</div>
        @foreach ($cv['projects'] as $proj)
            <div style="margin-bottom:10px;">
                <div class="row-head">
                    <div>
                        <strong>{{ $proj['name'] ?? 'Project' }}</strong>
                        @if (!empty($proj['subtitle'])) <span class="muted"><em> — {{ $proj['subtitle'] }}</em></span> @endif
                    </div>
                    @if (!empty($proj['url']))
                        <a href="{{ str_starts_with($proj['url'], 'http') ? $proj['url'] : 'https://' . $proj['url'] }}" target="_blank" rel="noopener" style="font-size:12px;">
                            {{ $proj['url_label'] ?: 'Live Link' }}
                        </a>
                    @endif
                </div>
                @if (!empty($proj['description']))
                    <ul>
                        @foreach (array_filter(array_map(fn ($l) => trim(ltrim($l, "-–•* \t")), preg_split('/\r?\n/', (string) $proj['description']))) as $bullet)
                            <li>{{ $bullet }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endforeach
    @endif

    @if (!empty($cv['education']))
        <div class="section-title">Education</div>
        @foreach ($cv['education'] as $edu)
            <div style="margin-bottom:8px;">
                <div class="row-head">
                    <strong>{{ $edu['degree'] ?? 'Degree' }}</strong>
                    @if (!empty($edu['year'])) <span class="muted">{{ $edu['year'] }}</span> @endif
                </div>
                @if (!empty($edu['institution']) || !empty($edu['result']))
                    <div class="row-head">
                        <span>{{ $edu['institution'] ?? '' }}</span>
                        @if (!empty($edu['result'])) <span class="muted"><strong>{{ $edu['result'] }}</strong></span> @endif
                    </div>
                @endif
            </div>
        @endforeach
    @endif

    @if (!empty($cv['languages']))
        <div class="section-title">Languages</div>
        <p style="margin:0;">{{ $cv['languages'] }}</p>
    @endif
</div>
</body>
</html>
