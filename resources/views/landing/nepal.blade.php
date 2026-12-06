@extends('layouts.landing')

@section('content')
<section class="section" id="rbac">
    <div class="container">
        <div class="section-header">
            <h1>{{ $site['rbac_heading'] ?? 'Everyone sees what they need—and nothing they shouldn’t.' }}</h1>
            <p>{{ $site['rbac_subheading'] ?? 'Teachers only see their assigned classrooms, parents only see their own children, and fee records stay strictly within the accounts desk.' }}</p>
        </div>

        <div class="rbac-mobile-hint">Swipe sideways to see all 7 roles →</div>
        <div class="rbac-wrap">
            <div class="table-scroll">
                <table class="rbac-table">
                    <thead>
                        <tr>
                            <th>School Area</th>
                            @foreach ($rbacMatrix['roles'] as $role)
                                <th title="{{ $role['scope'] }}">{{ $role['label'] }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rbacMatrix['rows'] as $row)
                            <tr>
                                <td>{{ $row['module'] }}</td>
                                @foreach ($rbacMatrix['roles'] as $role)
                                    @php $perm = $row[$role['key']] ?? 'none'; @endphp
                                    <td>
                                        @if ($perm === 'full')
                                            <span class="perm-pill perm-full">Full Access</span>
                                        @elseif ($perm === 'read')
                                            <span class="perm-pill perm-read">View Only</span>
                                        @else
                                            <span class="perm-pill perm-none">Private</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="split-grid" id="architecture">
            <div class="panel-card liquid-glass-card">
                <h2 style="font-family:var(--font-display); font-size:1.5rem; margin:0 0 10px;">Bikram Sambat (BS) &amp; AD Dates Everywhere</h2>
                <p style="color: var(--dn-ink-2); font-size: 0.94rem; margin-bottom: 16px;">
                    Every admission, holiday, attendance register, and fee receipt supports both <strong>Nepali (BS)</strong> and <strong>English (AD)</strong> dates—with all <strong>7 Provinces</strong>, <strong>77 Districts</strong>, and <strong>753 Palikas</strong> included out of the box.
                </p>
                <ul class="module-list">
                    <li>Nepali &amp; English datepicker across every school form</li>
                    <li>NPR (Rs.) fee ledgers &amp; bilingual English / Devanagari certificates</li>
                    <li>Nepal IEMIS school profile &amp; SEE candidate readiness</li>
                </ul>
            </div>

            <div class="panel-card liquid-glass-card">
                <h2 style="font-family:var(--font-display); font-size:1.5rem; margin:0 0 10px;">Clean First-Day Handover for Your School</h2>
                <p style="color: var(--dn-ink-2); font-size: 0.94rem; margin-bottom: 16px;">
                    When your school launches, you start with a completely clean workspace—your school name, logo, active BS session, and administrator login, with zero sample students or dummy fee invoices.
                </p>
                <ul class="module-list">
                    <li>Guided setup of classes, sections, and subjects</li>
                    <li>Import existing student rosters from spreadsheets</li>
                    <li>Print smart ID cards &amp; exam admit cards in minutes</li>
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection
