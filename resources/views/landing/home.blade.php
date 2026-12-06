@extends('layouts.landing')

@section('content')
<!-- SECTION 1: HERO WITH REAL DESKTOP & MOBILE SCREENSHOTS -->
<section class="hero">
    <div class="container hero-grid">
        <div class="dn-hero-stagger">
            <div class="dn-eyebrow">
                @include('partials.icon', ['type' => 'calendar', 'size' => '0.95rem', 'color' => '#B84323'])
                <span id="hero-greeting">{{ $site['hero_eyebrow'] ?? 'Built for Nepali Schools · Dual BS & AD' }}</span>
            </div>
            <h1>
                {{ $site['hero_title_prefix'] ?? 'Run your whole school without chasing' }}
                <em class="hero-word-underline">
                    {{ $site['hero_title_highlight'] ?? 'spreadsheets.' }}
                    <svg viewBox="0 0 240 14" fill="none" style="position:absolute; left:0; bottom:-5px; width:100%; height:10px; pointer-events:none;" aria-hidden="true">
                        <path d="M3 10C65 3 165 2 237 9" stroke="#B84323" stroke-width="3.4" stroke-linecap="round"/>
                    </svg>
                </em>
            </h1>
            <p class="hero-lead">
                {{ $site['hero_subtitle'] ?? 'Admissions, daily attendance, fee billing, exam report cards, library loans, and parent updates stay connected in one place—so your staff never enters the same student details twice.' }}
            </p>

            <div class="hero-ctas">
                <a href="{{ route('landing.demo') }}" class="btn btn-brand btn-lg">
                    <span>{{ $site['hero_primary_cta'] ?? 'Book a Free Demo' }}</span>
                    @include('partials.icon', ['type' => 'arrow-right', 'size' => '1rem'])
                </a>
                <a href="#tour" class="btn btn-outline btn-lg">{{ $site['hero_secondary_cta'] ?? 'See Inside the Software' }}</a>
            </div>

            <div class="hero-meta">
                <div>
                    <div class="meta-val">{{ $site['hero_stat_1_val'] ?? '7 Roles' }}</div>
                    <div class="meta-lbl">{{ $site['hero_stat_1_lbl'] ?? 'Principal, Staff, Parents & Students' }}</div>
                </div>
                <div>
                    <div class="meta-val">{{ $site['hero_stat_2_val'] ?? 'BS & AD' }}</div>
                    <div class="meta-lbl">{{ $site['hero_stat_2_lbl'] ?? 'Nepali & English dates synced' }}</div>
                </div>
                <div>
                    <div class="meta-val">{{ $site['hero_stat_3_val'] ?? '753 Palikas' }}</div>
                    <div class="meta-lbl">{{ $site['hero_stat_3_lbl'] ?? 'Nepal provinces & wards built in' }}</div>
                </div>
            </div>
        </div>

        <!-- Real Live Uncropped Desktop + Mobile Product Screenshots -->
        <div class="hero-showcase" aria-label="Real SMS Academy Desktop and Mobile Software Screenshots">
            <div class="desktop-frame">
                <div class="desktop-frame-bar">
                    <div class="frame-dots"><span></span><span></span><span></span></div>
                    <span>one.smsacademy0.dpdns.org — Desktop Dashboard</span>
                </div>
                <img src="{{ asset('screenshots/desktop-dashboard.webp') }}"
                     alt="SMS Academy live desktop dashboard showing student overview, teachers, classes, and quick daily tasks"
                     width="1440" height="900">
            </div>
            <div class="mobile-frame">
                <img src="{{ asset('screenshots/mobile-dashboard.webp') }}"
                     alt="SMS Academy mobile phone dashboard showing compact top bar and bottom Liquid Glass navigation dock"
                     width="780" height="1688">
            </div>
        </div>
    </div>
</section>

@if(($site['show_marquee'] ?? '1') === '1')
@php
    $marqueeLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $site['marquee_items'] ?? ''))));
    if (empty($marqueeLines)) {
        $marqueeLines = [
            'One-Tap Daily Attendance (BS & AD)',
            'Error-Free Fee Billing & Dual-Dated Receipts',
            'CDC Letter Grading, 4.0 GPA & Marksheets',
            'Sibling-Linked Parent Portal',
            'Library Book Loans & Overdue Fines',
            'Bus Routes, Hostel Beds & Visitor Logs',
            '7 Provinces • 77 Districts • 753 Palikas',
            'Installable Mobile App (No App Store Needed)',
        ];
    }
