@extends('layouts.landing')

@section('content')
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
                        <a href="{{ route('landing.demo') }}" class="btn {{ $plan->is_popular ? 'btn-warm' : 'btn-primary' }} select-plan-btn" data-plan="{{ $plan->name }}" style="margin-top:auto;">
                            {{ $plan->cta_label }}
                        </a>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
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
</script>
@endpush
