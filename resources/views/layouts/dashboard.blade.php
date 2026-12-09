@php
    $navItems = [
        'overview'  => ['label' => 'Overview & Stats', 'href' => url('dashboard'),           'icon' => 'bar-chart'],
        'edit'      => ['label' => 'Edit Card',        'href' => url('dashboard/edit-card'), 'icon' => 'edit'],
        'gallery'   => ['label' => 'Photo Gallery',    'href' => url('dashboard/gallery'),   'icon' => 'image'],
        'videos'    => ['label' => 'YouTube Videos',   'href' => url('dashboard/videos'),    'icon' => 'video'],
        'services'  => ['label' => 'Products/Services','href' => url('dashboard/services'),  'icon' => 'briefcase'],
        'enquiries' => ['label' => 'Enquiries',        'href' => url('dashboard/enquiries'), 'icon' => 'inbox', 'badge' => $unread],
        'settings'  => ['label' => 'Account Settings', 'href' => url('dashboard/settings'),  'icon' => 'settings'],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} — {{ APP_NAME }}</title>
    <link rel="stylesheet" href="{{ url('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ url('assets/css/dashboard.css') }}">
    <script src="{{ url('assets/js/theme.js') }}"></script>
</head>
<body>
<div class="dash-overlay" id="dash-overlay"></div>
<div class="dash-layout">
    <aside class="dash-sidebar" id="dash-sidebar">
        <div class="dash-brand">
            <a href="{{ url('/') }}" class="brand-logo">
                <span class="brand-mark">CC</span>
                <span>{{ APP_NAME }}</span>
            </a>
        </div>

        <nav class="dash-nav">
            @foreach ($navItems as $key => $item)
                <a href="{{ $item['href'] }}" class="dash-link {!! $activeNav === $key ? 'active' : '' !!}">
                    {!! svg_icon($item['icon'], 18) !!}
                    <span>{{ $item['label'] }}</span>
                    @if (!empty($item['badge']))
                        <span class="dash-link-badge">{!! (int)$item['badge'] !!}</span>
                    @endif
                </a>
            @endforeach

            @if ($user['role'] === 'admin')
                <a href="{{ url('admin') }}" class="dash-link" style="margin-top:10px;border-top:1px solid var(--border);padding-top:14px;">
                    {!! svg_icon('shield', 18) !!}
                    <span>Super Admin Panel</span>
                </a>
            @endif
        </nav>

        <div class="dash-sidebar-footer">
            <a href="{{ card_url($card['slug']) }}" target="_blank" class="btn btn-primary btn-sm" style="width:100%;">
                {!! svg_icon('external', 15) !!} View Live Card
            </a>
            <form method="post" action="{{ url('logout') }}" style="margin:0;">{!! csrf_field() !!}<button type="submit" class="dash-link" style="color:var(--danger);">
                {!! svg_icon('logout', 17) !!}
                <span>Sign Out</span>
            </button></form>
        </div>
    </aside>

    <div class="dash-main">
        <header class="dash-topbar">
            <div class="dash-topbar-left">
                <button type="button" class="btn-icon dash-menu-btn" id="dash-menu-btn" aria-label="Menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <h1 class="dash-page-title">{{ $title }}</h1>
            </div>
            <div class="nav-actions">
                <a href="{{ card_url($card['slug']) }}" target="_blank" class="btn btn-sm btn-outline">
                    {!! svg_icon('external', 14) !!} Live Card
                </a>
                {!! theme_toggle_button() !!}
            </div>
        </header>

        <main class="dash-content">
            @foreach (get_flashes() as $f)
                <div class="alert alert-{{ $f['type'] }}">{{ $f['message'] }}</div>
            @endforeach

@yield('content')
        </main>
    </div>
</div>
<script>
(function(){
    const sidebar = document.getElementById('dash-sidebar');
    const overlay = document.getElementById('dash-overlay');
    const btn = document.getElementById('dash-menu-btn');
    function toggle() {
        sidebar?.classList.toggle('open');
        overlay?.classList.toggle('open');
    }
    btn?.addEventListener('click', toggle);
    overlay?.addEventListener('click', toggle);

    document.querySelectorAll('[data-copy]').forEach((el) => {
        el.addEventListener('click', async () => {
            const val = el.getAttribute('data-copy');
            try {
                await navigator.clipboard.writeText(val);
                window.showToast('Copied to clipboard!');
            } catch (_) {
                window.prompt('Copy:', val);
            }
        });
    });
})();
</script>
</body>
</html>
