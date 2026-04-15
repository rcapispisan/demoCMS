<x-public-layout title="Under Construction" :navPages="$navPages">
    <style>
        .coming-card {
            max-width: 760px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e6e8ef;
            border-radius: 14px;
            padding: 44px 28px;
            text-align: center;
            box-shadow: 0 14px 40px rgba(15, 23, 42, 0.08);
        }

        .coming-small {
            font-size: 12px;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: #64748b;
            margin: 0 0 14px;
        }

        .coming-h1 {
            margin: 0 0 14px;
            font-size: 34px;
            line-height: 1.15;
            letter-spacing: -0.02em;
        }

        .coming-p {
            margin: 0 auto 14px;
            max-width: 620px;
            font-size: 16px;
            line-height: 1.75;
            color: #475569;
        }

        .coming-login {
            display: inline-block;
            margin-top: 18px;
            text-decoration: none;
            color: #0f172a;
            border: 1px solid #cbd5e1;
            padding: 12px 18px;
            border-radius: 10px;
            transition: 0.2s ease;
            background: #fff;
        }

        .coming-login:hover {
            background: #0f172a;
            color: #fff;
            border-color: #0f172a;
        }

        .coming-footnote {
            margin-top: 18px;
            font-size: 13px;
            color: #94a3b8;
        }

        @media (max-width: 600px) {
            .coming-card { padding: 34px 20px; }
            .coming-h1 { font-size: 28px; }
        }
    </style>

    <div class="coming-card">
        <p class="coming-small">Coming Soon</p>
        <h1 class="coming-h1">Fajardo Law Offices Portal</h1>
        <p class="coming-p">
            Our online portal is currently under construction as we work to improve
            the experience for our clients and team.
        </p>
        <p class="coming-p">
            Please check back soon. Thank you for your patience and understanding.
        </p>

        <a href="{{ route('login') }}" class="coming-login">Staff Login</a>

        <div class="coming-footnote">&copy; 2026 Fajardo Law Offices. All rights reserved.</div>
    </div>
</x-public-layout>
