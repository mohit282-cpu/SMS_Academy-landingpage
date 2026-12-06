<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? ($site['brand_name'] ?? 'SMS Academy') }} — {{ $site['brand_tagline'] ?? 'School Management Software' }}</title>
    <meta name="description" content="Admissions, daily attendance, fee billing, report cards, and parent updates connected in one place for Nepali schools and colleges.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=JetBrains+Mono:wght@400;500;600&family=Noto+Sans+Devanagari:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    @stack('styles')
</head>
<body>

<!-- Rich Ambient Background for Real Optical Liquid Glass Refraction -->
<div class="ambient-canvas" aria-hidden="true">
    <div class="ambient-orb ambient-orb-1"></div>
    <div class="ambient-orb ambient-orb-2"></div>
    <div class="ambient-orb ambient-orb-3"></div>
    <svg class="ambient-botanical-svg" viewBox="0 0 1440 900" fill="none" preserveAspectRatio="xMidYMid slice">
        <path d="M-80 260 C 260 120, 480 420, 860 210 S 1340 310, 1520 140" stroke="#1E5F63" stroke-width="1.5" stroke-dasharray="8 8" stroke-linecap="round"/>
        <path d="M-40 680 C 310 520, 620 790, 980 580 S 1360 660, 1540 500" stroke="#B84323" stroke-width="1.4" stroke-linecap="round"/>
        <circle cx="1180" cy="220" r="160" stroke="#1C383B" stroke-width="1" stroke-dasharray="4 10"/>
        <circle cx="240" cy="580" r="210" stroke="#B84323" stroke-width="1" stroke-dasharray="6 12"/>
    </svg>
</div>

<!-- Optical Toroidal Lens Refraction SVG Filters (matching SMS_Laravel) -->
<svg width="0" height="0" style="position:absolute;pointer-events:none;opacity:0;" aria-hidden="true">
    <defs>
        <filter id="sms-liquid-glass-lens" x="-5%" y="-5%" width="110%" height="110%" color-interpolation-filters="sRGB">
            <feImage id="sms-glass-refraction-map" x="0" y="0" width="100%" height="100%" preserveAspectRatio="none" result="lensMap" />
            <feGaussianBlur in="SourceGraphic" stdDeviation="0.4" result="blurred" />
            <feDisplacementMap in="blurred" in2="lensMap" scale="24" xChannelSelector="R" yChannelSelector="G" result="refracted" />
        </filter>
        <filter id="sms-liquid-glass-pill-lens" x="-8%" y="-8%" width="116%" height="116%" color-interpolation-filters="sRGB">
            <feImage id="sms-glass-pill-refraction-map" x="0" y="0" width="100%" height="100%" preserveAspectRatio="none" result="pillMap" />
            <feGaussianBlur in="SourceGraphic" stdDeviation="0.25" result="pillBlur" />
            <feDisplacementMap in="pillBlur" in2="pillMap" scale="32" xChannelSelector="R" yChannelSelector="G" result="pillRefracted" />
        </filter>
        <filter id="sms-liquid-glass-card-lens" x="-4%" y="-4%" width="108%" height="108%" color-interpolation-filters="sRGB">
            <feImage id="sms-glass-card-refraction-map" x="0" y="0" width="100%" height="100%" preserveAspectRatio="none" result="cardMap" />
            <feGaussianBlur in="SourceGraphic" stdDeviation="0.35" result="cardBlur" />
            <feDisplacementMap in="cardBlur" in2="cardMap" scale="16" xChannelSelector="R" yChannelSelector="G" result="cardRefracted" />
        </filter>
    </defs>
</svg>

<div class="agy-nav-progress" id="agy-nav-progress" aria-hidden="true"></div>