@endphp
<!-- INFINITE MARQUEE -->
<div class="dn-roll" aria-label="Key School Workflows">
    <div class="dn-roll-track">
        @for ($i = 0; $i < 2; $i++)
            <div class="dn-roll-group" @if($i === 1) aria-hidden="true" @endif>
                @foreach($marqueeLines as $line)
                    <span class="dn-roll-item"><span class="dn-roll-dot"></span>{{ $line }}</span>
                @endforeach
            </div>
        @endfor
    </div>
</div>
@endif

@if(($site['show_tour_section'] ?? '1') === '1')
<!-- SECTION 2: END-TO-END SCHOOL LIFECYCLE & BESPOKE WORKFLOW SVG -->
<section class="section" id="tour">
    <div class="container dn-reveal">
        <div class="section-header">
            <h2>{{ $site['tour_heading'] ?? 'From first admission to graduation—every school task connects automatically.' }}</h2>
            <p>{{ $site['tour_subheading'] ?? 'When your front desk admits a student once, their class roster, attendance register, fee ledger, library card, and parent portal are ready right away.' }}</p>
        </div>

        <!-- Custom Hand-Crafted Editorial Flow Diagram (SVG) -->
        <div class="liquid-glass-card workflow-svg-card" style="margin-bottom: 28px; padding: 20px 24px;">
            <svg viewBox="0 0 1000 110" width="1000" height="110" style="width:100%; height:auto; display:block;" fill="none" role="img" aria-label="Connected school workflow from Admission to Parent Updates">
                <path d="M90 42 C 190 12, 230 72, 310 42 S 440 12, 510 42 S 650 72, 720 42 S 850 12, 910 42" stroke="#1E5F63" stroke-width="2.2" stroke-dasharray="6 6" stroke-linecap="round"/>
                <circle cx="90" cy="42" r="18" fill="#FCECE6" stroke="#B84323" stroke-width="2"/>
                <text x="90" y="47" text-anchor="middle" fill="#A93B1D" font-size="12" font-weight="700" font-family="Plus Jakarta Sans, sans-serif">01</text>
                <text x="90" y="84" text-anchor="middle" fill="#23201C" font-size="13" font-weight="600" font-family="Plus Jakarta Sans, sans-serif">Admission</text>

                <circle cx="300" cy="42" r="18" fill="#E2F2EC" stroke="#19543E" stroke-width="2"/>
                <text x="300" y="47" text-anchor="middle" fill="#19543E" font-size="12" font-weight="700" font-family="Plus Jakarta Sans, sans-serif">02</text>
                <text x="300" y="84" text-anchor="middle" fill="#23201C" font-size="13" font-weight="600" font-family="Plus Jakarta Sans, sans-serif">Roll Call (BS/AD)</text>

                <circle cx="505" cy="42" r="18" fill="#E4EFF9" stroke="#1D4B7A" stroke-width="2"/>
                <text x="505" y="47" text-anchor="middle" fill="#1D4B7A" font-size="12" font-weight="700" font-family="Plus Jakarta Sans, sans-serif">03</text>
                <text x="505" y="84" text-anchor="middle" fill="#23201C" font-size="13" font-weight="600" font-family="Plus Jakarta Sans, sans-serif">Exams &amp; GPA</text>

                <circle cx="710" cy="42" r="18" fill="#FCECE6" stroke="#B84323" stroke-width="2"/>
                <text x="710" y="47" text-anchor="middle" fill="#A93B1D" font-size="12" font-weight="700" font-family="Plus Jakarta Sans, sans-serif">04</text>
                <text x="710" y="84" text-anchor="middle" fill="#23201C" font-size="13" font-weight="600" font-family="Plus Jakarta Sans, sans-serif">Fee Receipts</text>

                <circle cx="910" cy="42" r="18" fill="#E2F2EC" stroke="#19543E" stroke-width="2"/>
                <text x="910" y="47" text-anchor="middle" fill="#19543E" font-size="12" font-weight="700" font-family="Plus Jakarta Sans, sans-serif">05</text>
                <text x="910" y="84" text-anchor="middle" fill="#23201C" font-size="13" font-weight="600" font-family="Plus Jakarta Sans, sans-serif">Parent Phone</text>
            </svg>
        </div>

        <!-- 5-Stage School Year Lifecycle -->
        <div class="lifecycle-grid">
            <div class="lifecycle-step liquid-glass-card">
                <span class="lifecycle-num">01</span>
                <h3>Admission &amp; Parent Link</h3>
                <p>Register students with BS/AD birth dates, assign an admission number, and link siblings to one parent login.</p>
            </div>
            <div class="lifecycle-step liquid-glass-card">
                <span class="lifecycle-num">02</span>
                <h3>Daily Attendance &amp; Classes</h3>
                <p>Teachers mark classroom roll call in seconds, share homework &amp; notes, and follow conflict-free timetables.</p>
            </div>
            <div class="lifecycle-step liquid-glass-card">
                <span class="lifecycle-num">03</span>
                <h3>Exams &amp; Marksheets</h3>
                <p>Enter term marks in a clean grid, review class broadsheets, and issue PIN-protected PDF report cards.</p>
            </div>
            <div class="lifecycle-step liquid-glass-card">
                <span class="lifecycle-num">04</span>
                <h3>Fee Counter &amp; Library</h3>
                <p>Collect tuition, bus, and hostel fees in NPR with zero double-charging, and track library books &amp; fines.</p>
            </div>
            <div class="lifecycle-step liquid-glass-card">
                <span class="lifecycle-num">05</span>
                <h3>Promotion &amp; Alumni</h3>
                <p>Move passing classes up to the next academic year in bulk and keep graduated student records safely archived.</p>
            </div>
        </div>

        <!-- Interactive "Inside the Software" Tour with Uncropped Desktop + Mobile Screenshots -->
        <div class="section-header" style="margin-bottom: 22px;">
            <h2 style="font-size: clamp(1.55rem, 2.7vw, 2.1rem);">Click any school desk below to inspect the real desktop and mobile screens.</h2>
        </div>

        <div class="tour-shell">
            <div class="tour-nav" role="tablist" aria-label="Software Workspace Tour">
                <button type="button" class="tour-btn active" data-tour="admissions">
                    @include('partials.icon', ['type' => 'academic', 'size' => '1.3rem', 'color' => '#FDBA74'])
                    <div>
                        <strong>1. Admissions &amp; Student Records</strong>
                        <span>Student profiles, sibling links &amp; class rosters</span>
                    </div>
                </button>
                <button type="button" class="tour-btn" data-tour="attendance">
                    @include('partials.icon', ['type' => 'calendar', 'size' => '1.3rem', 'color' => '#FDBA74'])
                    <div>
                        <strong>2. Daily Attendance (BS &amp; AD)</strong>
                        <span>Fast classroom roll call on tablet, phone &amp; PC</span>
                    </div>
                </button>
                <button type="button" class="tour-btn" data-tour="exams">
                    @include('partials.icon', ['type' => 'exams', 'size' => '1.3rem', 'color' => '#FDBA74'])
                    <div>
                        <strong>3. Exams, CDC Grading &amp; Marksheets</strong>
                        <span>Batch mark entry, 4.0 GPA &amp; report cards</span>
                    </div>
                </button>
                <button type="button" class="tour-btn" data-tour="billing">
                    @include('partials.icon', ['type' => 'finance', 'size' => '1.3rem', 'color' => '#FDBA74'])
                    <div>
                        <strong>4. Fee Counter &amp; Payment Receipts</strong>
                        <span>Monthly invoices, partial payments &amp; PDF receipts</span>
                    </div>
                </button>
                <button type="button" class="tour-btn" data-tour="library">
                    @include('partials.icon', ['type' => 'library', 'size' => '1.3rem', 'color' => '#FDBA74'])
                    <div>
                        <strong>5. Library Catalog &amp; Book Loans</strong>
                        <span>Book inventory, issue/return &amp; overdue fines</span>
                    </div>
                </button>
            </div>

            <div class="tour-screen" id="tour-screen">
                <div>
                    <div class="tour-screen-head">
                        <h3 id="tour-title" style="margin:0; font-family:var(--font-display); font-size:1.5rem;">Admissions &amp; Student Records</h3>
                        <span class="tour-screen-badge" id="tour-badge">Front Office &amp; Admin</span>
                    </div>
                    <p id="tour-desc" style="margin:0; color:var(--dn-on-navy-2); font-size:0.93rem;">
                        Keep every student’s admission number, photo, BS/AD birthday, Palika address, and parent contact in one organized place—with siblings automatically linked to a single parent account.
                    </p>
                    <ul class="tour-points" id="tour-points">
                        <li><span>Automatic admission numbers (ADM_No)</span></li>
                        <li><span>Siblings linked under one parent login</span></li>
                        <li><span>Bulk class promotion at year-end</span></li>
                        <li><span>Graduated alumni archive</span></li>
                    </ul>
                </div>

                <div class="tour-visual-pair">
                    <img id="tour-desktop-img"
                         class="tour-desktop-shot"
                         src="{{ asset('screenshots/desktop-admissions.webp') }}"
                         alt="SMS Academy Admissions desktop screen"
                         loading="lazy">
                    <div class="tour-mobile-wrap">
                        <img id="tour-mobile-img"
                             class="tour-mobile-shot"
                             src="{{ asset('screenshots/mobile-admissions.webp') }}"
                             alt="SMS Academy Admissions mobile screen"
                             loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

