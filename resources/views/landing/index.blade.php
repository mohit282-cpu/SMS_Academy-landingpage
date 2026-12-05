<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SMS Academy — Human-Centered School Management Software (PHP, Laravel &amp; MySQL)</title>
    <meta name="description" content="School management software built for real principals, teachers, accountants, and parents. Powered by PHP, Laravel, and MySQL with Dual BS/AD calendar and offline PWA.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=JetBrains+Mono:wght@400;500;600&family=Noto+Sans+Devanagari:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>

<header class="navbar">
    <div class="container navbar-inner">
        <a href="{{ route('landing.home') }}" class="brand">
            <span class="brand-mark">S</span>
            <span>
                SMS Academy
                <span class="brand-sub">Human-Centered School OS</span>
            </span>
        </a>

        <nav class="nav-links" aria-label="Primary Navigation">
            <a href="#features">Daily Workflows</a>
            <a href="#rbac">People &amp; Roles</a>
            <a href="#architecture">Nepal Ready</a>
            <a href="#pricing">Plans</a>
            <a href="#faq">FAQ</a>
        </nav>

        <div class="nav-actions">
            <a href="{{ route('landing.leads') }}" class="btn btn-ghost">
                Inquiries ({{ $demoCount }})
            </a>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Admin Console</a>
            @else
                <a href="{{ route('admin.login') }}" class="btn btn-secondary btn-sm">Admin Login</a>
            @endauth
            <a href="#demo" class="btn btn-warm">Book a Friendly Demo</a>
        </div>
    </div>
</header>

