@extends('layouts.landing')

@section('content')
<!-- SECTION 1: HERO -->
<section class="dn-room hero" id="agy-hero">
    <canvas id="agy-particles-canvas" aria-hidden="true"></canvas>
    <div class="container hero-grid">
        <div class="dn-hero-stagger">
            <div class="dn-eyebrow">
                <span class="dn-roll-dot" style="--dot:#4285F4;"></span>
                Trusted by schools across Nepal · PHP • Laravel • MySQL 8.0
            </div>
            <h1>Run your entire school on <span style="position:relative; display:inline-block;">one platform.<svg viewBox="0 0 220 14" fill="none" style="position:absolute; left:0; bottom:-6px; width:100%; height:10px; pointer-events:none;" aria-hidden="true"><path d="M3 10C55 3 145 2 217 9" stroke="#D45D3B" stroke-width="3.5" stroke-linecap="round"/></svg></span><span class="dn-caret" aria-hidden="true"></span></h1>
            <p class="hero-lead">
                Admissions, teaching, Dual BS/AD attendance, CDC marksheets, and idempotent fee billing on a single MySQL record—so every office works from the same source of truth.
            </p>

            <div class="hero-ctas">
                <a href="{{ route('landing.demo') }}" class="btn btn-brand btn-lg">Book a Free Demo</a>
                <a href="{{ route('landing.pricing') }}" class="btn btn-outline btn-lg">View Plans</a>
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
                <div class="dn-wire-bar">
                    <span>SINGLE MYSQL RECORD</span>
                    <svg class="dn-wire-svg" viewBox="0 0 64 14" aria-hidden="true">
                        <path d="M0 7 H64" stroke="rgba(111,211,232,0.22)" stroke-width="2" fill="none"/>
                        <path class="dn-wire-pulse" d="M0 7 H64"/>
                    </svg>
                    <span class="dn-hub-ring" aria-hidden="true"></span>
                    <svg class="dn-wire-svg" viewBox="0 0 64 14" aria-hidden="true">
                        <path d="M0 7 H64" stroke="rgba(111,211,232,0.22)" stroke-width="2" fill="none"/>
                        <path class="dn-wire-pulse" d="M0 7 H64"/>
                    </svg>
                    <span>ALL 7 PORTALS</span>
                </div>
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
                        <span>New admission auto-generates ADM_No &amp; Parent login</span>
                        <span class="preview-badge">Synced</span>
                    </div>
                    <div class="preview-row">
                        <span>Sensitive student &amp; fee data never cached on shared PCs</span>
                        <span class="preview-badge">Protected</span>
                    </div>
                    <div class="preview-row">
                        <span>Instant mobile alerts sent to parents without an app store</span>
                        <span class="preview-badge">Delivered</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Trust Bar -->
    <div class="hero-trust" style="margin-top:48px; padding-top:32px; border-top:1px solid rgba(255,255,255,0.08);">
        <div class="trust-grid" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap:24px; text-align:center;">
            <div class="trust-item">
                <div class="trust-num">753+</div>
                <div class="trust-lbl">Palikas covered natively</div>
            </div>
            <div class="trust-item">
                <div class="trust-num">7</div>
                <div class="trust-lbl">Isolated user roles</div>
            </div>
            <div class="trust-item">
                <div class="trust-num">0</div>
                <div class="trust-lbl">Duplicate billing (ACID locks)</div>
            </div>
            <div class="trust-item">
                <div class="trust-num">MIT</div>
                <div class="trust-lbl">Licensed core, self-host</div>
            </div>
        </div>
    </div>
</section>

<!-- INFINITE MARQUEE -->
<div class="dn-roll" aria-label="Platform Capabilities Ticker">
    <div class="dn-roll-track">
        @for ($i = 0; $i < 2; $i++)
            <div class="dn-roll-group" @if($i === 1) aria-hidden="true" @endif>
                <span class="dn-roll-item"><span class="dn-roll-dot"></span>PHP 8.2+ Strict Typing</span>
                <span class="dn-roll-item"><span class="dn-roll-dot"></span>Laravel MVC Architecture</span>
                <span class="dn-roll-item"><span class="dn-roll-dot"></span>MySQL 8.0 InnoDB Row Locks</span>
                <span class="dn-roll-item"><span class="dn-roll-dot"></span>Dual Bikram Sambat (BS / AD)</span>
                <span class="dn-roll-item"><span class="dn-roll-dot"></span>7 Provinces • 77 Districts • 753 Palikas</span>
                <span class="dn-roll-item"><span class="dn-roll-dot"></span>Nepal CDC 4.0 GPA &amp; Marksheets</span>
                <span class="dn-roll-item"><span class="dn-roll-dot"></span>Offline PWA &amp; VAPID Web Push</span>
                <span class="dn-roll-item"><span class="dn-roll-dot"></span>php artisan sms:install Clean Setup</span>
            </div>
        @endfor
    </div>