@if(($site['show_mobile_gallery'] ?? '1') === '1')
<!-- SECTION 3: TRUE MOBILE EXPERIENCE GALLERY -->
<section class="section" id="mobile-views">
    <div class="container dn-reveal">
        <div class="section-header">
            <h2>{{ $site['mobile_heading'] ?? 'Teachers, accountants, and parents can use it right from their phones.' }}</h2>
            <p>{{ $site['mobile_subheading'] ?? 'Every mobile screen includes the floating Liquid Glass navigation bar at the bottom so daily roll call, fee checks, and report cards feel natural with one thumb.' }}</p>
        </div>

        <div class="mobile-gallery-grid">
            <div class="mobile-shot-card liquid-glass-card">
                <div class="mobile-shot-phone">
                    <img src="{{ asset('screenshots/mobile-dashboard.webp') }}" alt="Mobile dashboard view on 390px phone screen" loading="lazy">
                </div>
                <strong>School Overview</strong>
                <span>Quick daily summary &amp; notices</span>
            </div>
            <div class="mobile-shot-card liquid-glass-card">
                <div class="mobile-shot-phone">
                    <img src="{{ asset('screenshots/mobile-admissions.webp') }}" alt="Mobile student admission form screen" loading="lazy">
                </div>
                <strong>Student Admissions</strong>
                <span>4-step enrollment on mobile</span>
            </div>
            <div class="mobile-shot-card liquid-glass-card">
                <div class="mobile-shot-phone">
                    <img src="{{ asset('screenshots/mobile-attendance.webp') }}" alt="Mobile student attendance roll call screen" loading="lazy">
                </div>
                <strong>Classroom Roll Call</strong>
                <span>Mark BS/AD attendance fast</span>
            </div>
            <div class="mobile-shot-card liquid-glass-card">
                <div class="mobile-shot-phone">
                    <img src="{{ asset('screenshots/mobile-billing.webp') }}" alt="Mobile student fee invoices and payments screen" loading="lazy">
                </div>
                <strong>Fee Counter</strong>
                <span>Check ledgers &amp; print receipts</span>
            </div>
            <div class="mobile-shot-card liquid-glass-card">
                <div class="mobile-shot-phone">
                    <img src="{{ asset('screenshots/mobile-exams.webp') }}" alt="Mobile exam marks entry screen" loading="lazy">
                </div>
                <strong>Exam Marks</strong>
                <span>Enter &amp; review term grades</span>
            </div>
            <div class="mobile-shot-card liquid-glass-card">
                <div class="mobile-shot-phone">
                    <img src="{{ asset('screenshots/mobile-library.webp') }}" alt="Mobile library catalogue and loans screen" loading="lazy">
                </div>
                <strong>Library Desk</strong>
                <span>Track books, loans &amp; returns</span>
            </div>
        </div>
    </div>
