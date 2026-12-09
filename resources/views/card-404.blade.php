<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Card Not Found — {{ APP_NAME }}</title>
    <link rel="stylesheet" href="{{ url('assets/css/style.css') }}">
    <script src="{{ url('assets/js/theme.js') }}"></script>
</head>
<body style="display:flex;align-items:center;justify-content:center;min-height:100vh;padding:24px;text-align:center;">
    <div style="max-width:420px;background:var(--bg-elevated);padding:36px 28px;border-radius:24px;border:1px solid var(--border);box-shadow:var(--shadow-md);">
        <div style="font-size:2.6rem;margin-bottom:8px;">404</div>
        <h1 style="margin:0 0 10px;font-size:1.35rem;">Digital Card Not Found</h1>
        <p style="color:var(--text-muted);margin:0 0 22px;font-size:0.94rem;">This digital visiting card may have been moved, unpublished, or the link is incorrect.</p>
        <a href="{{ url('/') }}" class="btn btn-primary">Explore {{ APP_NAME }}</a>
    </div>
</body>
</html>