<main>
    <!-- HERO -->
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <div class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    PHP • Laravel MVC • MySQL 8.0 InnoDB • PWA Ready
                </div>
                <h1>School software that feels like a <em>helping hand</em>, not another chore.</h1>
                <p class="hero-lead">
                    <strong>SMS Academy</strong> brings calm to every school morning—connecting principals, teachers, accountants, and parents around dual Bikram Sambat (BS/AD) calendars, error-free fee counters, and instant PWA updates.
                </p>

                <div class="hero-ctas">
                    <a href="#demo" class="btn btn-primary btn-lg">Schedule a Guided Demo</a>
                    <a href="https://github.com/mohit282-cpu/SMS_Laravel.git" target="_blank" rel="noopener" class="btn btn-secondary btn-lg">
                        Explore on GitHub ↗
                    </a>
                </div>

                <div class="hero-trust">
                    <div>
                        <div class="stat-value">7 Roles</div>
                        <div class="stat-label">Tailored for every person on campus</div>
                    </div>
                    <div>
                        <div class="stat-value">753 Palikas</div>
                        <div class="stat-label">Built natively for Nepal schools</div>
                    </div>
                    <div>
                        <div class="stat-value">Zero Errors</div>
                        <div class="stat-label">MySQL-locked fee &amp; receipt ledger</div>
                    </div>
                </div>
            </div>

            <!-- Interactive Humanized Day-in-the-Life Card -->
            <div class="human-card" aria-label="Interactive Daily Moments Preview">
                <div class="human-card-top">
                    <span class="human-greeting" id="role-greeting">Good morning, Principal</span>
                    <span class="date-pill">2083/84 BS • Live Sync</span>
                </div>

                <div class="role-pills" role="tablist">
                    <button type="button" class="preview-tab active" data-role="super_admin">Principal</button>
                    <button type="button" class="preview-tab" data-role="accountant">Accountant</button>
                    <button type="button" class="preview-tab" data-role="teacher">Teacher</button>
                    <button type="button" class="preview-tab" data-role="parent">Parent</button>
                </div>

                <div class="human-story-box" id="role-preview-body">
                    <div class="preview-kpis">
                        <div class="kpi-box">
                            <div class="kpi-title" id="kpi-1-label">Students Checked In</div>
                            <div class="kpi-num" id="kpi-1-val">1,482 today</div>
                        </div>
                        <div class="kpi-box">
                            <div class="kpi-title" id="kpi-2-label">Campus Peace of Mind</div>
                            <div class="kpi-num" id="kpi-2-val">0 Escalations</div>
                        </div>
                    </div>
                    <div class="preview-list" id="preview-rows">
                        <div class="preview-row">
                            <span>Clean school setup with zero leftover test data</span>
                            <span class="preview-badge">Ready</span>
                        </div>
                        <div class="preview-row">
                            <span>Private records protected from shared-PC caching</span>
                            <span class="preview-badge">Protected</span>
                        </div>
                        <div class="preview-row">
                            <span>Instant parent alerts via offline-ready PWA</span>
                            <span class="preview-badge">Delivered</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STACK & EMPATHY STRIP -->
    <section class="stack-bar" aria-label="Technology Foundation">
        <div class="container stack-items">
            <div class="stack-pill"><strong>PHP 8.2+</strong> Clean &amp; Reliable</div>
            <div class="stack-pill"><strong>Laravel</strong> Modular MVC</div>
            <div class="stack-pill"><strong>MySQL 8.0</strong> Safe Transactions</div>
            <div class="stack-pill"><strong>Dual BS / AD</strong> Calendar Sync</div>
            <div class="stack-pill"><strong>DomPDF</strong> Dual-Dated Receipts</div>
            <div class="stack-pill"><strong>PWA</strong> Works Without App Stores</div>
        </div>
    </section>

    <!-- FEATURE MODULES -->
    <section class="section" id="features">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Thoughtful Workflows</span>
                <h2>Designed around <em>real school days</em>, not spreadsheet workarounds</h2>
                <p>Every module below is stored in MySQL and crafted to remove repetitive paperwork for your staff and families.</p>
            </div>

            <div class="filter-bar" role="group" aria-label="Filter feature modules">
                <button type="button" class="filter-btn active" data-filter="All">All Workflows</button>
                @foreach ($modules->pluck('category')->unique() as $category)
                    <button type="button" class="filter-btn" data-filter="{{ $category }}">{{ $category }}</button>
                @endforeach
            </div>

            <div class="modules-grid" id="modules-grid">
                @foreach ($modules as $module)
                    <article class="module-card" data-category="{{ $module->category }}">
                        <div class="module-head">
                            <div class="module-icon">
                                @switch($module->icon)
                                    @case('academic') 🎓 @break
                                    @case('exams') 📊 @break
                                    @case('finance') 💳 @break
                                    @case('calendar') 📅 @break
                                    @case('library') 📚 @break
                                    @default 🛡️
                                @endswitch
                            </div>
                            @if($module->badge)
                                <span class="module-badge">{{ $module->badge }}</span>
                            @endif
                        </div>
                        <h3>{{ $module->title }}</h3>
                        <div class="module-sub">{{ $module->subtitle }}</div>
                        <p>{{ $module->description }}</p>
                        <ul class="module-list">
                            @foreach ($module->highlights as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- RBAC MATRIX & NEPAL LOCALIZATION -->
    <section class="section section-surface" id="rbac">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Respectful Boundaries</span>
                <h2>Everyone sees <em>exactly</em> what they need—nothing overwhelming</h2>
                <p>Teachers focus on their own classrooms, parents see their own children, and accountants work in calm, lock-protected ledgers.</p>
            </div>

            <div class="rbac-wrap">
                <div class="table-scroll">
                    <table class="rbac-table">
                        <thead>
                            <tr>
                                <th>School Workflow</th>
                                @foreach ($rbacMatrix['roles'] as $role)
                                    <th title="{{ $role['scope'] }}">{{ $role['label'] }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rbacMatrix['rows'] as $row)
                                <tr>
                                    <td>{{ $row['module'] }}</td>
                                    @foreach ($rbacMatrix['roles'] as $role)
                                        @php $perm = $row[$role['key']] ?? 'none'; @endphp
                                        <td>
                                            @if ($perm === 'full')
                                                <span class="perm-pill perm-full">Full Access</span>
                                            @elseif ($perm === 'read')
                                                <span class="perm-pill perm-read">View Only</span>
                                            @else
                                                <span class="perm-pill perm-none">Private</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="split-grid" id="architecture">
                <div class="panel-card">
                    <span class="section-tag">Local Context First</span>
                    <h3 style="font-family:var(--font-serif); font-size:1.35rem; margin:0 0 10px;">Dual BS/AD Calendar &amp; Nepal Governance</h3>
                    <p style="color: var(--ink-700); font-size: 0.94rem; margin-bottom: 16px;">
                        No awkward date conversions. Every admission, holiday, attendance register, and receipt speaks both <strong>Bikram Sambat (BS)</strong> and <strong>Gregorian (AD)</strong>, with all <strong>7 Provinces</strong>, <strong>77 Districts</strong>, and <strong>753 Palikas</strong> ready out of the box.
                    </p>
                    <ul class="module-list">
                        <li>Algorithmic BS ↔ AD datepicker &amp; FullCalendar events</li>
                        <li>NPR (Rs.) ledger formatting &amp; bilingual English / Devanagari certificates</li>
                        <li>Nepal IEMIS school profile &amp; SEE candidate JSON export</li>
                    </ul>
                </div>

                <div class="terminal-card">
                    <div class="comment"># Handover a brand-new school in one calm command</div>
                    <div class="cmd">$ git clone https://github.com/mohit282-cpu/SMS_Laravel.git</div>
                    <div class="cmd">$ composer install --no-dev --optimize-autoloader</div>
                    <div class="cmd">$ php artisan sms:install --force \</div>
                    <div>&nbsp;&nbsp;--school-name="Apex Model Secondary School" \</div>
                    <div>&nbsp;&nbsp;--school-address="Birendranagar-4, Surkhet" \</div>
                    <div>&nbsp;&nbsp;--session="2083/84 BS"</div>
                    <div class="comment" style="margin-top:12px;">✓ MySQL InnoDB verified • 753 Palikas seeded • Super Admin ready</div>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Human Stories</span>
                <h2>Loved by principals, coordinators, and <em>busy</em> school offices</h2>
                <p>Real feedback from teams who traded late-night spreadsheet reconciliations for calmer evenings.</p>
            </div>

            <div class="testimonial-grid">
                @foreach ($testimonials as $item)
                    <article class="testimonial-card">
                        <div>
                            @if($item->metric_badge)
                                <span class="module-badge" style="margin-bottom: 16px; display: inline-block;">{{ $item->metric_badge }}</span>
                            @endif
                            <blockquote>“{{ $item->quote }}”</blockquote>
                        </div>
                        <div class="author-row">
                            <div class="author-avatar">{{ collect(explode(' ', $item->author_name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('') }}</div>
                            <div>
                                <strong style="display:block; font-size:0.95rem;">{{ $item->author_name }}</strong>
                                <span style="font-size:0.82rem; color: var(--ink-500);">{{ $item->author_role }}, {{ $item->school_name }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- PRICING -->
    <section class="section section-surface" id="pricing">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Transparent Deployment</span>
                <h2>Start free on your own server, or let us <em>care</em> for hosting</h2>
                <p>Use the MIT-licensed PHP/Laravel core freely, or choose managed cloud hosting with daily MySQL backups and onboarding.</p>
            </div>

            <div class="pricing-toggle" role="group" aria-label="Billing period">
                <button type="button" class="toggle-opt active" data-billing="annual">Annual (Save 20%)</button>
                <button type="button" class="toggle-opt" data-billing="monthly">Monthly</button>
            </div>

            <div class="pricing-grid">
                @foreach ($plans as $plan)
                    <article class="price-card {{ $plan->is_popular ? 'popular' : '' }}">
                        @if ($plan->is_popular)
                            <span class="popular-tag">Most Chosen</span>
                        @endif
                        <h3 style="font-family:var(--font-serif); font-size:1.3rem; margin: 0 0 6px;">{{ $plan->name }}</h3>
                        <p style="margin: 0; font-size: 0.9rem; color: var(--ink-700);">{{ $plan->tagline }}</p>

                        <div class="price-amount"
                             data-annual="{{ $plan->annual_npr }}"
                             data-monthly="{{ $plan->monthly_npr }}">
                            @if ($plan->annual_npr === 0)
                                Free <span style="font-size:0.9rem; font-weight:500; color:var(--ink-500);">MIT</span>
                            @else
                                NPR {{ number_format($plan->annual_npr) }}<span style="font-size:0.85rem; font-weight:500; color:var(--ink-500);">/mo</span>
                            @endif
                        </div>
                        <div class="price-note">{{ $plan->student_limit }} • {{ $plan->billing_note }}</div>

                        <ul class="module-list" style="margin-bottom: 24px;">
                            @foreach ($plan->features as $feat)
                                <li>{{ $feat }}</li>
                            @endforeach
                        </ul>

                        @if ($plan->slug === 'community-self-hosted')
                            <a href="https://github.com/mohit282-cpu/SMS_Laravel.git" target="_blank" rel="noopener" class="btn btn-secondary" style="margin-top:auto;">
                                {{ $plan->cta_label }}
                            </a>
                        @else
                            <a href="#demo" class="btn {{ $plan->is_popular ? 'btn-warm' : 'btn-primary' }} select-plan-btn" data-plan="{{ $plan->name }}" style="margin-top:auto;">
                                {{ $plan->cta_label }}
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="section" id="faq">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Clear Answers</span>
                <h2>Questions schools usually ask <em>before</em> switching</h2>
            </div>

            <div class="faq-list">
                @foreach ($faqs as $idx => $faq)
                    <div class="faq-item {{ $idx === 0 ? 'open' : '' }}">
                        <button type="button" class="faq-q">
                            <span>{{ $faq->question }}</span>
                            <span>+</span>
                        </button>
                        <div class="faq-a">{{ $faq->answer }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- DEMO REQUEST FORM -->
    <section class="demo-section" id="demo">
        <div class="container demo-grid">
            <div>
                <span class="section-tag" style="color: #FDBA74;">Let’s Talk</span>
                <h2 style="font-family:var(--font-serif); font-size: clamp(1.9rem, 3.2vw, 2.6rem); margin: 0 0 16px; line-height:1.15;">
                    See how SMS Academy fits your school’s rhythm
                </h2>
                <p style="color: #D6D3D1; margin-bottom: 26px; font-size:1.02rem;">
                    Share your school details and we’ll save your inquiry directly to MySQL and prepare a personalized walkthrough with your province, Palika, and academic session.
                </p>
                <ul class="module-list" style="border-top-color: rgba(255,255,255,0.14); color: var(--bg-cream);">
                    <li>Zero-demo clean setup via <code>php artisan sms:install</code></li>
                    <li>Live walkthrough of BS/AD attendance, CDC grading &amp; fee receipts</li>
                    <li>Friendly migration check for your existing Excel sheets</li>
                </ul>
            </div>

            <div class="demo-form-card">
                <h3 style="font-family:var(--font-serif); font-size:1.45rem; margin: 0 0 6px;">Request a Guided Demo</h3>
                <p style="margin: 0 0 20px; font-size: 0.88rem; color: var(--ink-500);">No pressure—just a clear 20-minute walkthrough.</p>

                @if (session('demo_success'))
                    <div class="alert alert-success">{{ session('demo_success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error">{{ $errors->first() }}</div>
                @endif

                <div id="demo-ajax-feedback" class="alert" style="display:none;"></div>

                <form id="demo-request-form" action="{{ route('landing.demo') }}" method="POST">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="full_name">Your Name *</label>
                            <input type="text" id="full_name" name="full_name" class="form-control" required value="{{ old('full_name') }}" placeholder="e.g. Ramesh Adhikari">
                        </div>
                        <div class="form-group">
                            <label for="email">School Email *</label>
                            <input type="email" id="email" name="email" class="form-control" required value="{{ old('email') }}" placeholder="principal@school.edu.np">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone / WhatsApp</label>
                            <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="98XXXXXXXX">
                        </div>
                        <div class="form-group">
                            <label for="school_name">School / College Name *</label>
                            <input type="text" id="school_name" name="school_name" class="form-control" required value="{{ old('school_name') }}" placeholder="Apex Model Secondary School">
                        </div>
                        <div class="form-group">
                            <label for="province">Province</label>
                            <select id="province" name="province" class="form-control">
                                <option value="">Select Province</option>
                                @foreach ($provinces as $province)
                                    <option value="{{ $province }}" @selected(old('province') === $province)>{{ $province }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="student_count_range">Student Strength</label>
                            <select id="student_count_range" name="student_count_range" class="form-control">
                                <option value="">Select Range</option>
                                <option value="Under 300">Under 300 students</option>
                                <option value="300 - 800">300 – 800 students</option>
                                <option value="800 - 1,500">800 – 1,500 students</option>
                                <option value="1,500+">1,500+ students</option>
                            </select>
                        </div>
                        <div class="form-group full">
                            <label for="interested_plan">Deployment Preference</label>
                            <select id="interested_plan" name="interested_plan" class="form-control">
                                @foreach ($plans as $plan)
                                    <option value="{{ $plan->name }}">{{ $plan->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group full">
                            <label for="message">Anything specific you’d like to see?</label>
                            <textarea id="message" name="message" rows="3" class="form-control" placeholder="e.g. Dual BS/AD marksheets, fee receipts, or library fines...">{{ old('message') }}</textarea>
                        </div>
                        <div class="form-group full">
                            <button type="submit" class="btn btn-warm btn-lg" style="width:100%;">Send Demo Request</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>

<footer class="footer" id="newsletter">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="brand" style="color: var(--bg-cream); margin-bottom: 8px;">
                    <span class="brand-mark">S</span>
                    <span>SMS Academy</span>
                </div>
                <p style="margin: 0; font-size: 0.9rem;">
                    Human-centered School Management Software built with PHP, Laravel, and MySQL 8.0.
                </p>
            </div>

            <div>
                <div style="font-size: 0.88rem; font-weight: 600; color: var(--bg-cream); margin-bottom: 10px;">
                    Get thoughtful release notes &amp; security updates
                </div>
                @if (session('newsletter_success'))
                    <div class="alert alert-success">{{ session('newsletter_success') }}</div>
                @endif
                <div id="newsletter-feedback" class="alert" style="display:none;"></div>
                <form id="newsletter-form" action="{{ route('landing.newsletter') }}" method="POST" class="newsletter-form">
                    @csrf
                    <input type="email" name="email" required placeholder="admin@yourschool.edu.np" aria-label="Email address">
                    <button type="submit" class="btn btn-warm">Subscribe</button>
                </form>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} SMS Academy. MIT Licensed Core.</span>
            <span>
                @auth
                    <a href="{{ route('admin.dashboard') }}">Admin Console</a> &bull;
                @else
                    <a href="{{ route('admin.login') }}">Admin Login</a> &bull;
                @endauth
                <a href="{{ route('landing.leads') }}">Inquiries Console</a> &bull;
                <a href="{{ route('landing.health') }}">System Health JSON</a> &bull;
                <a href="https://github.com/mohit282-cpu/SMS_Laravel.git" target="_blank" rel="noopener">GitHub Repository</a>
            </span>
        </div>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const roleData = {
        super_admin: {
            greeting: 'Good morning, Principal',
            k1l: 'Students Checked In', k1v: '1,482 today',
            k2l: 'Campus Peace of Mind', k2v: '0 Escalations',
            rows: [
                ['Clean school setup with zero leftover test data', 'Ready'],
                ['Private records protected from shared-PC caching', 'Protected'],
                ['Instant parent alerts via offline-ready PWA', 'Delivered']
            ]
        },
        accountant: {
            greeting: 'Calm fee counter, Accountant',
            k1l: 'Term Collection (BS)', k1v: 'NPR 42.8L',
            k2l: 'Ledger Integrity', k2v: 'Zero Duplicates',
            rows: [
                ['Row-level MySQL lock prevents double-billing', 'Locked Safe'],
                ['Dual-dated PDF receipt #RCP-2083 printed', 'Issued'],
                ['Partial payments & scholarship waivers balanced', 'Reconciled']
            ]
        },
        teacher: {
            greeting: 'Ready for class, Teacher',
            k1l: 'Your Sections', k1v: 'Grade 8A, 9B',
            k2l: 'Grading Scale', k2v: 'CDC 4.0 GPA',
            rows: [
                ['One-tap morning roll call in BS & AD', 'Completed'],
                ['Fast spreadsheet-style term marks entry', 'Moderated'],
                ['Syllabus & homework shared with your class', 'Published']
            ]
        },
        parent: {
            greeting: 'Welcome back, Parent',
            k1l: 'Your Children', k1v: '2 Linked',
            k2l: 'School Updates', k2v: 'All Caught Up',
            rows: [
                ['Term marksheet unlocked with Scratch PIN', 'Viewed'],
                ['Monthly tuition invoice & PDF receipt', 'Paid'],
                ['Morning bus route & attendance confirmed', 'On Time']
            ]
        }
    };

    document.querySelectorAll('.preview-tab').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.preview-tab').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const d = roleData[btn.dataset.role];
            document.getElementById('role-greeting').textContent = d.greeting;
            document.getElementById('kpi-1-label').textContent = d.k1l;
            document.getElementById('kpi-1-val').textContent = d.k1v;
            document.getElementById('kpi-2-label').textContent = d.k2l;
            document.getElementById('kpi-2-val').textContent = d.k2v;
            document.getElementById('preview-rows').innerHTML = d.rows.map(([label, badge]) =>
                `<div class="preview-row"><span>${label}</span><span class="preview-badge">${badge}</span></div>`
            ).join('');
        });
    });

    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const filter = btn.dataset.filter;
            document.querySelectorAll('.module-card').forEach(card => {
                card.style.display = (filter === 'All' || card.dataset.category === filter) ? 'flex' : 'none';
            });
        });
    });

    document.querySelectorAll('.toggle-opt').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.toggle-opt').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const mode = btn.dataset.billing;
            document.querySelectorAll('.price-amount').forEach(el => {
                const amount = parseInt(el.dataset[mode], 10);
                el.innerHTML = amount === 0
                    ? 'Free <span style="font-size:0.9rem; font-weight:500; color:var(--ink-500);">MIT</span>'
                    : `NPR ${amount.toLocaleString()}<span style="font-size:0.85rem; font-weight:500; color:var(--ink-500);">/mo</span>`;
            });
        });
    });

    document.querySelectorAll('.select-plan-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const select = document.getElementById('interested_plan');
            if (select) select.value = btn.dataset.plan;
        });
    });

    document.querySelectorAll('.faq-q').forEach(btn => {
        btn.addEventListener('click', () => {
            btn.closest('.faq-item').classList.toggle('open');
        });
    });

    const demoForm = document.getElementById('demo-request-form');
    const demoFeedback = document.getElementById('demo-ajax-feedback');
    if (demoForm) {
        demoForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            demoFeedback.style.display = 'none';
            const submitBtn = demoForm.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            try {
                const res = await fetch(demoForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: new FormData(demoForm)
                });
                const json = await res.json();
                demoFeedback.style.display = 'block';
                if (res.ok) {
                    demoFeedback.className = 'alert alert-success';
                    demoFeedback.textContent = `${json.message} (Ref: ${json.reference_id})`;
                    demoForm.reset();
                } else {
                    demoFeedback.className = 'alert alert-error';
                    demoFeedback.textContent = json.message || 'Please check the form fields.';
                }
            } catch {
                demoForm.submit();
            } finally {
                submitBtn.disabled = false;
            }
        });
    }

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
});
</script>
</body>
</html>
