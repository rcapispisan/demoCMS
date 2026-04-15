<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Under Construction</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            color: #222;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .card {
            max-width: 700px;
            width: 100%;
            background: #ffffff;
            border: 1px solid #e5e5e5;
            border-radius: 12px;
            padding: 48px 32px;
            text-align: center;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
        }

        .small {
            font-size: 13px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #777;
            margin-bottom: 14px;
        }

        h1 {
            margin: 0 0 16px;
            font-size: 36px;
            line-height: 1.2;
        }

        p {
            margin: 0 auto 14px;
            max-width: 560px;
            font-size: 17px;
            line-height: 1.7;
            color: #555;
        }

        .footer {
            margin-top: 28px;
            font-size: 14px;
            color: #888;
        }

        .login-link {
            display: inline-block;
            margin-top: 26px;
            text-decoration: none;
            color: #111;
            border: 1px solid #ccc;
            padding: 12px 20px;
            border-radius: 8px;
            transition: 0.2s ease;
        }

        .login-link:hover {
            background: #111;
            color: #fff;
            border-color: #111;
        }

        @media (max-width: 600px) {
            .card {
                padding: 36px 22px;
            }

            h1 {
                font-size: 28px;
            }

            p {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="small">Coming Soon</div>
        <h1>Fajardo Law Offices Portal</h1>
        <p>
            Our online portal is currently under construction as we work to improve
            the experience for our clients and team.
        </p>
        <p>
            Please check back soon. Thank you for your patience and understanding.
        </p>

        <a href="{{ route('login') }}" class="login-link">Staff Login</a>

        <div class="footer">
            &copy; 2026 Fajardo Law Offices. All rights reserved.
        </div>
    </div>
</body>
</html>
