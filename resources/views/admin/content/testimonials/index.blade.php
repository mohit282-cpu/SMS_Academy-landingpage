@extends('admin.layout')

@php
$title = 'Testimonials';
@endphp

@section('header')
<div class="section-header">
    <span class="section-tag">Testimonials</span>
    <h2>Testimonials</h2>
    <p>Controls the human stories shown on the landing page.</p>
</div>
<div class="toolbar">
    <a href="{{ route('admin.content.testimonials.create') }}" class="btn btn-primary">+ Add Testimonial</a>
</div>
@endsection

@section('content')
@if ($testimonials->count())
<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:60px;">#</th>
                <th>Quote</th>
                <th>Author</th>
                <th>Role</th>
                <th>School</th>
                <th style="width:130px;">Metric Badge</th>
                <th style="width:90px;">Order</th>
                <th style="width:140px;">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($testimonials as $t)
            <tr>
                <td class="text-mono">{{ $t->id }}</td>
                <td>{{ $t->quote }}</td>
                <td>{{ $t->author_name }}</td>
                <td>{{ $t->author_role ?? '—' }}</td>
                <td>{{ $t->school_name ?? '—' }}</td>
                <td>{{ $t->metric_badge ?? '—' }}</td>
                <td>{{ $t->sort_order }}</td>
                <td class="actions-cell">
                    <a href="{{ route('admin.content.testimonials.edit', $t) }}" class="btn btn-ghost btn-sm" style="padding:4px 10px;">Edit</a>
                    <form action="{{ route('admin.content.testimonials.destroy', $t) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this testimonial?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $testimonials->links() }}
@else
<div class="empty-state">No testimonials yet.</div>
@endif
@endsection