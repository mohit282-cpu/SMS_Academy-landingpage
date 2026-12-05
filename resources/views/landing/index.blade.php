<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SMS Academy — Unified School Management Platform (PHP, Laravel &amp; MySQL)</title>
    <meta name="description" content="Write it once. It is everywhere. Admissions, teaching, Dual BS/AD attendance, CDC grading, and idempotent MySQL fee billing on one platform.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Noto+Sans+Devanagari:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>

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
            <a href="#platform">Platform</a>
            <a href="#features">Modules</a>
            <a href="#rbac">Roles &amp; Nepal</a>
            <a href="#pricing">Deployment</a>
            <a href="#faq">FAQ</a>
        </nav>

        <div class="nav-actions">
            <a href="{{ route('landing.leads') }}" class="btn btn-glass">
                Inquiries ({{ $demoCount }})
            </a>
            <a href="#demo" class="btn btn-brand">Book a demo</a>
        </div>
    </div>
</header>

<main>
    <!-- SECTION 1: HERO (.dn-room Digital Nepal Dark Atmospheric Grid) -->
    <section class="dn-room hero">
        <div class="container hero-grid">
            <div>
                <div class="dn-eyebrow">
                    PHP 8.2+ • Laravel MVC • MySQL 8.0 InnoDB
                </div>
                <h1>Write it once.<br>It is <span>everywhere.</span></h1>
                <p class="hero-lead">
                    Admissions, teaching, Dual BS/AD attendance, CDC marksheets, and idempotent fee billing run on the same MySQL records—so a change entered once is current everywhere it matters.
                </p>

                <div class="hero-ctas">
                    <a href="#demo" class="btn btn-white btn-lg">Book a demo</a>
                    <a href="https://github.com/mohit282-cpu/SMS_Laravel.git" target="_blank" rel="noopener" class="btn btn-glass btn-lg">
                        View on GitHub ↗
                    </a>
                </div>

                <div class="hero-meta">
                    <div>
                        <div class="meta-val">7 Roles</div>
                        <div class="meta-lbl">Isolated RBAC gates</div>
                    </div>
                    <div>
                        <div class="meta-val">753 Palikas</div>
                        <div class="meta-lbl">Dual BS / AD native</div>
                    </div>
                    <div>
                        <div class="meta-val">ACID Lock</div>
                        <div class="meta-lbl">Zero double-billing</div>
                    </div>
                </div>
            </div>

            <!-- Interactive One-Record Console -->
            <div class="dn-console" aria-label="Unified Platform Live Console">
                <div class="dn-console-top">
                    <span>SMS_LARAVEL // UNIFIED DATABASE</span>
                    <span>SESSION 2083/84 BS</span>
                </div>

                <div class="dn-console-tabs" role="tablist">
                    <button type="button" class="preview-tab active" data-role="super_admin">Super Admin</button>
                    <button type="button" class="preview-tab" data-role="accountant">Accountant</button>
                    <button type="button" class="preview-tab" data-role="teacher">Teacher</button>
                    <button type="button" class="preview-tab" data-role="parent">Parent</button>
                </div>

                <div class="dn-console-body">
                    <div class="preview-kpis">
                        <div class="kpi-box">
                            <div class="kpi-title" id="kpi-1-label">Active Students</div>
                            <div class="kpi-num" id="kpi-1-val">1,482</div>
                        </div>
                        <div class="kpi-box">
                            <div class="kpi-title" id="kpi-2-label">Security &amp; Audit</div>
                            <div class="kpi-num" id="kpi-2-val">0 Alerts</div>
                        </div>
                    </div>
                    <div class="preview-list" id="preview-rows">
                        <div class="preview-row">
                            <span>php artisan sms:install</span>
                            <span class="preview-badge">Clean Handover</span>
                        </div>
                        <div class="preview-row">
                            <span>NoStorePrivateResponses Middleware</span>
                            <span class="preview-badge">Active</span>
                        </div>
                        <div class="preview-row">
                            <span>VAPID PushEndpointValidator (Anti-SSRF)</span>
                            <span class="preview-badge">Verified</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: CRM, LMS & IMS UNIFIED BY ONE PLATFORM (bg: --dn-alt) -->
    <section class="section section-alt" id="platform">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Unified Architecture</span>
                <h2>Admissions, Academics &amp; Operations Unified by One Platform.</h2>
                <p>Admissions, teaching, and administration run on the same MySQL InnoDB records, eliminating duplicate spreadsheets across offices.</p>
            </div>

            <div class="pillars-grid">
                <div class="pillar-card pillar-crm">
                    <div class="pillar-code">ADM &amp; CRM</div>
                    <h3>Admissions &amp; Parent Portal</h3>
                    <p>Automated ADM_No registration, sibling-linked parent accounts, and online admission result portals.</p>
                    <ul class="module-list">
                        <li>Dual BS/AD DOB &amp; Palika addressing</li>
                        <li>Parent self-activation tokens</li>
                        <li>Bulk class promotion &amp; alumni archive</li>
                    </ul>
                </div>

                <div class="pillar-card pillar-lms">
                    <div class="pillar-code">LMS &amp; EXAMS</div>
                    <h3>Teaching, Grading &amp; E-Learning</h3>
                    <p>Continuous Assessment (CA), Nepal CDC letter grading, online quizzes, homework, and lecture notes.</p>
                    <ul class="module-list">
                        <li>4.0 GPA &amp; CDC broadsheet tabulation</li>
                        <li>Marksheet Scratch-Card PIN verification</li>
                        <li>Class-isolated study material vault</li>
                    </ul>
                </div>

                <div class="pillar-card pillar-ims">
                    <div class="pillar-code">IMS &amp; LEDGER</div>
                    <h3>Fee Billing, Library &amp; Campus</h3>
                    <p>Idempotent MySQL fee ledger with row-level locks, dual-dated PDF receipts, library fines, and transport.</p>
                    <ul class="module-list">
                        <li>InnoDB lockForUpdate() payment guard</li>
                        <li>ISBN library loans &amp; overdue fines</li>
                        <li>Payroll, hostel beds &amp; visitor gate logs</li>
                    </ul>
                </div>
            </div>

            <div id="features">
                <div class="filter-bar" role="group" aria-label="Filter feature modules">
                    <button type="button" class="filter-btn active" data-filter="All">All Modules</button>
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
        </div>
    </section>

    <!-- SECTION 3: ONE RECORD / RBAC & NEPAL LOCALIZATION (bg: --dn-surface) -->
    <section class="section section-surface" id="rbac">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Role-Based Access &amp; Nepal Engine</span>
                <h2>One student record behind every register, receipt, and marksheet.</h2>
                <p>Strict boundary isolation across 7 user roles—paired with native Bikram Sambat (BS/AD) calendars and Nepal’s 753 local governments.</p>
            </div>

            <div class="rbac-wrap">
                <div class="table-scroll">
                    <table class="rbac-table">
                        <thead>
                            <tr>
                                <th>Feature Module</th>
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
                                                <span class="perm-pill perm-full">Full</span>
                                            @elseif ($perm === 'read')
                                                <span class="perm-pill perm-read">Read</span>
                                            @else
                                                <span class="perm-pill perm-none">—</span>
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
                    <span class="section-tag">Nepal Localization Engine</span>
                    <h3 style="font-family:var(--font-display); font-size:1.55rem; margin:0 0 10px;">Dual BS/AD Calendar &amp; 753 Palikas</h3>
                    <p style="color: var(--dn-ink-2); font-size: 0.92rem; margin-bottom: 14px;">
                        Pre-seeded reference tables cover all <strong>7 Provinces</strong>, <strong>77 Districts</strong>, and <strong>753 Local Levels</strong> with Ward &amp; Tole granularity, bilingual English/Devanagari certificates, and Nepal IEMIS / SEE JSON export.
                    </p>
                    <ul class="module-list">
                        <li>Algorithmic BS ↔ AD converter across admissions &amp; exams</li>
                        <li>NPR (Rs.) financial ledger &amp; dual-dated DomPDF receipts</li>
                        <li>Installable offline PWA with VAPID Web Push alerts</li>
                    </ul>
                </div>

                <div class="terminal-card">
                    <div class="comment"># Fresh zero-demo school deployment via Artisan CLI</div>
                    <div class="cmd">$ git clone https://github.com/mohit282-cpu/SMS_Laravel.git</div>
                    <div class="cmd">$ composer install --no-dev --optimize-autoloader</div>
                    <div class="cmd">$ php artisan sms:install --force \</div>
                    <div>&nbsp;&nbsp;--school-name="Apex Model Secondary School" \</div>
                    <div>&nbsp;&nbsp;--school-address="Birendranagar-4, Surkhet" \</div>
                    <div>&nbsp;&nbsp;--session="2083/84 BS"</div>
                    <div class="comment" style="margin-top:10px;">✓ MySQL InnoDB verified • 753 Palikas seeded • Super Admin ready</div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 4: HERITAGE, TESTIMONIALS & DEPLOYMENT PRICING (bg: --dn-alt) -->
    <section class="section section-alt" id="pricing">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Built for Nepali Institutions</span>
                <h2>Nepali institutions, on one PHP, Laravel &amp; MySQL platform.</h2>
                <p>Deploy the MIT-licensed codebase on your own infrastructure or choose managed NVMe cloud hosting with daily MySQL snapshots.</p>
            </div>

            <div class="heritage-band">
                <div>
                    <div class="heritage-label">Core Stack</div>
                    <div class="heritage-val">PHP 8.2 • Laravel • MySQL</div>
                </div>
                <div>
                    <div class="heritage-label">Localization</div>
                    <div class="heritage-val">BS / AD &amp; 753 Palikas</div>
                </div>
                <div>
                    <div class="heritage-label">Security</div>
                    <div class="heritage-val">7-Role RBAC &amp; Audit Trail</div>
                </div>
            </div>

            <div class="testimonial-grid" style="margin-bottom: 52px;">
                @foreach ($testimonials as $item)
                    <article class="testimonial-card">
                        <div>
                            @if($item->metric_badge)
                                <span class="module-badge" style="margin-bottom: 14px; display: inline-block;">{{ $item->metric_badge }}</span>
                            @endif
                            <blockquote>“{{ $item->quote }}”</blockquote>
                        </div>
                        <div>
                            <strong style="display:block; font-size:0.94rem;">{{ $item->author_name }}</strong>
                            <span style="font-size:0.82rem; color: var(--dn-muted);">{{ $item->author_role }}, {{ $item->school_name }}</span>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="pricing-toggle" role="group" aria-label="Billing period">
                <button type="button" class="toggle-opt active" data-billing="annual">Annual Billing (Save 20%)</button>
                <button type="button" class="toggle-opt" data-billing="monthly">Monthly</button>
            </div>

            <div class="pricing-grid">
                @foreach ($plans as $plan)
                    <article class="price-card {{ $plan->is_popular ? 'popular' : '' }}">
                        @if ($plan->is_popular)
                            <span class="popular-tag">Most Popular</span>
                        @endif
                        <h3 style="margin: 0 0 6px;">{{ $plan->name }}</h3>
                        <p style="margin: 0; font-size: 0.88rem; color: var(--dn-ink-2);">{{ $plan->tagline }}</p>

                        <div class="price-amount"
                             data-annual="{{ $plan->annual_npr }}"
                             data-monthly="{{ $plan->monthly_npr }}">
                            @if ($plan->annual_npr === 0)
                                Free <span style="font-size:0.88rem; font-weight:500; color:var(--dn-muted);">MIT</span>
                            @else
                                NPR {{ number_format($plan->annual_npr) }}<span style="font-size:0.84rem; font-weight:500; color:var(--dn-muted);">/mo</span>
                            @endif
                        </div>
                        <div class="price-note">{{ $plan->student_limit }} • {{ $plan->billing_note }}</div>

                        <ul class="module-list" style="margin-bottom: 22px;">
                            @foreach ($plan->features as $feat)
                                <li>{{ $feat }}</li>
                            @endforeach
                        </ul>

                        @if ($plan->slug === 'community-self-hosted')
                            <a href="https://github.com/mohit282-cpu/SMS_Laravel.git" target="_blank" rel="noopener" class="btn btn-outline" style="margin-top:auto;">
                                {{ $plan->cta_label }}
                            </a>
                        @else
                            <a href="#demo" class="btn {{ $plan->is_popular ? 'btn-brand' : 'btn-outline' }} select-plan-btn" data-plan="{{ $plan->name }}" style="margin-top:auto;">
                                {{ $plan->cta_label }}
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION 5: NUMBERED FAQ (.dn-room Digital Nepal Dark Room) -->
    <section class="dn-room section" id="faq">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Before The Demo</span>
                <h2>The questions we get before the demo.</h2>
                <p>Answered in full, on the page, rather than in a call you have to book to hear them.</p>
            </div>

            <div class="faq-list">
                @foreach ($faqs as $idx => $faq)
                    <div class="faq-item {{ $idx === 0 ? 'open' : '' }}">
                        <button type="button" class="faq-q">
                            <span><span class="faq-num">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>{{ $faq->question }}</span>
                            <span>+</span>
                        </button>
                        <div class="faq-a">{{ $faq->answer }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION 6: BOTTOM CTA & LIVE DEMO REQUEST (bg: --dn-surface) -->
    <section class="section section-surface" id="demo">
        <div class="container demo-grid">
            <div>
                <span class="section-tag">Live Sandbox</span>
                <h2 style="font-family:var(--font-display); font-size: clamp(2rem, 3.3vw, 2.75rem); margin: 0 0 14px; line-height:1.1;">
                    See it running on your own institution.
                </h2>
                <p style="color: var(--dn-ink-2); margin-bottom: 24px;">
                    Thirty minutes on your own timetable, your own NPR fee structure, and your own BS/AD reporting. Every request is saved directly to MySQL.
                </p>
                <ul class="module-list">
                    <li>Zero-demo clean setup via <code>php artisan sms:install</code></li>
                    <li>Guided walkthrough of CDC marksheets, receipts &amp; library</li>
                    <li>Migration check for existing Excel or legacy databases</li>
                </ul>
            </div>

            <div class="demo-form-card">
                <h3 style="margin: 0 0 6px;">Book a Demo</h3>
                <p style="margin: 0 0 18px; font-size: 0.86rem; color: var(--dn-muted);">Submit your institution details below.</p>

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
                            <label for="full_name">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" class="form-control" required value="{{ old('full_name') }}" placeholder="e.g. Ramesh Adhikari">
                        </div>
                        <div class="form-group">
                            <label for="email">Official Email *</label>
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
                            <label for="interested_plan">Deployment Plan</label>
                            <select id="interested_plan" name="interested_plan" class="form-control">
                                @foreach ($plans as $plan)
                                    <option value="{{ $plan->name }}">{{ $plan->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group full">
                            <label for="message">Requirements / Notes</label>
                            <textarea id="message" name="message" rows="3" class="form-control" placeholder="Tell us about your billing, grading, or data migration needs...">{{ old('message') }}</textarea>
                        </div>
                        <div class="form-group full">
                            <button type="submit" class="btn btn-brand btn-lg" style="width:100%;">Submit Demo Request</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>

<!-- FOOTER (Digital Nepal 4-column deep navy footer) -->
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
                    <li><a href="#platform">Unified Architecture</a></li>
                    <li><a href="#features">Feature Modules</a></li>
                    <li><a href="#rbac">7-Role RBAC Matrix</a></li>
                    <li><a href="#pricing">Deployment Plans</a></li>
                </ul>
            </div>

            <div>
                <h4>Operations</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('landing.leads') }}">Inquiries Console</a></li>
                    <li><a href="{{ route('landing.health') }}">System Health JSON</a></li>
                    <li><a href="https://github.com/mohit282-cpu/SMS_Laravel.git" target="_blank" rel="noopener">GitHub Repository</a></li>
                    <li><a href="#faq">Pre-Demo FAQ</a></li>
                </ul>
            </div>

            <div>
                <h4>Release Updates</h4>
                @if (session('newsletter_success'))
                    <div class="alert alert-success">{{ session('newsletter_success') }}</div>
                @endif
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
    const roleData = {
        super_admin: {
            k1l: 'Active Students', k1v: '1,482',
            k2l: 'Security & Audit', k2v: '0 Alerts',
            rows: [
                ['php artisan sms:install', 'Clean Handover'],
                ['NoStorePrivateResponses Middleware', 'Active'],
                ['VAPID PushEndpointValidator (Anti-SSRF)', 'Verified']
            ]
        },
        accountant: {
            k1l: 'Term Collection (BS)', k1v: 'NPR 42.8L',
            k2l: 'InnoDB Lock Guard', k2v: '100% Idempotent',
            rows: [
                ['SELECT * FROM payments FOR UPDATE', 'Row Locked'],
                ['Dual-Dated PDF Receipt #RCP-2083', 'Generated'],
                ['Partial Payment & Concession Ledger', 'Balanced']
            ]
        },
        teacher: {
            k1l: 'Assigned Classes', k1v: 'Grade 8A, 9B',
            k2l: 'Marksheet Status', k2v: 'CDC 4.0 GPA',
            rows: [
                ['Daily BS/AD Classroom Roll Call', 'Marked'],
                ['Batch Spreadsheet Mark Entry', 'Moderated'],
                ['Class-Isolated Study Materials', 'Published']
            ]
        },
        parent: {
            k1l: 'Linked Children', k1v: '2 Students',
            k2l: 'PWA Push Alerts', k2v: 'Subscribed',
            rows: [
                ['Term Exam Marksheet (Scratch PIN)', 'Unlocked'],
                ['Monthly Fee Invoice & Receipt', 'Paid'],
                ['Bus Route #04 & Attendance', 'On Time']
            ]
        }
    };

    document.querySelectorAll('.preview-tab').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.preview-tab').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const d = roleData[btn.dataset.role];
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
                    ? 'Free <span style="font-size:0.88rem; font-weight:500; color:var(--dn-muted);">MIT</span>'
                    : `NPR ${amount.toLocaleString()}<span style="font-size:0.84rem; font-weight:500; color:var(--dn-muted);">/mo</span>`;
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
