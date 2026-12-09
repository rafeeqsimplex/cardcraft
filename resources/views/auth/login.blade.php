<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — {{ APP_NAME }}</title>
    <link rel="stylesheet" href="{{ url('assets/css/style.css') }}">
    <script src="{{ url('assets/js/theme.js') }}"></script>
    <style>
        .auth-wrap {
            min-height: calc(100vh - 68px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 18px;
            background: radial-gradient(circle at top right, var(--brand-soft), transparent 45%), var(--bg);
        }
        .auth-card {
            width: 100%;
            max-width: 430px;
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 32px 28px;
            box-shadow: var(--shadow-md);
        }
        .auth-head {
            text-align: center;
            margin-bottom: 24px;
        }
        .auth-head h1 {
            margin: 10px 0 6px;
            font-size: 1.55rem;
            font-weight: 800;
        }
        .auth-head p {
            margin: 0;
            color: var(--text-muted);
            font-size: 0.92rem;
        }
        .demo-hint {
            margin-top: 20px;
            padding: 12px 14px;
            border-radius: 12px;
            background: var(--bg);
            border: 1px dashed var(--border);
            font-size: 0.8rem;
            color: var(--text-muted);
        }
    </style>
</head>
<body>
<nav class="site-nav">
    <div class="container site-nav-inner">
        <a href="{{ url('/') }}" class="brand-logo">
            <span class="brand-mark">CC</span>
            <span>{{ APP_NAME }}</span>
        </a>
        <div class="nav-actions">
            {!! theme_toggle_button() !!}
            <a href="{{ url('register') }}" class="btn btn-sm btn-primary">Create Card</a>
        </div>
    </div>
</nav>

<main class="auth-wrap">
    <div class="auth-card">
        <div class="auth-head">
            <span class="brand-mark" style="width:46px;height:46px;font-size:1.15rem;margin:0 auto;">CC</span>
            <h1>Welcome Back</h1>
            <p>Sign in to manage your digital visiting card &amp; analytics</p>
        </div>

        @foreach (get_flashes() as $f)
            <div class="alert alert-{{ $f['type'] }}">{{ $f['message'] }}</div>
        @endforeach
        @if ($error)
            <div class="alert alert-error">{{ $error }}</div>
        @endif

        <form method="post" action="">
            {!! csrf_field() !!}
            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" required autofocus value="{{ $emailVal }}" placeholder="you@business.com">
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary btn-lg" style="width:100%;margin-top:6px;">Sign In</button>
        </form>

        <p style="text-align:center;margin:20px 0 0;font-size:0.9rem;color:var(--text-muted);">
            New to {{ APP_NAME }}? <a href="{{ url('register') }}" style="color:var(--brand);font-weight:700;">Create your free card</a>
        </p>

        @if (config('app.demo_hint'))
        <div class="demo-hint">
            <strong>Local Demo Accounts:</strong><br>
            Business Owner: <code>demo@cardcraft.local</code> / <code>Demo@123</code><br>
            Super Admin: <code>admin@cardcraft.local</code> / <code>Admin@123</code>
        </div>
        @endif
    </div>
</main>
</body>
</html>
