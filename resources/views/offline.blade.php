<!DOCTYPE html>
<html lang="ar" dir="rtl" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#7c3aed">
    <title>غير متصل — {{ config('branding.name.ar') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="app-shell flex min-h-full items-center justify-center p-6 text-center">
    <div class="animate-scale-in max-w-sm">
        <img src="{{ asset('icons/icon-192.png') }}" alt="" width="88" height="88" class="mx-auto mb-8 rounded-[1.5rem] shadow-2xl ring-1 ring-white/10">
        <h1 class="page-title text-2xl">أنت غير متصل</h1>
        <p class="page-subtitle mt-3">تحقق من اتصالك. الصفحات التي زرتها قد تظل متاحة.</p>
        <button type="button" onclick="window.location.reload()" class="btn-primary mt-8">إعادة المحاولة</button>
    </div>
</body>
</html>
