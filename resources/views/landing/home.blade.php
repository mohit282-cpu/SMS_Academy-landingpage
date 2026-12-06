@extends('layouts.landing')

@section('content')
<!-- SECTION 1: HERO WITH REAL DESKTOP & MOBILE SCREENSHOTS -->
<section class="dn-room hero" id="agy-hero">
    <canvas id="agy-particles-canvas" aria-hidden="true"></canvas>
    <div class="container hero-grid">
        <div class="dn-hero-stagger">
            <div class="dn-eyebrow">
                <span class="dn-roll-dot" style="--dot:#D45D3B;"></span>
                Built for Nepali Schools &amp; Colleges · Dual BS &amp; AD Calendar
            </div>
            <h1>Run your whole school <span style="position:relative; display:inline-block;">without chasing spreadsheets.<svg viewBox="0 0 220 14" fill="none" style="position:absolute; left:0; bottom:-6px; width:100%; height:10px; pointer-events:none;" aria-hidden="true"><path d="M3 10C55 3 145 2 217 9" stroke="#D45D3B" stroke-width="3.5" stroke-linecap="round"/></svg></span><span class="dn-caret" aria-hidden="true"></span></h1>
            <p class="hero-lead">
                Admissions, daily attendance, fee billing, exam report cards, library loans, and parent updates stay connected in one place—so your staff never enters the same student details twice.
            </p>

            <div class="hero-ctas">
                <a href="#demo" class="btn btn-brand btn-lg">Book a Free Demo</a>
                <a href="#tour" class="btn btn-outline btn-lg">See Inside the Software</a>
            </div>

            <div class="hero-meta">
                <div>
                    <div class="meta-val">7 Roles</div>
                    <div class="meta-lbl">Principal, Staff, Parents &amp; Students</div>
                </div>
                <div>
                    <div class="meta-val">BS &amp; AD</div>
                    <div class="meta-lbl">Nepali &amp; English dates synced</div>
                </div>
                <div>
                    <div class="meta-val">753 Palikas</div>
                    <div class="meta-lbl">Nepal provinces &amp; wards built in</div>
                </div>
            </div>
        </div>

        <!-- Real Live Desktop + Mobile Product Screenshots -->
        <div class="hero-showcase" aria-label="Real SMS Academy Desktop and Mobile Software Screenshots">
            <div class="desktop-frame">
                <div class="desktop-frame-bar">
                    <div class="frame-dots"><span></span><span></span><span></span></div>
                    <span>one.smsacademy0.dpdns.org — Live School Dashboard</span>
                </div>
                <img src="{{ asset('screenshots/desktop-dashboard.webp') }}"
                     alt="SMS Academy live desktop dashboard showing school overview, attendance, and quick actions"
                     width="1440" height="900">
            </div>
            <div class="mobile-frame">
                <img src="{{ asset('screenshots/mobile-dashboard.webp') }}"
                     alt="SMS Academy mobile phone dashboard view"
                     width="390" height="844">
            </div>
        </div>
    </div>
</section>

<!-- INFINITE MARQUEE -->
<div class="dn-roll" aria-label="Key School Workflows">
    <div class="dn-roll-track">
        @for ($i = 0; $i < 2; $i++)
            <div class="dn-roll-group" @if($i === 1) aria-hidden="true" @endif>
                <span class="dn-roll-item"><span class="dn-roll-dot"></span>One-Tap Daily Attendance (BS &amp; AD)</span>
                <span class="dn-roll-item"><span class="dn-roll-dot"></span>Error-Free Fee Billing &amp; Dual-Dated Receipts</span>
                <span class="dn-roll-item"><span class="dn-roll-dot"></span>CDC Letter Grading, 4.0 GPA &amp; Marksheets</span>
                <span class="dn-roll-item"><span class="dn-roll-dot"></span>Sibling-Linked Parent Portal</span>
                <span class="dn-roll-item"><span class="dn-roll-dot"></span>Library Book Loans &amp; Overdue Fines</span>
                <span class="dn-roll-item"><span class="dn-roll-dot"></span>Bus Routes, Hostel Beds &amp; Visitor Logs</span>
                <span class="dn-roll-item"><span class="dn-roll-dot"></span>7 Provinces • 77 Districts • 753 Palikas</span>
                <span class="dn-roll-item"><span class="dn-roll-dot"></span>Installable Mobile App (No App Store Needed)</span>
            </div>
        @endfor
    </div>
