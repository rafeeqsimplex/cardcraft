@extends('layouts.admin')
@section('content')
<section class="panel">
    <div class="panel-head">
        <h2 class="panel-title">Onboard New Business Owner</h2>
    </div>
    <form method="post">
        {!! csrf_field() !!}
        <input type="hidden" name="action" value="create_business">
        <div class="form-grid-3">
            <div class="form-group">
                <label class="form-label">Business Name *</label>
                <input type="text" name="business_name" class="form-control" required placeholder="e.g. Royal Jewellers">
            </div>
            <div class="form-group">
                <label class="form-label">Owner Name *</label>
                <input type="text" name="name" class="form-control" required placeholder="e.g. Suresh Babu">
            </div>
            <div class="form-group">
                <label class="form-label">Phone / WhatsApp</label>
                <input type="tel" name="phone" class="form-control" placeholder="+91 98765 43210">
            </div>
            <div class="form-group">
                <label class="form-label">Login Email *</label>
                <input type="email" name="email" class="form-control" required placeholder="owner@business.com">
            </div>
            <div class="form-group">
                <label class="form-label">Temporary Password *</label>
                <input type="text" name="password" class="form-control" required minlength="6" placeholder="Min 6 characters">
            </div>
            <div class="form-group" style="display:flex;align-items:flex-end;">
                <button type="submit" class="btn btn-primary" style="width:100%;">Create Account &amp; Card</button>
            </div>
        </div>
    </form>
</section>

<section class="panel">
    <div class="panel-head">
        <h2 class="panel-title">All Registered Accounts ({!! count($users) !!})</h2>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Name &amp; Email</th>
                    <th>Role</th>
                    <th>Digital Card</th>
                    <th>Logins</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $u)
                    <tr>
                        <td>
                            <strong>{{ $u['name'] }}</strong>
                            <div style="font-size:0.8rem;color:var(--text-subtle);">{{ $u['email'] }}</div>
                        </td>
                        <td><span class="badge {!! $u['role'] === 'admin' ? 'badge-warning' : 'badge-brand' !!}">{{ strtoupper($u['role']) }}</span></td>
                        <td>
                            @if (!empty($u['card_slug']))
                                <a href="{{ card_url($u['card_slug']) }}" target="_blank" style="color:var(--brand);font-weight:600;">{{ $u['business_name'] }}</a>
                            @else
                                <span style="color:var(--text-subtle);">—</span>
                            @endif
                        </td>
                        <td>
                            <strong>{!! (int)$u['login_count'] !!}</strong>
                            <div style="font-size:0.75rem;color:var(--text-subtle);">{{ time_ago($u['last_login_at']) }}</div>
                        </td>
                        <td>
                            <span class="badge {!! (int)$u['is_active'] ? 'badge-success' : 'badge-danger' !!}">
                                {!! (int)$u['is_active'] ? 'Active' : 'Suspended' !!}
                            </span>
                        </td>
                        <td>
                            @if ((int)$u['id'] !== (int)$admin['id'])
                                <div style="display:flex;gap:6px;">
                                    <form method="post">
                                        {!! csrf_field() !!}
                                        <input type="hidden" name="action" value="toggle_active">
                                        <input type="hidden" name="user_id" value="{!! (int)$u['id'] !!}">
                                        <button type="submit" class="btn btn-sm btn-outline">{!! (int)$u['is_active'] ? 'Suspend' : 'Activate' !!}</button>
                                    </form>
                                    <form method="post" onsubmit="return confirm('Delete this user and their card permanently?');">
                                        {!! csrf_field() !!}
                                        <input type="hidden" name="action" value="delete_user">
                                        <input type="hidden" name="user_id" value="{!! (int)$u['id'] !!}">
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </div>
                            @else
                                <span style="font-size:0.8rem;color:var(--text-subtle);">Current Admin</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
