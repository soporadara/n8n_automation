<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $docTitle }} — kiuQ Official Editorial Doc</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=4">
    @if(!empty($metaDescription))
        <meta name="description" content="{{ $metaDescription }}" />
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Manrope:wght@600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet" />
    @php
        $meta = is_array($blogMeta ?? null) ? $blogMeta : [];
        $blogRole = strtolower((string) ($meta['blog_role'] ?? 'support'));
        $category = strtoupper((string) ($meta['category'] ?? $draft->category ?? ($blogRole === 'pillar' ? 'PILLAR GUIDE' : 'SUPPORT GUIDE')));
        $pillarUrl = (string) ($meta['pillar_url'] ?? '');
        $wordCount = str_word_count(strip_tags((string) $renderedHtml));
        $readMin = (int) ($meta['reading_time_min'] ?? max(1, (int) round($wordCount / 210)));
        $imageSlots = is_array($meta['image_slots'] ?? null) ? $meta['image_slots'] : (is_array($meta['image_prompts'] ?? null) ? $meta['image_prompts'] : []);
        $primaryKeyword = (string) ($meta['primary_keyword'] ?? $meta['keyword'] ?? '');
        $secondaryKeywords = is_array($meta['secondary_keywords'] ?? null) ? $meta['secondary_keywords'] : [];
        $contentAngle = (string) ($meta['content_angle'] ?? '');
        // Clean out any unwanted inline links or hardcoded hosting-link lines for pure link-free editorial output
        $cleanBlogHtml = preg_replace('/<div[^>]*class="[^"]*hosting-link-line[^"]*"[^>]*>[\s\S]*?<\/div>/i', '', (string) $renderedHtml);
        $cleanBlogHtml = preg_replace('/<a\b[^>]*>(.*?)<\/a>/is', '$1', (string) $cleanBlogHtml);
    @endphp
    <style>
        :root {
            --forest: #12372a;
            --forest-mid: #1f5d45;
            --sage: #eef5f0;
            --amber: #d97706;
            --crimson: #b91c1c;
            --ink: #0f172a;
            --muted: #475569;
            --line: #dfe6e1;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; background: #f3f6f4; color: var(--ink); line-height: 1.75; padding-bottom: 72px; }
        h1, h2, h3, h4 { font-family: 'Space Grotesk', 'Manrope', sans-serif; letter-spacing: -0.024em; }

        .read-progress { position: fixed; top: 0; left: 0; right: 0; height: 4px; background: rgba(18,55,42,0.08); z-index: 90; }
        .read-progress-fill { height: 100%; width: 0%; background: linear-gradient(90deg, var(--forest) 0%, var(--amber) 60%, #dc2626 100%); transition: width 80ms linear; }

        .toolbar {
            position: sticky; top: 4px; z-index: 60;
            max-width: 980px; margin: 16px auto; padding: 10px 16px;
            background: rgba(255,255,255,0.95); backdrop-filter: blur(14px);
            border: 1px solid var(--line); border-radius: 14px;
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px;
            box-shadow: 0 12px 28px -18px rgba(15,23,42,0.22);
        }
        .btn {
            display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 9px;
            font-size: 12.5px; font-weight: 700; text-decoration: none; cursor: pointer;
            border: 1px solid #cbd5e1; background: #fff; color: var(--ink); transition: all 140ms;
        }
        .btn:hover { background: #f8fafc; border-color: #94a3b8; }
        .btn-forest { background: var(--forest); color: #fff; border-color: var(--forest); }
        .btn-forest:hover { background: var(--forest-mid); }
        .btn-docx { background: #1d4ed8; color: #fff; border-color: #1d4ed8; }
        .btn-amber { background: var(--amber); color: #fff; border-color: var(--amber); }

        .article-sheet {
            max-width: 980px; margin: 0 auto; background: #fff;
            border: 1px solid var(--line); border-radius: 18px; overflow: hidden;
            box-shadow: 0 24px 60px -30px rgba(15,23,42,0.18);
        }

        .art-hero {
            padding: 40px 56px 28px;
            background: radial-gradient(65% 80% at 100% 0%, var(--sage) 0%, transparent 60%), linear-gradient(180deg, #ffffff 0%, #f8fbf9 100%);
            border-bottom: 1px solid var(--line);
        }
        .eyebrow-row { display: flex; flex-wrap: wrap; align-items: center; gap: 9px; margin-bottom: 14px; }
        .role-pill {
            font-family: 'JetBrains Mono', monospace; font-size: 11px; font-weight: 800; letter-spacing: 0.08em;
            text-transform: uppercase; padding: 5px 11px; border-radius: 999px;
        }
        .role-pillar { background: var(--forest); color: #fbbf24; }
        .role-support { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
        .eyebrow {
            display: inline-flex; align-items: center; gap: 7px; padding: 4px 11px;
            border: 1px solid var(--forest); color: var(--forest); background: #fff;
            font-family: 'JetBrains Mono', monospace; font-size: 11px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase;
        }
        .eyebrow::before { content: ""; width: 6px; height: 6px; background: var(--amber); display: block; }
        .meta-chip { font-size: 12px; font-weight: 600; color: var(--muted); background: #f1f5f9; padding: 4px 10px; border-radius: 999px; }
        .art-hero h1 { font-size: clamp(28px, 3.6vw, 40px); line-height: 1.15; color: var(--ink); margin-bottom: 10px; }
        .art-lead { font-size: 15px; color: var(--muted); max-width: 820px; }

        .art-body-wrap { padding: 34px 56px 52px; }
        @media (max-width: 720px) { .art-hero, .art-body-wrap { padding: 24px 18px; } }

        /* Prose matching blog_template.docx exactly */
        .prose { font-size: 15.5px; color: #1e293b; }
        .prose h2 { font-size: 24px; color: var(--forest); margin: 34px 0 12px; padding-bottom: 7px; border-bottom: 2px solid var(--sage); }
        .prose h3 { font-size: 18px; color: var(--ink); margin: 22px 0 8px; }
        .prose p { margin-bottom: 15px; }
        .prose ul, .prose ol { margin: 10px 0 18px 22px; }
        .prose li { margin-bottom: 7px; }
        .prose a {
            color: #1d4ed8; font-weight: 700; text-decoration: underline;
            text-decoration-color: rgba(29,78,216,0.35); text-underline-offset: 3px;
        }
        .prose a:hover { color: var(--crimson); }
        .prose p.key-takeaway, .prose .callout-takeaway {
            background: #f8fbf9; border: 1px solid #c8ddd0; border-left: 4px solid var(--forest);
            padding: 13px 18px; border-radius: 10px; margin: 18px 0 22px; font-size: 14.5px; color: #0f172a;
        }
        .prose .callout-safety {
            background: #fef2f2; border: 1px solid #fecaca; border-left: 4px solid #dc2626;
            padding: 13px 18px; border-radius: 10px; margin: 18px 0 22px; font-size: 14.5px;
        }
        .prose table { width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 14px; border: 1px solid var(--line); }
        .prose th { background: var(--forest); color: #fff; text-align: left; padding: 10px 14px; }
        .prose td { padding: 10px 14px; border-bottom: 1px solid var(--line); }

        /* INLINE IMAGE SLOT (Matches blog_template.docx: Image + Hosting Link + Copyable AI Prompt) */
        .prose figure.blog-img-slot {
            margin: 22px 0 26px; border: 1.5px dashed #94a3b8; border-radius: 14px;
            background: #f8fafc; padding: 16px 18px;
        }
        .prose figure.blog-img-slot img {
            width: 100%; max-height: 390px; object-fit: contain; background: #fff;
            border-radius: 10px; border: 1px solid var(--line); margin-bottom: 10px;
        }
        .prose figure.blog-img-slot .hosting-link-line {
            font-family: 'JetBrains Mono', monospace; font-size: 12px; color: #1d4ed8;
            word-break: break-all; margin-bottom: 10px; padding: 6px 10px;
            background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px;
        }
        .prose figure.blog-img-slot .img-prompt-box {
            background: #fffbeb; border: 1px solid #fde68a; border-left: 4px solid var(--amber);
            border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #1e293b;
            display: flex; justify-content: space-between; align-items: flex-start; gap: 12px;
        }
        .copy-prompt-btn {
            flex-shrink: 0; background: var(--forest); color: #fff; border: 0;
            padding: 6px 11px; border-radius: 7px; font-size: 11.5px; font-weight: 700; cursor: pointer;
        }
        .copy-prompt-btn:hover { background: var(--forest-mid); }

        .cluster-panel {
            margin-top: 36px; padding: 20px 24px; border-radius: 14px;
            background: var(--sage); border: 1px solid #c8ddd0;
        }
        .cluster-panel h3 { font-size: 15px; color: var(--forest); margin-bottom: 10px; }
        .cluster-list { list-style: none; display: grid; gap: 7px; font-size: 13.5px; }

        @media print {
            body { background: #fff; padding: 0; }
            .toolbar, .read-progress, .copy-prompt-btn { display: none; }
            .article-sheet { border: none; box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="read-progress"><div id="rp-fill" class="read-progress-fill"></div></div>

    <div class="toolbar">
        <a href="{{ route('n8n.blogs') }}" class="btn">← Back to Blogs Hub</a>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" id="copy-wp-btn" onclick="copyCleanWpHtml()" class="btn btn-amber">📋 Copy Clean WordPress HTML</button>
            <button type="button" id="copy-doc-btn" onclick="copyFullDocHtml()" class="btn">📄 Copy Google Docs (with Prompts)</button>
            <a href="{{ route('n8n.drafts.docx', $draft) }}" class="btn btn-docx">⬇ Download .docx</a>
            <button type="button" onclick="window.print()" class="btn btn-forest">🖨 Print / PDF</button>
        </div>
    </div>

    <article class="article-sheet">
        <header class="art-hero">
            <div class="eyebrow-row">
                <span class="role-pill {{ $blogRole === 'pillar' ? 'role-pillar' : 'role-support' }}">
                    {{ $blogRole === 'pillar' ? '★ OFFICIAL PILLAR GUIDE' : '↳ SUPPORT CLUSTER ARTICLE' }}
                </span>
                <span class="eyebrow">{{ $category }}</span>
                <span class="meta-chip">{{ $readMin }} min read · {{ number_format($wordCount) }} words</span>
                <span class="meta-chip">{{ $draft->updated_at?->format('M d, Y') }}</span>
            </div>
            <h1>{{ $docTitle }}</h1>
            @if(!empty($metaDescription))
                <p class="art-lead">{{ $metaDescription }}</p>
            @endif
        </header>

        <div class="art-body-wrap">
            @if($primaryKeyword !== '' || !empty($secondaryKeywords) || $contentAngle !== '')
                <div style="margin-bottom:24px;padding:16px 20px;border-radius:12px;background:#f8fbf9;border:1px solid #c8ddd0;font-size:13px;">
                    <div style="font-family:'JetBrains Mono',monospace;font-size:10.5px;font-weight:800;letter-spacing:0.08em;text-transform:uppercase;color:var(--forest);margin-bottom:6px;">
                        Keyword &amp; Content Research Brief
                    </div>
                    @if($primaryKeyword !== '')
                        <div style="margin-bottom:4px;"><strong>Primary Keyword:</strong> {{ $primaryKeyword }}</div>
                    @endif
                    @if(!empty($secondaryKeywords))
                        <div style="margin-bottom:4px;"><strong>Related Keywords:</strong> {{ implode(' · ', array_slice($secondaryKeywords, 0, 6)) }}</div>
                    @endif
                    @if($contentAngle !== '')
                        <div><strong>Editorial Angle:</strong> {{ $contentAngle }}</div>
                    @endif
                </div>
            @endif

            <div id="wp-article-body" class="prose">
                {!! $cleanBlogHtml !!}
            </div>
        </div>
    </article>

    <script>
        window.addEventListener('scroll', () => {
            const h = document.documentElement.scrollHeight - window.innerHeight;
            const p = h > 0 ? Math.min(100, Math.max(0, (window.scrollY / h) * 100)) : 0;
            document.getElementById('rp-fill').style.width = p + '%';
        }, { passive: true });

        // Attach Copy Prompt buttons to every inline image slot
        document.querySelectorAll('.img-prompt-box').forEach((box) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'copy-prompt-btn';
            btn.textContent = 'Copy Prompt';
            btn.onclick = () => {
                const text = box.querySelector('.prompt-text')?.textContent?.trim() || box.textContent.replace('Copy Prompt', '').trim();
                navigator.clipboard.writeText(text).then(() => {
                    btn.textContent = '✓ Copied';
                    setTimeout(() => btn.textContent = 'Copy Prompt', 1800);
                });
            };
            box.appendChild(btn);
        });

        function copyCleanWpHtml() {
            const clone = document.getElementById('wp-article-body').cloneNode(true);
            // Strip editor prompt boxes & convert image slots cleanly to <img> + caption for WordPress publish
            clone.querySelectorAll('.img-prompt-box, .copy-prompt-btn').forEach(el => el.remove());
            navigator.clipboard.writeText(clone.innerHTML.trim()).then(() => {
                const b = document.getElementById('copy-wp-btn');
                b.textContent = '✓ Copied Clean WordPress HTML!';
                setTimeout(() => b.textContent = '📋 Copy Clean WordPress HTML', 2200);
            });
        }

        function copyFullDocHtml() {
            const el = document.getElementById('wp-article-body');
            navigator.clipboard.writeText(el.innerText.trim()).then(() => {
                const b = document.getElementById('copy-doc-btn');
                b.textContent = '✓ Copied for Google Docs!';
                setTimeout(() => b.textContent = '📄 Copy Google Docs (with Prompts)', 2200);
            });
        }
    </script>
</body>
</html>
