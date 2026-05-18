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

        .admin-toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #111;
            color: #fff;
            padding: 10px 14px;
            border-radius: 6px;
            font-size: 14px;
            display: none;
            z-index: 10001;
            max-width: min(420px, calc(100vw - 32px));
            box-shadow: 0 8px 24px rgba(0,0,0,0.25);
        }
        .admin-toast.show { display: block; }

        .media-lib-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 12px;
        }
        .media-lib-tile {
            position: relative;
            border: 1px solid #ddd;
            border-radius: 6px;
            overflow: hidden;
            cursor: pointer;
            background: #fafafa;
            padding: 0;
            text-align: left;
        }
        .media-lib-tile img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            display: block;
        }
        .media-lib-tile .media-lib-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0,0,0,0.55);
            color: #fff;
            font-weight: 600;
            font-size: 14px;
            opacity: 0;
            transition: opacity 0.15s ease;
            pointer-events: none;
        }
        .media-lib-tile:hover .media-lib-overlay,
        .media-lib-tile:focus .media-lib-overlay { opacity: 1; }

        .media-lib-item { min-width: 0; }
        .media-lib-meta {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
            font-size: 11px;
            line-height: 1.35;
            margin-top: 2px;
        }
        .media-lib-name {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            flex: 1;
            min-width: 0;
            font-family: ui-monospace, Menlo, monospace;
            color: #333;
        }
        .media-lib-delete-form { margin: 0; flex-shrink: 0; }
        .btn-link-danger {
            background: none;
            border: none;
            color: #b00020;
            padding: 0;
            margin: 0;
            font-size: 11px;
            cursor: pointer;
            text-decoration: underline;
        }
        .btn-link-danger:hover { color: #800018; }
        .media-lib-search {
            width: 100%;
            max-width: 480px;
            margin: 8px 0 14px;
            box-sizing: border-box;
        }

        /* Laravel pagination (fix huge Prev/Next icons on Logs) */
        nav[role="navigation"][aria-label="Pagination Navigation"] svg {
            width: 14px !important;
            height: 14px !important;
            max-width: 14px !important;
            max-height: 14px !important;
            display: inline-block;
            vertical-align: middle;
        }
        nav[role="navigation"][aria-label="Pagination Navigation"] a,
        nav[role="navigation"][aria-label="Pagination Navigation"] span {
            font-size: 12px;
            line-height: 1.2;
        }
        nav[role="navigation"][aria-label="Pagination Navigation"] a {
            text-decoration: none;
        }
        nav[role="navigation"][aria-label="Pagination Navigation"] a:hover {
            text-decoration: underline;
        }

        .media-picker-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 10050;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .media-picker-backdrop.show { display: flex; }
        .media-picker-panel {
            max-width: 920px;
            width: 100%;
            max-height: 88vh;
            overflow: auto;
            margin: 0;
            background: #f4f4f6;
            border: 1px solid #d8d8dc;
            border-radius: 10px;
            box-shadow: 0 16px 48px rgba(0, 0, 0, 0.28);
        }
        .media-picker-search {
            width: 100%;
            max-width: 420px;
            margin-top: 12px;
            box-sizing: border-box;
        }
        .media-picker-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }
        .media-picker-caption {
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            font-size: 11px;
            line-height: 1.25;
            color: #444;
            text-align: center;
            overflow: hidden;
            word-break: break-all;
            font-family: ui-monospace, Menlo, monospace;
        }
        .media-picker-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 10px;
            margin-top: 12px;
        }
        .media-picker-tile {
            border: 1px solid #ddd;
            border-radius: 6px;
            overflow: hidden;
            cursor: pointer;
            padding: 0;
            background: #fff;
        }
        .media-picker-tile img {
            width: 100%;
            height: 110px;
            object-fit: cover;
            display: block;
        }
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
                <a href="{{ route('admin.site.header') }}">Header</a>
                &nbsp;|&nbsp;
                <a href="{{ route('admin.site.footer') }}">Footer</a>
                &nbsp;|&nbsp;
                <a href="{{ route('admin.site.lawyers') }}">Our lawyers</a>
                &nbsp;|&nbsp;
                <a href="{{ route('admin.media.index') }}">Media</a>
                &nbsp;|&nbsp;
                <a href="{{ route('admin.users.index') }}">Users</a>
                &nbsp;|&nbsp;
                <a href="{{ route('admin.logs.index') }}">Logs</a>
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

    <div id="admin-toast" class="admin-toast" role="status" aria-live="polite"></div>
    <script>
        function showAdminToast(message) {
            const el = document.getElementById('admin-toast');
            if (!el) return;
            el.textContent = message;
            el.classList.add('show');
            clearTimeout(window.__adminToastTimer);
            window.__adminToastTimer = setTimeout(function () {
                el.classList.remove('show');
            }, 2200);
        }

        async function copyTextToClipboard(text) {
            try {
                await navigator.clipboard.writeText(text);
                return true;
            } catch (e) {
                try {
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    ta.setAttribute('readonly', '');
                    ta.style.position = 'fixed';
                    ta.style.left = '-9999px';
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    document.body.removeChild(ta);
                    return true;
                } catch (e2) {
                    return false;
                }
            }
        }
    </script>
</body>
</html>

