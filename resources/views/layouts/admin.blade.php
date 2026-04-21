<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.favicons')
    <title>{{ $title ?? 'Admin' }}</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; margin: 0; padding: 0; line-height: 1.5; }
        .container { max-width: 1100px; margin: 0 auto; padding: 16px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; }
        .card { border: 1px solid #ddd; padding: 12px; border-radius: 6px; margin: 12px 0; }
        input, textarea, select { width: 100%; max-width: 100%; padding: 8px; margin: 4px 0 10px; }
        input[type="file"] { width: auto; max-width: 100%; padding: 6px 0; margin: 4px 0 10px; }
        input[type="checkbox"] { width: auto; padding: 0; margin: 0; vertical-align: middle; }
        label:has(input[type="checkbox"]) { display: inline-flex; align-items: center; gap: 8px; }
        textarea { min-height: 90px; }
        button { padding: 8px 12px; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .row > div { min-width: 0; }
        .muted { color: #666; font-size: 12px; }
        .status { background: #f6ffed; border: 1px solid #b7eb8f; padding: 8px; border-radius: 6px; }
        .error { background: #fff2f0; border: 1px solid #ffccc7; padding: 8px; border-radius: 6px; }
        .pill { display: inline-block; padding: 2px 8px; border: 1px solid #ddd; border-radius: 999px; font-size: 12px; }
        a { color: #0b57d0; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <div class="topbar">
            <div>
                <strong>Admin</strong>
                <span class="muted">— manage pages & content</span>
            </div>
            <div>
                <a href="{{ route('admin.pages.index') }}">Pages</a>
                &nbsp;|&nbsp;
                <a href="{{ route('admin.media.index') }}">Media</a>
                &nbsp;|&nbsp;
                <a href="{{ route('admin.users.invite') }}">Invite user</a>
                &nbsp;|&nbsp;
                <a href="{{ route('public.home') }}" target="_blank">View site</a>
                &nbsp;|&nbsp;
                <form method="post" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        </div>

        @if (session('status'))
            <div class="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{ $slot }}
    </div>
</body>
</html>

