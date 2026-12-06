@extends('admin.layout')

@section('title', 'Landing Page Settings')

@section('content')
<div class="admin-head">
    <div>
        <h1>Landing Page &amp; Section Settings</h1>
        <p style="color:var(--ink-500); margin-top:4px;">Control brand copy, hero text, section headings, marquee items, and section visibility across the public landing page.</p>
    </div>
    <a href="{{ route('landing.home') }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">Preview Live Page ↗</a>
</div>

@if(session('saved'))
    <div style="background:rgba(16,185,129,0.12); color:#065f46; border:1px solid rgba(16,185,129,0.3); padding:12px 16px; border-radius:12px; margin-bottom:20px; font-weight:600;">
        {{ session('saved') }}
    </div>
@endif

<form action="{{ route('admin.content.settings.update') }}" method="POST">
    @csrf
    @method('PUT')

    @foreach($settings as $groupName => $items)
        <div class="form-card" style="margin-bottom:24px; max-width:none;">
            <h2 style="font-family:var(--font-display); font-size:1.25rem; margin-bottom:18px; padding-bottom:10px; border-bottom:1px solid var(--border-subtle);">
                {{ $groupName }}
            </h2>

            @if($groupName === 'Section Visibility')
                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 12px 24px;">
                    @foreach($items as $setting)
                        <label class="checkbox-row" style="padding:10px 12px; border-radius:10px; background:rgba(15,23,42,0.03); border:1px solid var(--border-subtle);">
                            <input type="checkbox" name="settings[{{ $setting->key }}]" value="1" {{ $setting->value === '1' ? 'checked' : '' }}>
                            <span>{{ $setting->label }}</span>
                        </label>
                    @endforeach
                </div>
            @else
                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 18px 22px;">
                    @foreach($items as $setting)
                        <div class="form-group" style="{{ $setting->type === 'textarea' ? 'grid-column: 1 / -1;' : '' }} margin-bottom:0;">
                            <label for="setting_{{ $setting->key }}">{{ $setting->label }}</label>
                            @if($setting->type === 'textarea')
                                <textarea id="setting_{{ $setting->key }}" name="settings[{{ $setting->key }}]" class="form-control" rows="{{ $setting->key === 'marquee_items' ? 6 : 3 }}">{{ old('settings.' . $setting->key, $setting->value) }}</textarea>
                            @else
                                <input id="setting_{{ $setting->key }}" type="text" name="settings[{{ $setting->key }}]" class="form-control" value="{{ old('settings.' . $setting->key, $setting->value) }}">
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endforeach

    <div style="display:flex; justify-content:flex-end; gap:12px; margin-bottom:40px;">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Save &amp; Publish Changes</button>
    </div>
</form>
@endsection
