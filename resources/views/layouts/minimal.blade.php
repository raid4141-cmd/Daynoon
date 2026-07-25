<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="application-name" content="{{ config('branding.name.ar') }}">
    <meta name="theme-color" content="{{ config('pwa.theme_color') }}">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <title>@yield('title') — {{ brand_title() }}</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body { height: 100%; margin: 0; }
        body {
            display: flex; min-height: 100%; flex-direction: column; align-items: center; justify-content: center;
            padding: 1.5rem;
            padding-top: calc(1.5rem + env(safe-area-inset-top));
            padding-bottom: calc(1.5rem + env(safe-area-inset-bottom));
            font-family: ui-sans-serif, system-ui, sans-serif;
            text-align: center; background: #f9fafb; color: #111827;
            -webkit-font-smoothing: antialiased;
        }
        .brand { margin-bottom: 1.5rem; }
        .brand img { border-radius: 1rem; box-shadow: 0 1px 3px rgb(0 0 0 / 0.1); }
        .brand h2 { margin: 0.75rem 0 0; font-size: 1.125rem; font-weight: 700; color: #2563eb; }
        .brand p { margin: 0.25rem 0 0; font-size: 0.875rem; color: #6b7280; }
        h1 { margin: 0; font-size: 1.75rem; font-weight: 700; }
        .message { margin: 0.75rem 0 0; max-width: 28rem; font-size: 0.9375rem; color: #6b7280; line-height: 1.6; }
        .actions { margin-top: 1.5rem; display: flex; flex-wrap: wrap; gap: 0.75rem; justify-content: center; }
        a, button {
            display: inline-flex; align-items: center; justify-content: center; min-height: 44px;
            padding: 0.625rem 1rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 500;
            text-decoration: none; cursor: pointer;
        }
        .btn-primary { border: 0; color: #fff; background: #2563eb; }
        .btn-secondary { color: #374151; background: #e5e7eb; }
        @media (prefers-color-scheme: dark) {
            body { background: #111827; color: #f3f4f6; }
            .brand p, .message { color: #9ca3af; }
            .btn-secondary { color: #e5e7eb; background: #374151; }
        }
    </style>
</head>
<body>
    <div class="brand">
        <img src="{{ asset('icons/icon-192.png') }}" alt="" width="72" height="72">
        <h2>{{ config('branding.name.ar') }}</h2>
        <p>{{ config('branding.name.en') }}</p>
    </div>

    <h1>@yield('heading')</h1>
    <p class="message">@yield('message')</p>

    <div class="actions">
        @yield('actions')
    </div>
</body>
</html>
