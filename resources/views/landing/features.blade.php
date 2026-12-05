@extends('layouts.landing')

@section('content')
<!-- FEATURE MODULES -->
<section class="section" id="features">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Thoughtful Workflows</span>
            <h2>Designed around <em>real school days</em>, not spreadsheet workarounds</h2>
            <p>Every module below is stored in MySQL and crafted to remove repetitive paperwork for your staff and families.</p>
        </div>

        <div class="filter-bar" role="group" aria-label="Filter feature modules">
            <button type="button" class="filter-btn active" data-filter="All">All Workflows</button>
            @foreach ($categories as $category)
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
