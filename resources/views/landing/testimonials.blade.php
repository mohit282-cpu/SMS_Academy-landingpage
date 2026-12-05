@extends('layouts.landing')

@section('content')
<!-- TESTIMONIALS -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Human Stories</span>
            <h2>Loved by principals, coordinators, and <em>busy</em> school offices</h2>
            <p>Real feedback from teams who traded late-night spreadsheet reconciliations for calmer evenings.</p>
        </div>

        <div class="testimonial-grid">
            @foreach ($testimonials as $item)
                <article class="testimonial-card">
                    <div>
                        @if($item->metric_badge)
                            <span class="module-badge" style="margin-bottom: 16px; display: inline-block;">{{ $item->metric_badge }}</span>
                        @endif
                        <blockquote>“{{ $item->quote }}”</blockquote>
                    </div>
                    <div class="author-row">
                        <div class="author-avatar">{{ collect(explode(' ', $item->author_name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('') }}</div>
                        <div>
                            <strong style="display:block; font-size:0.95rem;">{{ $item->author_name }}</strong>
                            <span style="font-size:0.82rem; color: var(--ink-500);">{{ $item->author_role }}, {{ $item->school_name }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
