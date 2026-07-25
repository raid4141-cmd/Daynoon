@php
    $brandNameAr = $appSettings['company_name'] ?? config('branding.name.ar');
    $brandNameEn = $appSettings['company_name_en'] ?? config('branding.name.en');
    $taglineAr = config('branding.tagline.ar');
    $taglineEn = config('branding.tagline.en');
    $description = "{$taglineAr} — {$taglineEn}";
    $appTitle = trim($__env->yieldContent('title')) ?: 'لوحة التحكم';
    $pageTitle = "{$appTitle} — " . brand_title();
@endphp

<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="application-name" content="{{ $brandNameAr }}">
<meta name="description" content="{{ $description }}">
<meta name="keywords" content="{{ $brandNameAr }}, {{ $brandNameEn }}, أقساط, installments, sharing">
<meta name="format-detection" content="telephone=no">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="{{ $brandNameAr }}">
<meta name="theme-color" content="{{ config('pwa.theme_color') }}" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="#1e3a8a" media="(prefers-color-scheme: dark)">

<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="icon" href="{{ asset('icons/icon-192.png') }}" type="image/png" sizes="192x192">
<link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">
<link rel="manifest" href="{{ route('manifest') }}">
<x-pwa-splash />

<meta property="og:type" content="website">
<meta property="og:locale" content="ar_SA">
<meta property="og:site_name" content="{{ $brandNameAr }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ asset('icons/icon-512.png') }}">

<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ asset('icons/icon-512.png') }}">

<title>{{ $pageTitle }}</title>
