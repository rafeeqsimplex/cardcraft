@extends('layouts.dashboard')
@section('content')
<div class="form-grid-2">
    <section class="panel">
        <div class="panel-head">
            <h2 class="panel-title">Account Profile</h2>
        </div>
        <form method="post">
            {!! csrf_field() !!}
            <input type="hidden" name="action" value="update_profile">
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" required value="{{ $user['name'] }}">
            </div>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" required value="{{ $user['email'] }}">
            </div>
            <button type="submit" class="btn btn-primary">Save Profile</button>
        </form>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2 class="panel-title">Change Password</h2>
        </div>
        <form method="post">
            {!! csrf_field() !!}
            <input type="hidden" name="action" value="change_password">
            <div class="form-group">
                <label class="form-label">Current Password</label>
                <input type="password" name="current_password" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">New Password</label>
                <input type="password" name="new_password" class="form-control" required minlength="6">
            </div>
            <div class="form-group">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control" required minlength="6">
            </div>
            <button type="submit" class="btn btn-primary">Update Password</button>
        </form>
    </section>
</div>
@endsection
