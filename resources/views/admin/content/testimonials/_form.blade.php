@section('header')
<div class="section-header">
    <span class="section-tag">Testimonial</span>
    <h2>{{ $testimonial ? 'Edit Testimonial' : 'Add Testimonial' }}</h2>
    <p>{{ $testimonial ? 'Update the human story shown on the landing page.' : 'Create a new testimonial for the landing page.' }}</p>
</div>
@endsection

@section('content')
<div class="form-card">
    <form action="{{ $action }}" method="{{ $method }}">
        @csrf
        @if ($method !== 'POST')
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="quote">Quote</label>
            <textarea id="quote" name="quote" class="form-control" required>{{ old('quote', $testimonial?->quote ?? '') }}</textarea>
        </div>

        <div class="form-group">
            <label for="author_name">Author Name</label>
            <input type="text" id="author_name" name="author_name" class="form-control" required value="{{ old('author_name', $testimonial?->author_name ?? '') }}" placeholder="Ramesh Adhikari">
        </div>

        <div class="form-group">
            <label for="author_role">Author Role</label>
            <input type="text" id="author_role" name="author_role" class="form-control" value="{{ old('author_role', $testimonial?->author_role ?? '') }}" placeholder="Principal">
        </div>

        <div class="form-group">
            <label for="school_name">School Name</label>
            <input type="text" id="school_name" name="school_name" class="form-control" value="{{ old('school_name', $testimonial?->school_name ?? '') }}" placeholder="Apex Model Secondary School">
        </div>

        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" id="location" name="location" class="form-control" value="{{ old('location', $testimonial?->location ?? '') }}" placeholder="Birendranagar, Karnali Province">
        </div>

        <div class="form-group">
            <label for="metric_badge">Metric Badge</label>
            <input type="text" id="metric_badge" name="metric_badge" class="form-control" value="{{ old('metric_badge', $testimonial?->metric_badge ?? '') }}" placeholder="1,450+ Students">
        </div>

        <div class="form-group">
            <label for="sort_order">Sort Order</label>
            <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $testimonial?->sort_order ?? 0) }}">
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">{{ $button }}</button>
            <a href="{{ route('admin.content.testimonials.index') }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>
@endsection