<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.favicons')
    <title>{{ $title ?? 'Auth' }}</title>
    <style>
        html, body { min-width: 320px; }
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; margin: 0; padding: 0; line-height: 1.5; }
        .container { max-width: 520px; margin: 40px auto; padding: 16px; }
        .card { border: 1px solid #ddd; padding: 14px; border-radius: 8px; }
        input, textarea, select { width: 100%; max-width: 100%; padding: 8px; margin: 4px 0 10px; box-sizing: border-box; }
        input[type="checkbox"] { width: auto; padding: 0; margin: 0; vertical-align: middle; }
        label:has(input[type="checkbox"]) { display: inline-flex; align-items: center; gap: 8px; }
        button { padding: 8px 12px; }
        .status { background: #f6ffed; border: 1px solid #b7eb8f; padding: 8px; border-radius: 6px; }
        .error { background: #fff2f0; border: 1px solid #ffccc7; padding: 8px; border-radius: 6px; }
        a { color: #0b57d0; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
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

        <div class="card">
            {{ $slot }}
        </div>
    </div>
</body>
</html>

