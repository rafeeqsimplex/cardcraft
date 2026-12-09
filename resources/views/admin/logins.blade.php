@extends('layouts.admin')
@section('content')
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-label">Total Platform Logins</div>
        <div class="kpi-value">{!! number_format($totalLogins) !!}</div>
        <div class="kpi-sub">All recorded sign-ins</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Logins Today</div>
        <div class="kpi-value">{!! number_format($todayLogins) !!}</div>
        <div class="kpi-sub">Active sessions today</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Unique Users Logged In</div>
        <div class="kpi-value">{!! number_format($uniqueUsersLoggedIn) !!}</div>
        <div class="kpi-sub">Distinct accounts signed in</div>
    </div>
</div>

<section class="panel">
    <div class="panel-head">
        <h2 class="panel-title">Recent Login History (Latest 100)</h2>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Total Logins</th>
                    <th>IP Address</th>
                    <th>Device / Browser</th>
                    <th>Timestamp</th>
                </tr>
            </thead>
            <tbody>
                @if (empty($logs))
                    <tr><td colspan="6" style="color:var(--text-subtle);">No logins recorded yet.</td></tr>
                @else
                    @foreach ($logs as $l)
                        <tr>
                            <td>
                                <strong>{{ $l['name'] }}</strong>
                                <div style="font-size:0.78rem;color:var(--text-subtle);">{{ $l['email'] }}</div>
                            </td>
                            <td><span class="badge {!! $l['role'] === 'admin' ? 'badge-warning' : 'badge-brand' !!}">{{ strtoupper($l['role']) }}</span></td>
                            <td><strong>{!! (int)$l['login_count'] !!}</strong></td>
                            <td><code>{{ $l['ip_address'] }}</code></td>
                            <td style="max-width:260px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--text-muted);">{{ $l['user_agent'] }}</td>
                            <td style="white-space:nowrap;">{{ date('d M Y, g:i A', strtotime($l['logged_in_at'])) }}</td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</section>
@endsection
