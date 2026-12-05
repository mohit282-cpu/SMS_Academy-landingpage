@extends('admin.layout')

@php
$title = 'Feature Modules';
@endphp

@section('header')
<div class="section-header">
    <span class="section-tag">Feature Modules</span>
    <h2>Feature Modules</h2>
    <p>Controls the workflow cards shown on the landing page.</p>
</div>
<div class="toolbar">
    <a href="{{ route('admin.content.features.create') }}" class="btn btn-primary">+ Add Feature Module</a>
</div>
@endsection

@section('content')
@if ($features->count())
<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:60px;">#</th>
                <th>Slug</th>
                <th>Title</th>
                <th>Category</th>
                <th style="width:110px;">Featured</th>
                <th style="width:90px;">Order</th>
                <th style="width:150px;">Icon</th>
                <th style="width:140px;">Badge</th>
                <th style="width:160px;">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($features as $feature)
            <tr>
                <td class="text-mono">{{ $feature->id }}</td>
                <td>{{ $feature->slug }}</td>
                <td>{{ $feature->title }}</td>
                <td>{{ $feature->category }}</td>
                <td><span class="badge-pill {{ $feature->is_featured ? 'badge-true' : 'badge-false' }}">{{ $feature->is_featured ? 'Yes' : 'No' }}</span></td>
                <td>{{ $feature->sort_order }}</td>
                <td>{{ $feature->icon ?? '—' }}</td>
                <td>{{ $feature->badge ?? '—' }}</td>
                <td class="actions-cell">
                    <a href="{{ route('admin.content.features.edit', $feature) }}" class="btn btn-ghost btn-sm" style="padding:4px 10px;">Edit</a>
                    <form action="{{ route('admin.content.features.destroy', $feature) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this feature module?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $features->links() }}
@else
<div class="empty-state">No feature modules yet. Add one to display workflow cards on the landing page.</div>
@endif
@endsection
