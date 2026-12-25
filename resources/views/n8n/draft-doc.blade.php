<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $docTitle }} — KIUQ Document</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Inter', 'Segoe UI', Roboto, sans-serif; background: #f1f5f9; color: #0f172a; line-height: 1.7; padding: 28px 16px 64px; }
        .toolbar { max-width: 820px; margin: 0 auto 18px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 10px; font-size: 12.5px; font-weight: 700; text-decoration: none; cursor: pointer; border: 1px solid #cbd5e1; background: #fff; color: #0f172a; }
        .btn-primary { background: #0f172a; color: #fff; border-color: #0f172a; }
        .btn-docx { background: #1d4ed8; color: #fff; border-color: #1d4ed8; }
        .sheet { max-width: 820px; margin: 0 auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 56px 60px; box-shadow: 0 20px 50px -24px rgba(15,23,42,0.16); }
        @media (max-width: 680px) { .sheet { padding: 28px 22px; } }
        .meta { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px; }
        .pill { background: #f1f5f9; color: #334155; padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        h1 { font-size: 28px; font-weight: 800; line-height: 1.25; margin-bottom: 12px; color: #0f172a; }
        .summary { background: #f8fafc; border-left: 4px solid #2563eb; padding: 12px 16px; border-radius: 8px; font-size: 13.5px; color: #334155; margin-bottom: 24px; }
        .doc-body { font-size: 15px; color: #1e293b; }
        .doc-body h2 { font-size: 20px; font-weight: 800; margin: 26px 0 10px; color: #0f172a; }
        .doc-body h3 { font-size: 16px; font-weight: 700; margin: 18px 0 8px; color: #0f172a; }
        .doc-body p { margin-bottom: 14px; }
        .doc-body ul, .doc-body ol { margin: 10px 0 16px 22px; }
        .doc-body li { margin-bottom: 6px; }
        @media print {
            body { background: #fff; padding: 0; }
            .toolbar { display: none; }
            .sheet { border: none; box-shadow: none; padding: 24px; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('n8n.digital', ['tab' => 'queue']) }}" class="btn">← Back to Review Queue</a>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <a href="{{ route('n8n.drafts.docx', $draft) }}" class="btn btn-docx">⬇ Download .docx (Word)</a>
            <button type="button" onclick="window.print()" class="btn btn-primary">Print / Save PDF</button>
        </div>
    </div>

    <article class="sheet">
        <div class="meta">
            <span class="pill">{{ $draft->platform ?: $draft->draft_type }}</span>
            <span class="pill">{{ $draft->status }}</span>
            <span class="pill">KIUQ.COM CO., LTD</span>
            <span class="pill">{{ $draft->created_at?->format('M d, Y H:i') }}</span>
        </div>

        <h1>{{ $docTitle }}</h1>

        @if($metaDescription)
            <div class="summary"><strong>SEO Meta Description:</strong> {{ $metaDescription }}</div>
        @endif

        <div class="doc-body">
            {!! $renderedHtml !!}
        </div>
    </article>
</body>
</html>
