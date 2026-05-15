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
            --content-max: 960px;
        }

        html, body {
            min-width: 320px;
        }

        body {
            margin: 0;
            font-family: Helvetica, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Arial, "Apple Color Emoji", "Segoe UI Emoji";
            color: var(--text);
            background: #f6f7fb;
            line-height: 1.5;
        }

        /* Trajan Pro (self-hosted). Put the files in public/fonts/. */
        @font-face {
            font-family: "Trajan Pro";
            src:
                url("/fonts/trajan-pro-bold.eot");
            src:
                url("/fonts/trajan-pro-bold.eot?#iefix") format("embedded-opentype"),
                url("/fonts/trajan-pro-bold.woff") format("woff"),
                url("/fonts/trajan-pro-bold.ttf") format("truetype");
            font-weight: 700;
            font-style: normal;
            font-display: swap;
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
            flex-direction: column;
            align-items: center;
            gap: 14px;
            width: 100%;
            max-width: var(--content-max);
            margin: 0 auto 10px;
        }

        .brand__mark {
            margin: 0 auto;
            width: min(560px, 100%);
            max-width: 100%;
            border-radius: 10px;
            background: rgba(255,255,255,0.94);
            display: block;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            line-height: 0;
        }

        .brand__mark svg { width: 36px; height: 36px; color: #0b1f3d; }
        .brand__logo {
            width: 100%;
            height: auto;
            object-fit: contain;
            border-radius: 0;
            display: block;
            vertical-align: top;
        }

        .brand__mark--placeholder {
            min-height: 72px;
            min-width: 120px;
            max-width: min(280px, 72%);
            display: flex;
            align-items: center;
            justify-content: center;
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

        .brand__text {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        /* Subtle 3D extrude — typography only (logo unchanged) */
        .brand__name {
            font-family: "Trajan Pro", "Cinzel", "Times New Roman", Times, serif;
            /* Slightly darker white to reduce glare */
            color: rgba(255, 255, 255, 0.92);
            font-weight: 700;
            letter-spacing: 13px;
            text-transform: none;
            font-size: 38px;
            line-height: 1.05;
            text-shadow: 0 8px 18px rgba(0, 0, 0, 0.45);
        }
        .brand__sub {
            font-family: "Trajan Pro", "Cinzel", "Times New Roman", Times, serif;
            color: rgba(255, 255, 255, 0.9);
            letter-spacing: 3.5px;
            text-transform: none;
            margin-top: 10px;
            font-size: 12px;
            text-shadow: 0 6px 14px rgba(0, 0, 0, 0.42);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            width: fit-content;
        }
        .brand__sub::before,
        .brand__sub::after {
            content: "";
            height: 1px;
            flex: 0 0 clamp(17px, 4.25vw, 63px);
            background: rgba(255, 255, 255, 0.58);
            box-shadow: 0 1px 0 rgba(0, 0, 0, 0.18);
            opacity: 0.9;
        }
        .brand__sub-text {
            display: inline-block;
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
        .content {
            max-width: 1120px;
            min-width: 320px;
            margin: 0 auto;
            padding: 22px 18px 40px;
        }

        .page-content {
            max-width: var(--content-max);
            min-width: 320px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Universal typography for raw HTML (pages, bios, html blocks) */
        /* Keep the big page title, but don't override headings inside block HTML */
        .page-content > h1 {
            margin: 0 0 16px;
            font-size: 34px;
            line-height: 1.15;
            letter-spacing: -0.01em;
        }
        .page-content > h2 {
            margin: 20px 0 10px;
            font-size: 20px;
            line-height: 1.25;
        }
        .page-content > h3 {
            margin: 16px 0 8px;
            font-size: 16px;
            line-height: 1.3;
            color: var(--muted);
            font-weight: 650;
        }
        .content p {
            margin: 0 0 0.85em;
        }
        .content ul,
        .content ol {
            margin: 0.35em 0 0.9em;
            padding-left: 1.25em;
        }
        .content li {
            margin: 0.32em 0;
        }
        .content hr {
            border: 0;
            border-top: 1px solid rgba(15, 23, 42, 0.12);
            margin: 18px 0;
        }
        .content blockquote {
            margin: 1em 0;
            padding: 10px 12px;
            border-left: 3px solid rgba(15, 23, 42, 0.25);
            background: rgba(15, 23, 42, 0.03);
            color: rgba(15, 23, 42, 0.85);
        }
        .content code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            font-size: 0.95em;
            background: rgba(15, 23, 42, 0.06);
            border: 1px solid rgba(15, 23, 42, 0.08);
            padding: 0.12em 0.32em;
            border-radius: 6px;
        }
        .content pre {
            overflow: auto;
            padding: 12px 14px;
            border-radius: 10px;
            background: rgba(15, 23, 42, 0.06);
            border: 1px solid rgba(15, 23, 42, 0.08);
        }
        .content pre code {
            background: transparent;
            border: 0;
            padding: 0;
        }
        .content img { max-width: 100%; height: auto; }

        /* Cleaner reading column (shared width for all blocks) */
        .blocks {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        .block { width: 100%; }

        .block-paragraph,
        .block-html,
        .block-markdown {
            max-width: 100%;
            margin-left: 0;
            margin-right: 0;
            font-size: 15px;
            line-height: 1.75;
            color: rgba(15, 23, 42, 0.88);
        }
        .block-paragraph { white-space: normal; }
        .block-html h1, .block-html h2, .block-html h3,
        .block-html p, .block-html ul, .block-html ol, .block-html li,
        .block-markdown h1, .block-markdown h2, .block-markdown h3,
        .block-markdown p, .block-markdown ul, .block-markdown ol, .block-markdown li {
            color: inherit;
        }
        .block-html h1,
        .block-markdown h1 {
            margin: 0 0 10px;
            font-size: 22px;
            line-height: 1.18;
            letter-spacing: 0.01em;
        }
        .block-html h2,
        .block-markdown h2 {
            margin: 16px 0 8px;
            font-size: 16px;
            line-height: 1.22;
            letter-spacing: 0.02em;
        }
        .block-html h3,
        .block-markdown h3 {
            margin: 0 0 12px;
            font-size: 14px;
            line-height: 1.3;
            color: var(--muted);
            font-weight: 650;
        }
        .block-image,
        .block-carousel,
        .block-spacer {
            max-width: 100%;
            margin-left: 0;
            margin-right: 0;
        }
        .block-image img,
        .block-carousel img { border-radius: 10px; }

        /* Carousel: optional edge-to-edge within the site content shell */
        .block-carousel--fullwidth {
            width: 100vw;
            max-width: 100vw;
            min-width: 320px;
            margin-left: calc(50% - 50vw);
            margin-right: calc(50% - 50vw);
        }
        .block-carousel--fullwidth .carousel,
        .block-carousel--fullwidth img {
            border-radius: 0;
        }

        .block-banner {
            max-width: 100%;
            margin-left: 0;
            margin-right: 0;
        }
        .block-banner__inner {
            /* Match the next lighter diagonal stripe tone from the header */
            background: #2F455F;
            color: rgba(255, 255, 255, 0.98);
            border-radius: 10px;
            padding: 28px 22px;
            text-align: center;
            /* Default to the smallest body size used on the site */
            font-size: 14px;
            line-height: 1.6;
            letter-spacing: 0.01em;
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow:
                0 26px 56px rgba(0, 0, 0, 0.34),
                0 10px 18px rgba(0, 0, 0, 0.18);
            width: min(75%, 820px);
            margin-left: auto;
            margin-right: auto;
        }
        .block-banner__inner h1,
        .block-banner__inner h2,
        .block-banner__inner h3 {
            margin: 0;
            color: inherit;
            letter-spacing: 0.01em;
        }
        .block-banner__inner h1 { font-size: 24px; line-height: 1.25; font-weight: 800; margin-bottom: 10px; }
        .block-banner__inner h2 { font-size: 18px; line-height: 1.3; font-weight: 750; margin-bottom: 8px; }
        .block-banner__inner h3 { font-size: 15px; line-height: 1.35; font-weight: 700; margin-bottom: 8px; opacity: 0.95; }
        .block-banner__inner p { margin: 0; }
        .block-banner__inner p + p { margin-top: 10px; }
        .block-banner__inner ul,
        .block-banner__inner ol {
            display: inline-block;
            text-align: left;
            margin: 10px auto 0;
            padding-left: 18px;
            max-width: 100%;
        }
        .block-banner__inner li { margin: 6px 0; }
        @media (max-width: 640px) {
            .block-banner__inner {
                padding: 22px 16px;
                font-size: 14px;
            }
            .block-banner__inner h1 { font-size: 20px; }
            .block-banner__inner h2 { font-size: 16px; }
        }

        .block-button-wrap {
            text-align: center;
            margin: 10px 0 6px;
        }
        .block-button {
            display: inline-block;
            text-decoration: none;
            color: #fff;
            background: #2F455F;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 999px;
            padding: 12px 22px;
            font-size: 13px;
            font-weight: 750;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            line-height: 1;
            box-shadow:
                0 18px 40px rgba(0, 0, 0, 0.22),
                0 8px 16px rgba(0, 0, 0, 0.14);
            transition: transform 0.12s ease, filter 0.12s ease, box-shadow 0.12s ease;
        }
        .block-button:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
            box-shadow:
                0 22px 48px rgba(0, 0, 0, 0.26),
                0 10px 18px rgba(0, 0, 0, 0.16);
        }
        .block-button:active {
            transform: translateY(0);
            filter: brightness(0.98);
        }

        @media (max-width: 640px) {
            .block-paragraph,
            .block-html,
            .block-markdown { font-size: 14px; line-height: 1.7; }
        }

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
            text-align: left;
        }
        .footer-contact {
            list-style: none;
            margin: 0;
            padding: 0;
            max-width: 720px;
        }
        .footer-contact__item {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            margin: 0 0 20px;
        }
        .footer-contact__item:last-child { margin-bottom: 0; }
        .footer-contact__icon {
            flex-shrink: 0;
            width: 22px;
            height: 22px;
            color: #8e8e93;
            margin-top: 2px;
        }
        .footer-contact__svg {
            width: 22px;
            height: 22px;
            display: block;
        }
        .footer-contact__body {
            font-size: 14px;
            line-height: 1.55;
            color: rgba(255, 255, 255, 0.88);
            font-weight: 400;
        }
        .footer-contact__body a {
            color: inherit;
            text-decoration: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.22);
            transition: border-color 0.15s ease, color 0.15s ease;
        }
        .footer-contact__body a:hover {
            border-bottom-color: rgba(255, 255, 255, 0.5);
            color: #fff;
        }

        .header-tagline { font-size: 13px; letter-spacing: 0.06em; color: rgba(255,255,255,0.82); max-width: 720px; margin-left: auto; margin-right: auto; }
        .header-tagline--top { margin-bottom: 12px; }
        .header-tagline--bottom { margin-top: 10px; margin-bottom: 4px; }

        .footer-title { font-size: 14px; letter-spacing: 0.12em; text-transform: uppercase; opacity: 0.85; margin: 0 0 10px; }
        .footer-heading { margin: 0 0 10px; font-size: 20px; font-weight: 750; }
        .footer-muted { margin: 0; color: rgba(255,255,255,0.72); font-size: 14px; }

        .footer-sep {
            border: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.28), transparent);
            margin: 18px 0 14px;
        }

        .contact-list { margin: 12px 0 0; padding-left: 18px; color: rgba(255,255,255,0.88); }
        .contact-list li { margin: 8px 0; }

        .blocks img { max-width: 100%; height: auto; }
        /* Lawyer roster thumbnails must stay a fixed circle size (avoid global .blocks img rules). */
        .lawyers-team .lawyer-card__img {
            max-width: none;
            width: 132px;
            height: 132px;
            flex: 0 0 132px;
        }

        .lawyers-team {
            margin: 8px 0 28px;
            padding: 28px 20px 32px;
            border-radius: 12px;
            background: linear-gradient(165deg, var(--navy-2) 0%, var(--navy-1) 100%);
            color: rgba(255, 255, 255, 0.92);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .lawyers-team__grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 28px 20px;
            justify-items: center;
            max-width: 960px;
            margin: 0 auto;
        }
        .lawyer-card__cell {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .lawyer-card__trigger {
            position: relative;
            display: block;
            margin: 0;
            padding: 0;
            border: 0;
            background: transparent;
            cursor: pointer;
            border-radius: 50%;
            line-height: 0;
        }
        .lawyer-card__trigger:focus-visible {
            outline: 2px solid rgba(255, 255, 255, 0.85);
            outline-offset: 4px;
        }
        .lawyer-card__img {
            width: 132px;
            height: 132px;
            border-radius: 50%;
            object-fit: cover;
            display: block;
            border: 2px solid rgba(212, 175, 55, 0.55);
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.35);
        }
        .lawyer-card__img--placeholder {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.18);
        }
        .lawyer-card__meta {
            margin-top: 12px;
            text-align: center;
            max-width: 220px;
        }
        .lawyer-card__name {
            font-weight: 700;
            font-size: 14px;
            line-height: 1.2;
            color: rgba(255, 255, 255, 0.95);
        }
        .lawyer-card__position {
            margin-top: 4px;
            font-size: 12px;
            line-height: 1.2;
            color: rgba(255, 255, 255, 0.8);
        }
        .lawyer-card__hint {
            position: absolute;
            left: 50%;
            bottom: 6px;
            transform: translateX(-50%);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.95);
            background: rgba(0, 0, 0, 0.52);
            padding: 5px 9px;
            border-radius: 6px;
            opacity: 0;
            transition: opacity 0.2s ease;
            pointer-events: none;
            white-space: nowrap;
            z-index: 2;
        }
        @media (hover: hover) {
            .lawyer-card__trigger:hover .lawyer-card__hint,
            .lawyer-card__trigger:focus-visible .lawyer-card__hint {
                opacity: 1;
            }
        }
        @media (hover: none) {
            .lawyer-card__hint {
                opacity: 0.92;
            }
        }
        .lawyer-dialog {
            max-width: min(720px, 94vw);
            width: 100%;
            padding: 0;
            border: none;
            border-radius: 14px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
            color: var(--text);
            background: #fff;
        }
        .lawyer-dialog::backdrop {
            background: rgba(5, 11, 24, 0.58);
            cursor: pointer;
        }
        .lawyer-dialog__chrome {
            position: relative;
            padding: 40px 18px 18px;
        }
        .lawyer-dialog__close {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 40px;
            height: 40px;
            margin: 0;
            padding: 0;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            color: #0f172a;
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
        }
        .lawyer-dialog__close:hover {
            background: #eef2f7;
        }
        .lawyer-dialog__body {
            max-height: min(72vh, 560px);
            overflow-y: auto;
            font-size: 14px;
            line-height: 1.5;
            text-align: left;
        }
        /* If .blocks is present, don't force the page-block flex layout inside dialogs */
        .lawyer-dialog__body.blocks { display: block; gap: 0; }

        .lawyer-dialog__body h1 {
            margin: 0 0 10px;
            font-size: 22px;
            line-height: 1.18;
            letter-spacing: 0.01em;
        }
        .lawyer-dialog__body h2 {
            margin: 16px 0 8px;
            font-size: 16px;
            line-height: 1.22;
            letter-spacing: 0.02em;
        }
        .lawyer-dialog__body h3 {
            margin: 0 0 12px;
            font-size: 14px;
            line-height: 1.3;
            color: var(--muted);
            font-weight: 600;
        }
        .lawyer-dialog__body p { margin: 0 0 0.65em; }
        .lawyer-dialog__body p:last-child { margin-bottom: 0; }
        .lawyer-dialog__body ul,
        .lawyer-dialog__body ol { margin: 0.35em 0 0.7em; padding-left: 1.1em; }
        .lawyer-dialog__body li { margin: 0.25em 0; }
        .lawyer-dialog__body a { color: #1d4ed8; text-decoration: underline; }
        .lawyer-dialog__body img { max-width: 100%; height: auto; }

        .block-spacer { flex-shrink: 0; margin: 0; padding: 0; border: 0; overflow: hidden; }
        .block-spacer--br { line-height: 1; }

        .carousel {
            position: relative;
            overflow: hidden;
            border: 0;
            border-radius: 10px;
            background: transparent;
        }
        .carousel-track {
            display: flex;
            align-items: flex-start;
            transition: transform 600ms cubic-bezier(0.22, 1, 0.36, 1);
        }
        .carousel-track.carousel-track--instant {
            transition: none;
        }
        .carousel-slide {
            flex: 0 0 100%;
            min-width: 100%;
            flex-shrink: 0;
            box-sizing: border-box;
        }
        .carousel-slide a {
            display: block;
            line-height: 0;
        }
        .carousel-slide img {
            width: 100%;
            height: auto;
            display: block;
        }
        /* Narrow screens: match viewport width + letterbox tall images so nothing is cropped. */
        @media (max-width: 768px) {
            .block-carousel:not(.block-carousel--fullwidth) {
                width: 100vw;
                max-width: 100vw;
                margin-left: calc(50% - 50vw);
                margin-right: calc(50% - 50vw);
            }
            .block-carousel:not(.block-carousel--fullwidth) .carousel,
            .block-carousel:not(.block-carousel--fullwidth) .carousel-slide img {
                border-radius: 0;
            }
            .carousel-slide img {
                max-height: min(78vh, 920px);
                object-fit: contain;
                margin: 0 auto;
                background: rgba(241, 245, 249, 0.65);
            }
        }
        .carousel__arrow {
            position: absolute;
            top: 50%;
            left: auto;
            right: auto;
            transform: translateY(-50%);
            z-index: 2;
            width: 44px;
            height: 44px;
            margin: 0;
            padding: 0;
            border: 0;
            border-radius: 999px;
            line-height: 0;
            color: #fff;
            background: rgba(15, 23, 42, 0.42);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            transition: opacity 0.2s ease, background 0.2s ease;
        }
        .carousel__arrow-icon {
            display: block;
            flex-shrink: 0;
            margin: 0;
            pointer-events: none;
        }
        .carousel__arrow--prev { left: 10px; }
        .carousel__arrow--next { right: 10px; }
        @media (hover: hover) and (pointer: fine) {
            .carousel__arrow {
                opacity: 0;
            }
            .carousel:hover .carousel__arrow {
                opacity: 1;
            }
            .carousel__arrow:hover {
                background: rgba(15, 23, 42, 0.62);
            }
        }
        @media (hover: none), (pointer: coarse) {
            .carousel__arrow {
                opacity: 0.72;
            }
        }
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
                    $logoLayoutReady = \Illuminate\Support\Facades\Schema::hasColumn('site_settings', 'header_logo_size_percent');
                    $logoSizePct = $logoLayoutReady ? max(25, min(200, (int) ($siteSettings->header_logo_size_percent ?? 100))) : 100;
                    $logoCropT = $logoLayoutReady ? max(0, min(49, (int) ($siteSettings->header_logo_crop_top ?? 0))) : 0;
                    $logoCropR = $logoLayoutReady ? max(0, min(49, (int) ($siteSettings->header_logo_crop_right ?? 0))) : 0;
                    $logoCropB = $logoLayoutReady ? max(0, min(49, (int) ($siteSettings->header_logo_crop_bottom ?? 0))) : 0;
                    $logoCropL = $logoLayoutReady ? max(0, min(49, (int) ($siteSettings->header_logo_crop_left ?? 0))) : 0;
                    $logoHasClip = ($logoCropT + $logoCropR + $logoCropB + $logoCropL) > 0;
                @endphp
                @if ($headerTop !== '')
                    <p class="header-tagline header-tagline--top">{!! nl2br(e($headerTop)) !!}</p>
                @endif
                @if ($showLogoRow)
                    <div class="brand brand--logo-centered" aria-label="Site header">
                        <div
                            class="brand__mark @if (! $hasUploadedLogo) brand__mark--placeholder @endif"
                            title="{{ $hasUploadedLogo ? 'Logo' : 'No logo uploaded' }}"
                            style="width: min(560px, {{ $logoSizePct }}%); max-width: 100%;@if ($hasUploadedLogo && $logoHasClip) clip-path: inset({{ $logoCropT }}% {{ $logoCropR }}% {{ $logoCropB }}% {{ $logoCropL }}%);@endif"
                        >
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
                                    <div class="brand__sub"><span class="brand__sub-text">{{ $brandSub }}</span></div>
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
            $footerTop = trim((string) ($siteSettings->footer_top_text ?? ''));
            $footerLoc = trim((string) ($siteSettings->footer_location_text ?? ''));
            $footerPhone = trim((string) ($siteSettings->footer_phone_text ?? ''));
            $footerMail = trim((string) ($siteSettings->footer_email_text ?? ''));
            $footerMapUrl = $siteSettings->footerMapPageUrl();

            $footerHtml = static function (string $html): string {
                return \App\Support\LimitedHtml::sanitize($html);
            };
        @endphp
        <footer class="site-footer">
            <div class="site-footer__inner">
                @if ($footerLoc !== '' || $footerPhone !== '' || $footerMail !== '')
                    <ul class="footer-contact">
                        @if ($footerLoc !== '')
                            <li class="footer-contact__item">
                                <span class="footer-contact__icon">@include('partials.footer-contact-svg', ['name' => 'location'])</span>
                                <div class="footer-contact__body">
                                    @if ($footerMapUrl)
                                        <a href="{{ $footerMapUrl }}">{!! $footerHtml($footerLoc) !!}</a>
                                    @else
                                        {!! $footerHtml($footerLoc) !!}
                                    @endif
                                </div>
                            </li>
                        @endif
                        @if ($footerPhone !== '')
                            <li class="footer-contact__item">
                                <span class="footer-contact__icon">@include('partials.footer-contact-svg', ['name' => 'phone'])</span>
                                <div class="footer-contact__body">{!! $footerHtml($footerPhone) !!}</div>
                            </li>
                        @endif
                        @if ($footerMail !== '')
                            <li class="footer-contact__item">
                                <span class="footer-contact__icon">@include('partials.footer-contact-svg', ['name' => 'mail'])</span>
                                <div class="footer-contact__body">{!! $footerHtml($footerMail) !!}</div>
                            </li>
                        @endif
                    </ul>
                @endif

                @if ($footerTop !== '')
                    <hr class="footer-sep">
                    <div class="footer-muted">{!! $footerHtml($footerTop) !!}</div>
                @endif
            </div>
        </footer>
    </div>
</body>
</html>

