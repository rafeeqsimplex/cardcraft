<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Your Digital Card — {{ APP_NAME }}</title>
    <link rel="stylesheet" href="{{ url('assets/css/style.css') }}">
    <script src="{{ url('assets/js/theme.js') }}"></script>
    <style>
        .auth-wrap {
            min-height: calc(100vh - 68px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 18px;
            background: radial-gradient(circle at top left, var(--brand-soft), transparent 45%), var(--bg);
        }
        .auth-card {
            width: 100%;
            max-width: 470px;
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 32px 28px;
            box-shadow: var(--shadow-md);
        }
        .auth-head { text-align: center; margin-bottom: 22px; }
        .auth-head h1 { margin: 10px 0 6px; font-size: 1.5rem; font-weight: 800; }
        .auth-head p { margin: 0; color: var(--text-muted); font-size: 0.92rem; }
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
            <a href="{{ url('login') }}" class="btn btn-sm btn-outline">Sign In</a>
        </div>
    </div>
</nav>

<main class="auth-wrap">
    <div class="auth-card">
        <div class="auth-head">
            <span class="brand-mark" style="width:46px;height:46px;font-size:1.15rem;margin:0 auto;">CC</span>
            <h1>Create Your Digital Card</h1>
            <p>Launch your modern business profile in under 60 seconds</p>
        </div>

        @if ($error)
            <div class="alert alert-error">{{ $error }}</div>
        @endif

        <form method="post" action="">
            {!! csrf_field() !!}
            <div style="position:absolute;left:-9999px;" aria-hidden="true"><label>Leave this empty<input type="text" name="company_website" tabindex="-1" autocomplete="off"></label></div>
            <div class="form-group">
                <label class="form-label" for="business_name">Business / Company Name *</label>
                <input type="text" id="business_name" name="business_name" class="form-control" required value="{{ $form['business_name'] }}" placeholder="e.g. Malabar Tech Solutions">
            </div>
            <div class="form-group">
                <label class="form-label" for="name">Your Full Name *</label>
                <input type="text" id="name" name="name" class="form-control" required value="{{ $form['name'] }}" placeholder="e.g. Arun Kumar">
            </div>
            <div class="form-group">
                <label class="form-label" for="phone">Phone / WhatsApp Number</label>
                <input type="tel" id="phone" name="phone" class="form-control" value="{{ $form['phone'] }}" placeholder="+91 98765 43210">
            </div>
            <div class="form-group">
                <label class="form-label" for="email">Email Address *</label>
                <input type="email" id="email" name="email" class="form-control" required value="{{ $form['email'] }}" placeholder="you@business.com">
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password * (min 8 characters)</label>
                <input type="password" id="password" name="password" class="form-control" required minlength="8" placeholder="Create a strong password">
            </div>
            <button type="submit" class="btn btn-primary btn-lg" style="width:100%;margin-top:6px;">Create My Digital Card</button>
        </form>

        <p style="text-align:center;margin:18px 0 0;font-size:0.9rem;color:var(--text-muted);">
            Already have an account? <a href="{{ url('login') }}" style="color:var(--brand);font-weight:700;">Sign in</a>
        </p>
    </div>
</main>
</body>
</html>
