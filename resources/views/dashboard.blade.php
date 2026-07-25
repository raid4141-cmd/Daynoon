@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
<x-page-header
    :title="'مرحباً، ' . auth()->user()->name"
    :subtitle="'نظرة شاملة على أداء ' . ($appSettings['company_name'] ?? $brand['name']['ar'])"
>
    <x-slot:actions>
        <a href="{{ route('payments.create') }}" class="btn-primary animate-slide-up stagger-2">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            تسجيل دفعة
        </a>
    </x-slot:actions>
</x-page-header>

<div class="mb-12 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
    <x-stat-card label="العملاء النشطون" class="animate-slide-up stagger-1">
        <span class="metric-value text-brand-600 dark:text-brand-400" data-count="{{ $stats['customers_count'] }}" data-decimals="0">0</span>
    </x-stat-card>
    <x-stat-card label="العقود النشطة" class="animate-slide-up stagger-2">
        <span class="metric-value" data-count="{{ $stats['contracts_count'] }}" data-decimals="0">0</span>
    </x-stat-card>
    <x-stat-card label="إجمالي الديون" class="animate-slide-up stagger-3">
        <span class="metric-value" data-count="{{ $stats['total_debt'] }}" data-decimals="2">0</span>
    </x-stat-card>
    <x-stat-card label="تحصيلات الشهر" accent class="animate-slide-up stagger-4">
        <span class="metric-value text-mint-600 dark:text-mint-400" data-count="{{ $stats['total_collected'] }}" data-decimals="2">0</span>
    </x-stat-card>
</div>

<div class="mb-12 grid gap-6 lg:grid-cols-5">
    <div class="chart-panel animate-slide-up stagger-2 lg:col-span-3">
        <div class="mb-6 flex items-end justify-between gap-4">
            <div>
                <p class="section-label">التحليلات</p>
                <h2 class="section-title mt-1">اتجاه التحصيل</h2>
                <p class="mt-1 text-sm text-ink-400">آخر 6 أشهر</p>
            </div>
        </div>
        <canvas data-chart="line" data-height="240" data-values='@json($collectionsChart)' class="w-full"></canvas>
    </div>

    <div class="chart-panel animate-slide-up stagger-3 lg:col-span-2">
        <div class="mb-4">
            <p class="section-label">هذا الشهر</p>
            <h2 class="section-title mt-1">طرق الدفع</h2>
        </div>
        @if (count($paymentMethodsChart) > 0)
            <canvas data-chart="donut" data-height="240" data-values='@json(['items' => $paymentMethodsChart])' class="mx-auto w-full max-w-sm"></canvas>
        @else
            <x-empty-state title="لا توجد مدفوعات هذا الشهر" message="ستظهر الرسم البياني عند تسجيل الدفعات." />
        @endif
    </div>
</div>

<div class="mb-12 grid gap-5 sm:grid-cols-3">
    <x-stat-card label="أقساط متأخرة" class="animate-slide-up">
        <span class="metric-value text-rose-500" data-count="{{ $stats['overdue_count'] }}" data-decimals="0">0</span>
        <p class="mt-2 text-sm text-ink-400"><x-money :amount="$stats['overdue_amount']" /></p>
    </x-stat-card>
    <x-stat-card label="أقساط معلقة" class="animate-slide-up stagger-1">
        <span class="metric-value" data-count="{{ $stats['pending_installments'] }}" data-decimals="0">0</span>
    </x-stat-card>
    <div class="stat-card-accent flex flex-col items-center justify-center gap-4 py-10 text-center animate-slide-up stagger-2">
        <p class="text-sm font-medium text-ink-500">إجراء سريع</p>
        <a href="{{ route('payments.create') }}" class="btn-primary">دفعة جديدة</a>
    </div>
</div>

<div class="grid gap-8 lg:grid-cols-2">
    <div class="card animate-slide-up">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <p class="section-label">تتطلب انتباه</p>
                <h2 class="section-title mt-1">أقساط متأخرة</h2>
            </div>
            <a href="{{ route('installments.index', ['status' => 'overdue']) }}" class="link-primary text-sm">الكل</a>
        </div>
        <div class="space-y-1">
            @forelse ($overdueInstallments as $installment)
                <a href="{{ route('installments.show', $installment) }}" class="group flex items-center justify-between gap-4 rounded-2xl px-4 py-3.5 transition-all duration-300 hover:bg-rose-500/5">
                    <div class="min-w-0">
                        <p class="truncate font-semibold group-hover:text-brand-600">{{ $installment->contract->customer->name }}</p>
                        <p class="mt-0.5 text-xs text-ink-400">#{{ $installment->installment_number }} · {{ $installment->due_date->format('Y/m/d') }}</p>
                    </div>
                    <x-money :amount="$installment->remaining_amount" class="shrink-0 font-bold text-rose-500" />
                </a>
            @empty
                <x-empty-state title="لا توجد أقساط متأخرة" message="جميع الأقساط في موعدها — أداء رائع." />
            @endforelse
        </div>
    </div>

    <div class="card animate-slide-up stagger-1">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <p class="section-label">الأحدث</p>
                <h2 class="section-title mt-1">آخر المدفوعات</h2>
            </div>
            <a href="{{ route('payments.index') }}" class="link-primary text-sm">الكل</a>
        </div>
        <div class="space-y-1">
            @forelse ($recentPayments as $payment)
                <a href="{{ route('payments.show', $payment) }}" class="group flex items-center justify-between gap-4 rounded-2xl px-4 py-3.5 transition-all duration-300 hover:bg-mint-500/5">
                    <div class="min-w-0">
                        <p class="truncate font-semibold group-hover:text-brand-600">{{ $payment->customer->name }}</p>
                        <p class="mt-0.5 text-xs text-ink-400">{{ $payment->payment_date->format('Y/m/d') }}</p>
                    </div>
                    <x-money :amount="$payment->amount" class="shrink-0 font-bold text-mint-600" />
                </a>
            @empty
                <x-empty-state title="لا توجد مدفوعات" />
            @endforelse
        </div>
    </div>
</div>

<div class="card mt-8 animate-slide-up stagger-2">
    <div class="mb-6">
        <p class="section-label">السجل</p>
        <h2 class="section-title mt-1">آخر النشاطات</h2>
    </div>
    <div class="relative space-y-0">
        @foreach ($recentActivity as $log)
            <div class="relative flex gap-4 pb-6 last:pb-0">
                @if (!$loop->last)
                    <span class="absolute right-[7px] top-8 h-[calc(100%-1rem)] w-px bg-ink-200/80 dark:bg-white/10"></span>
                @endif
                <span class="relative z-10 mt-1 h-3.5 w-3.5 shrink-0 rounded-full border-[3px] border-brand-500 bg-white dark:bg-ink-900"></span>
                <div class="min-w-0 flex-1 pt-0.5">
                    <p class="text-sm font-medium leading-relaxed">{{ $log->description }}</p>
                    <p class="mt-1 text-xs text-ink-400">{{ $log->created_at->diffForHumans() }} · {{ $log->user?->name ?? 'النظام' }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