</section>
@endif

@if(($site['show_people_section'] ?? '1') === '1')
<!-- SECTION 3B: HUMANIZE DETAIL — BUILT FOR EVERY PERSON ON CAMPUS -->
<section class="section" id="people">
    <div class="container dn-reveal">
        <div class="section-header">
            <h2>{{ $site['people_heading'] ?? 'Software that respects the people who run your school.' }}</h2>
            <p>{{ $site['people_subheading'] ?? 'Technology shouldn’t add extra clicks to a busy morning. Here is what a calmer school day looks like for every person on campus.' }}</p>
        </div>

        <div class="human-moments-grid">
            <article class="human-moment-card liquid-glass-card">
                <div class="human-moment-icon">
                    @include('partials.icon', ['type' => 'academic', 'size' => '1.35rem', 'color' => '#A93B1D'])
                </div>
                <div>
                    <h3>For the Principal</h3>
                    <p>Start your morning knowing every class has a teacher, daily attendance is already in, and you don’t have to chase three offices for a single student update.</p>
                </div>
            </article>

            <article class="human-moment-card liquid-glass-card">
                <div class="human-moment-icon">
                    @include('partials.icon', ['type' => 'exams', 'size' => '1.35rem', 'color' => '#19543E'])
                </div>
                <div>
                    <h3>For Teachers</h3>
                    <p>Take classroom roll call in thirty seconds on your phone, enter term marks without fighting spreadsheet formulas, and head home on time.</p>
                </div>
            </article>

            <article class="human-moment-card liquid-glass-card">
                <div class="human-moment-icon">
                    @include('partials.icon', ['type' => 'finance', 'size' => '1.35rem', 'color' => '#A93B1D'])
                </div>
                <div>
                    <h3>For the Accounts Desk</h3>
                    <p>Print a clear receipt in both Nepali and English dates with one click—knowing the system won’t ever double-charge a family even on a busy fee day.</p>
                </div>
            </article>

            <article class="human-moment-card liquid-glass-card">
                <div class="human-moment-icon">
                    @include('partials.icon', ['type' => 'users', 'size' => '1.35rem', 'color' => '#1D4B7A'])
                </div>
                <div>
                    <h3>For Parents &amp; Families</h3>
                    <p>Check all of your children’s attendance, fee balance, and report cards from one simple login—with gentle phone alerts whenever something important happens.</p>
                </div>
            </article>
        </div>
    </div>
