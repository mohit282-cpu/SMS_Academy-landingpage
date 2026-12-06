@extends('admin.layout')

@section('title', 'Admin Dashboard')

@section('content')
<div class="admin-head">
    <div>
        <span class="section-tag">Admin Overview</span>
        <h1>Dashboard</h1>
        <p style="color:var(--dn-muted); margin:6px 0 0;">Welcome back, {{ auth()->user()->name }}. Manage your landing page content, school inquiries, and subscribers.</p>
    </div>
    <a href="{{ route('admin.content.settings.edit') }}" class="btn btn-primary btn-sm">Edit Landing Page Settings</a>
</div>

@if (session('welcome_back'))
    <div class="alert alert-success" style="margin-bottom:20px;">{{ session('welcome_back') }}</div>
@endif

<div class="grid-stats" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 18px; margin-bottom: 24px;">
    <div class="panel-card stat-card">
        <div style="font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:var(--dn-muted); margin-bottom:8px;">Demo Requests</div>
        <div style="font-family:var(--font-display); font-size:2.1rem; font-weight:700; color:var(--dn-ink);">{{ $stats['demo_requests'] }}</div>
        <div style="font-size:0.82rem; color:var(--dn-muted); margin-top:4px;">Total inquiries received</div>
    </div>
    <div class="panel-card stat-card">
        <div style="font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:var(--dn-muted); margin-bottom:8px;">New Leads</div>
        <div style="font-family:var(--font-display); font-size:2.1rem; font-weight:700; color:var(--dn-brand);">{{ $stats['new_leads'] }}</div>
        <div style="font-size:0.82rem; color:var(--dn-muted); margin-top:4px;">Awaiting your first contact</div>
    </div>
    <div class="panel-card stat-card">
        <div style="font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:var(--dn-muted); margin-bottom:8px;">Subscribers</div>
        <div style="font-family:var(--font-display); font-size:2.1rem; font-weight:700; color:var(--dn-navy);">{{ $stats['subscribers'] }}</div>
        <div style="font-size:0.82rem; color:var(--dn-muted); margin-top:4px;">Newsletter subscribers</div>
    </div>
    <div class="panel-card stat-card">
        <div style="font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:var(--dn-muted); margin-bottom:8px;">Contacted</div>
        <div style="font-family:var(--font-display); font-size:2.1rem; font-weight:700; color:var(--read-ink);">{{ $stats['contacted_leads'] }}</div>
        <div style="font-size:0.82rem; color:var(--dn-muted); margin-top:4px;">Leads contacted by team</div>
    </div>
</div>

<div class="card" style="margin-bottom:24px;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
        <div>
            <h2 style="font-family:var(--font-display); font-size:1.3rem; margin:0;">Landing Page Content Control</h2>
            <p style="font-size:0.88rem; color:var(--dn-muted); margin:4px 0 0;">Edit every section, copy block, module, plan, story, and FAQ shown on the public site.</p>
        </div>
        <a href="{{ route('admin.content.settings.edit') }}" class="btn btn-primary btn-sm">Open Page &amp; Section Settings</a>
    </div>
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(175px, 1fr)); gap:12px;">
        <a href="{{ route('admin.content.settings.edit') }}" class="btn btn-secondary" style="justify-content:flex-start;">Page &amp; Section Copy</a>
        <a href="{{ route('admin.content.features.index') }}" class="btn btn-secondary" style="justify-content:flex-start;">Feature Modules</a>
        <a href="{{ route('admin.content.pricing.index') }}" class="btn btn-secondary" style="justify-content:flex-start;">Pricing Plans</a>
        <a href="{{ route('admin.content.testimonials.index') }}" class="btn btn-secondary" style="justify-content:flex-start;">Testimonials</a>
        <a href="{{ route('admin.content.faqs.index') }}" class="btn btn-secondary" style="justify-content:flex-start;">FAQs</a>
        <a href="{{ route('admin.leads') }}" class="btn btn-secondary" style="justify-content:flex-start;">Demo Leads</a>
        <a href="{{ route('admin.subscribers') }}" class="btn btn-secondary" style="justify-content:flex-start;">Subscribers</a>
    </div>
</div>

<div class="grid-dash">
    <div class="table-wrap">
        <div style="padding: 18px 22px; border-bottom: 1px solid var(--dn-line); display:flex; justify-content:space-between; align-items:center; gap:12px;">
            <h3 style="margin:0; font-family:var(--font-display); font-size:1.18rem;">Recent Demo Inquiries</h3>
            <a href="{{ route('admin.leads') }}" class="btn btn-ghost btn-sm">View All →</a>
        </div>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Ref</th>
                        <th>School &amp; Contact</th>
                        <th>Province</th>
                        <th>Status</th>
                        <th>Submitted</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentLeads as $lead)
                        <tr>
                            <td class="text-mono" style="font-size:0.8rem;">SMS-{{ str_pad((string) $lead->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <strong style="font-size:0.88rem;">{{ $lead->school_name }}</strong><br>
                                <span style="color:var(--dn-muted); font-size:0.8rem;">{{ $lead->full_name }} • {{ $lead->email }}</span>
                            </td>
                            <td style="font-size:0.82rem;">{{ $lead->province ?? '—' }}</td>
                            <td>
                                <span class="perm-pill @switch($lead->status) @case('new') perm-none @break @case('contacted') perm-read @break @default perm-full @endswitch">
                                    {{ ucfirst($lead->status) }}
                                </span>
                            </td>
                            <td style="font-size:0.8rem; color:var(--dn-muted);">{{ $lead->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">No demo inquiries yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel-card" style="padding:0; overflow:hidden;">
        <div style="padding: 18px 22px; border-bottom: 1px solid var(--dn-line); display:flex; justify-content:space-between; align-items:center;">
            <h3 style="margin:0; font-family:var(--font-display); font-size:1.18rem;">Recent Subscribers</h3>
            <a href="{{ route('admin.subscribers') }}" class="btn btn-ghost btn-sm">View All →</a>
        </div>
        <div style="padding: 8px 22px 16px;">
            @forelse ($recentSubscribers as $sub)
                <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; padding: 12px 0; border-bottom: 1px solid var(--dn-line); font-size:0.88rem;">
                    <span style="overflow:hidden; text-overflow:ellipsis;">{{ $sub->email }}</span>
                    <span class="text-mono" style="color:var(--dn-muted); font-size:0.78rem; flex-shrink:0;">{{ $sub->subscribed_at?->diffForHumans() }}</span>
                </div>
            @empty
                <p class="empty-state" style="padding:24px 0;">No newsletter subscribers yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
