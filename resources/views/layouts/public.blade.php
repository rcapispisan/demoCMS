<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name', 'Site') }}</title>
    <style>
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; margin: 0; padding: 0; line-height: 1.5; }
        .container { max-width: 980px; margin: 0 auto; padding: 16px; }
        nav a { margin-right: 10px; }
        .carousel { position: relative; overflow: hidden; border: 1px solid #ddd; }
        .carousel-track { display: flex; transition: transform 400ms ease; }
        .carousel-slide { min-width: 100%; }
        .carousel-slide img { width: 100%; display: block; }
        .carousel-controls { display: flex; gap: 8px; margin-top: 8px; }
    </style>
</head>
<body>
    <div class="container">
        <div>header</div>
        <hr>
        <div>
            @foreach ($navPages as $navPage)
                <a href="{{ $navPage->slug === 'home' ? route('public.page') : route('public.page.slug', ['slug' => $navPage->slug]) }}">{{ $navPage->title }}</a>
            @endforeach
        </div>
        <hr>

        {{ $slot }}

        <hr>
        <div>footer</div>
    </div>
</body>
</html>