</div>

<!-- SECTION 2: END-TO-END SCHOOL LIFECYCLE & INTERACTIVE SCREEN TOUR -->
<section class="section section-alt" id="tour">
    <div class="container dn-reveal">
        <div class="section-header">
            <span class="section-tag">How It Helps Every Day</span>
            <h2>From first admission to graduation—every school task connects automatically.</h2>
            <p>When your front desk admits a student once, their class roster, attendance register, fee ledger, library card, and parent portal are ready right away.</p>
        </div>

        <!-- 5-Stage School Year Lifecycle -->
        <div class="lifecycle-grid">
            <div class="lifecycle-step dn-card-raise">
                <span class="lifecycle-num">STEP 01</span>
                <h4>Admission &amp; Parent Link</h4>
                <p>Register students with BS/AD birth dates, assign an admission number, and link siblings to one parent login.</p>
            </div>
            <div class="lifecycle-step dn-card-raise">
                <span class="lifecycle-num">STEP 02</span>
                <h4>Daily Attendance &amp; Classes</h4>
                <p>Teachers mark classroom roll call in seconds, share homework &amp; notes, and follow conflict-free timetables.</p>
            </div>
            <div class="lifecycle-step dn-card-raise">
                <span class="lifecycle-num">STEP 03</span>
                <h4>Exams &amp; Marksheets</h4>
                <p>Enter term marks in a clean grid, review class broadsheets, and issue PIN-protected PDF report cards.</p>
            </div>
            <div class="lifecycle-step dn-card-raise">
                <span class="lifecycle-num">STEP 04</span>
                <h4>Fee Counter &amp; Library</h4>
                <p>Collect tuition, bus, and hostel fees in NPR with zero double-charging, and track library books &amp; fines.</p>
            </div>
            <div class="lifecycle-step dn-card-raise">
                <span class="lifecycle-num">STEP 05</span>
                <h4>Promotion &amp; Alumni</h4>
                <p>Move passing classes up to the next academic year in bulk and keep graduated student records safely archived.</p>
            </div>
        </div>

        <!-- Interactive "Inside the Software" Tour with Real Desktop + Mobile Screenshots -->
        <div class="section-header" style="margin-bottom: 24px;">
            <span class="section-tag">Real Software Preview</span>
            <h2 style="font-size: clamp(1.6rem, 2.8vw, 2.2rem);">Click any school desk below to inspect the real screens.</h2>
        </div>

        <div class="tour-shell">
            <div class="tour-nav" role="tablist" aria-label="Software Workspace Tour">
                <button type="button" class="tour-btn active" data-tour="admissions">
                    <strong>1. Admissions &amp; Student Records</strong>
                    <span>Student profiles, sibling links &amp; class rosters</span>
                </button>
                <button type="button" class="tour-btn" data-tour="attendance">
                    <strong>2. Daily Attendance (BS &amp; AD)</strong>
                    <span>Fast classroom roll call on tablet, phone &amp; PC</span>
                </button>
                <button type="button" class="tour-btn" data-tour="exams">
                    <strong>3. Exams, CDC Grading &amp; Marksheets</strong>
                    <span>Batch mark entry, 4.0 GPA &amp; report cards</span>
                </button>
                <button type="button" class="tour-btn" data-tour="billing">
                    <strong>4. Fee Counter &amp; Payment Receipts</strong>
                    <span>Monthly invoices, partial payments &amp; PDF receipts</span>
                </button>
                <button type="button" class="tour-btn" data-tour="library">
                    <strong>5. Library Catalog &amp; Book Loans</strong>
                    <span>Book inventory, issue/return &amp; overdue fines</span>
                </button>
            </div>

            <div class="tour-screen" id="tour-screen">
                <div>
                    <div class="tour-screen-head">
                        <h3 id="tour-title" style="margin:0; font-family:var(--font-display); font-size:1.55rem;">Admissions &amp; Student Records</h3>
                        <span class="tour-screen-badge" id="tour-badge">Front Office &amp; Admin</span>
                    </div>
                    <p id="tour-desc" style="margin:0; color:var(--dn-on-navy-2); font-size:0.93rem;">
                        Keep every student’s admission number, photo, BS/AD birthday, Palika address, and parent contact in one organized place—with siblings automatically linked to a single parent account.
                    </p>
                    <ul class="tour-points" id="tour-points">
                        <li>✓ Automatic admission numbers (ADM_No)</li>
                        <li>✓ Siblings linked under one parent login</li>
                        <li>✓ Bulk class promotion at year-end</li>
                        <li>✓ Graduated alumni archive</li>
                    </ul>
                </div>

                <div class="tour-visual">
                    <img id="tour-desktop-img"
                         class="tour-desktop-shot"
                         src="{{ asset('screenshots/desktop-admissions.webp') }}"
                         alt="SMS Academy Admissions and Student Records desktop screen"
                         loading="lazy">
                    <img id="tour-mobile-img"
                         class="tour-mobile-shot"
                         src="{{ asset('screenshots/mobile-dashboard.webp') }}"
                         alt="SMS Academy mobile screen preview"
                         loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 3: TRUE MOBILE EXPERIENCE GALLERY -->
