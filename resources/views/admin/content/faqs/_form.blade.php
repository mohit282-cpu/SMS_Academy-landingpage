@section('header')
<div class="section-header">
    <span class="section-tag">FAQ</span>
    <h2>{{ $faq ? 'Edit FAQ' : 'Add FAQ' }}</h2>
    <p>{{ $faq ? 'Update the question and answer shown on the landing page.' : 'Create a new FAQ for the landing page.' }}</p>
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
            <label for="question">Question</label>
            <input type="text" id="question" name="question" class="form-control" required value="{{ old('question', $faq?->question ?? '') }}" placeholder="What technology stack powers SMS Academy?">
        </div>

        <div class="form-group">
            <label for="answer">Answer</label>
            <textarea id="answer" name="answer" class="form-control" required>{{ old('answer', $faq?->answer ?? '') }}</textarea>
        </div>

        <div class="form-group">
            <label for="category">Category</label>
            <input type="text" id="category" name="category" class="form-control" value="{{ old('category', $faq?->category ?? '') }}" placeholder="Architecture">
        </div>

        <div class="form-group">
            <label for="sort_order">Sort Order</label>
            <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $faq?->sort_order ?? 0) }}">
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">{{ $button }}</button>
            <a href="{{ route('admin.content.faqs.index') }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>
@endsection