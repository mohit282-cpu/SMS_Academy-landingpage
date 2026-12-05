<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Digital Nepal — Design System</title>
    <meta name="description" content="Token-driven UI guidance for Digital Nepal: consistency, accessibility, fast delivery.">
    @vite('resources/css/digital-nepal.css')
    <style>
        body { font-family: var(--dn-font-family-primary); }
        .dn-demo-grid { display: grid; gap: var(--dn-space-8); }
        @media (min-width: 768px) {
            .dn-demo-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        .dn-demo-card { border: var(--dn-btn-border-width) solid var(--dn-color-border-default); border-radius: var(--dn-radius-sm); padding: var(--dn-space-6); background: var(--dn-color-surface-muted); box-shadow: var(--dn-shadow-1); }
        .dn-demo-card h3 { margin: 0 0 var(--dn-space-4); font-size: var(--dn-font-size-lg); color: var(--dn-color-text-primary); }
        .dn-demo-card p { margin: 0 0 var(--dn-space-4); font-size: var(--dn-font-size-sm); color: var(--dn-color-text-tertiary); }
        .dn-state-row { display: flex; flex-wrap: wrap; gap: var(--dn-space-3); align-items: center; }
        .dn-token-swatch { display: inline-flex; align-items: center; gap: var(--dn-space-3); padding: var(--dn-space-3); border: var(--dn-btn-border-width) solid var(--dn-color-border-default); border-radius: var(--dn-radius-sm); background: var(--dn-color-surface-muted); font-family: var(--dn-font-family-primary); font-size: var(--dn-font-size-sm); }
        .dn-token-color { width: 20px; height: 20px; border-radius: 50%; display: inline-block; }
        .dn-token-value { font-size: var(--dn-font-size-xs); color: var(--dn-color-text-tertiary); font-family: ui-monospace, SFMono-Regular, monospace; }
        .dn-notes { font-size: var(--dn-font-size-sm); color: var(--dn-color-text-tertiary); border-top: var(--dn-btn-border-width) solid var(--dn-color-border-default); padding-top: var(--dn-space-4); margin-top: var(--dn-space-4); }
    </style>
</head>
<body class="dn-text-primary">

<nav class="dn-nav" aria-label="Primary">
    <a href="{{ route('landing.home') }}" class="dn-nav__link">← SMS Academy</a>
    <a href="{{ route('landing.digital-nepal') }}" class="dn-nav__link dn-nav__link--active" aria-current="page">Digital Nepal Design System</a>
</nav>

<main class="dn-container dn-section">
    <header class="dn-space-8" style="margin-bottom:var(--dn-space-8);">
        <h1 class="dn-text-4xl" style="margin:0 0 var(--dn-space-4); letter-spacing:-0.02em;">Digital Nepal</h1>
        <p class="dn-text-xl dn-text-tertiary" style="margin:0 0 var(--dn-space-6); max-width:64ch;">
            Token-driven UI guidance optimized for consistency, accessibility, and fast delivery across the content site.
        </p>
        <a href="https://edigitalnepal.com/" target="_blank" rel="noopener" class="dn-btn dn-btn--secondary dn-btn--sm">Brand site &rarr;</a>
    </header>

    <!-- Tokens -->
    <section class="dn-demo-card dn-space-6">
        <h2 class="dn-text-3xl" style="margin:0 0 var(--dn-space-6);">Design tokens</h2>
        <p class="dn-text-sm dn-text-tertiary" style="margin-bottom:var(--dn-space-6);">Every value below is a semantic CSS custom property (&mdash;--dn-&mdash;). Components consume tokens, never raw hex values.</p>

        <div class="dn-demo-grid">
            <div class="dn-space-4">
                <h3 class="dn-text-sm dn-text-secondary" style="text-transform:uppercase; letter-spacing:0.08em; margin-bottom:var(--dn-space-3);">Typography</h3>
                <div class="dn-token-swatch" style="--v:var(--dn-color-text-primary);"><span class="dn-token-color" style="background:var(--dn-color-text-primary);"></span>primary <span class="dn-token-value">#0c1526</span></div>
                <div class="dn-token-swatch" style="--v:var(--dn-color-text-secondary);"><span class="dn-token-color" style="background:var(--dn-color-text-secondary);"></span>secondary <span class="dn-token-value">#f2f6fc</span></div>
                <div class="dn-token-swatch" style="--v:var(--dn-color-text-tertiary);"><span class="dn-token-color" style="background:var(--dn-color-text-tertiary);"></span>tertiary <span class="dn-token-value">#a9b8ce</span></div>
                <div class="dn-token-swatch" style="--v:var(--dn-color-text-inverse);"><span class="dn-token-color" style="background:var(--dn-color-text-inverse);"></span>inverse <span class="dn-token-value">#45526b</span></div>
            </div>
            <div class="dn-space-4">
                <h3 class="dn-text-sm dn-text-secondary" style="text-transform:uppercase; letter-spacing:0.08em; margin-bottom:var(--dn-space-3);">Color &mdash; surface</h3>
                <div class="dn-token-swatch"><span class="dn-token-color" style="background:var(--dn-color-surface-base);"></span>surface.base <span class="dn-token-value">#000000</span></div>
                <div class="dn-token-swatch"><span class="dn-token-color" style="background:var(--dn-color-surface-muted);"></span>surface.muted <span class="dn-token-value">#ffffff</span></div>
                <div class="dn-token-swatch"><span class="dn-token-color" style="background:var(--dn-color-surface-raised);"></span>surface.raised <span class="dn-token-value">oklab(...)</span></div>
                <div class="dn-token-swatch"><span class="dn-token-color" style="background:var(--dn-color-surface-strong);"></span>surface.strong <span class="dn-token-value">oklch(...)</span></div>
            </div>
            <div class="dn-space-4">
                <h3 class="dn-text-sm dn-text-secondary" style="text-transform:uppercase; letter-spacing:0.08em; margin-bottom:var(--dn-space-3);">Color &mdash; border</h3>
                <div class="dn-token-swatch"><span class="dn-token-color" style="background:var(--dn-color-border-default);"></span>border.default <span class="dn-token-value">#e3e8ef</span></div>
                <div class="dn-token-swatch"><span class="dn-token-color" style="background:var(--dn-color-border-muted);"></span>border.muted <span class="dn-token-value">oklch(...)</span></div>
            </div>
            <div class="dn-space-4">
                <h3 class="dn-text-sm dn-text-secondary" style="text-transform:uppercase; letter-spacing:0.08em; margin-bottom:var(--dn-space-3);">Spacing</h3>
                <div class="dn-token-swatch"><span style="display:inline-block;width:20px;height:4px;background:var(--dn-color-text-primary);"></span>space.1 <span class="dn-token-value">4px</span></div>
                <div class="dn-token-swatch"><span style="display:inline-block;width:20px;height:6px;background:var(--dn-color-text-primary);"></span>space.2 <span class="dn-token-value">6px</span></div>
                <div class="dn-token-swatch"><span style="display:inline-block;width:20px;height:8px;background:var(--dn-color-text-primary);"></span>space.3 <span class="dn-token-value">8px</span></div>
                <div class="dn-token-swatch"><span style="display:inline-block;width:20px;height:10px;background:var(--dn-color-text-primary);"></span>space.4 <span class="dn-token-value">10px</span></div>
                <div class="dn-token-swatch"><span style="display:inline-block;width:20px;height:12px;background:var(--dn-color-text-primary);"></span>space.5 <span class="dn-token-value">12px</span></div>
                <div class="dn-token-swatch"><span style="display:inline-block;width:20px;height:14px;background:var(--dn-color-text-primary);"></span>space.6 <span class="dn-token-value">14px</span></div>
                <div class="dn-token-swatch"><span style="display:inline-block;width:20px;height:14.4px;background:var(--dn-color-text-primary);"></span>space.7 <span class="dn-token-value">14.4px</span></div>
                <div class="dn-token-swatch"><span style="display:inline-block;width:20px;height:16px;background:var(--dn-color-text-primary);"></span>space.8 <span class="dn-token-value">16px</span></div>
            </div>
            <div class="dn-space-4">
                <h3 class="dn-text-sm dn-text-secondary" style="text-transform:uppercase; letter-spacing:0.08em; margin-bottom:var(--dn-space-3);">Radius</h3>
                <div class="dn-token-swatch"><span style="display:inline-block;width:24px;height:24px;background:var(--dn-color-text-primary);border-radius:12px;"></span>radius.xs <span class="dn-token-value">12px</span></div>
                <div class="dn-token-swatch"><span style="display:inline-block;width:24px;height:24px;background:var(--dn-color-text-primary);border-radius:14px;"></span>radius.sm <span class="dn-token-value">14px</span></div>
                <div class="dn-token-swatch"><span style="display:inline-block;width:24px;height:24px;background:var(--dn-color-text-primary);border-radius:16px;"></span>radius.md <span class="dn-token-value">16px</span></div>
                <div class="dn-token-swatch"><span style="display:inline-block;width:24px;height:24px;background:var(--dn-color-text-primary);border-radius:9999px;"></span>radius.lg <span class="dn-token-value">9999px</span></div>
            </div>
            <div class="dn-space-4">
                <h3 class="dn-text-sm dn-text-secondary" style="text-transform:uppercase; letter-spacing:0.08em; margin-bottom:var(--dn-space-3);">Motion</h3>
                <div class="dn-token-swatch"><span class="dn-token-value">instant</span> <span style="font-family:ui-monospace,monospace;font-size:var(--dn-font-size-xs);">200ms</span></div>
                <div class="dn-token-swatch"><span class="dn-token-value">fast</span> <span style="font-family:ui-monospace,monospace;font-size:var(--dn-font-size-xs);">220ms</span></div>
                <div class="dn-token-swatch"><span class="dn-token-value">normal</span> <span style="font-family:ui-monospace,monospace;font-size:var(--dn-font-size-xs);">250ms</span></div>
                <div class="dn-token-swatch"><span class="dn-token-value">slow</span> <span style="font-family:ui-monospace,monospace;font-size:var(--dn-font-size-xs);">300ms</span></div>
                <div class="dn-token-swatch"><span class="dn-token-value">slower</span> <span style="font-family:ui-monospace,monospace;font-size:var(--dn-font-size-xs);">400ms</span></div>
                <div class="dn-token-swatch"><span class="dn-token-value">step6</span> <span style="font-family:ui-monospace,monospace;font-size:var(--dn-font-size-xs);">450ms</span></div>
            </div>
        </div>
    </section>

    <!-- Buttons -->
    <section class="dn-demo-card dn-space-6">
        <h2 class="dn-text-3xl" style="margin:0 0 var(--dn-space-6);">Buttons</h2>
        <p class="dn-text-sm dn-text-tertiary" style="margin-bottom:var(--dn-space-6);">Min touch target 44px. States: default &middot; hover &middot; focus-visible &middot; active &middot; disabled &middot; loading &middot; error.</p>

        <div class="dn-state-row" style="margin-bottom:var(--dn-space-6);">
            <button class="dn-btn dn-btn--primary">Primary</button>
            <button class="dn-btn dn-btn--secondary">Secondary</button>
            <button class="dn-btn dn-btn--ghost">Ghost</button>
            <button class="dn-btn dn-btn--primary dn-btn--sm">Primary sm</button>
            <button class="dn-btn dn-btn--primary dn-btn--lg">Primary lg</button>
        </div>

        <div class="dn-state-row" style="margin-bottom:var(--dn-space-6);">
            <button class="dn-btn dn-btn--primary" disabled>Disabled</button>
            <button class="dn-btn dn-btn--primary loading">Loading</button>
            <button class="dn-btn dn-btn--primary error">Error</button>
            <button class="dn-btn dn-btn--secondary error">Error secondary</button>
            <button class="dn-btn dn-btn--ghost error">Error ghost</button>
        </div>

        <div class="dn-notes">
            <strong>Keyboard:</strong> Enter/Space activates. <strong>Pointer:</strong> hover &amp; active states. <strong>Touch:</strong> 44px min hit target, touch-action: manipulation, no tap delay. <strong>Focus-visible:</strong> 3px ring, 2px offset.
        </div>
    </section>

    <!-- Links -->
    <section class="dn-demo-card dn-space-6">
        <h2 class="dn-text-3xl" style="margin:0 0 var(--dn-space-6);">Links</h2>
        <p class="dn-text-sm dn-text-tertiary" style="margin-bottom:var(--dn-space-4);">Standard</p>
        <a href="#" class="dn-link">Standard link</a>
        <p class="dn-text-sm dn-text-tertiary dn-space-4" style="margin:0 0 var(--dn-space-4);">Inline</p>
        <a href="#" class="dn-link--inline">Inline link</a>
        <p class="dn-text-sm dn-text-tertiary dn-space-4" style="margin:0 0 var(--dn-space-4);">Disabled</p>
        <a href="#" class="dn-link" disabled style="pointer-events:none;color:var(--dn-color-text-tertiary);text-decoration:none;">Disabled link</a>
        <div class="dn-notes">
            <strong>Keyboard:</strong> Tab focusable, Enter activates. <strong>Focus-visible:</strong> visible ring (never hidden). Contrast checked against WCAG 2.2 AA.
        </div>
    </section>

    <!-- Cards -->
    <section class="dn-demo-card dn-space-6">
        <h2 class="dn-text-3xl" style="margin:0 0 var(--dn-space-6);">Cards</h2>
        <div class="dn-demo-grid">
            <div class="dn-card">
                <div class="dn-card__body">
                    <h3 style="margin:0 0 var(--dn-space-2);font-size:var(--dn-font-size-lg);">Default card</h3>
                    <p class="dn-text-sm dn-text-tertiary" style="margin:0;">Content-first card using surface-muted + border-default + shadow-1.</p>
                </div>
            </div>
            <div class="dn-card dn-card--raised">
                <div class="dn-card__body">
                    <h3 style="margin:0 0 var(--dn-space-2);font-size:var(--dn-font-size-lg);">Raised card</h3>
                    <p class="dn-text-sm dn-text-tertiary" style="margin:0;">Uses shadow-2 on default, shadow-3 on hover.</p>
                </div>
            </div>
            <div class="dn-card dn-card--empty">
                <div style="font-size:var(--dn-font-size-sm);color:var(--dn-color-text-tertiary);">Empty state</div>
                <p class="dn-text-xs dn-text-tertiary" style="margin:var(--dn-space-2) 0 0;">No content available.</p>
            </div>
        </div>
        <div class="dn-notes" style="margin-top:var(--dn-space-6);">
            <strong>Long content:</strong> cards grow vertically; use dn-overflow-wrap for long unbroken strings. <strong>Empty state:</strong> dn-card--empty centers placeholder content.
        </div>
    </section>

    <!-- Lists -->
    <section class="dn-demo-card dn-space-6">
        <h2 class="dn-text-3xl" style="margin:0 0 var(--dn-space-6);">Lists</h2>
        <ul class="dn-list">
            <li class="dn-list__item">Default list item &middot; hover raises surface</li>
            <li class="dn-list__item" disabled>Disabled item (pointer-events none)</li>
            <li class="dn-list__item error">Error item (border uses surface.strong)</li>
        </ul>
        <ul class="dn-list dn-list--spaced" style="margin-top:var(--dn-space-4);">
            <li class="dn-list__item">Spaced list item</li>
            <li class="dn-list__item">Uses space.5 gap</li>
        </ul>
        <div class="dn-notes" style="margin-top:var(--dn-space-4);">
            <strong>Keyboard:</strong> items are focusable. <strong>Overflow:</strong> long text wraps; no horizontal scroll.
        </div>
    </section>

    <!-- Navigation -->
    <section class="dn-demo-card dn-space-6">
        <h2 class="dn-text-3xl" style="margin:0 0 var(--dn-space-6);">Navigation</h2>
        <nav class="dn-nav">
            <a href="#" class="dn-nav__link">Home</a>
            <a href="#" class="dn-nav__link dn-nav__link--active" aria-current="page">Content</a>
            <a href="#" class="dn-nav__link">About</a>
            <a href="#" class="dn-nav__link" disabled>Disabled</a>
        </nav>
        <div class="dn-notes" style="margin-top:var(--dn-space-4);">
            <strong>Responsive:</strong> on narrow viewports nav collapses to horizontal scroll (dn-nav--overflow). <strong>Focus-visible:</strong> ring on every link.
        </div>
    </section>

    <!-- Badges & forms -->
    <section class="dn-demo-card dn-space-6">
        <h2 class="dn-text-3xl" style="margin:0 0 var(--dn-space-6);">Badges &amp; form controls</h2>
        <div class="dn-state-row" style="margin-bottom:var(--dn-space-6); flex-wrap:wrap;">
            <span class="dn-badge dn-badge--default">Default</span>
            <span class="dn-badge dn-badge--strong">Strong</span>
        </div>
        <div class="dn-space-3">
            <label class="dn-label" for="dn-email">Email</label>
            <input type="email" id="dn-email" class="dn-input" placeholder="name@example.com">
        </div>
        <div class="dn-space-3" style="margin-top:var(--dn-space-4);">
            <label class="dn-label" for="dn-email-error">Error input</label>
            <input type="email" id="dn-email-error" class="dn-input error" placeholder="invalid@example.com">
        </div>
        <div class="dn-space-3" style="margin-top:var(--dn-space-4);">
            <label class="dn-label" for="dn-email-disabled">Disabled input</label>
            <input type="email" id="dn-email-disabled" class="dn-input" disabled placeholder="disabled@example.com">
        </div>
        <div class="dn-notes" style="margin-top:var(--dn-space-4);">
            <strong>Focus:</strong> input shows 3px focus ring using color.text.primary. <strong>Disabled:</strong> surface-raised background, text-tertiary, not-allowed cursor.
        </div>
    </section>

    <!-- Accessibility + QA -->
    <section class="dn-demo-card dn-space-6" style="background:var(--dn-color-surface-raised);">
        <h2 class="dn-text-3xl" style="margin:0 0 var(--dn-space-4);">Accessibility &amp; QA</h2>
        <ul class="dn-list dn-list--spaced">
            <li class="dn-list__item">WCAG 2.2 AA target &middot; contrast constraints enforced</li>
            <li class="dn-list__item">Keyboard-first interactions &middot; focus-visible rules required</li>
            <li class="dn-list__item">No hidden focus indicators &middot; no low-contrast text</li>
            <li class="dn-list__item">44px min touch target &middot; touch-action: manipulation</li>
            <li class="dn-list__item">Reduced-motion media query respected</li>
            <li class="dn-list__item">Every component: default, hover, focus-visible, active, disabled, loading, error states</li>
        </ul>
    </section>

</main>

</body>
</html>