<section class="section section-surface">
    <div class="container dn-reveal">
        <div class="section-header">
            <span class="section-tag">Works On Any Phone</span>
            <h2>Teachers, accountants, and parents can use it right from their phones.</h2>
            <p>No Play Store or App Store download required. Open it in Chrome or Safari and pin it to your home screen for quick daily roll call, fee checks, and report cards.</p>
        </div>

        <div class="mobile-gallery-grid">
            <div class="mobile-shot-card dn-card-raise">
                <img src="{{ asset('screenshots/mobile-dashboard.webp') }}" alt="Mobile dashboard view on 390px phone screen" loading="lazy">
                <strong>School Overview</strong>
                <span>Quick daily summary</span>
            </div>
            <div class="mobile-shot-card dn-card-raise">
                <img src="{{ asset('screenshots/mobile-attendance.webp') }}" alt="Mobile student attendance roll call screen" loading="lazy">
                <strong>Classroom Roll Call</strong>
                <span>Mark present or absent fast</span>
            </div>
            <div class="mobile-shot-card dn-card-raise">
                <img src="{{ asset('screenshots/mobile-billing.webp') }}" alt="Mobile student fee invoices and payments screen" loading="lazy">
                <strong>Fee Invoices</strong>
                <span>Check dues &amp; receipts</span>
            </div>
            <div class="mobile-shot-card dn-card-raise">
                <img src="{{ asset('screenshots/mobile-exams.webp') }}" alt="Mobile exam marks entry screen" loading="lazy">
                <strong>Exam Marks</strong>
                <span>Enter &amp; review grades</span>
            </div>
            <div class="mobile-shot-card dn-card-raise">
                <img src="{{ asset('screenshots/mobile-library.webp') }}" alt="Mobile library catalogue and loans screen" loading="lazy">
                <strong>Library Desk</strong>
                <span>Track books &amp; returns</span>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 4: FEATURE MODULES FROM DATABASE -->
<section class="section section-alt" id="features">
    <div class="container dn-reveal">
        <div class="section-header">
            <span class="section-tag">Complete School Toolkit</span>
            <h2>Everything your campus needs in one calm workspace.</h2>
            <p>Filter by department to see how SMS Academy supports your academic team, fee counter, library, and families.</p>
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

