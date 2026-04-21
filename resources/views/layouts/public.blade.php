<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.favicons')
    <title>{{ $title ?? config('app.name', 'Site') }}</title>
    <style>
        :root {
            --navy-0: #050b18;
            --navy-1: #07142b;
            --navy-2: #0b1f3d;
            --text: #0f172a;
            --muted: #475569;
            --white: #ffffff;
        }

        body {
            margin: 0;
            font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, "Apple Color Emoji", "Segoe UI Emoji";
            color: var(--text);
            background: #f6f7fb;
            line-height: 1.5;
        }

        a { color: inherit; }

        .site-shell { min-height: 100vh; display: flex; flex-direction: column; }

        /* Header gradient + particle tuning (see public/js/header-particles.js) */
        .site-header {
            --header-bg-top: #050a14;
            --header-bg-mid: #0a1a36;
            --header-bg-bottom: #02060d;
            --header-particle-r: 214;
            --header-particle-g: 224;
            --header-particle-b: 242;
            --header-particle-spacing: 22;
            --header-particle-max: 1400;
            --header-particle-opacity-min: 0.042;
            --header-particle-opacity-mid: 0.10;
            --header-particle-opacity-bright: 0.20;
            --header-particle-glow-boost: 0.48;
            --header-particle-drift: 2.35;
            --header-particle-shimmer: 0.52;
            --header-particle-pulse-speed: 0.72;
            --header-particle-glow-speed: 0.68;
            --header-canvas-opacity: 0.88;
            --header-particle-center-calm: 0.74;
            --header-particle-center-width: 0.4;
            --header-particle-center-y: 0.3;

            position: relative;
            overflow: hidden;
            color: var(--white);
            background-color: var(--header-bg-bottom);
            background-image:
                radial-gradient(ellipse 120% 85% at 50% -35%, rgba(124, 156, 210, 0.14), transparent 52%),
                radial-gradient(ellipse 80% 55% at 100% 0%, rgba(45, 80, 130, 0.22), transparent 45%),
                radial-gradient(ellipse 70% 50% at 0% 100%, rgba(30, 55, 95, 0.18), transparent 50%),
                linear-gradient(168deg, var(--header-bg-top) 0%, var(--header-bg-mid) 48%, var(--header-bg-bottom) 100%);
            background-repeat: no-repeat;
            border-bottom: 1px solid rgba(255,255,255,0.10);
        }

        @media (max-width: 640px) {
            .site-header {
                --header-particle-max: 880;
                --header-particle-spacing: 24;
            }
        }

        .site-header__canvas {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            display: block;
            pointer-events: none;
            z-index: 0;
            opacity: var(--header-canvas-opacity);
        }

        .site-header__inner {
            position: relative;
            z-index: 2;
            max-width: 1120px;
            margin: 0 auto;
            padding: 28px 18px 18px;
            text-align: center;
        }

        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            margin: 0 auto 10px;
        }

        .brand__mark {
            width: 54px;
            height: 54px;
            border-radius: 999px;
            background: rgba(255,255,255,0.92);
            display: grid;
            place-items: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
        }

        .brand__mark svg { width: 30px; height: 30px; color: #0b1f3d; }
        .brand__logo { width: 100%; height: 100%; object-fit: contain; border-radius: 999px; display: block; }

        .brand__text { text-align: left; }
        .brand__name { font-size: 34px; letter-spacing: 0.06em; font-weight: 800; line-height: 1; }
        .brand__sub { margin-top: 10px; font-size: 12px; letter-spacing: 0.10em; text-transform: uppercase; opacity: 0.92; }
        .brand__rule { margin-top: 10px; height: 1px; background: rgba(255,255,255,0.55); max-width: 760px; }

        .primary-nav {
            margin-top: 18px;
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            justify-content: center;
            font-size: 14px;
            letter-spacing: 0.02em;
        }

        .primary-nav a {
            text-decoration: none;
            padding: 8px 10px;
            border-radius: 999px;
            color: rgba(255,255,255,0.92);
        }

        .primary-nav a:hover { background: rgba(255,255,255,0.10); }

        .site-main { flex: 1; }
        .content { max-width: 1120px; margin: 0 auto; padding: 22px 18px 40px; }

        .site-footer {
            margin-top: auto;
            color: rgba(255,255,255,0.92);
            background: linear-gradient(180deg, var(--navy-1), var(--navy-0));
            border-top: 1px solid rgba(255,255,255,0.10);
        }

        .site-footer__inner { max-width: 1120px; margin: 0 auto; padding: 28px 18px; display: grid; grid-template-columns: 1.2fr 1fr; gap: 22px; }
        @media (max-width: 860px) { .site-footer__inner { grid-template-columns: 1fr; } }

        .footer-title { font-size: 14px; letter-spacing: 0.12em; text-transform: uppercase; opacity: 0.85; margin: 0 0 10px; }
        .footer-heading { margin: 0 0 10px; font-size: 20px; font-weight: 750; }
        .footer-muted { margin: 0; color: rgba(255,255,255,0.72); font-size: 14px; }

        .contact-list { margin: 12px 0 0; padding-left: 18px; color: rgba(255,255,255,0.88); }
        .contact-list li { margin: 8px 0; }

        .blocks { display: flex; flex-direction: column; gap: 18px; }
        .blocks img { max-width: 100%; height: auto; }

        .block-spacer { flex-shrink: 0; margin: 0; padding: 0; border: 0; overflow: hidden; }
        .block-spacer--br { line-height: 1; }

        .carousel { position: relative; overflow: hidden; border: 1px solid #ddd; border-radius: 10px; background: #fff; }
        .carousel-track { display: flex; transition: transform 400ms ease; }
        .carousel-slide { min-width: 100%; }
        .carousel-slide img { width: 100%; display: block; }
        .carousel-controls { display: flex; gap: 8px; margin-top: 8px; }
    </style>
</head>
<body>
    <div class="site-shell">
        <header class="site-header">
            <canvas id="siteHeaderParticles" class="site-header__canvas" width="300" height="120" aria-hidden="true"></canvas>
            <div class="site-header__inner">
                <div class="brand" aria-label="Fajardo Law Offices">
                    <div class="brand__mark" aria-hidden="true" title="Logo placeholder (swap image later)">
                        @if (file_exists(public_path('logo.png')))
                            <img class="brand__logo" src="/logo.png" alt="Fajardo Law Offices logo">
                        @else
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M12 3v18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                <path d="M8 21h8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                <path d="M9 7h6M9 11h6M9 15h6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        @endif
                    </div>
                    <div class="brand__text">
                        <div class="brand__name">FAJARDO LAW</div>
                        <div class="brand__sub">Fajardo Law Offices</div>
                    </div>
                </div>
                <div class="brand__rule" style="margin-left:auto;margin-right:auto;"></div>

                <nav class="primary-nav" aria-label="Primary">
                    @foreach ($navPages as $navPage)
                        <a href="{{ $navPage->slug === 'home' ? route('public.home') : route('public.page.slug', ['slug' => $navPage->slug]) }}">{{ $navPage->title }}</a>
                    @endforeach
                </nav>
            </div>
        </header>

        <main class="site-main">
            <div class="content">
                {{ $slot }}
            </div>
        </main>

        <footer class="site-footer">
            <div class="site-footer__inner">
                <section>
                    <p class="footer-title">Contact</p>
                    <h2 class="footer-heading">Fajardo Law Offices</h2>
                    <p class="footer-muted">Update these details anytime (text-only for now).</p>
                </section>
                <section>
                    <p class="footer-title">Get in touch</p>
                    <ul class="contact-list">
                        <li><strong>Phone:</strong> (000) 000-0000</li>
                        <li><strong>Email:</strong> office@fajardolawoffices.com</li>
                        <li><strong>Address:</strong> Your office address line 1<br>City, Province / Region</li>
                        <li><strong>Hours:</strong> Monday–Friday, 9:00am–5:00pm</li>
                    </ul>
                </section>
            </div>
        </footer>
    </div>
    <script src="{{ asset('js/header-particles.js') }}" defer></script>
</body>
</html>

