@section('header')
<div class="section-header">
    <span class="section-tag">Feature Module</span>
    <h2>{{ $feature ? 'Edit Feature Module' : 'Add Feature Module' }}</h2>
    <p>{{ $feature ? 'Update the workflow card shown on the landing page.' : 'Create a new workflow card for the landing page.' }}</p>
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
            <label for="slug">Slug <span style="font-weight:400;">(unique, e.g. academic-lifecycle)</span></label>
            <input type="text" id="slug" name="slug" class="form-control" required value="{{ old('slug', $feature?->slug ?? '') }}" placeholder="academic-lifecycle">
        </div>

        <div class="form-group">
            <label for="category">Category</label>
            <input type="text" id="category" name="category" class="form-control" required value="{{ old('category', $feature?->category ?? '') }}" placeholder="Academic">
        </div>

        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" class="form-control" required value="{{ old('title', $feature?->title ?? '') }}" placeholder="Student Lifecycle &amp; Bulk Promotions">
        </div>

        <div class="form-group">
            <label for="subtitle">Subtitle</label>
            <input type="text" id="subtitle" name="subtitle" class="form-control" value="{{ old('subtitle', $feature?->subtitle ?? '') }}" placeholder="From Admission Inquiry to Alumni Archive">
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="form-control">{{ old('description', $feature?->description ?? '') }}</textarea>
        </div>

        <div class="form-group">
            <label for="highlights">Highlights <span style="font-weight:400;">(one per line)</span></label>
            <textarea id="highlights" name="highlights" class="form-control">{{ old('highlights', $feature?->highlights ? implode("\n", $feature->highlights) : '') }}</textarea>
            <div class="help">Each line becomes a bullet point on the feature card.</div>
        </div>

        <div class="form-group">
            <label for="icon">Icon <span style="font-weight:400;">(academic, exams, finance, calendar, library, security)</span></label>
            <input type="text" id="icon" name="icon" class="form-control" value="{{ old('icon', $feature?->icon ?? '') }}" placeholder="academic">
        </div>

        <div class="form-group">
            <label for="badge">Badge</label>
            <input type="text" id="badge" name="badge" class="form-control" value="{{ old('badge', $feature?->badge ?? '') }}" placeholder="Core Engine">
        </div>

        <div class="form-group">
            <label for="sort_order">Sort Order</label>
            <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $feature?->sort_order ?? 0) }}">
        </div>

        <div class="checkbox-row">
            <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $feature?->is_featured ?? false) ? 'checked' : '' }}>
            <label for="is_featured">Featured on landing page</label>
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">{{ $button }}</button>
            <a href="{{ route('admin.content.features.index') }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>
@endsection