<!-- SECTION 5: 7-ROLE ACCESS & NEPAL CALENDAR -->
<section class="section section-surface" id="rbac">
    <div class="container dn-reveal">
        <div class="section-header">
            <span class="section-tag">Clear Responsibilities</span>
            <h2>Everyone sees what they need—and nothing they shouldn’t.</h2>
            <p>Teachers only see their assigned classes, parents only see their own children, and fee records stay strictly within the accounts desk.</p>
        </div>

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
            <div class="panel-card">
                <span class="section-tag">Built for Nepal</span>
                <h3 style="font-family:var(--font-display); font-size:1.5rem; margin:0 0 10px;">Bikram Sambat (BS) &amp; AD Dates Everywhere</h3>
                <p style="color: var(--dn-ink-2); font-size: 0.92rem; margin-bottom: 14px;">
                    Admissions, daily attendance, holiday calendars, and fee receipts show both <strong>Nepali (BS)</strong> and <strong>English (AD)</strong> dates—with all 7 Provinces, 77 Districts, and 753 Palikas built in.
                </p>
                <ul class="module-list">
                    <li>Nepali &amp; English datepicker across every form</li>
                    <li>NPR (Rs.) fee ledgers &amp; printable PDF receipts</li>
                    <li>Bilingual certificates &amp; Nepal IEMIS / SEE readiness</li>
                </ul>
            </div>

            <div class="panel-card">
                <span class="section-tag">Clean Onboarding</span>
                <h3 style="font-family:var(--font-display); font-size:1.5rem; margin:0 0 10px;">Start Fresh With Zero Leftover Test Data</h3>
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

<!-- SECTION 6: PRICING / DEPLOYMENT -->
<section class="section section-alt" id="pricing">
    <div class="container dn-reveal">
        <div class="section-header">
            <span class="section-tag">Flexible Plans</span>
            <h2>Host it on your own school server, or let our team manage it for you.</h2>
            <p>Choose the option that fits your school’s size and IT comfort level.</p>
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

<!-- SECTION 7: FAQ -->
<section class="dn-room dn-room-dark section" id="faq">
    <div class="container dn-reveal">
        <div class="section-header">
            <span class="section-tag">Common Questions</span>
            <h2>The questions schools usually ask before getting started.</h2>
            <p>Clear, honest answers—no call required.</p>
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