</section>
@endif

@if(($site['show_features_section'] ?? '1') === '1')
<!-- SECTION 4: FEATURE MODULES FROM DATABASE -->
<section class="section" id="features">
    <div class="container dn-reveal">
        <div class="section-header">
            <h2>{{ $site['features_heading'] ?? 'Everything your campus needs in one calm workspace.' }}</h2>
            <p>{{ $site['features_subheading'] ?? 'Filter by department to see how SMS Academy supports your academic team, fee counter, library, and families.' }}</p>
        </div>

        <div class="filter-bar" role="group" aria-label="Filter feature modules">
            <button type="button" class="filter-btn active" data-filter="All">All Workflows</button>
            @foreach ($modules->pluck('category')->unique() as $category)
                <button type="button" class="filter-btn" data-filter="{{ $category }}">{{ $category }}</button>
            @endforeach
        </div>

        <div class="modules-grid" id="modules-grid">
            @foreach ($modules as $module)
                <article class="module-card liquid-glass-card" data-category="{{ $module->category }}">
                    <div class="module-head">
                        <div class="module-icon">
                            @include('partials.icon', ['type' => $module->icon, 'size' => '1.35rem', 'color' => '#A93B1D'])
                        </div>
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
@endif

@if(($site['show_rbac_section'] ?? '1') === '1')
<!-- SECTION 5: 7-ROLE ACCESS & NEPAL CALENDAR -->
<section class="section" id="rbac">
    <div class="container dn-reveal">
        <div class="section-header">
            <h2>{{ $site['rbac_heading'] ?? 'Everyone sees what they need—and nothing they shouldn’t.' }}</h2>
            <p>{{ $site['rbac_subheading'] ?? 'Teachers only see their assigned classes, parents only see their own children, and fee records stay strictly within the accounts desk.' }}</p>
        </div>

        <div class="rbac-mobile-hint">Swipe sideways to see all 7 roles →</div>
        <div class="rbac-wrap">
            <div class="table-scroll">
                <table class="rbac-table">
                    <thead>
                        <tr>
                            <th>School Area</th>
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
            <div class="panel-card liquid-glass-card">
                <h3 style="font-family:var(--font-display); font-size:1.45rem; margin:0 0 10px;">Bikram Sambat (BS) &amp; AD Dates Everywhere</h3>
                <p style="color: var(--dn-ink-2); font-size: 0.92rem; margin-bottom: 14px;">
                    Admissions, daily attendance, holiday calendars, and fee receipts show both <strong>Nepali (BS)</strong> and <strong>English (AD)</strong> dates—with all 7 Provinces, 77 Districts, and 753 Palikas built in.
                </p>
                <ul class="module-list">
                    <li>Nepali &amp; English datepicker across every form</li>
                    <li>NPR (Rs.) fee ledgers &amp; printable PDF receipts</li>
                    <li>Bilingual certificates &amp; Nepal IEMIS / SEE readiness</li>
                </ul>
            </div>

            <div class="panel-card liquid-glass-card">
                <h3 style="font-family:var(--font-display); font-size:1.45rem; margin:0 0 10px;">Start Fresh With Zero Leftover Test Data</h3>
                <p style="color: var(--dn-ink-2); font-size: 0.92rem; margin-bottom: 14px;">
                    When your school goes live, you start with a completely clean system—your own school name, crest, active BS academic session, and administrator login, with zero sample students cluttering your registers.
                </p>
                <ul class="module-list">
                    <li>Guided setup of classes, sections, and subjects</li>
                    <li>Import existing student lists from spreadsheets</li>
                    <li>Print smart ID cards &amp; exam admit cards in minutes</li>
                </ul>
            </div>
        </div>
    </div>