</div>

<!-- SECTION 2: OUTCOMES (benefit-led) -->
<section class="section section-alt" id="outcomes">
    <div class="container dn-reveal">
        <div class="section-header">
            <span class="section-tag">Outcomes, Not Just Features</span>
            <h2>What changes the day you switch.</h2>
            <p>One record, one source of truth—admissions, fees, marksheets, and attendance stay in sync automatically.</p>
        </div>

        <div class="outcomes-grid" style="display:grid; grid-template-columns: repeat(3, 1fr); gap:24px; margin-bottom: 48px;">
            <div class="outcome-card dn-card">
                <div class="outcome-icon" style="font-size:2rem; margin-bottom:12px;">@include('partials.icon', ['type' => 'academic', 'size' => '2rem', 'color' => '#4285F4'])</div>
                <h3>Admissions Without Paperwork</h3>
                <p class="dn-text-sm dn-text-tertiary">Automated ADM_No registration, dual BS/AD DOB, sibling-linked parent portals, and one-click bulk promotion.</p>
            </div>
            <div class="outcome-card dn-card">
                <div class="outcome-icon" style="font-size:2rem; margin-bottom:12px;">@include('partials.icon', ['type' => 'exams', 'size' => '2rem', 'color' => '#6FD3E8'])</div>
                <h3>Grading Without Spreadsheets</h3>
                <p class="dn-text-sm dn-text-tertiary">CDC letter grading, 4.0 GPA, batch mark entry, broadsheet tabulation, and scratch-card PIN marksheets.</p>
            </div>
            <div class="outcome-card dn-card">
                <div class="outcome-icon" style="font-size:2rem; margin-bottom:12px;">@include('partials.icon', ['type' => 'finance', 'size' => '2rem', 'color' => '#FDBA74'])</div>
                <h3>Fees Without Double-Billing</h3>
                <p class="dn-text-sm dn-text-tertiary">Idempotent InnoDB fee ledger, row-level payment locks, dual-dated PDF receipts, and partial-payment tracking.</p>
            </div>
        </div>

        <!-- 5-Stage End-to-End School Lifecycle -->
        <div class="section-header" style="margin-bottom: 24px;">
            <span class="section-tag">How The Whole Software Works</span>
            <h2 style="font-size: clamp(1.6rem, 2.8vw, 2.2rem);">Your entire academic year in five connected steps.</h2>
        </div>

        <div class="lifecycle-grid">
            <div class="lifecycle-step dn-card-raise">
                <span class="lifecycle-num">STEP 01</span>
                <h4>Admission &amp; Parent Link</h4>
                <p>Register students with dual BS/AD birthdays, auto-generate ADM_No, and link siblings to one parent login.</p>
            </div>
            <div class="lifecycle-step dn-card-raise">
                <span class="lifecycle-num">STEP 02</span>
                <h4>Daily Attendance &amp; Classes</h4>
                <p>Teachers mark classroom roll call in seconds, share homework &amp; study notes, and follow conflict-free timetables.</p>
            </div>
            <div class="lifecycle-step dn-card-raise">
                <span class="lifecycle-num">STEP 03</span>
                <h4>Exams &amp; CDC Marksheets</h4>
                <p>Enter CA and final marks in spreadsheet speed, generate broadsheets, and issue PIN-protected PDF report cards.</p>
            </div>
            <div class="lifecycle-step dn-card-raise">
                <span class="lifecycle-num">STEP 04</span>
                <h4>Fee Billing &amp; Campus Ops</h4>
                <p>Bill tuition, bus, and hostel fees in NPR, record partial payments with zero duplicates, and track library loans.</p>
            </div>
            <div class="lifecycle-step dn-card-raise">
                <span class="lifecycle-num">STEP 05</span>
                <h4>Promotion &amp; Alumni Archive</h4>
                <p>Promote passing classes in bulk to the next BS academic year and archive graduating students permanently.</p>
            </div>
        </div>

        <!-- Interactive "Inside the Software" Tour -->
        <div class="section-header" style="margin-bottom: 24px;">
            <span class="section-tag">Interactive Software Tour</span>
            <h2 style="font-size: clamp(1.6rem, 2.8vw, 2.2rem);">Explore every workspace inside SMS Academy.</h2>
        </div>

        <div class="tour-shell">
            <div class="tour-nav" role="tablist" aria-label="Software Workspace Tour">
                <button type="button" class="tour-btn active" data-tour="admissions">
                    <strong>1. Admissions &amp; Student Profiles</strong>
                    <span>ADM_No, sibling linking &amp; bulk promotions</span>
                </button>
                <button type="button" class="tour-btn" data-tour="academics">
                    <strong>2. Attendance, Timetable &amp; E-Learning</strong>
                    <span>Roll call, homework, quizzes &amp; lesson plans</span>
                </button>
                <button type="button" class="tour-btn" data-tour="exams">
                    <strong>3. Exams, CDC Grading &amp; Marksheets</strong>
                    <span>CA marks, 4.0 GPA, broadsheets &amp; Scratch PINs</span>
                </button>
                <button type="button" class="tour-btn" data-tour="finance">
                    <strong>4. Fee Billing, Accounting &amp; Payroll</strong>
                    <span>NPR invoices, dual-dated receipts &amp; payslips</span>
                </button>
                <button type="button" class="tour-btn" data-tour="campus">
                    <strong>5. Library, Transport, Hostel &amp; Visitors</strong>
                    <span>ISBN loans, overdue fines, bus routes &amp; beds</span>
                </button>
                <button type="button" class="tour-btn" data-tour="pwa">
                    <strong>6. Parent App (PWA), Notices &amp; IEMIS</strong>
                    <span>Offline mobile app, push alerts &amp; SEE exports</span>
                </button>
            </div>

            <div class="tour-screen" id="tour-screen">
                <div>
                    <div class="tour-screen-head">
                        <h3 id="tour-title" style="margin:0; font-family:var(--font-display); font-size:1.6rem;">Admissions &amp; Student Profiles</h3>
                        <span class="tour-screen-badge" id="tour-badge">Admin &amp; Office</span>
                    </div>
                    <p id="tour-desc" style="margin:0; color:var(--dn-on-navy-2); font-size:0.94rem;">
                        Replace paper admission registers with a searchable student directory. Every student gets an automatic admission number, dual Bikram Sambat / AD birth date, Palika address, and linked parent portal account.
                    </p>
                    <ul class="tour-points" id="tour-points">
                        <li>✓ Auto-generated ADM_No &amp; photo profiles</li>
                        <li>✓ Multiple siblings linked to one parent login</li>
                        <li>✓ Online entrance exam result lookup</li>
                        <li>✓ One-click end-of-year class promotion</li>
                    </ul>
                </div>
                <div style="margin-top:20px; padding-top:14px; border-top:1px solid var(--dn-navy-line); display:flex; justify-content:space-between; align-items:center; font-size:0.8rem; color:var(--dn-on-navy-2);">
                    <span>Included in every SMS Academy installation</span>
                    <a href="#demo" style="color:var(--dn-accent); font-weight:600;">Request walkthrough of this module →</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 3: FEATURE MODULES -->
