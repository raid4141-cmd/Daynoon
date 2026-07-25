<!DOCTYPE html>
<html lang="ar" dir="rtl" class="h-full">
<head>
    <meta charset="utf-8">
    <x-pwa-meta />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="app-shell h-full">
    <div id="app-loader" aria-hidden="true"><div class="loader-orbit"></div></div>

    <div class="mesh-bg" aria-hidden="true">
        <div class="mesh-orb -right-32 top-0 h-[28rem] w-[28rem] bg-brand-500/20 dark:bg-brand-600/15"></div>
        <div class="mesh-orb -left-24 top-1/3 h-80 w-80 bg-mint-500/15 dark:bg-mint-500/10" style="animation-delay: -6s;"></div>
        <div class="mesh-orb bottom-0 right-1/4 h-96 w-96 bg-brand-400/10 dark:bg-brand-500/10" style="animation-delay: -12s;"></div>
    </div>

    {{-- Floating command bar --}}
    <header class="floating-bar print:hidden">
        <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center gap-2.5 rounded-xl px-2 py-1 transition-opacity hover:opacity-80">
            <img src="{{ asset('icons/icon-192.png') }}" alt="" width="32" height="32" class="rounded-xl ring-1 ring-ink-200/80 dark:ring-white/10">
            <span class="hidden font-bold tracking-tight text-ink-900 sm:inline dark:text-white">{{ $appSettings['company_name'] ?? $brand['name']['ar'] }}</span>
        </a>

        <button type="button" id="command-trigger" class="flex min-h-10 min-w-0 flex-1 items-center gap-2 rounded-xl border border-ink-200/60 bg-ink-50/50 px-3 py-2 text-sm text-ink-400 transition-all hover:border-ink-300 hover:bg-white/80 sm:max-w-xs dark:border-white/10 dark:bg-white/5 dark:hover:border-white/20 dark:hover:bg-white/10">
            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <span class="truncate">بحث...</span>
            <kbd class="mr-auto hidden rounded-md border border-ink-200/80 bg-white/80 px-1.5 py-0.5 text-[10px] font-medium text-ink-400 sm:inline dark:border-white/10 dark:bg-white/5">⌘K</kbd>
        </button>

        <div class="flex shrink-0 items-center gap-0.5 sm:gap-1">
            <button type="button" id="notifications-trigger" class="btn-ghost relative" aria-label="الإشعارات">
                <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                <span id="notifications-badge" class="absolute left-1 top-1 hidden h-2 w-2 rounded-full bg-rose-500 ring-2 ring-white dark:ring-ink-900"></span>
            </button>
            <button id="dark-mode-toggle" type="button" class="btn-ghost" aria-label="تبديل الوضع">
                <svg class="h-[18px] w-[18px] hidden dark:block" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"/></svg>
                <svg class="h-[18px] w-[18px] dark:hidden" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/></svg>
            </button>
            <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                @csrf
                <button type="submit" class="btn-ghost text-xs font-semibold">خروج</button>
            </form>
        </div>
    </header>

    {{-- Command palette --}}
    <div id="command-backdrop" class="fixed inset-0 z-[90] hidden bg-ink-950/40 backdrop-blur-sm"></div>
    <div id="command-palette" class="command-palette" role="dialog" aria-label="بحث">
        <input id="global-search" type="search" placeholder="ابحث أو نفّذ إجراء..." class="form-input !rounded-xl !border-0 !bg-ink-50/80 !shadow-none dark:!bg-white/5" autocomplete="off">
        <div id="quick-actions" class="mt-2 flex flex-wrap gap-1 border-b border-ink-100/80 pb-2 dark:border-white/5">
            <a href="{{ route('payments.create') }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-ink-600 hover:bg-brand-500/10 hover:text-brand-600">⌘ دفعة جديدة</a>
            <a href="{{ route('customers.create') }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-ink-600 hover:bg-brand-500/10 hover:text-brand-600">⌘ عميل جديد</a>
            <a href="{{ route('contracts.create') }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-ink-600 hover:bg-brand-500/10 hover:text-brand-600">⌘ عقد جديد</a>
            <a href="{{ route('reports.index') }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-ink-600 hover:bg-brand-500/10 hover:text-brand-600">⌘ التقارير</a>
        </div>
        <div id="search-results" class="mt-2 max-h-72 overflow-y-auto rounded-xl"></div>
    </div>

    <div id="notifications-backdrop" class="fixed inset-0 z-[85] hidden bg-ink-950/30 backdrop-blur-sm print:hidden"></div>
    <aside id="notifications-panel" class="glass-strong fixed left-4 top-20 z-[86] hidden w-[min(100%-2rem,22rem)] rounded-[1.5rem] p-4 shadow-2xl print:hidden sm:left-auto sm:right-4">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-sm font-bold">الإشعارات</h2>
            <button type="button" id="notifications-close" class="btn-ghost !min-h-8 !min-w-8">✕</button>
        </div>
        <div id="notifications-list" class="max-h-80 space-y-2 overflow-y-auto"></div>
    </aside>

    <div id="toast-stack" class="fixed bottom-28 left-1/2 z-[95] flex w-[min(100%-2rem,24rem)] -translate-x-1/2 flex-col gap-2 print:hidden lg:bottom-8 lg:left-8 lg:translate-x-0"></div>

    <dialog id="confirm-dialog" class="glass-strong mx-auto max-w-md rounded-[1.5rem] border-0 p-0 shadow-2xl backdrop:bg-ink-950/50 open:animate-scale-in">
        <div class="p-6">
            <h3 id="confirm-title" class="text-lg font-bold">تأكيد الإجراء</h3>
            <p id="confirm-message" class="mt-2 text-sm text-ink-500"></p>
            <div class="mt-6 flex gap-2">
                <button type="button" id="confirm-cancel" class="btn-secondary flex-1">إلغاء</button>
                <button type="button" id="confirm-accept" class="btn-danger flex-1">تأكيد</button>
            </div>
        </div>
    </dialog>

    {{-- Floating navigation dock --}}
    @php
        $nav = [
            ['route' => 'dashboard', 'label' => 'الرئيسية', 'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
            ['route' => 'customers.index', 'label' => 'العملاء', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
            ['route' => 'contracts.index', 'label' => 'العقود', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
            ['route' => 'installments.index', 'label' => 'الأقساط', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
            ['route' => 'payments.index', 'label' => 'المدفوعات', 'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
            ['route' => 'reports.index', 'label' => 'التقارير', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
            ['route' => 'activity-logs.index', 'label' => 'النشاط', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['route' => 'settings.index', 'label' => 'الإعدادات', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
        ];
    @endphp

    <nav class="floating-dock floating-dock-mobile lg:floating-dock-desktop print:hidden" aria-label="التنقل الرئيسي">
        @foreach ($nav as $item)
            @php $active = request()->routeIs(str_replace('.index', '.*', $item['route'])) || request()->routeIs($item['route']); @endphp
            <a href="{{ route($item['route']) }}"
               class="dock-item {{ $active ? 'dock-item-active' : 'dock-item-idle' }}"
               @if($active) aria-current="page" @endif
               title="{{ $item['label'] }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="{{ $item['icon'] }}"/></svg>
                <span class="hidden sm:inline">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <main class="canvas animate-page-enter" id="main-content">
        @if ($errors->any())
            <div class="alert-error" role="alert">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    @if (View::hasSection('fab'))
        <div class="fixed bottom-28 left-6 z-40 print:hidden lg:bottom-8">@yield('fab')</div>
    @endif

    @stack('scripts')
    @if (session('success'))
        <script>document.addEventListener('DOMContentLoaded',()=>showToast(@json(session('success')),'success'));</script>
    @endif
</body>
</html>
