<!DOCTYPE html>
<html lang="ar" dir="rtl" class="h-full">
<head>
    <meta charset="utf-8">
    <x-pwa-meta-guest />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col bg-gray-50 dark:bg-gray-900" style="padding-top: env(safe-area-inset-top); padding-bottom: env(safe-area-inset-bottom);">
    <div class="flex flex-1 items-center justify-center p-4 sm:p-6">
        <div class="w-full max-w-md">
            <div class="card">
                <div class="mb-6 text-center">
                    <img src="{{ asset('icons/icon-192.png') }}" alt="" width="72" height="72" class="mx-auto mb-4 rounded-2xl shadow-sm">
                    <h1 class="text-2xl font-bold text-primary-600">{{ config('branding.name.ar') }}</h1>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-300">{{ config('branding.name.en') }}</p>
                    <p class="mt-1 text-sm text-gray-500">{{ config('branding.tagline.ar') }}</p>
                </div>

                @if ($errors->any())
                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="form-label">البريد الإلكتروني</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-input" required autofocus autocomplete="email" inputmode="email">
                    </div>
                    <div>
                        <label for="password" class="form-label">كلمة المرور</label>
                        <input type="password" name="password" id="password" class="form-input" required autocomplete="current-password">
                    </div>
                    <label class="flex min-h-11 items-center gap-2 text-sm">
                        <input type="checkbox" name="remember" class="rounded border-gray-300">
                        تذكرني
                    </label>
                    <button type="submit" class="btn-primary w-full min-h-11">دخول</button>
                </form>
            </div>
        </div>
    </div>
    <footer class="py-4 text-center text-xs text-gray-500">
        {{ config('branding.name.ar') }} — {{ config('branding.name.en') }} &copy; {{ date('Y') }}
    </footer>
</body>
</html>
