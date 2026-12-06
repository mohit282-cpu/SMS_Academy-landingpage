<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SMS Academy' }} — Unified School Management Platform</title>
    <meta name="description" content="Write it once. It is everywhere. Admissions, teaching, Dual BS/AD attendance, CDC grading, and idempotent MySQL fee billing on one platform.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=JetBrains+Mono:wght@400;500;600&family=Noto+Sans+Devanagari:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    @stack('styles')
</head>
<body>
<div class="agy-nav-progress" id="agy-nav-progress" aria-hidden="true"></div>
<div class="agy-cursor-dot" id="agy-cursor-dot" aria-hidden="true"></div>
<div class="agy-cursor-ring" id="agy-cursor-ring" aria-hidden="true"></div>

<header class="navbar">
    <div class="container navbar-inner">
        <a href="{{ route('landing.home') }}" class="brand">
            <span class="brand-mark">SMS</span>
            <span>
                SMS Academy
                <span class="brand-sub">PHP • Laravel • MySQL</span>
            </span>
        </a>

        <nav class="nav-links" aria-label="Primary Navigation">
            <a href="{{ route('landing.home') }}">Home</a>
            <a href="{{ route('landing.features') }}">Modules</a>
            <a href="{{ route('landing.nepal') }}">Roles &amp; Nepal</a>
            <a href="{{ route('landing.pricing') }}">Pricing</a>
            <a href="{{ route('landing.faq') }}">FAQ</a>
        </nav>

        <div class="nav-actions">
            <a href="{{ route('landing.leads') }}" class="btn btn-glass">
                Inquiries ({{ $demoCount ?? 0 }})
            </a>
            <a href="{{ route('landing.demo') }}" class="btn btn-brand">Book a demo</a>
        </div>
    </div>
</header>

<main>
    @yield('content')
</main>

<footer class="footer" id="newsletter">
    <div class="container">
        <div class="footer-cols">
            <div>
                <div class="brand" style="margin-bottom: 10px;">
                    <span class="brand-mark">SMS</span>
                    <span>SMS Academy</span>
                </div>
                <p style="margin: 0; font-size: 0.86rem;">
                    Admissions, teaching, and administration on one PHP, Laravel, and MySQL platform.
                </p>
            </div>

            <div>
                <h4>Platform</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('landing.home') }}#platform">Unified Architecture</a></li>
                    <li><a href="{{ route('landing.features') }}">Feature Modules</a></li>
                    <li><a href="{{ route('landing.nepal') }}">7-Role RBAC Matrix</a></li>
                    <li><a href="{{ route('landing.pricing') }}">Deployment Plans</a></li>
                </ul>
            </div>

            <div>
                <h4>Operations</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('landing.leads') }}">Inquiries Console</a></li>
                    <li><a href="{{ route('landing.health') }}">System Health JSON</a></li>
                    <li><a href="https://github.com/mohit282-cpu/SMS_Laravel.git" target="_blank" rel="noopener">GitHub Repository</a></li>
                    <li><a href="{{ route('landing.faq') }}">Pre-Demo FAQ</a></li>
                </ul>
            </div>

            <div>
                <h4>Release Updates</h4>
                <div id="newsletter-feedback" class="alert" style="display:none;"></div>
                <form id="newsletter-form" action="{{ route('landing.newsletter') }}" method="POST" class="newsletter-form">
                    @csrf
                    <input type="email" name="email" required placeholder="admin@school.edu.np" aria-label="Email address">
                    <button type="submit" class="btn btn-brand">Join</button>
                </form>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} SMS Academy &bull; PHP, Laravel &amp; MySQL 8.0</span>
            <span>Dual BS/AD Engine &bull; Made for Nepali Institutions</span>
        </div>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const newsForm = document.getElementById('newsletter-form');
    const newsFeedback = document.getElementById('newsletter-feedback');
    if (newsForm) {
        newsForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            newsFeedback.style.display = 'none';
            try {
                const res = await fetch(newsForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: new FormData(newsForm)
                });
                const json = await res.json();
                newsFeedback.style.display = 'block';
                newsFeedback.className = res.ok ? 'alert alert-success' : 'alert alert-error';
                newsFeedback.textContent = json.message || 'Unable to subscribe.';
                if (res.ok) newsForm.reset();
            } catch {
                newsForm.submit();
            }
        });
    }
    // Scroll progress bar (antigravity.google .agy-nav-progress)
    const progressEl = document.getElementById('agy-nav-progress');
    if (progressEl) {
        const updateProgress = () => {
            const max = document.documentElement.scrollHeight - window.innerHeight;
            const ratio = max > 0 ? Math.min(1, Math.max(0, window.scrollY / max)) : 0;
            progressEl.style.transform = `scaleX(${ratio})`;
        };
        window.addEventListener('scroll', updateProgress, { passive: true });
        updateProgress();
    }

    // Trailing Gravity Cursor (antigravity.google CustomCursor)
    const dot = document.getElementById('agy-cursor-dot');
    const ring = document.getElementById('agy-cursor-ring');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const finePointer = window.matchMedia('(pointer: fine)').matches;

    if (dot && ring && finePointer && !reducedMotion) {
        let mx = -100, my = -100, rx = -100, ry = -100;
        let visible = false;

        window.addEventListener('mousemove', (e) => {
            mx = e.clientX;
            my = e.clientY;
            if (!visible) {
                visible = true;
                dot.style.opacity = '1';
                ring.style.opacity = '1';
            }
            dot.style.transform = `translate3d(${mx}px, ${my}px, 0)`;
        }, { passive: true });

        document.addEventListener('mouseleave', () => {
            visible = false;
            dot.style.opacity = '0';
            ring.style.opacity = '0';
        });

        const loopCursor = () => {
            rx += (mx - rx) * 0.16;
            ry += (my - ry) * 0.16;
            ring.style.transform = `translate3d(${rx}px, ${ry}px, 0)`;
            requestAnimationFrame(loopCursor);
        };
        requestAnimationFrame(loopCursor);

        document.querySelectorAll('a, button, .module-card, .pillar-card, .price-card').forEach(el => {
            el.addEventListener('mouseenter', () => ring.classList.add('is-hover'));
            el.addEventListener('mouseleave', () => ring.classList.remove('is-hover'));
        });
    }
});
</script>
@stack('scripts')
</body>
</html>
