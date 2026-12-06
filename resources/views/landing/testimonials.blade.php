@extends('layouts.landing')

@section('content')
<section class="section">
    <div class="container">
        <div class="section-header">
            <h1>{{ $site['stories_heading'] ?? 'Loved by principals, coordinators, and busy school offices.' }}</h1>
            <p>{{ $site['stories_subheading'] ?? 'Real stories from school teams who replaced late-night spreadsheet checks with calm, connected daily routines.' }}</p>
        </div>

        <div class="testimonial-grid">
            @foreach ($testimonials as $item)
                <article class="testimonial-card liquid-glass-card">
                    <div>
                        @if($item->metric_badge)
                            <span class="module-badge" style="margin-bottom: 16px; display: inline-block;">{{ $item->metric_badge }}</span>
                        @endif
                        <blockquote>“{{ $item->quote }}”</blockquote>
                    </div>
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
@endsection
