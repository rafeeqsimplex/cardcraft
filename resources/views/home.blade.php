<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ APP_NAME }} — {{ APP_TAGLINE }}</title>
    <meta name="description" content="Create a fast, modern Digital Visiting Card for your business with WhatsApp, YouTube videos, Photo Gallery, QR Code, Save to Contacts, and live analytics.">
    <link rel="stylesheet" href="{{ url('assets/css/style.css') }}">
    <script src="{{ url('assets/js/theme.js') }}"></script>
    <style>
        .hero {
            padding: 76px 0 64px;
            text-align: center;
            background:
                radial-gradient(circle at 20% 20%, var(--brand-soft), transparent 42%),
                radial-gradient(circle at 80% 10%, rgba(124, 58, 237, 0.12), transparent 40%),
                var(--bg);
        }
        .hero h1 {
            margin: 18px auto 14px;
            max-width: 780px;
            font-size: clamp(2.1rem, 5vw, 3.4rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.12;
        }
        .hero-grad {
            background: linear-gradient(135deg, var(--brand), var(--brand-2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero p {
            margin: 0 auto 28px;
            max-width: 620px;
            font-size: 1.06rem;
            color: var(--text-muted);
        }
        .hero-cta {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .section-pad {
            padding: 60px 0;
        }
        .section-head {
            text-align: center;
            max-width: 640px;
            margin: 0 auto 36px;
        }
        .section-head h2 {
            margin: 0 0 8px;
            font-size: clamp(1.5rem, 3vw, 2.1rem);
            font-weight: 800;
            letter-spacing: -0.02em;
        }
        .section-head p {
            margin: 0;
            color: var(--text-muted);
        }
        .feat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 18px;
        }
        .feat-card {
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 24px;
            box-shadow: var(--shadow-sm);
            transition: transform var(--transition), border-color var(--transition);
        }
        .feat-card:hover {
            transform: translateY(-3px);
            border-color: var(--brand);
        }
        .feat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--brand-soft);
            color: var(--brand);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
        }
        .feat-card h3 {
            margin: 0 0 8px;
            font-size: 1.05rem;
        }
        .feat-card p {
            margin: 0;
            font-size: 0.9rem;
            color: var(--text-muted);
        }
        .showcase-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 18px;
        }
        .showcase-card {
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: var(--shadow-sm);
            transition: all var(--transition);
        }
        .showcase-card:hover {
            transform: translateY(-2px);
            border-color: var(--brand);
        }
        .showcase-logo {
            width: 58px;
            height: 58px;
            border-radius: 14px;
            object-fit: cover;
            flex-shrink: 0;
            background: linear-gradient(135deg, var(--brand), var(--brand-2));
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }
        .site-footer {
            border-top: 1px solid var(--border);
            padding: 28px 0;
            text-align: center;
            color: var(--text-subtle);
            font-size: 0.88rem;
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
            @if ($user)
                <a href="{{ url($user['role'] === 'admin' ? 'admin' : 'dashboard') }}" class="btn btn-sm btn-primary">Dashboard</a>
            @else
                <a href="{{ url('login') }}" class="btn btn-sm btn-outline">Sign In</a>
                <a href="{{ url('register') }}" class="btn btn-sm btn-primary">Create Free Card</a>
            @endif
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <span class="badge badge-brand">Modern Multi-Business Digital Visiting Card Platform</span>
        <h1>Share Your Business Identity with <span class="hero-grad">{{ APP_NAME }}</span></h1>
        <p>Launch a lightning-fast, mobile-first Digital Visiting Card with WhatsApp Direct Chat, Save-to-Contacts vCard, YouTube Videos, Photo Gallery, UPI Payments, QR Code, and real-time Visitor Analytics.</p>
        <div class="hero-cta">
            <a href="{{ url('register') }}" class="btn btn-primary btn-lg">Create Your Digital Card</a>
            <a href="{{ card_url('apex-studio') }}" class="btn btn-outline btn-lg" target="_blank">View Live Demo Card</a>
        </div>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="section-head">
            <h2>Everything a Modern Business Needs</h2>
            <p>Built for speed, designed for mobile, and packed with conversion-focused tools.</p>
        </div>
        <div class="feat-grid">
            <div class="feat-card">
                <div class="feat-icon">{!! svg_icon('whatsapp', 22) !!}</div>
                <h3>One-Tap Call, WhatsApp &amp; vCard</h3>
                <p>Customers can call, start a pre-filled WhatsApp chat, or save your complete contact details directly to their phone in one tap.</p>
            </div>
            <div class="feat-card">
                <div class="feat-icon">{!! svg_icon('video', 22) !!}</div>
                <h3>YouTube Videos &amp; Photo Gallery</h3>
                <p>Showcase promo videos with ultra-fast lazy loading and manage an interactive lightbox image gallery anytime from your dashboard.</p>
            </div>
            <div class="feat-card">
                <div class="feat-icon">{!! svg_icon('briefcase', 22) !!}</div>
                <h3>Products, Services &amp; UPI Pay</h3>
                <p>List your offerings with prices and WhatsApp enquiry buttons, plus share your UPI ID, Payment QR, and business hours.</p>
            </div>
            <div class="feat-card">
                <div class="feat-icon">{!! svg_icon('qr', 22) !!}</div>
                <h3>Instant QR Code &amp; Clean URL</h3>
                <p>Every business gets a memorable link and a downloadable QR code ready for storefronts, packaging, and brochures.</p>
            </div>
            <div class="feat-card">
                <div class="feat-icon">{!! svg_icon('bar-chart', 22) !!}</div>
                <h3>Live Visitor &amp; Login Analytics</h3>
                <p>Track page views, unique visitors, 7-day trends, WhatsApp/Call clicks, and complete login history from your dashboard.</p>
            </div>
            <div class="feat-card">
                <div class="feat-icon">{!! svg_icon('moon', 22) !!}</div>
                <h3>Dark/Light Mode &amp; Brand Themes</h3>
                <p>Switch effortlessly between crisp Light Mode and sleek Dark Mode, with custom brand accent colors for every business.</p>
            </div>
        </div>
    </div>
</section>

@if (!empty($featuredCards))
<section class="section-pad" style="padding-top:10px;">
    <div class="container">
        <div class="section-head">
            <h2>Live Cards on {{ APP_NAME }}</h2>
            <p>Explore active digital visiting cards powered by our platform.</p>
        </div>
        <div class="showcase-grid">
            @foreach ($featuredCards as $fc)
                <a href="{{ card_url($fc['slug']) }}" class="showcase-card" target="_blank">
                    @if (!empty($fc['logo_path']))
                        <img src="{{ upload_url($fc['logo_path']) }}" alt="{{ $fc['business_name'] }}" class="showcase-logo">
                    @else
                        <div class="showcase-logo">{{ strtoupper(substr($fc['business_name'], 0, 2)) }}</div>
                    @endif
                    <div style="min-width:0;flex:1;">
                        <div style="font-weight:700;font-size:1rem;">{{ $fc['business_name'] }}</div>
                        @if (!empty($fc['category']))
                            <div style="font-size:0.8rem;color:var(--brand);font-weight:600;">{{ $fc['category'] }}</div>
                        @endif
                        <div style="font-size:0.78rem;color:var(--text-subtle);margin-top:3px;">{!! number_format((int)$fc['total_views']) !!} visits</div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<footer class="site-footer">
    <div class="container">
        <strong>{{ APP_NAME }}</strong> · {{ APP_TAGLINE }} · &copy; {!! date('Y') !!}
    </div>
</footer>
</body>
</html>
