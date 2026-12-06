@extends('admin.layout')

@section('title', 'Demo Inquiries')

@section('content')
<div class="admin-head">
    <div>
        <span class="section-tag">Lead Management</span>
        <h1>Demo Inquiries</h1>
        <p style="color:var(--dn-muted); margin:6px 0 0;">All demo requests saved to MySQL. Update status as you engage with each school.</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm">← Back to Dashboard</a>
</div>

@if (session('status_updated'))
    <div class="alert alert-success" style="margin-bottom:20px;">{{ session('status_updated') }}</div>
@endif

<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>Ref</th>
                <th>School &amp; Contact</th>
                <th>Province / Size</th>
                <th>Plan</th>
                <th>Status</th>
                <th>Submitted</th>
                <th style="width: 110px;">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($demoRequests as $lead)
                <tr>
                    <td class="text-mono" style="font-size:0.82rem;">SMS-{{ str_pad((string) $lead->id, 5, '0', STR_PAD_LEFT) }}</td>
                    <td>
                        <strong style="font-size:0.9rem;">{{ $lead->school_name }}</strong><br>
                        <span style="color:var(--dn-muted); font-size:0.82rem;">{{ $lead->full_name }} • {{ $lead->email }}
                        @if($lead->phone) • {{ $lead->phone }} @endif</span>
                        @if ($lead->message)
                            <div style="font-size:0.82rem; color:var(--dn-ink-2); margin-top:4px; max-width: 320px;">{{ $lead->message }}</div>
                        @endif
                    </td>
                    <td>{{ $lead->province ?? '—' }}<br><span style="font-size:0.78rem; color:var(--dn-muted);">{{ $lead->student_count_range ?? '—' }}</span></td>
                    <td style="font-size:0.84rem;">{{ $lead->interested_plan ?? '—' }}</td>
                    <td>
                        <form action="{{ route('admin.leads.status', $lead) }}" method="POST" style="display:inline-flex; gap:6px;">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-control" style="min-height:36px; padding:4px 10px; font-size:0.82rem; width:auto;" onchange="this.form.submit()">
                                <option value="new" @selected($lead->status === 'new')>New</option>
                                <option value="contacted" @selected($lead->status === 'contacted')>Contacted</option>
                                <option value="scheduled" @selected($lead->status === 'scheduled')>Scheduled</option>
                            </select>
                        </form>
                    </td>
                    <td style="font-size:0.82rem; color:var(--dn-muted);">{{ $lead->created_at->diffForHumans() }}</td>
                    <td>
                        <a href="mailto:{{ $lead->email }}" class="btn btn-secondary btn-sm">Email</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-state">No demo requests submitted yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:20px;">
    {{ $demoRequests->links() }}
</div>
@endsection
