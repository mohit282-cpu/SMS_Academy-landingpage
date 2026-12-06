@extends('layouts.landing')

@section('content')
<section class="section" id="features">
    <div class="container">
        <div class="section-header">
            <h1>Everything your school team needs in one calm workspace.</h1>
            <p>Filter by department to see how SMS Academy supports admissions, daily roll call, exam grading, fee billing, and library loans.</p>
        </div>

        <div class="filter-bar" role="group" aria-label="Filter feature modules">
            <button type="button" class="filter-btn active" data-filter="All">All Workflows</button>
            @foreach ($categories as $category)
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
@endsection

@push('scripts')
<script>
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
</script>
@endpush
