@extends('layouts.landing')

@section('content')
<section class="section" id="demo">
    <div class="container demo-grid">
        <div>
            <h1 style="font-family:var(--font-display); font-size: clamp(2rem, 3.4vw, 2.85rem); margin: 0 0 16px; line-height:1.12;">
                {{ $site['demo_heading'] ?? 'See SMS Academy running with your own school’s timetable and fee structure.' }}
            </h1>
            <p style="color: var(--dn-ink-2); margin-bottom: 24px; font-size:1.02rem; max-width: 52ch;">
                {{ $site['demo_subheading'] ?? 'Share a few details about your school and we’ll set up a calm 20-minute walkthrough covering admissions, BS/AD attendance, exam report cards, and fee receipts.' }}
            </p>
            <ul class="module-list">
                <li>Tailored to your classes, sections, and fee categories</li>
                <li>Live walkthrough of teacher, accountant, and parent views</li>
                <li>Friendly guidance for moving away from paper or Excel</li>
            </ul>
        </div>

        <div class="demo-form-card liquid-glass-card">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:6px;">
                <h2 style="margin: 0; font-family:var(--font-display); font-size:1.45rem;">{{ $site['demo_form_title'] ?? 'Let’s walk through it together' }}</h2>
                <span id="draft-status" style="font-size:0.76rem; color:var(--dn-muted); display:none;">Saved just now</span>
            </div>
            <p style="margin: 0 0 18px; font-size: 0.88rem; color: var(--dn-muted);">{{ $site['demo_form_subtitle'] ?? 'No sales pressure—just a helpful walkthrough for your team.' }}</p>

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
                                <option value="{{ $plan->name }}" @if(old('interested_plan') === $plan->name || request('plan') === $plan->name) selected @endif>{{ $plan->name }}</option>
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
@endsection

@push('scripts')
<script>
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
                if (draftStatus) draftStatus.style.display = 'none';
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
</script>
@endpush
