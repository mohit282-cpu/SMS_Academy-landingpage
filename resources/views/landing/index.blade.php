<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SMS Academy — Enterprise School Management Software (PHP, Laravel & MySQL)</title>
    <meta name="description" content="Enterprise-grade School Management Software engineered with PHP, Laravel, and MySQL 8.0 InnoDB. Dual Bikram Sambat (BS/AD) calendar, 7-role RBAC, idempotent fee ledger, and offline PWA.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600;700&family=Noto+Sans+Devanagari:wght@400;600;700&display=swap" rel="stylesheet">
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
            <a href="#features">Modules</a>
            <a href="#rbac">Role Matrix</a>
            <a href="#architecture">Architecture</a>
            <a href="#pricing">Deployment</a>
            <a href="#faq">FAQ</a>
        </nav>

        <div class="nav-actions">
            <a href="{{ route('landing.leads') }}" class="btn btn-ghost">
                Leads ({{ $demoCount }})
            </a>
            <a href="#demo" class="btn btn-primary">Book Live Demo</a>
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
                    Laravel MVC • PHP 8.2+ Strict • MySQL 8.0 InnoDB
                </div>
                <h1>Smart School Management. <span>Engineered for Reliability.</span></h1>
                <p class="hero-lead">
                    <strong>SMS Academy</strong> unifies admissions, dual Bikram Sambat (BS/AD) attendance, CDC grading &amp; marksheets, idempotent fee billing, library circulation, and offline PWA notifications in one modular PHP &amp; MySQL platform.
                </p>

                <div class="hero-ctas">
                    <a href="#demo" class="btn btn-primary btn-lg">Request Institutional Demo</a>
                    <a href="https://github.com/mohit282-cpu/SMS_Laravel.git" target="_blank" rel="noopener" class="btn btn-secondary btn-lg">
                        View Source on GitHub ↗
                    </a>
                </div>

                <div class="hero-stats">
                    <div>
                        <div class="stat-value">7 Roles</div>
                        <div class="stat-label">Isolated RBAC gates</div>
                    </div>
                    <div>
                        <div class="stat-value">753 Palikas</div>
                        <div class="stat-label">7 Provinces • 77 Districts</div>
                    </div>
                    <div>
                        <div class="stat-value">ACID Lock</div>
                        <div class="stat-label">Zero double-billing ledger</div>
                    </div>
                </div>
            </div>

            <!-- Interactive Role Console Preview -->
            <div class="preview-shell" aria-label="Interactive SMS Academy Role Console Preview">
                <div class="preview-topbar">
                    <div class="window-dots">
                        <span></span><span></span><span></span>
                    </div>
                    <span class="preview-date-chip">Session 2083/84 BS • MySQL InnoDB</span>
                </div>

                <div class="preview-tabs" role="tablist">
                    <button type="button" class="preview-tab active" data-role="super_admin">Super Admin</button>
                    <button type="button" class="preview-tab" data-role="accountant">Accountant</button>
                    <button type="button" class="preview-tab" data-role="teacher">Teacher</button>
                    <button type="button" class="preview-tab" data-role="parent">Parent Portal</button>
                </div>

                <div class="preview-body" id="role-preview-body">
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

    <!-- TECH STACK STRIP -->
    <section class="stack-bar" aria-label="Technology Stack">
        <div class="container stack-items">
            <div class="stack-pill"><strong>PHP 8.2+</strong> Strict Typing</div>
            <div class="stack-pill"><strong>Laravel</strong> MVC Architecture</div>
            <div class="stack-pill"><strong>MySQL 8.0</strong> InnoDB Row Locks</div>
            <div class="stack-pill"><strong>DomPDF</strong> Dual-Dated Receipts</div>
            <div class="stack-pill"><strong>PWA + VAPID</strong> Offline &amp; Push</div>
            <div class="stack-pill"><strong>Nepal Engine</strong> BS ↔ AD Sync</div>
        </div>
    </section>

    <!-- FEATURE MODULES -->
    <section class="section" id="features">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">15+ Integrated Modules</span>
                <h2>Everything a Modern School Needs—Without Spreadsheet Chaos</h2>
                <p>Loaded dynamically from MySQL, each module is purpose-built around real academic, financial, and compliance workflows.</p>
            </div>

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
    </section>

    <!-- RBAC MATRIX & NEPAL / CLI ARCHITECTURE -->
    <section class="section section-white" id="rbac">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Role-Based Access Control</span>
                <h2>Strict Multi-Role Boundary Isolation Across 7 User Roles</h2>
                <p>Teachers only see assigned sections, parents only access linked children, and accountants operate inside locked MySQL transactions.</p>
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
                    <h3 style="margin: 0 0 10px;">Dual BS/AD Calendar &amp; Constitutional Cascade</h3>
                    <p style="color: var(--slate-600); font-size: 0.92rem; margin-bottom: 16px;">
                        Pre-seeded reference tables map every student, parent, and staff address across all <strong>7 Provinces</strong>, <strong>77 Districts</strong>, and <strong>753 Local Governments</strong> (Metropolitan, Sub-Metro, Municipality, Gaunpalika) with Ward &amp; Tole granularity.
                    </p>
                    <ul class="module-list">
                        <li>Algorithmic BS ↔ AD date conversion across admissions, exams &amp; receipts</li>
                        <li>NPR (Rs.) ledger formatting &amp; bilingual English / Devanagari templates</li>
                        <li>Nepal IEMIS school profile, curriculum &amp; SEE candidate JSON export</li>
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
                    <div class="comment" style="margin-top:10px;">✓ MySQL InnoDB verified • 753 Palikas seeded • Super Admin created</div>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Institutional Impact</span>
                <h2>Trusted by Schools &amp; Academic Coordinators</h2>
                <p>Built for real campus workflows—from morning roll call to year-end broadsheet moderation.</p>
            </div>

            <div class="testimonial-grid">
                @foreach ($testimonials as $item)
                    <article class="testimonial-card">
                        <div>
                            @if($item->metric_badge)
                                <span class="module-badge" style="margin-bottom: 14px; display: inline-block;">{{ $item->metric_badge }}</span>
                            @endif
                            <blockquote>“{{ $item->quote }}”</blockquote>
                        </div>
                        <div>
                            <strong style="display:block; font-size:0.95rem;">{{ $item->author_name }}</strong>
                            <span style="font-size:0.82rem; color: var(--slate-600);">{{ $item->author_role }}, {{ $item->school_name }} ({{ $item->location }})</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- PRICING / DEPLOYMENT -->
    <section class="section section-white" id="pricing">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Flexible Deployment</span>
                <h2>Self-Host for Free or Choose Managed Cloud Hosting</h2>
                <p>Start with the MIT-licensed PHP/Laravel codebase or let our team handle NVMe hosting, SSL, daily MySQL backups, and onboarding.</p>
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
                        <p style="margin: 0; font-size: 0.88rem; color: var(--slate-600);">{{ $plan->tagline }}</p>

                        <div class="price-amount"
                             data-annual="{{ $plan->annual_npr }}"
                             data-monthly="{{ $plan->monthly_npr }}">
                            @if ($plan->annual_npr === 0)
                                Free <span style="font-size:0.9rem; font-weight:500; color:var(--slate-600);">MIT</span>
                            @else
                                NPR {{ number_format($plan->annual_npr) }}<span style="font-size:0.85rem; font-weight:500; color:var(--slate-600);">/mo</span>
                            @endif
                        </div>
                        <div class="price-note">{{ $plan->student_limit }} • {{ $plan->billing_note }}</div>

                        <ul class="module-list" style="margin-bottom: 22px;">
                            @foreach ($plan->features as $feat)
                                <li>{{ $feat }}</li>
                            @endforeach
                        </ul>

                        @if ($plan->slug === 'community-self-hosted')
                            <a href="https://github.com/mohit282-cpu/SMS_Laravel.git" target="_blank" rel="noopener" class="btn btn-secondary" style="margin-top:auto;">
                                {{ $plan->cta_label }}
                            </a>
                        @else
                            <a href="#demo" class="btn {{ $plan->is_popular ? 'btn-primary' : 'btn-secondary' }} select-plan-btn" data-plan="{{ $plan->name }}" style="margin-top:auto;">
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
                <span class="section-tag">Technical &amp; Operational FAQ</span>
                <h2>Frequently Asked Questions</h2>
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
                <span class="section-tag" style="color: var(--mist-300);">Live MySQL Lead Capture</span>
                <h2 style="font-size: clamp(1.8rem, 3vw, 2.4rem); margin: 0 0 14px; letter-spacing: -0.025em;">
                    Schedule a Guided Walkthrough for Your Institution
                </h2>
                <p style="color: var(--mist-300); margin-bottom: 24px;">
                    Every inquiry is validated by Laravel and persisted directly to our MySQL database. We will prepare a sandbox with your province, Palika, and academic session configured.
                </p>
                <ul class="module-list" style="border-top-color: rgba(179,207,229,0.2); color: var(--paper-50);">
                    <li>Zero-demo clean installation via <code>php artisan sms:install</code></li>
                    <li>Guided walkthrough of BS/AD attendance, CDC grading &amp; fee ledger</li>
                    <li>Migration assessment for Excel or legacy school databases</li>
                </ul>
            </div>

            <div class="demo-form-card">
                <h3 style="margin: 0 0 6px;">Request a Demo or Deployment</h3>
                <p style="margin: 0 0 18px; font-size: 0.86rem; color: var(--slate-600);">Fill in your school details below.</p>

                @if (session('demo_success'))
                    <div class="alert alert-success">{{ session('demo_success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error">
                        {{ $errors->first() }}
                    </div>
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
                            <label for="interested_plan">Deployment Preference</label>
                            <select id="interested_plan" name="interested_plan" class="form-control">
                                @foreach ($plans as $plan)
                                    <option value="{{ $plan->name }}">{{ $plan->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group full">
                            <label for="message">Requirements / Notes</label>
                            <textarea id="message" name="message" rows="3" class="form-control" placeholder="Tell us about your current billing, exam grading, or data migration needs...">{{ old('message') }}</textarea>
                        </div>
                        <div class="form-group full">
                            <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">Submit Demo Request</button>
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
                <div class="brand" style="color: var(--white); margin-bottom: 8px;">
                    <span class="brand-mark">SMS</span>
                    <span>SMS Academy</span>
                </div>
                <p style="margin: 0; font-size: 0.9rem;">
                    Enterprise School Management Software powered by PHP, Laravel, and MySQL 8.0 InnoDB.
                </p>
            </div>

            <div>
                <div style="font-size: 0.86rem; font-weight: 600; color: var(--white); margin-bottom: 8px;">
                    Subscribe to Release &amp; Security Updates
                </div>
                @if (session('newsletter_success'))
                    <div class="alert alert-success">{{ session('newsletter_success') }}</div>
                @endif
                <div id="newsletter-feedback" class="alert" style="display:none;"></div>
                <form id="newsletter-form" action="{{ route('landing.newsletter') }}" method="POST" class="newsletter-form">
                    @csrf
                    <input type="email" name="email" required placeholder="admin@yourschool.edu.np" aria-label="Email address">
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                </form>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} SMS Academy. MIT Licensed Core.</span>
            <span>
                <a href="{{ route('landing.leads') }}">Leads Dashboard</a> &bull;
                <a href="{{ route('landing.health') }}">System Health JSON</a> &bull;
                <a href="https://github.com/mohit282-cpu/SMS_Laravel.git" target="_blank" rel="noopener">GitHub Repository</a>
            </span>
        </div>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Hero Role Preview Tabs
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
            const rowsEl = document.getElementById('preview-rows');
            rowsEl.innerHTML = d.rows.map(([label, badge]) =>
                `<div class="preview-row"><span>${label}</span><span class="preview-badge">${badge}</span></div>`
            ).join('');
        });
    });

    // 2. Module Category Filtering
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

    // 3. Pricing Billing Toggle
    document.querySelectorAll('.toggle-opt').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.toggle-opt').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const mode = btn.dataset.billing;
            document.querySelectorAll('.price-amount').forEach(el => {
                const amount = parseInt(el.dataset[mode], 10);
                el.innerHTML = amount === 0
                    ? 'Free <span style="font-size:0.9rem; font-weight:500; color:var(--slate-600);">MIT</span>'
                    : `NPR ${amount.toLocaleString()}<span style="font-size:0.85rem; font-weight:500; color:var(--slate-600);">/mo</span>`;
            });
        });
    });

    // 4. Plan Pre-fill into Demo Form
    document.querySelectorAll('.select-plan-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const select = document.getElementById('interested_plan');
            if (select) select.value = btn.dataset.plan;
        });
    });

    // 5. FAQ Accordion
    document.querySelectorAll('.faq-q').forEach(btn => {
        btn.addEventListener('click', () => {
            btn.closest('.faq-item').classList.toggle('open');
        });
    });

    // 6. AJAX Demo Request Submission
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

    // 7. AJAX Newsletter Submission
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
