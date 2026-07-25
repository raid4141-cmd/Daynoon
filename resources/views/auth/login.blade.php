<!DOCTYPE html>
<html lang="ar" dir="rtl" class="h-full">
<head>
    <meta charset="utf-8">
    <x-pwa-meta-guest />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="app-shell flex min-h-full flex-col overflow-hidden">
    <div id="app-loader" aria-hidden="true"><div class="loader-orbit"></div></div>

    <div class="mesh-bg" aria-hidden="true">
        <div class="mesh-orb right-0 top-0 h-[32rem] w-[32rem] bg-brand-500/25 dark:bg-brand-600/20"></div>
        <div class="mesh-orb -left-20 bottom-0 h-80 w-80 bg-mint-500/15" style="animation-delay: -8s;"></div>
    </div>

    <div class="relative flex flex-1 flex-col items-center justify-center px-5 py-12" style="padding-top: calc(2rem + env(safe-area-inset-top)); padding-bottom: calc(2rem + env(safe-area-inset-bottom));">
        <div class="w-full max-w-[26rem] animate-scale-in">
            <div class="mb-10 text-center">
                <div class="mx-auto mb-6 inline-flex rounded-[1.5rem] p-1 ring-1 ring-white/20" style="background: linear-gradient(135deg, rgb(139 92 246 / 0.3), rgb(16 185 129 / 0.2));">
                    <img src="{{ asset('icons/icon-192.png') }}" alt="" width="80" height="80" class="rounded-[1.25rem] shadow-2xl">
                </div>
                <h1 class="text-3xl font-bold tracking-tight">{{ config('branding.name.ar') }}</h1>
                <p class="mt-2 text-sm font-medium text-ink-400">{{ config('branding.name.en') }}</p>
                <p class="mt-3 text-sm text-ink-500">{{ config('branding.tagline.ar') }}</p>
            </div>

            <div class="glass-strong rounded-[2rem] p-8 sm:p-10">
                @if ($errors->any())
                    <div class="alert-error mb-6 !py-3">
                        @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    <div>
                        <label for="email" class="form-label">البريد الإلكتروني</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-input" required autofocus autocomplete="email" placeholder="you@company.com">
                    </div>
                    <div>
                        <label for="password" class="form-label">كلمة المرور</label>
                        <input type="password" name="password" id="password" class="form-input" required autocomplete="current-password" placeholder="••••••••••">
                    </div>
                    <label class="flex cursor-pointer items-center gap-3 text-sm text-ink-500">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-ink-300 text-brand-600 focus:ring-brand-500/30">
                        <span>تذكرني على هذا الجهاز</span>
                    </label>
                    <button type="submit" class="btn-primary w-full !py-3.5">دخول إلى المشترك</button>
                </form>
            </div>

            <p class="mt-10 text-center text-xs text-ink-400">&copy; {{ date('Y') }} {{ config('branding.name.ar') }}</p>
        </div>
    </div>
</body>
</html>
