<!DOCTYPE html>
<html lang="ar" dir="rtl" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="application-name" content="{{ config('branding.name.ar') }}">
    <meta name="theme-color" content="#7c3aed">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <title>@yield('title') — {{ brand_title() }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="app-shell flex min-h-full items-center justify-center p-6 text-center">
    <div class="mesh-bg" aria-hidden="true">
        <div class="mesh-orb right-0 top-0 h-96 w-96 bg-brand-500/15"></div>
    </div>
    <div class="relative animate-scale-in max-w-md">
        <img src="{{ asset('icons/icon-192.png') }}" alt="" width="64" height="64" class="mx-auto mb-6 rounded-2xl shadow-lg">
        <h1 class="page-title">@yield('heading')</h1>
        <p class="page-subtitle mx-auto mt-4">@yield('message')</p>
        <div class="mt-10 flex flex-wrap justify-center gap-3">@yield('actions')</div>
    </div>
</body>
</html>