</section>
@endif

@if(($site['show_stories_section'] ?? '1') === '1')
<!-- SECTION 5B: REAL SCHOOL VOICES -->
<section class="section" id="stories">
    <div class="container dn-reveal">
        <div class="section-header">
            <h2>{{ $site['stories_heading'] ?? 'Heard from principals and coordinators using it every day.' }}</h2>
            <p>{{ $site['stories_subheading'] ?? 'Real stories from school teams who traded late-night spreadsheet checks for calmer evenings.' }}</p>
        </div>

        <div class="testimonial-grid">
            @foreach ($testimonials as $item)
                <article class="testimonial-card liquid-glass-card">
                    <blockquote>“{{ $item->quote }}”</blockquote>
                    <div style="display:flex; align-items:center; gap:12px;">
                        <div style="width:42px; height:42px; border-radius:50%; background:var(--dn-brand-wash); color:var(--dn-brand-ink); display:grid; place-items:center; font-weight:700; font-size:0.9rem; flex-shrink:0;">
                            {{ collect(explode(' ', $item->author_name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('') }}
                        </div>
                        <div>
                            <strong style="display:block; font-size:0.95rem;">{{ $item->author_name }}</strong>
                            <span style="font-size:0.82rem; color: var(--dn-muted);">{{ $item->author_role }}, {{ $item->school_name }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@if(($site['show_pricing_section'] ?? '1') === '1')
<!-- SECTION 6: PRICING / DEPLOYMENT -->
<section class="section" id="pricing">
    <div class="container dn-reveal">
        <div class="section-header">
            <h2>{{ $site['pricing_heading'] ?? 'Host it on your own school server, or let our team manage it for you.' }}</h2>
            <p>{{ $site['pricing_subheading'] ?? 'Choose the option that fits your school’s size and IT comfort level.' }}</p>
        </div>

        <div class="pricing-toggle" role="group" aria-label="Billing period">
            <button type="button" class="toggle-opt active" data-billing="annual">Annual Billing (Save 20%)</button>
            <button type="button" class="toggle-opt" data-billing="monthly">Monthly</button>
        </div>

        <div class="pricing-grid">
            @foreach ($plans as $plan)
                <article class="price-card liquid-glass-card {{ $plan->is_popular ? 'popular' : '' }}">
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
@endif

@if(($site['show_faq_section'] ?? '1') === '1')
<!-- SECTION 7: FAQ -->
<section class="dn-room-dark section" id="faq">
    <div class="container dn-reveal">
        <div class="section-header">
            <h2>{{ $site['faq_heading'] ?? 'The questions schools usually ask before getting started.' }}</h2>
            <p>{{ $site['faq_subheading'] ?? 'Clear, honest answers—no call required.' }}</p>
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
@endif

@if(($site['show_demo_section'] ?? '1') === '1')
<!-- SECTION 8: DEMO REQUEST FORM -->
<section class="section" id="demo">
    <div class="container demo-grid dn-reveal">
        <div>
            <h2 style="font-family:var(--font-display); font-size: clamp(2rem, 3.3vw, 2.75rem); margin: 0 0 14px; line-height:1.1;">
                {{ $site['demo_heading'] ?? 'See SMS Academy running with your own school’s timetable and fee structure.' }}
            </h2>
            <p style="color: var(--dn-ink-2); margin-bottom: 24px;">
                {{ $site['demo_subheading'] ?? 'Tell us a little about your school, and we’ll set up a calm 20-minute walkthrough showing admissions, BS/AD attendance, report cards, and fee receipts.' }}
            </p>
            <ul class="module-list">
                <li>Tailored to your classes, sections, and fee categories</li>
                <li>Live preview of parent, teacher, and accountant portals</li>
                <li>Help planning a smooth move from paper or Excel</li>
            </ul>
        </div>

        <div class="demo-form-card liquid-glass-card">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:6px; flex-wrap:wrap;">
                <h3 style="margin: 0; font-family:var(--font-display); font-size:1.45rem;">{{ $site['demo_form_title'] ?? 'Let’s walk through it together' }}</h3>
                <span class="draft-actions" id="draft-actions" style="display:none;">
                    <span id="draft-status">Saved just now</span>
                    <button type="button" class="draft-btn" id="draft-clear-btn">Clear</button>
                    <button type="button" class="draft-btn" id="draft-undo-btn" style="display:none;">Undo</button>
                </span>
            </div>
            <p style="margin: 0 0 18px; font-size: 0.88rem; color: var(--dn-muted);">{{ $site['demo_form_subtitle'] ?? 'No sales pressure—we’ll prepare a friendly walkthrough for your team.' }}</p>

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
                        <label for="interested_plan">Preferred Plan</label>
                        <select id="interested_plan" name="interested_plan" class="form-control">
                            @foreach ($plans as $plan)
                                <option value="{{ $plan->name }}" @if(old('interested_plan') === $plan->name || (request('plan') === $plan->name)) selected @endif>{{ $plan->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group full">
                        <label for="message">Anything specific you’d like to see?</label>
                        <textarea id="message" name="message" rows="3" class="form-control" placeholder="e.g. Fee receipts, BS/AD attendance, or exam marksheets...">{{ old('message') }}</textarea>
                    </div>
                    <div class="form-group full">
                        <button type="submit" class="btn btn-brand btn-lg" style="width:100%;">
                            <span>Send it over</span>
                            @include('partials.icon', ['type' => 'arrow-right', 'size' => '1rem'])
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const tourData = {
        admissions: {
            title: 'Admissions & Student Records',
            badge: 'Front Office & Admin',
            desc: 'Keep every student’s admission number, photo, BS/AD birthday, Palika address, and parent contact in one organized place—with siblings automatically linked to a single parent account.',
            points: [
                'Automatic admission numbers (ADM_No)',
                'Siblings linked under one parent login',
                'Bulk class promotion at year-end',
                'Graduated alumni archive'
            ],
            desktop: @json(asset('screenshots/desktop-admissions.webp')),
            mobile: @json(asset('screenshots/mobile-admissions.webp'))
        },
        attendance: {
            title: 'Daily Attendance (BS & AD)',
            badge: 'Teachers & Staff',
            desc: 'Take classroom attendance in a few taps on a tablet, phone, or computer. Track Present, Absent, Late, or Excused status and generate monthly registers for report cards.',
            points: [
                'One-tap classroom roll call',
                'Nepali (BS) & English (AD) dates synced',
                'Staff & teacher daily check-in logs',
                'Printable monthly attendance registers'
            ],
            desktop: @json(asset('screenshots/desktop-attendance.webp')),
            mobile: @json(asset('screenshots/mobile-attendance.webp'))
        },
        exams: {
            title: 'Exams, CDC Grading & Marksheets',
            badge: 'Academic Office',
            desc: 'Run continuous assessments and final exams with Nepal CDC letter grading or 4.0 GPA. Teachers enter marks in a fast grid, and parents unlock report cards with a Scratch PIN.',
            points: [
                'Fast spreadsheet-style mark entry',
                'Nepal CDC letter grades (A+ to E) & GPA',
                'Class-wide broadsheet tabulation',
                'Watermarked PDF marksheets & PINs'
            ],
            desktop: @json(asset('screenshots/desktop-exams.webp')),
            mobile: @json(asset('screenshots/mobile-exams.webp'))
        },
        billing: {
            title: 'Fee Counter & Payment Receipts',
            badge: 'Accountant Desk',
            desc: 'Set up class-wise tuition, bus, and hostel fees in NPR, record partial payments or scholarship waivers safely without duplicate entries, and print dual-dated PDF receipts.',
            points: [
                'Duplicate-safe payment recording',
                'Partial payments & fee concessions',
                'Instant dual-dated (BS/AD) PDF receipts',
                'Staff salary payroll & payslips'
            ],
            desktop: @json(asset('screenshots/desktop-billing.webp')),
            mobile: @json(asset('screenshots/mobile-billing.webp'))
        },
        library: {
            title: 'Library Catalog & Book Loans',
            badge: 'Librarian Desk',
            desc: 'Catalog every book by ISBN and shelf location, let students and teachers request books online, issue and return copies cleanly, and calculate daily overdue fines automatically.',
            points: [
                'Searchable ISBN book catalog',
                'Online book reservation requests',
                'Issue, renewal & return tracking',
                'Automatic daily overdue fines'
            ],
            desktop: @json(asset('screenshots/desktop-library.webp')),
            mobile: @json(asset('screenshots/mobile-library.webp'))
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
            document.getElementById('tour-points').innerHTML = t.points.map(p => `<li><span>${p}</span></li>`).join('');
            document.getElementById('tour-desktop-img').src = t.desktop;
            document.getElementById('tour-mobile-img').src = t.mobile;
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
    const draftActions = document.getElementById('draft-actions');
    const draftStatus = document.getElementById('draft-status');
    const draftClearBtn = document.getElementById('draft-clear-btn');
    const draftUndoBtn = document.getElementById('draft-undo-btn');
    const DRAFT_KEY = 'sms_academy_demo_draft';
    let lastClearedDraft = null;

    if (demoForm) {
        const fields = ['full_name', 'email', 'phone', 'school_name', 'province', 'student_count_range', 'interested_plan', 'message'];
        try {
            const saved = JSON.parse(localStorage.getItem(DRAFT_KEY) || '{}');
            Object.entries(saved).forEach(([name, val]) => {
                const field = demoForm.elements.namedItem(name);
                if (field && !field.value && val) field.value = val;
            });
            if (Object.keys(saved).length && draftActions) {
                draftActions.style.display = 'inline-flex';
                draftStatus.textContent = 'Draft restored';
            }
        } catch {}

        demoForm.addEventListener('input', () => {
            const data = {};
            fields.forEach(k => {
                const el = demoForm.elements.namedItem(k);
                if (el && el.value) data[k] = el.value;
            });
            try {
                localStorage.setItem(DRAFT_KEY, JSON.stringify(data));
                if (draftActions) {
                    draftActions.style.display = 'inline-flex';
                    draftStatus.textContent = 'Saved just now';
                    if (draftClearBtn) draftClearBtn.style.display = 'inline';
                    if (draftUndoBtn) draftUndoBtn.style.display = 'none';
                }
            } catch {}
        });

        if (draftClearBtn && draftUndoBtn) {
            draftClearBtn.addEventListener('click', () => {
                lastClearedDraft = {};
                fields.forEach(k => {
                    const el = demoForm.elements.namedItem(k);
                    if (el && el.value) lastClearedDraft[k] = el.value;
                    if (el && el.tagName !== 'SELECT') el.value = '';
                });
                localStorage.removeItem(DRAFT_KEY);
                draftStatus.textContent = 'Draft cleared';
                draftClearBtn.style.display = 'none';
                draftUndoBtn.style.display = 'inline';
            });

            draftUndoBtn.addEventListener('click', () => {
                if (!lastClearedDraft) return;
                Object.entries(lastClearedDraft).forEach(([k, v]) => {
                    const el = demoForm.elements.namedItem(k);
                    if (el) el.value = v;
                });
                localStorage.setItem(DRAFT_KEY, JSON.stringify(lastClearedDraft));
                draftStatus.textContent = 'Draft restored';
                draftUndoBtn.style.display = 'none';
                draftClearBtn.style.display = 'inline';
            });
        }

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
                    demoFeedback.textContent = `Got it! We'll be in touch soon. (Ref: ${json.reference_id})`;
                    demoForm.reset();
                    localStorage.removeItem(DRAFT_KEY);
                    if (draftActions) draftActions.style.display = 'none';
                } else {
                    demoFeedback.className = 'alert alert-error';
                    demoFeedback.textContent = json.message || "Hmm, one of the fields didn't look quite right. Could you double-check and try again?";
                }
            } catch {
                demoForm.submit();
            } finally {
                submitBtn.disabled = false;
            }
        });
    }

    const reveals = document.querySelectorAll('.dn-reveal');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });
        reveals.forEach(el => observer.observe(el));
    } else {
        reveals.forEach(el => el.classList.add('is-visible'));
    }
});
</script>
@endpush
