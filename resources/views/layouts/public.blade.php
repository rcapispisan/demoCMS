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

        /* Sliding diagonal stripes (tune on .site-header) */
        .site-header {
            --header-stripe-base: #0c131d;
            /* Darkest stops lifted toward mid navy (closer to next dark blue) */
            --header-stripe-a: #141f2e;
            --header-stripe-b: #3a5a7e;
            --header-stripe-c: #1a2636;
            --header-stripe-d: #5c7a9c;
            --header-stripe-opacity-1: 0.42;
            --header-stripe-opacity-2: 0.36;
            --header-stripe-opacity-3: 0.3;
            --header-stripe-opacity-4: 0.24;
            --header-stripe-angle-1: -58deg;
            --header-stripe-angle-2: -52deg;
            --header-stripe-angle-3: -64deg;
            --header-stripe-angle-4: -55deg;
            /* Motion ×3 vs prior values (300% slower) */
            --header-stripe-dur-1: 32.4s;
            --header-stripe-dur-2: 42.12s;
            --header-stripe-dur-3: 50.22s;
            --header-stripe-dur-4: 59.94s;
            /* Horizontal slide distance (was 22%; −30% ≈ 15.4%) */
            --header-stripe-slide: 15.4%;

            /* Subtle 3D extrusion (title / subtitle / logo) — down + slight right */
            --brand-3d-face: #ffffff;
            --brand-3d-side-a: rgba(188, 202, 222, 0.95);
            --brand-3d-side-b: rgba(150, 170, 198, 0.88);
            --brand-3d-side-c: rgba(118, 142, 172, 0.72);
            --brand-3d-drop: rgba(0, 8, 22, 0.42);

            position: relative;
            overflow: hidden;
            color: var(--white);
            background-color: var(--header-stripe-base);
            background-image: radial-gradient(ellipse 110% 70% at 50% -25%, rgba(90, 118, 160, 0.07), transparent 55%);
            background-repeat: no-repeat;
            border-bottom: 1px solid rgba(255,255,255,0.10);
        }

        .site-header__stripes {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .site-header__stripe {
            position: absolute;
            top: 0;
            bottom: 0;
            left: -50%;
            right: -50%;
            opacity: var(--header-stripe-opacity-1);
            animation: siteHeaderStripeSlide var(--header-stripe-dur-1) ease-in-out infinite alternate;
            will-change: transform;
        }

        /* Lighter stop first along each diagonal, then darker */
        .site-header__stripe--1 {
            background-image: linear-gradient(var(--header-stripe-angle-1), var(--header-stripe-b) 50%, var(--header-stripe-a) 50%);
        }

        .site-header__stripe--2 {
            opacity: var(--header-stripe-opacity-2);
            background-image: linear-gradient(var(--header-stripe-angle-2), var(--header-stripe-b) 50%, var(--header-stripe-c) 50%);
            animation-duration: var(--header-stripe-dur-2);
            animation-direction: alternate-reverse;
        }

        .site-header__stripe--3 {
            opacity: var(--header-stripe-opacity-3);
            background-image: linear-gradient(var(--header-stripe-angle-3), var(--header-stripe-d) 50%, var(--header-stripe-c) 50%);
            animation-duration: var(--header-stripe-dur-3);
        }

        .site-header__stripe--4 {
            opacity: var(--header-stripe-opacity-4);
            background-image: linear-gradient(var(--header-stripe-angle-4), var(--header-stripe-d) 50%, var(--header-stripe-a) 50%);
            animation-duration: var(--header-stripe-dur-4);
            animation-direction: alternate-reverse;
        }

        @keyframes siteHeaderStripeSlide {
            0% { transform: translateX(calc(-1 * var(--header-stripe-slide))); }
            100% { transform: translateX(var(--header-stripe-slide)); }
        }

        @media (prefers-reduced-motion: reduce) {
            .site-header__stripe {
                animation: none;
                transform: none;
            }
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
            background: rgba(255,255,255,0.94);
            display: grid;
            place-items: center;
            box-shadow:
                1px 2px 0 rgba(170, 188, 210, 0.45),
                2px 4px 0 rgba(140, 162, 190, 0.28),
                4px 7px 0 rgba(105, 128, 158, 0.18),
                6px 10px 18px var(--brand-3d-drop),
                inset 0 1px 0 rgba(255,255,255,0.75);
        }

        .brand__mark svg { width: 30px; height: 30px; color: #0b1f3d; }
        .brand__logo { width: 100%; height: 100%; object-fit: contain; border-radius: 999px; display: block; }

        .brand__mark:not(.brand__mark--placeholder) .brand__logo,
        .brand__mark:not(.brand__mark--placeholder) svg {
            filter:
                drop-shadow(1px 1px 0 rgba(175, 192, 215, 0.55))
                drop-shadow(2px 2px 0 rgba(145, 165, 192, 0.4))
                drop-shadow(3px 4px 2px rgba(110, 132, 162, 0.28))
                drop-shadow(4px 6px 10px rgba(0, 8, 20, 0.32));
        }

        .brand__mark--placeholder {
            background: rgba(255,255,255,0.08);
            border: 1px dashed rgba(255,255,255,0.35);
            box-shadow: none;
        }
        .brand__logo-placeholder {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.55);
            text-align: center;
            line-height: 1.2;
            padding: 0 4px;
        }

        .brand__text { text-align: left; }
        .brand__name {
            font-size: 34px;
            letter-spacing: 0.08em;
            font-weight: 800;
            line-height: 1.05;
            color: var(--brand-3d-face);
            text-shadow:
                1px 1px 0 var(--brand-3d-side-a),
                2px 2px 0 var(--brand-3d-side-b),
                3px 3px 0 var(--brand-3d-side-b),
                4px 4px 0 var(--brand-3d-side-c),
                5px 5px 0 rgba(100, 124, 154, 0.55),
                6px 7px 14px var(--brand-3d-drop),
                0 0 1px rgba(0, 0, 0, 0.12);
        }
        .brand__sub {
            margin-top: 10px;
            font-size: 11px;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            font-weight: 650;
            color: var(--brand-3d-face);
            text-shadow:
                1px 1px 0 var(--brand-3d-side-a),
                2px 2px 0 var(--brand-3d-side-b),
                3px 4px 10px var(--brand-3d-drop),
                0 0 1px rgba(0, 0, 0, 0.1);
        }
        .primary-nav {
            margin-top: 22px;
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
            color: rgba(255, 255, 255, 0.5);
            transition: background 0.15s ease, color 0.15s ease;
        }

        .primary-nav a:hover {
            background: rgba(255, 255, 255, 0.10);
            color: rgba(255, 255, 255, 0.94);
        }

        .primary-nav a.is-active {
            background: rgba(255, 255, 255, 0.10);
            color: rgba(255, 255, 255, 0.96);
        }

        .primary-nav a.is-active:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
        }

        .site-main { flex: 1; }
        .content { max-width: 1120px; margin: 0 auto; padding: 22px 18px 40px; }

        .site-footer {
            margin-top: auto;
            color: rgba(255,255,255,0.92);
            background: linear-gradient(180deg, var(--navy-1), var(--navy-0));
            border-top: 1px solid rgba(255,255,255,0.10);
        }

        .site-footer__inner {
            max-width: 1120px;
            margin: 0 auto;
            padding: 28px 18px;
            display: grid;
            gap: 22px;
        }
        .site-footer__inner--cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .site-footer__inner--cols-1 { grid-template-columns: minmax(0, 1fr); max-width: 720px; }
        .site-footer__inner--align-left { justify-items: start; text-align: left; }
        .site-footer__inner--align-center { justify-items: center; text-align: center; }
        .site-footer__inner--align-right { justify-items: end; text-align: right; }
        .site-footer__col { min-width: 0; }
        @media (max-width: 860px) {
            .site-footer__inner--cols-3 { grid-template-columns: 1fr; }
        }

        .header-tagline { font-size: 13px; letter-spacing: 0.06em; color: rgba(255,255,255,0.82); max-width: 720px; margin-left: auto; margin-right: auto; }
        .header-tagline--top { margin-bottom: 12px; }
        .header-tagline--bottom { margin-top: 10px; margin-bottom: 4px; }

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
            <div class="site-header__stripes" aria-hidden="true">
                <div class="site-header__stripe site-header__stripe--1"></div>
                <div class="site-header__stripe site-header__stripe--2"></div>
                <div class="site-header__stripe site-header__stripe--3"></div>
                <div class="site-header__stripe site-header__stripe--4"></div>
            </div>
            <div class="site-header__inner">
                @php
                    $headerTop = trim((string) ($siteSettings->header_top_text ?? ''));
                    $headerBottom = trim((string) ($siteSettings->header_bottom_text ?? ''));
                    $brandTitle = trim((string) ($siteSettings->header_brand_title ?? ''));
                    $brandSub = trim((string) ($siteSettings->header_brand_subtitle ?? ''));
                    $hasBrandText = $brandTitle !== '' || $brandSub !== '';
                    $hasUploadedLogo = (bool) ($siteSettings->header_logo_path ?? null);
                    $showLogoRow = $hasUploadedLogo || $hasBrandText;
                @endphp
                @if ($headerTop !== '')
                    <p class="header-tagline header-tagline--top">{!! nl2br(e($headerTop)) !!}</p>
                @endif
                @if ($showLogoRow)
                    <div class="brand" aria-label="Site header">
                        <div class="brand__mark @if (! $hasUploadedLogo) brand__mark--placeholder @endif" title="{{ $hasUploadedLogo ? 'Logo' : 'No logo uploaded' }}">
                            @if ($hasUploadedLogo)
                                <img class="brand__logo" src="{{ $siteSettings->headerLogoPublicUrl() }}" alt="{{ $brandTitle !== '' ? $brandTitle : 'Site logo' }}">
                            @else
                                <span class="brand__logo-placeholder">No logo</span>
                            @endif
                        </div>
                        @if ($hasBrandText)
                            <div class="brand__text">
                                @if ($brandTitle !== '')
                                    <div class="brand__name">{{ $brandTitle }}</div>
                                @endif
                                @if ($brandSub !== '')
                                    <div class="brand__sub">{{ $brandSub }}</div>
                                @endif
                            </div>
                        @endif
                    </div>
                @endif
                @if ($headerBottom !== '')
                    <p class="header-tagline header-tagline--bottom">{!! nl2br(e($headerBottom)) !!}</p>
                @endif

                @php $activeNavSlug = $currentNavSlug ?? null; @endphp
                <nav class="primary-nav" aria-label="Primary">
                    @foreach ($navPages as $navPage)
                        @php
                            $navHref = $navPage->slug === 'home' ? route('public.home') : route('public.page.slug', ['slug' => $navPage->slug]);
                            $navActive = $activeNavSlug !== null && $activeNavSlug === $navPage->slug;
                        @endphp
                        <a href="{{ $navHref }}" class="{{ $navActive ? 'is-active' : '' }}" @if ($navActive) aria-current="page" @endif>{{ $navPage->title }}</a>
                    @endforeach
                </nav>
            </div>
        </header>

        <main class="site-main">
            <div class="content">
                {{ $slot }}
            </div>
        </main>

        @php
            $footerLayout = $siteSettings->footer_column_layout ?? 'all';
            $footerAlign = in_array($siteSettings->footer_alignment ?? 'left', ['left', 'center', 'right'], true)
                ? $siteSettings->footer_alignment
                : 'left';
            $footerInnerClass = 'site-footer__inner site-footer__inner--align-' . $footerAlign;
            $footerInnerClass .= $footerLayout === 'all' ? ' site-footer__inner--cols-3' : ' site-footer__inner--cols-1';
        @endphp
        <footer class="site-footer">
            <div class="{{ $footerInnerClass }}">
                @if (in_array($footerLayout, ['1', '2', '3'], true))
                    <section class="site-footer__col">
                        @if ($footerLayout === '1')
                            {!! $siteSettings->footer_column_1 ?? '' !!}
                        @elseif ($footerLayout === '2')
                            {!! $siteSettings->footer_column_2 ?? '' !!}
                        @else
                            {!! $siteSettings->footer_column_3 ?? '' !!}
                        @endif
                    </section>
                @else
                    <section class="site-footer__col">{!! $siteSettings->footer_column_1 ?? '' !!}</section>
                    <section class="site-footer__col">{!! $siteSettings->footer_column_2 ?? '' !!}</section>
                    <section class="site-footer__col">{!! $siteSettings->footer_column_3 ?? '' !!}</section>
                @endif
            </div>
        </footer>
    </div>
</body>
</html>

