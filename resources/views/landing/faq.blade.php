@extends('layouts.landing')

@section('content')
<section class="dn-room-dark section" id="faq">
    <div class="container">
        <div class="section-header">
            <h1>{{ $site['faq_heading'] ?? 'The questions schools usually ask before getting started.' }}</h1>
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
@endsection

@push('scripts')
<script>
document.querySelectorAll('.faq-q').forEach(btn => {
    btn.addEventListener('click', () => {
        btn.closest('.faq-item').classList.toggle('open');
    });
});
</script>
@endpush
