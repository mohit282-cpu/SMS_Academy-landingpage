@extends('admin.layout')

@php
$title = 'Pricing Plans';
@endphp

@section('header')
<div class="section-header">
    <span class="section-tag">Pricing Plans</span>
    <h2>Pricing Plans</h2>
    <p>Controls the pricing cards shown on the landing page.</p>
</div>
<div class="toolbar">
    <a href="{{ route('admin.content.pricing.create') }}" class="btn btn-primary">+ Add Pricing Plan</a>
</div>
@endsection

@section('content')
@if ($plans->count())
<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:60px;">#</th>
                <th>Slug</th>
                <th>Name</th>
                <th style="width:120px;">Monthly (NPR)</th>
                <th style="width:120px;">Annual (NPR)</th>
                <th>Student Limit</th>
                <th style="width:110px;">Popular</th>
                <th style="width:150px;">CTA Label</th>
                <th style="width:140px;">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($plans as $plan)
            <tr>
                <td class="text-mono">{{ $plan->id }}</td>
                <td>{{ $plan->slug }}</td>
                <td>{{ $plan->name }}</td>
                <td>{{ number_format($plan->monthly_npr ?? 0) }}</td>
                <td>{{ number_format($plan->annual_npr ?? 0) }}</td>
                <td>{{ $plan->student_limit ?? '—' }}</td>
                <td><span class="badge-pill {{ $plan->is_popular ? 'badge-true' : 'badge-false' }}">{{ $plan->is_popular ? 'Yes' : 'No' }}</span></td>
                <td>{{ $plan->cta_label ?? '—' }}</td>
                <td class="actions-cell">
                    <a href="{{ route('admin.content.pricing.edit', $plan) }}" class="btn btn-ghost btn-sm" style="padding:4px 10px;">Edit</a>
                    <form action="{{ route('admin.content.pricing.destroy', $plan) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this pricing plan?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $plans->links() }}
@else
<div class="empty-state">No pricing plans yet.</div>
@endif
@endsection