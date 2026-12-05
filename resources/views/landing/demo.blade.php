@extends('layouts.landing')

@section('content')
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
@endsection

@push('scripts')
<script>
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
</script>
@endpush
