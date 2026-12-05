@extends('admin.layout')

@php
$title = 'FAQs';
@endphp

@section('header')
<div class="section-header">
    <span class="section-tag">FAQs</span>
    <h2>FAQs</h2>
    <p>Controls the clear answers shown on the landing page.</p>
</div>
<div class="toolbar">
    <a href="{{ route('admin.content.faqs.create') }}" class="btn btn-primary">+ Add FAQ</a>
</div>
@endsection

@section('content')
@if ($faqs->count())
<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:60px;">#</th>
                <th>Question</th>
                <th>Answer</th>
                <th>Category</th>
                <th style="width:90px;">Order</th>
                <th style="width:140px;">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($faqs as $faq)
            <tr>
                <td class="text-mono">{{ $faq->id }}</td>
                <td>{{ $faq->question }}</td>
                <td>{{ $faq->answer }}</td>
                <td>{{ $faq->category ?? '—' }}</td>
                <td>{{ $faq->sort_order }}</td>
                <td class="actions-cell">
                    <a href="{{ route('admin.content.faqs.edit', $faq) }}" class="btn btn-ghost btn-sm" style="padding:4px 10px;">Edit</a>
                    <form action="{{ route('admin.content.faqs.destroy', $faq) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this FAQ?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $faqs->links() }}
@else
<div class="empty-state">No FAQs yet.</div>
@endif
@endsection