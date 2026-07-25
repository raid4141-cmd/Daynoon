{{ config('branding.name.ar') }} — {{ config('branding.name.en') }}
{{ config('branding.tagline.ar') }}
{{ $title ?? brand_export_filename('export') }}
{{ now()->format('Y-m-d H:i') }}
