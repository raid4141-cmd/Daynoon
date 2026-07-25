<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>{{ $title ?? brand_export_filename('report') }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; direction: rtl; text-align: right; color: #18181b; font-size: 11px; line-height: 1.5; }
        .header { border-bottom: 3px solid #7c3aed; margin-bottom: 24px; padding-bottom: 14px; }
        .header h1 { margin: 0; font-size: 22px; color: #7c3aed; font-weight: bold; }
        .header p { margin: 6px 0 0; color: #71717a; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #e4e4e7; padding: 8px 10px; }
        th { background: #f4f4f5; font-weight: bold; color: #52525b; font-size: 10px; text-transform: uppercase; }
        tr:nth-child(even) td { background: #fafafa; }
        .footer { margin-top: 28px; padding-top: 12px; border-top: 1px solid #e4e4e7; font-size: 9px; color: #a1a1aa; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ config('branding.name.ar') }} — {{ config('branding.name.en') }}</h1>
        <p>{{ config('branding.tagline.ar') }} · {{ $subtitle ?? now()->format('Y/m/d') }}</p>
    </div>
    @yield('content')
    <div class="footer">{{ config('branding.copyright') }} &copy; {{ date('Y') }}</div>
</body>
</html>