<!-- SECTION 8: DEMO REQUEST FORM -->
<section class="section section-surface" id="demo">
    <div class="container demo-grid dn-reveal">
        <div>
            <span class="section-tag">Guided Walkthrough</span>
            <h2 style="font-family:var(--font-display); font-size: clamp(2rem, 3.3vw, 2.75rem); margin: 0 0 14px; line-height:1.1;">
                See SMS Academy running with your own school’s timetable and fee structure.
            </h2>
            <p style="color: var(--dn-ink-2); margin-bottom: 24px;">
                Tell us a little about your school, and we’ll set up a calm 20-minute walkthrough showing admissions, BS/AD attendance, report cards, and fee receipts.
            </p>
            <ul class="module-list">
                <li>Tailored to your classes, sections, and fee categories</li>
                <li>Live preview of parent, teacher, and accountant portals</li>
                <li>Help planning a smooth move from paper or Excel</li>
            </ul>
        </div>

        <div class="demo-form-card dn-card">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:6px;">
                <h3 style="margin: 0; font-family:var(--font-display); font-size:1.45rem;">Let’s walk through it together</h3>
                <span id="draft-status" style="font-size:0.76rem; color:var(--dn-muted); display:none;">Saved just now</span>
            </div>
            <p style="margin: 0 0 18px; font-size: 0.88rem; color: var(--dn-muted);">No sales pressure—we’ll prepare a friendly walkthrough for your team.</p>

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
    const tourData = {
        admissions: {
            title: 'Admissions & Student Records',
            badge: 'Front Office & Admin',
            desc: 'Keep every student’s admission number, photo, BS/AD birthday, Palika address, and parent contact in one organized place—with siblings automatically linked to a single parent account.',
            points: [
                '✓ Automatic admission numbers (ADM_No)',
                '✓ Siblings linked under one parent login',
                '✓ Bulk class promotion at year-end',
                '✓ Graduated alumni archive'
            ],
            desktop: @json(asset('screenshots/desktop-admissions.webp')),
            mobile: @json(asset('screenshots/mobile-dashboard.webp'))
        },
        attendance: {
            title: 'Daily Attendance (BS & AD)',
            badge: 'Teachers & Staff',
            desc: 'Take classroom attendance in a few taps on a tablet, phone, or computer. Track Present, Absent, Late, or Excused status and generate monthly registers for report cards.',
            points: [
                '✓ One-tap classroom roll call',
                '✓ Nepali (BS) & English (AD) dates synced',
                '✓ Staff & teacher daily check-in logs',
                '✓ Printable monthly attendance registers'
            ],
            desktop: @json(asset('screenshots/desktop-attendance.webp')),
            mobile: @json(asset('screenshots/mobile-attendance.webp'))
        },
        exams: {
            title: 'Exams, CDC Grading & Marksheets',
            badge: 'Academic Office',
            desc: 'Run continuous assessments and final exams with Nepal CDC letter grading or 4.0 GPA. Teachers enter marks in a fast grid, and parents unlock report cards with a Scratch PIN.',
            points: [
                '✓ Fast spreadsheet-style mark entry',
                '✓ Nepal CDC letter grades (A+ to E) & GPA',
                '✓ Class-wide broadsheet tabulation',
                '✓ Watermarked PDF marksheets & PINs'
            ],
            desktop: @json(asset('screenshots/desktop-exams.webp')),
            mobile: @json(asset('screenshots/mobile-exams.webp'))
        },
        billing: {
            title: 'Fee Counter & Payment Receipts',
            badge: 'Accountant Desk',
            desc: 'Set up class-wise tuition, bus, and hostel fees in NPR, record partial payments or scholarship waivers safely without duplicate entries, and print dual-dated PDF receipts.',
            points: [
                '✓ Duplicate-safe payment recording',
                '✓ Partial payments & fee concessions',
                '✓ Instant dual-dated (BS/AD) PDF receipts',
                '✓ Staff salary payroll & payslips'
            ],
            desktop: @json(asset('screenshots/desktop-billing.webp')),
            mobile: @json(asset('screenshots/mobile-billing.webp'))
        },
        library: {
            title: 'Library Catalog & Book Loans',
            badge: 'Librarian Desk',
            desc: 'Catalog every book by ISBN and shelf location, let students and teachers request books online, issue and return copies cleanly, and calculate daily overdue fines automatically.',
            points: [
                '✓ Searchable ISBN book catalog',
                '✓ Online book reservation requests',
                '✓ Issue, renewal & return tracking',
                '✓ Automatic daily overdue fines'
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
            document.getElementById('tour-points').innerHTML = t.points.map(p => `<li>${p}</li>`).join('');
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
    const draftStatus = document.getElementById('draft-status');
    const DRAFT_KEY = 'sms_academy_demo_draft';

    if (demoForm) {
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

    // Zero-Gravity Warm Particle Canvas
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
            const count = Math.min(54, Math.max(24, Math.floor((w * h) / 20000)));
            particles = Array.from({ length: count }, () => ({
                x: Math.random() * w,
                y: Math.random() * h,
                vx: (Math.random() - 0.5) * 0.3,
                vy: -(0.15 + Math.random() * 0.35),
                r: 1.4 + Math.random() * 2.1,
                color: palette[Math.floor(Math.random() * palette.length)],
                alpha: 0.22 + Math.random() * 0.45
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
                    p.x += (dx / dist) * force * 2.0;
                    p.y += (dy / dist) * force * 2.0;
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
                    if (d < 100) {
                        ctx.globalAlpha = (1 - d / 100) * 0.12;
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

    // Scroll Reveal Observer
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
