@section('header')
<div class="section-header">
    <span class="section-tag">Pricing Plan</span>
    <h2>{{ $plan ? 'Edit Pricing Plan' : 'Add Pricing Plan' }}</h2>
    <p>{{ $plan ? 'Update the pricing card shown on the landing page.' : 'Create a new pricing plan for the landing page.' }}</p>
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
            <label for="slug">Slug <span style="font-weight:400;">(unique, e.g. institution-managed)</span></label>
            <input type="text" id="slug" name="slug" class="form-control" required value="{{ old('slug', $plan?->slug ?? '') }}" placeholder="institution-managed">
        </div>

        <div class="form-group">
            <label for="name">Plan Name</label>
            <input type="text" id="name" name="name" class="form-control" required value="{{ old('name', $plan?->name ?? '') }}" placeholder="Institution Managed">
        </div>

        <div class="form-group">
            <label for="tagline">Tagline</label>
            <input type="text" id="tagline" name="tagline" class="form-control" value="{{ old('tagline', $plan?->tagline ?? '') }}" placeholder="Turnkey cloud hosting, backups &amp; priority onboarding">
        </div>

        <div class="form-group">
            <label for="monthly_npr">Monthly Price (NPR)</label>
            <input type="number" id="monthly_npr" name="monthly_npr" class="form-control" value="{{ old('monthly_npr', $plan?->monthly_npr ?? 0) }}" min="0">
        </div>

        <div class="form-group">
            <label for="annual_npr">Annual Price (NPR)</label>
            <input type="number" id="annual_npr" name="annual_npr" class="form-control" value="{{ old('annual_npr', $plan?->annual_npr ?? 0) }}" min="0">
        </div>

        <div class="form-group">
            <label for="student_limit">Student Limit</label>
            <input type="text" id="student_limit" name="student_limit" class="form-control" value="{{ old('student_limit', $plan?->student_limit ?? '') }}" placeholder="Up to 1,500 Students">
        </div>

        <div class="form-group">
            <label for="billing_note">Billing Note</label>
            <textarea id="billing_note" name="billing_note" class="form-control">{{ old('billing_note', $plan?->billing_note ?? '') }}</textarea>
        </div>

        <div class="form-group">
            <label for="features">Features <span style="font-weight:400;">(one per line)</span></label>
            <textarea id="features" name="features" class="form-control">{{ old('features', $plan?->features ? implode("\n", $plan->features) : '') }}</textarea>
            <div class="help">Each line becomes a bullet point on the pricing card.</div>
        </div>

        <div class="form-group">
            <label for="cta_label">CTA Label</label>
            <input type="text" id="cta_label" name="cta_label" class="form-control" value="{{ old('cta_label', $plan?->cta_label ?? '') }}" placeholder="Book Managed Demo">
        </div>

        <div class="form-group">
            <label for="sort_order">Sort Order</label>
            <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $plan?->sort_order ?? 0) }}">
        </div>

        <div class="checkbox-row">
            <input type="checkbox" id="is_popular" name="is_popular" value="1" {{ old('is_popular', $plan?->is_popular ?? false) ? 'checked' : '' }}>
            <label for="is_popular">Mark as popular (Most Chosen)</label>
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">{{ $button }}</button>
            <a href="{{ route('admin.content.pricing.index') }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>
@endsection