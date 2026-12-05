@extends('layouts.landing')

@section('content')
<!-- FAQ -->
<section class="section" id="faq">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Clear Answers</span>
            <h2>Questions schools usually ask <em>before</em> switching</h2>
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
