@extends('admin.layout')

@section('title', 'Newsletter Subscribers')

@section('content')
<div class="admin-head">
    <div>
        <span class="section-tag">Newsletter</span>
        <h1>Subscribers</h1>
        <p style="color:var(--dn-muted); margin:6px 0 0;">All email subscribers collected from the landing page footer.</p>
    </div>
    <a href="{{ route('admin.leads') }}" class="btn btn-secondary btn-sm">View Demo Leads →</a>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Email Address</th>
                <th>Source</th>
                <th>Subscribed</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($subscribers as $sub)
                <tr>
                    <td class="text-mono" style="font-size:0.82rem;">{{ $sub->id }}</td>
                    <td><strong>{{ $sub->email }}</strong></td>
                    <td style="font-size:0.84rem;">{{ $sub->source ?? 'footer' }}</td>
                    <td style="font-size:0.82rem; color:var(--dn-muted);">{{ $sub->subscribed_at?->diffForHumans() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty-state">No newsletter subscribers yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:20px;">
    {{ $subscribers->links() }}
</div>
@endsection