<section class="section section-surface" id="features">
    <div class="container dn-reveal">
        <div class="section-header">
            <span class="section-tag">Feature Modules</span>
            <h2>Every workflow your school needs.</span>
            <p>All modules stored in MySQL and ready to deploy with <code>php artisan sms:install</code>.</p>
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
                            @include('partials.icon', ['type' => $module->icon, 'size' => '1.5rem', 'color' => '#6FD3E8'])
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

<!-- SECTION 4: RBAC & NEPAL LOCALIZATION -->
<section class="section section-alt" id="rbac">
    <div class="container dn-reveal">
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

<!-- SECTION 5: TESTIMONIALS (social proof) -->
<section class="section section-surface" id="testimonials">
    <div class="container dn-reveal">
        <div class="section-header">
            <span class="section-tag">School Leaders Trust SMS Academy</span>
            <h2>What institutions say after switching.</h2>
            <p>Real feedback from principals, coordinators, and IT leads across Nepal.</p>
        </div>

        <div class="testimonial-grid">
            @foreach ($testimonials as $item)
                <article class="testimonial-card dn-card">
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
    </div>
</section>

<!-- SECTION 6: PRICING -->
<section class="section section-alt" id="pricing">
    <div class="container dn-reveal">
        <div class="section-header">
            <span class="section-tag">Transparent Deployment</span>
            <h2>Simple plans for every institution size.</h2>
            <p>Deploy the MIT-licensed core on your own server, or choose managed cloud hosting with daily MySQL snapshots.</p>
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
                        <a href="{{ route('landing.demo') }}?plan={{ urlencode($plan->name) }}" class="btn {{ $plan->is_popular ? 'btn-brand' : 'btn-outline' }} select-plan-btn" data-plan="{{ $plan->name }}" style="margin-top:auto;">
                            {{ $plan->cta_label }}
                        </a>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- SECTION 6: FAQ -->