<!-- DESKTOP LIQUID GLASS NAVBAR (>= 981px) -->
<header class="desktop-navbar">
    <div class="desktop-navbar-inner">
        <a href="{{ route('landing.home') }}" class="brand">
            <span class="brand-mark">{{ $site['brand_mark'] ?? 'S' }}</span>
            <span>
                {{ $site['brand_name'] ?? 'SMS Academy' }}
                <span class="brand-sub">{{ $site['brand_tagline'] ?? 'School Management Software' }}</span>
            </span>
        </a>

        <nav class="nav-links" aria-label="Desktop Navigation">
            <a href="{{ route('landing.home') }}" class="{{ request()->routeIs('landing.home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('landing.features') }}" class="{{ request()->routeIs('landing.features') ? 'active' : '' }}">Features</a>
            <a href="{{ route('landing.nepal') }}" class="{{ request()->routeIs('landing.nepal') ? 'active' : '' }}">Roles &amp; Nepal</a>
            <a href="{{ route('landing.pricing') }}" class="{{ request()->routeIs('landing.pricing') ? 'active' : '' }}">Pricing</a>
            <a href="{{ route('landing.faq') }}" class="{{ request()->routeIs('landing.faq') ? 'active' : '' }}">FAQ</a>
        </nav>

        <div class="nav-actions">
            <a href="{{ route('landing.demo') }}" class="btn btn-brand">{{ $site['nav_cta_label'] ?? 'Book a Demo' }}</a>
        </div>
    </div>
</header>

<!-- SEPARATE MOBILE TOP BAR (<= 980px) -->
<header class="mobile-topbar">
    <a href="{{ route('landing.home') }}" class="brand">
        <span class="brand-mark">{{ $site['brand_mark'] ?? 'S' }}</span>
        <span>{{ $site['brand_name'] ?? 'SMS Academy' }}</span>
    </a>
    <div style="display:flex; align-items:center; gap:8px;">
        <a href="{{ route('landing.demo') }}" class="btn btn-brand" style="min-height:38px; padding:6px 14px; font-size:0.8rem;">Book Demo</a>
        <button type="button" id="mobile-menu-open" aria-label="Open more pages" style="min-width:38px; min-height:38px; border-radius:99px; border:1px solid rgba(255,255,255,0.22); background:rgba(255,255,255,0.1); color:#FAF8F4; display:grid; place-items:center; cursor:pointer;">
            @include('partials.icon', ['type' => 'menu', 'size' => '1.15rem', 'color' => '#FAF8F4'])
        </button>
    </div>
</header>

<main>
    @yield('content')
</main>

<!-- SEPARATE OPTICAL LIQUID GLASS MOBILE BOTTOM DOCK (<= 980px, multi-page routes) -->
<nav class="sms-mobile-dock" aria-label="Mobile Navigation">
    <div class="sms-mobile-dock-inner">
        <a href="{{ route('landing.home') }}" class="sms-dock-item {{ request()->routeIs('landing.home') ? 'active' : '' }}">
            @include('partials.icon', ['type' => 'home', 'size' => '1.2rem'])
            <span>Home</span>
        </a>
        <a href="{{ route('landing.features') }}" class="sms-dock-item {{ request()->routeIs('landing.features') ? 'active' : '' }}">
            @include('partials.icon', ['type' => 'grid', 'size' => '1.2rem'])
            <span>Features</span>
        </a>
        <a href="{{ route('landing.nepal') }}" class="sms-dock-item {{ request()->routeIs('landing.nepal') ? 'active' : '' }}">
            @include('partials.icon', ['type' => 'globe', 'size' => '1.2rem'])
            <span>Nepal</span>
        </a>
        <a href="{{ route('landing.pricing') }}" class="sms-dock-item {{ request()->routeIs('landing.pricing') ? 'active' : '' }}">
            @include('partials.icon', ['type' => 'tag', 'size' => '1.2rem'])
            <span>Pricing</span>
        </a>
        <a href="{{ route('landing.demo') }}" class="sms-dock-item {{ request()->routeIs('landing.demo') ? 'active' : '' }}">
            @include('partials.icon', ['type' => 'calendar', 'size' => '1.2rem'])
            <span>Demo</span>
        </a>
    </div>
</nav>

