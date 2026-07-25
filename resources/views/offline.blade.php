<!DOCTYPE html>
<html lang="ar" dir="rtl" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="{{ config('pwa.theme_color') }}">
    <title>غير متصل — {{ config('branding.name.ar') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body { height: 100%; margin: 0; }
        body {
            display: flex; min-height: 100%; flex-direction: column; align-items: center; justify-content: center;
            padding: 1.5rem; padding-top: calc(1.5rem + env(safe-area-inset-top));
            padding-bottom: calc(1.5rem + env(safe-area-inset-bottom));
            font-family: ui-sans-serif, system-ui, sans-serif; text-align: center;
            background: #f9fafb; color: #111827; -webkit-font-smoothing: antialiased;
        }
        img { margin-bottom: 1.5rem; border-radius: 1rem; box-shadow: 0 1px 3px rgb(0 0 0 / 0.1); }
        h1 { margin: 0; font-size: 1.5rem; font-weight: 700; }
        p { margin: 0.5rem 0 0; max-width: 24rem; font-size: 0.875rem; color: #6b7280; line-height: 1.5; }
        button {
            margin-top: 1.5rem; border: 0; border-radius: 0.5rem; padding: 0.625rem 1rem;
            font-size: 0.875rem; font-weight: 500; color: #fff; background: #2563eb; cursor: pointer;
            min-height: 44px; min-width: 44px;
        }
        button:active { background: #1d4ed8; }
        @media (prefers-color-scheme: dark) {
            body { background: #111827; color: #f3f4f6; }
            p { color: #9ca3af; }
        }
    </style>
</head>
<body>
    <img src="{{ asset('icons/icon-192.png') }}" alt="" width="96" height="96">
    <h1>أنت غير متصل بالإنترنت</h1>
    <p>تحقق من اتصالك ثم أعد المحاولة. بعض الصفحات التي زرتها سابقاً قد تظل متاحة.</p>
    <button type="button" onclick="window.location.reload()">إعادة المحاولة</button>
</body>
</html>
