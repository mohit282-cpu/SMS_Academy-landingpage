@extends('layouts.landing')

@section('content')
<section class="section" id="pricing">
    <div class="container">
        <div class="section-header">
            <h1>{{ $site['pricing_heading'] ?? 'Host it on your own school server, or let our team manage it for you.' }}</h1>
            <p>{{ $site['pricing_subheading'] ?? 'Start free with the self-hosted edition or pick a managed cloud plan with daily backups and priority staff support.' }}</p>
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
                    <p style="margin: 0; font-size: 0.9rem; color: var(--dn-ink-2);">{{ $plan->tagline }}</p>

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

                    <ul class="module-list" style="margin-bottom: 24px;">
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
                ? 'Free <span style="font-size:0.88rem; font-weight:500; color:var(--dn-muted);">MIT</span>'
                : `NPR ${amount.toLocaleString()}<span style="font-size:0.84rem; font-weight:500; color:var(--dn-muted);">/mo</span>`;
        });
    });
});
</script>
@endpush