<!-- MOBILE LIQUID GLASS BOTTOM SHEET FOR ADDITIONAL PAGES -->
<div class="sms-glass-sheet-backdrop" id="sms-mobile-sheet-backdrop" hidden>
    <div class="sms-glass-sheet" role="dialog" aria-modal="true" aria-label="More pages">
        <div class="sms-glass-sheet-handle" aria-hidden="true"></div>
        <div class="sms-glass-sheet-head">
            <strong style="font-family:var(--font-display); font-size:1.15rem;">Explore SMS Academy</strong>
            <button type="button" id="mobile-menu-close" aria-label="Close menu" style="min-width:36px; min-height:36px; border-radius:99px; border:1px solid var(--dn-line); background:rgba(255,255,255,0.7); display:grid; place-items:center; cursor:pointer;">
                @include('partials.icon', ['type' => 'x', 'size' => '1.1rem'])
            </button>
        </div>
        <div class="sms-glass-sheet-links">
            <a href="{{ route('landing.faq') }}" class="sms-glass-sheet-link">
                @include('partials.icon', ['type' => 'help', 'size' => '1.15rem', 'color' => '#B84323'])
                <span>Common Questions</span>
            </a>
            <a href="{{ route('landing.testimonials') }}" class="sms-glass-sheet-link">
                @include('partials.icon', ['type' => 'users', 'size' => '1.15rem', 'color' => '#1E5F63'])
                <span>School Stories</span>
            </a>
            <a href="{{ route('landing.features') }}" class="sms-glass-sheet-link">
                @include('partials.icon', ['type' => 'grid', 'size' => '1.15rem', 'color' => '#B84323'])
                <span>All Features</span>
            </a>
            <a href="{{ route('landing.demo') }}" class="sms-glass-sheet-link">
                @include('partials.icon', ['type' => 'calendar', 'size' => '1.15rem', 'color' => '#1E5F63'])
                <span>Book Free Demo</span>
            </a>
        </div>
    </div>
</div>

<footer class="footer" id="newsletter">
    <div class="container">
        <div class="footer-cols">
            <div>
                <div class="brand" style="margin-bottom: 10px;">
                    <span class="brand-mark">{{ $site['brand_mark'] ?? 'S' }}</span>
                    <span>{{ $site['brand_name'] ?? 'SMS Academy' }}</span>
                </div>
                <p style="margin: 0; font-size: 0.88rem;">
                    {{ $site['footer_tagline'] ?? 'Admissions, daily attendance, fee billing, marksheets, and parent updates connected in one place.' }}
                </p>
            </div>

            <div>
                <h4>Pages</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('landing.home') }}">Home</a></li>
                    <li><a href="{{ route('landing.features') }}">Features &amp; Modules</a></li>
                    <li><a href="{{ route('landing.nepal') }}">School Roles &amp; Nepal</a></li>
                    <li><a href="{{ route('landing.pricing') }}">Pricing &amp; Plans</a></li>
                </ul>
            </div>

            <div>
                <h4>Resources</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('landing.testimonials') }}">School Stories</a></li>
                    <li><a href="{{ route('landing.faq') }}">Common Questions</a></li>
                    <li><a href="{{ route('landing.demo') }}">Book a Free Demo</a></li>
                </ul>
            </div>

            <div>
                <h4>Release Updates</h4>
                <div id="newsletter-feedback" class="alert" style="display:none;"></div>
                <form id="newsletter-form" action="{{ route('landing.newsletter') }}" method="POST" class="newsletter-form">
                    @csrf
                    <input type="email" name="email" required placeholder="principal@school.edu.np" aria-label="Email address">
                    <button type="submit" class="btn btn-brand">Join</button>
                </form>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} {{ $site['brand_name'] ?? 'SMS Academy' }}</span>
            <span>{{ $site['footer_note'] ?? 'Built for Nepali Schools & Colleges • Bikram Sambat (BS) & AD Ready' }}</span>
        </div>
    </div>
</footer>

<script src="{{ asset('js/liquid-glass.js') }}"></script>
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
});
</script>
@stack('scripts')
</body>
</html>