<section class="dn-room section" id="faq">
    <div class="container dn-reveal">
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

<!-- SECTION 7: BOTTOM CTA & LIVE DEMO REQUEST -->
<section class="section section-surface" id="demo">
    <div class="container demo-grid dn-reveal">
        <div>
            <span class="section-tag">Live Sandbox</span>
            <h2 style="font-family:var(--font-display); font-size: clamp(2rem, 3.3vw, 2.75rem); margin: 0 0 14px; line-height:1.1;">
                See it running on your institution.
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

        <div class="demo-form-card dn-card">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:6px;">
                <h3 style="margin: 0; font-family:var(--font-display); font-size:1.45rem;">Let’s walk through it together</h3>
                <span id="draft-status" style="font-size:0.76rem; color:var(--dn-muted); display:none;">Draft saved automatically</span>
            </div>
            <p style="margin: 0 0 18px; font-size: 0.88rem; color: var(--dn-muted);">No sales pressure—we’ll prepare a friendly 20-minute walkthrough for your school.</p>

            @if (session('demo_success'))
                <div class="alert alert-success">{{ session('demo_success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif

            <div id="demo-ajax-feedback" class="alert" style="display:none;"></div>

            <form id="demo-request-form" action="{{ route('landing.demo.store') }}" method="POST">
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
                                <option value="{{ $plan->name }}" @if(old('interested_plan') === $plan->name || (request('plan') === $plan->name)) selected @endif>{{ $plan->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group full">
                        <label for="message">Requirements / Notes</label>
                        <textarea id="message" name="message" rows="3" class="form-control" placeholder="Tell us about your billing, grading, or data migration needs...">{{ old('message') }}</textarea>
                    </div>
                    <div class="form-group full">
                        <button type="submit" class="btn btn-brand btn-lg" style="width:100%;">Send it over →</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const roleData = {
        super_admin: {
            k1l: 'Active Students', k1v: '1,482',
            k2l: 'Security & Audit', k2v: '0 Alerts',
            rows: [
                ['New admission auto-generates ADM_No & Parent login', 'Synced'],
                ['Sensitive student & fee data never cached on shared PCs', 'Protected'],
                ['Instant mobile alerts sent to parents without an app store', 'Delivered']
            ]
        },
        accountant: {
            k1l: 'Term Collection (BS)', k1v: 'NPR 42.8L',
            k2l: 'Billing Protection', k2v: 'Zero Duplicates',
            rows: [
                ['Automatic lock prevents accidental double-charging', 'Safe'],
                ['Dual-dated BS & AD PDF Receipt #RCP-2083', 'Issued'],
                ['Partial Payments, Waivers & Staff Payroll', 'Balanced']
            ]
        },
        teacher: {
            k1l: 'Assigned Classes', k1v: 'Grade 8A, 9B',
            k2l: 'Marksheet Status', k2v: 'CDC 4.0 GPA',
            rows: [
                ['Daily BS/AD Classroom Roll Call', 'Marked'],
                ['Batch Spreadsheet Mark Entry', 'Moderated'],
                ['Homework, Quizzes & Study Materials', 'Published']
            ]
        },
        parent: {
            k1l: 'Linked Children', k1v: '2 Students',
            k2l: 'Mobile PWA Alerts', k2v: 'Subscribed',
            rows: [
                ['Term Exam Marksheet (Scratch PIN)', 'Unlocked'],
                ['Monthly Fee Invoice & PDF Receipt', 'Paid'],
                ['Bus Route #04 & Daily Attendance', 'On Time']
            ]
        }
    };

    const tourData = {
        admissions: {
            title: 'Admissions & Student Profiles',
            badge: 'Admin & Office',
            desc: 'Replace paper admission registers with a searchable student directory. Every student gets an automatic admission number, dual Bikram Sambat / AD birth date, Palika address, and linked parent portal account.',
            points: [
                '✓ Auto-generated ADM_No & photo profiles',
                '✓ Multiple siblings linked to one parent login',
                '✓ Online entrance exam result lookup',
                '✓ One-click end-of-year class promotion'
            ]
        },
        academics: {
            title: 'Attendance, Timetable & E-Learning',
            badge: 'Teachers & Students',
            desc: 'Take daily student and staff attendance in seconds, build conflict-free weekly timetables, and run online classes, homework submissions, and interactive quizzes.',
            points: [
                '✓ Rapid classroom roll call (Present/Absent/Late)',
                '✓ Automated weekly class & exam timetables',
                '✓ Homework, daily diary & lesson plans',
                '✓ Online quizzes & class-isolated study notes'
            ]
        },
        exams: {
            title: 'Exams, CDC Grading & Marksheets',
            badge: 'Academic Office',
            desc: 'Configure 1st CA, Mid-Term, 2nd CA, and Final exams with Nepal CDC letter grading or 4.0 GPA. Moderate class-wide broadsheets and print watermarked PDF marksheets.',
            points: [
                '✓ Spreadsheet-speed batch mark entry',
                '✓ Nepal CDC letter grades (A+ to E) & GPA',
                '✓ Class-wide broadsheet tabulation reports',
                '✓ Marksheet Scratch-Card PIN verification'
            ]
        },
        finance: {
            title: 'Fee Billing, Accounting & Payroll',
            badge: 'Accountant Desk',
            desc: 'Create class-wise fee structures, generate monthly or term invoices in NPR, accept partial payments safely without double-billing, and manage staff payroll.',
            points: [
                '✓ Row-locked transactions stop double-billing',
                '✓ Partial payments & scholarship concessions',
                '✓ Instant dual-dated (BS/AD) PDF receipts',
                '✓ Staff salary payroll & printable payslips'
            ]
        },
        campus: {
            title: 'Library, Transport, Hostel & Visitors',
            badge: 'Campus Operations',
            desc: 'Run your physical campus from the same system: issue ISBN library books with automatic overdue fines, track school bus routes, allocate hostel beds, and log gate visitors.',
            points: [
                '✓ ISBN book catalog & online reservations',
                '✓ Automatic daily overdue library fines',
                '✓ Bus route assignment & transport attendance',
                '✓ Hostel rooms, canteen logs & visitor passes'
            ]
        },
        pwa: {
            title: 'Parent App (PWA), Notices & IEMIS',
            badge: 'Mobile & Compliance',
            desc: 'Install SMS Academy directly on Android, iOS, or Desktop—no app store needed. Send targeted push notifications, run parent surveys, and export Nepal IEMIS & SEE data.',
            points: [
                '✓ Installable offline-ready Progressive Web App',
                '✓ Instant Web Push alerts to parents & staff',
                '✓ Role-targeted notice board & BS/AD calendar',
                '✓ Nepal IEMIS profile & SEE candidate export'
            ]
        }
    };

    document.querySelectorAll('.tour-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tour-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const t = tourData[btn.dataset.tour];
            document.getElementById('tour-title').textContent = t.title;
            document.getElementById('tour-badge').textContent = t.badge;
            document.getElementById('tour-desc').textContent = t.desc;
            document.getElementById('tour-points').innerHTML = t.points.map(p => `<li>${p}</li>`).join('');
        });
    });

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
    const draftStatus = document.getElementById('draft-status');
    const DRAFT_KEY = 'sms_academy_demo_draft';

    if (demoForm) {
        // Forgiving UX: Restore saved draft so visitors never lose their work
        try {
            const saved = JSON.parse(localStorage.getItem(DRAFT_KEY) || '{}');
            Object.entries(saved).forEach(([name, val]) => {
                const field = demoForm.elements.namedItem(name);
                if (field && !field.value && val) field.value = val;
            });
            if (Object.keys(saved).length && draftStatus) {
                draftStatus.style.display = 'inline';
                draftStatus.textContent = 'Draft restored';
            }
        } catch {}

        demoForm.addEventListener('input', () => {
            const data = {};
            ['full_name', 'email', 'phone', 'school_name', 'province', 'student_count_range', 'interested_plan', 'message'].forEach(k => {
                const el = demoForm.elements.namedItem(k);
                if (el && el.value) data[k] = el.value;
            });
            try {
                localStorage.setItem(DRAFT_KEY, JSON.stringify(data));
                if (draftStatus) {
                    draftStatus.style.display = 'inline';
                    draftStatus.textContent = 'Saved just now';
                }
            } catch {}
        });

        demoForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            demoFeedback.style.display = 'none';
            const submitBtn = demoForm.querySelector('button[type="submit"]');
            const originalLabel = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Sending your request...';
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
                    demoFeedback.textContent = `Got it! We'll be in touch soon. (Ref: ${json.reference_id})`;
                    demoForm.reset();
                    localStorage.removeItem(DRAFT_KEY);
                    if (draftStatus) draftStatus.style.display = 'none';
                } else {
                    demoFeedback.className = 'alert alert-error';
                    demoFeedback.textContent = json.message || "Hmm, one of the fields didn't look quite right. Could you double-check and try again?";
                }
            } catch {
                demoForm.submit();
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = originalLabel;
            }
        });
    }
    // Google Antigravity Interactive Zero-Gravity Particle Canvas
    const canvas = document.getElementById('agy-particles-canvas');
    const hero = document.getElementById('agy-hero');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (canvas && hero && !reducedMotion) {
        const ctx = canvas.getContext('2d');
        const palette = ['#D45D3B', '#1F3A3D', '#E09F3E', '#2F6F5E'];
        let w = 0, h = 0, particles = [];
        const mouse = { x: -9999, y: -9999 };

        const resize = () => {
            const rect = hero.getBoundingClientRect();
            w = canvas.width = rect.width;
            h = canvas.height = rect.height;
            const count = Math.min(64, Math.max(28, Math.floor((w * h) / 18000)));
            particles = Array.from({ length: count }, () => ({
                x: Math.random() * w,
                y: Math.random() * h,
                vx: (Math.random() - 0.5) * 0.35,
                vy: -(0.18 + Math.random() * 0.42),
                r: 1.4 + Math.random() * 2.2,
                color: palette[Math.floor(Math.random() * palette.length)],
                alpha: 0.25 + Math.random() * 0.55
            }));
        };

        hero.addEventListener('mousemove', (e) => {
            const rect = hero.getBoundingClientRect();
            mouse.x = e.clientX - rect.left;
            mouse.y = e.clientY - rect.top;
        }, { passive: true });
        hero.addEventListener('mouseleave', () => { mouse.x = -9999; mouse.y = -9999; });
        window.addEventListener('resize', resize, { passive: true });
        resize();

        const tick = () => {
            ctx.clearRect(0, 0, w, h);
            for (let i = 0; i < particles.length; i++) {
                const p = particles[i];
                const dx = p.x - mouse.x;
                const dy = p.y - mouse.y;
                const dist = Math.hypot(dx, dy);
                if (dist < 130 && dist > 0) {
                    const force = (130 - dist) / 130;
                    p.x += (dx / dist) * force * 2.2;
                    p.y += (dy / dist) * force * 2.2;
                }
                p.x += p.vx;
                p.y += p.vy;
                if (p.y < -10) { p.y = h + 10; p.x = Math.random() * w; }
                if (p.x < -10) p.x = w + 10;
                if (p.x > w + 10) p.x = -10;

                ctx.globalAlpha = p.alpha;
                ctx.fillStyle = p.color;
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fill();

                for (let j = i + 1; j < particles.length; j++) {
                    const q = particles[j];
                    const d = Math.hypot(p.x - q.x, p.y - q.y);
                    if (d < 105) {
                        ctx.globalAlpha = (1 - d / 105) * 0.14;
                        ctx.strokeStyle = '#D45D3B';
                        ctx.lineWidth = 0.8;
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(q.x, q.y);
                        ctx.stroke();
                    }
                }
            }
            requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    }

    // Scroll Reveal Observer (Digital Nepal smooth entrance)
    const reveals = document.querySelectorAll('.dn-reveal');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        reveals.forEach(el => observer.observe(el));
    } else {
        reveals.forEach(el => el.classList.add('is-visible'));
    }
});
</script>
@endpush
