<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>{{ $title ?? brand_export_filename('report') }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; direction: rtl; text-align: right; color: #111827; font-size: 12px; }
        .header { border-bottom: 2px solid #2563eb; margin-bottom: 20px; padding-bottom: 12px; }
        .header h1 { margin: 0; font-size: 20px; color: #2563eb; }
        .header p { margin: 4px 0 0; color: #6b7280; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #e5e7eb; padding: 8px; }
        th { background: #f3f4f6; }
        .footer { margin-top: 24px; font-size: 10px; color: #9ca3af; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ config('branding.name.ar') }} — {{ config('branding.name.en') }}</h1>
        <p>{{ config('branding.tagline.ar') }} · {{ $subtitle ?? now()->format('Y/m/d') }}</p>
    </div>

    @yield('content')

    <div class="footer">
        {{ config('branding.copyright') }} &copy; {{ date('Y') }}
    </div>
</body>
</html>
