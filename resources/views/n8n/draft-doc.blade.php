<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $docTitle }} — TYPHON Engineering Blog</title>
    @if(!empty($metaDescription))
        <meta name="description" content="{{ $metaDescription }}" />
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Manrope:wght@600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet" />
    @php
        $meta = is_array($blogMeta ?? null) ? $blogMeta : [];
        $category = strtoupper((string) ($meta['category'] ?? $draft->category ?? 'ENGINEERING GUIDE'));
        $featuredImg = (string) ($meta['featured_image'] ?? '');
        $wordCount = str_word_count(strip_tags((string) $renderedHtml));
        $readMin = (int) ($meta['reading_time_min'] ?? max(1, (int) round($wordCount / 210)));
        $takeaways = is_array($meta['key_takeaways'] ?? null) ? $meta['key_takeaways'] : [];
        $imgPrompts = is_array($meta['image_prompts'] ?? null) ? $meta['image_prompts'] : [];
        $faqs = is_array($meta['faqs'] ?? null) ? $meta['faqs'] : [];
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
        h1, h2, h3, h4 { font-family: 'Space Grotesk', 'Manrope', sans-serif; letter-spacing: -0.025em; }

        /* Reading Progress Bar (skidsteers.online inspired) */
        .read-progress { position: fixed; top: 0; left: 0; right: 0; height: 4px; background: rgba(18,55,42,0.08); z-index: 90; }
        .read-progress-fill { height: 100%; width: 0%; background: linear-gradient(90deg, var(--forest) 0%, var(--amber) 60%, #dc2626 100%); transition: width 80ms linear; }

        .toolbar {
            position: sticky; top: 4px; z-index: 60;
            max-width: 980px; margin: 16px auto; padding: 10px 16px;
            background: rgba(255,255,255,0.94); backdrop-filter: blur(14px);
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
            border: 1px solid var(--line); border-radius: 20px; overflow: hidden;
            box-shadow: 0 24px 60px -30px rgba(15,23,42,0.18);
        }

        /* Editorial Hero (kuvuo.net + groundripper.com style) */
        .art-hero {
            padding: 46px 56px 36px;
            background: radial-gradient(65% 80% at 100% 0%, var(--sage) 0%, transparent 60%), linear-gradient(180deg, #ffffff 0%, #f8fbf9 100%);
            border-bottom: 1px solid var(--line);
        }
        .eyebrow-row { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-bottom: 16px; }
        .eyebrow {
            display: inline-flex; align-items: center; gap: 8px; padding: 5px 12px;
            border: 1px solid var(--forest); color: var(--forest); background: #fff;
            font-family: 'JetBrains Mono', monospace; font-size: 11px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase;
        }
        .eyebrow::before { content: ""; width: 7px; height: 7px; background: var(--amber); display: block; }
        .meta-chip { font-size: 12px; font-weight: 600; color: var(--muted); background: #f1f5f9; padding: 4px 10px; border-radius: 999px; }
        .art-hero h1 { font-size: clamp(28px, 3.6vw, 42px); line-height: 1.12; color: var(--ink); margin-bottom: 14px; }
        .art-lead { font-size: 16px; color: var(--muted); max-width: 780px; }
        .featured-frame {
            margin-top: 28px; border-radius: 16px; overflow: hidden; border: 1px solid var(--line);
            background: #fff; max-height: 440px; display: flex; align-items: center; justify-content: center;
        }
        .featured-frame img { width: 100%; max-height: 440px; object-fit: contain; background: #f8faf9; }

        .art-body-wrap { padding: 40px 56px 52px; }
        @media (max-width: 720px) { .art-hero, .art-body-wrap { padding: 26px 20px; } }

        /* Key Takeaways Box */
        .takeaways-box {
            background: var(--sage); border: 1px solid #c8ddd0; border-left: 5px solid var(--forest);
            border-radius: 14px; padding: 22px 26px; margin-bottom: 32px;
        }
        .takeaways-box h2 { font-size: 17px; color: var(--forest); margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.04em; }
        .takeaways-box ul { margin-left: 18px; display: grid; gap: 7px; font-size: 14.5px; color: #1e293b; }

        /* Rich Article Prose */
        .prose { font-size: 15.5px; color: #1e293b; }
        .prose h2 { font-size: 24px; color: var(--forest); margin: 34px 0 12px; padding-bottom: 8px; border-bottom: 2px solid var(--sage); }
        .prose h3 { font-size: 18px; color: var(--ink); margin: 22px 0 8px; }
        .prose p { margin-bottom: 15px; }
        .prose ul, .prose ol { margin: 10px 0 18px 22px; }
        .prose li { margin-bottom: 7px; }
        /* Signature skidsteers.online highlighted internal product links */
        .prose a {
            color: var(--crimson); font-weight: 700; text-decoration: underline;
            text-decoration-color: rgba(185,28,28,0.4); text-underline-offset: 3px;
            background: rgba(185,28,28,0.07); padding: 2px 6px; border-radius: 5px;
        }
        .prose a:hover { background: rgba(185,28,28,0.16); color: #7f1d1d; }
        .prose table { width: 100%; border-collapse: collapse; margin: 22px 0; font-size: 14px; border: 1px solid var(--line); border-radius: 12px; overflow: hidden; }
        .prose th { background: var(--forest); color: #fff; text-align: left; padding: 11px 14px; font-family: 'Manrope', sans-serif; font-weight: 700; }
        .prose td { padding: 10px 14px; border-bottom: 1px solid var(--line); }
        .prose tr:nth-child(even) td { background: #f8fbf9; }
        .prose .callout-takeaway { background: #fffbeb; border: 1px solid #fde68a; border-left: 4px solid var(--amber); padding: 14px 18px; border-radius: 10px; margin: 20px 0; font-size: 14.5px; }
        .prose .callout-safety { background: #fef2f2; border: 1px solid #fecaca; border-left: 4px solid #dc2626; padding: 14px 18px; border-radius: 10px; margin: 20px 0; font-size: 14.5px; }
        .prose .product-cta-card {
            display: grid; grid-template-columns: 160px 1fr; gap: 20px; align-items: center;
            background: var(--sage); border: 1px solid #c8ddd0; border-radius: 16px; padding: 18px 22px; margin: 26px 0;
        }
        .prose .product-cta-card img { width: 160px; height: 120px; object-fit: contain; background: #fff; border-radius: 10px; padding: 6px; border: 1px solid var(--line); }
        @media (max-width: 640px) { .prose .product-cta-card { grid-template-columns: 1fr; } }

        /* Editorial Image Prompts Panel (for WordPress / Graphic Team) */
        .prompts-box {
            margin-top: 38px; padding: 22px 24px; border-radius: 14px;
            background: #f8fafc; border: 1px dashed #94a3b8;
        }
        .prompts-box h3 { font-size: 15px; color: var(--ink); margin-bottom: 12px; }
        .prompt-row { background: #fff; border: 1px solid var(--line); border-radius: 10px; padding: 12px 14px; margin-bottom: 9px; font-size: 13px; color: #334155; }
        .prompt-row strong { color: var(--forest); font-family: 'JetBrains Mono', monospace; font-size: 11.5px; text-transform: uppercase; }

        @media print {
            body { background: #fff; padding: 0; }
            .toolbar, .read-progress, .prompts-box { display: none; }
            .article-sheet { border: none; box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="read-progress"><div id="rp-fill" class="read-progress-fill"></div></div>

    <div class="toolbar">
        <a href="{{ route('n8n.blogs') }}" class="btn">← Back to Blogs Hub</a>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" id="copy-html-btn" onclick="copyWpHtml()" class="btn btn-amber">📋 Copy WordPress HTML</button>
            <a href="{{ route('n8n.drafts.docx', $draft) }}" class="btn btn-docx">⬇ Download .docx</a>
            <button type="button" onclick="window.print()" class="btn btn-forest">🖨 Print / PDF</button>
        </div>
    </div>

    <article class="article-sheet">
        <header class="art-hero">
            <div class="eyebrow-row">
                <span class="eyebrow">{{ $category }}</span>
                <span class="meta-chip">{{ $readMin }} min read · {{ number_format($wordCount) }} words</span>
                <span class="meta-chip">TYPHON Engineering Team</span>
                <span class="meta-chip">{{ $draft->updated_at?->format('M d, Y') }}</span>
            </div>
            <h1>{{ $docTitle }}</h1>
            @if(!empty($metaDescription))
                <p class="art-lead">{{ $metaDescription }}</p>
            @endif
            @if($featuredImg !== '')
                <div class="featured-frame">
                    <img src="{{ $featuredImg }}" alt="{{ $docTitle }}" />
                </div>
            @endif
        </header>

        <div class="art-body-wrap">
            @if(!empty($takeaways))
                <section class="takeaways-box">
                    <h2>Key Takeaways for Contractors</h2>
                    <ul>
                        @foreach($takeaways as $tk)
                            <li>{{ $tk }}</li>
                        @endforeach
                    </ul>
                </section>
            @endif

            <div id="wp-article-body" class="prose">
                {!! $renderedHtml !!}
            </div>

            @if(!empty($imgPrompts))
                <aside class="prompts-box">
                    <h3>📸 3 Attached Product Image Prompts (WordPress Media / Studio Pack)</h3>
                    @foreach($imgPrompts as $ip)
                        <div class="prompt-row">
                            <strong>{{ strtoupper((string) ($ip['slot'] ?? 'IMAGE')) }} @if(!empty($ip['sku'])) · SKU {{ $ip['sku'] }} @endif</strong><br />
                            {{ $ip['prompt'] ?? '' }}
                        </div>
                    @endforeach
                </aside>
            @endif
        </div>
    </article>

    <script>
        window.addEventListener('scroll', () => {
            const h = document.documentElement.scrollHeight - window.innerHeight;
            const p = h > 0 ? Math.min(100, Math.max(0, (window.scrollY / h) * 100)) : 0;
            document.getElementById('rp-fill').style.width = p + '%';
        }, { passive: true });

        function copyWpHtml() {
            const html = document.getElementById('wp-article-body').innerHTML.trim();
            navigator.clipboard.writeText(html).then(() => {
                const b = document.getElementById('copy-html-btn');
                b.textContent = '✓ Copied Ready-to-Post HTML!';
                setTimeout(() => b.textContent = '📋 Copy WordPress HTML', 2200);
            });
        }
    </script>
</body>
</html>
