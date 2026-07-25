@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">لوحة التحكم</h1>
    <p class="text-sm text-gray-500">
        {{ $appSettings['company_name'] ?? $brand['name']['ar'] }} — {{ $appSettings['company_name_en'] ?? $brand['name']['en'] }}
    </p>
</div>

<div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="card">
        <p class="text-sm text-gray-500">العملاء النشطون</p>
        <p class="mt-1 text-3xl font-bold text-primary-600">{{ $stats['customers_count'] }}</p>
    </div>
    <div class="card">
        <p class="text-sm text-gray-500">العقود النشطة</p>
        <p class="mt-1 text-3xl font-bold">{{ $stats['contracts_count'] }}</p>
    </div>
    <div class="card">
        <p class="text-sm text-gray-500">إجمالي الديون</p>
        <p class="mt-1 text-2xl font-bold"><x-money :amount="$stats['total_debt']" /></p>
    </div>
    <div class="card">
        <p class="text-sm text-gray-500">تحصيلات الشهر</p>
        <p class="mt-1 text-2xl font-bold text-green-600"><x-money :amount="$stats['total_collected']" /></p>
    </div>
</div>

<div class="mb-6 grid gap-4 sm:grid-cols-2 md:grid-cols-3">
    <div class="card border-red-200 dark:border-red-800">
        <p class="text-sm text-red-600">أقساط متأخرة</p>
        <p class="mt-1 text-2xl font-bold text-red-600">{{ $stats['overdue_count'] }}</p>
        <p class="text-sm text-gray-500"><x-money :amount="$stats['overdue_amount']" /></p>
    </div>
    <div class="card">
        <p class="text-sm text-gray-500">أقساط معلقة</p>
        <p class="mt-1 text-2xl font-bold">{{ $stats['pending_installments'] }}</p>
    </div>
    <div class="card flex items-center justify-center">
        <a href="{{ route('payments.create') }}" class="btn-primary">تسجيل دفعة جديدة</a>
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-2">
    <div class="card">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-semibold">أقساط متأخرة</h2>
            <a href="{{ route('installments.index', ['status' => 'overdue']) }}" class="text-sm text-primary-600">عرض الكل</a>
        </div>
        @forelse ($overdueInstallments as $installment)
            <div class="flex items-center justify-between border-b border-gray-100 py-3 last:border-0 dark:border-gray-700">
                <div>
                    <a href="{{ route('installments.show', $installment) }}" class="font-medium hover:text-primary-600">
                        {{ $installment->contract->customer->name }}
                    </a>
                    <p class="text-xs text-gray-500">قسط #{{ $installment->installment_number }} — {{ $installment->due_date->format('Y/m/d') }}</p>
                </div>
                <x-money :amount="$installment->remaining_amount" class="text-red-600" />
            </div>
        @empty
            <p class="text-sm text-gray-500">لا توجد أقساط متأخرة</p>
        @endforelse
    </div>

    <div class="card">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-semibold">آخر المدفوعات</h2>
            <a href="{{ route('payments.index') }}" class="text-sm text-primary-600">عرض الكل</a>
        </div>
        @forelse ($recentPayments as $payment)
            <div class="flex items-center justify-between border-b border-gray-100 py-3 last:border-0 dark:border-gray-700">
                <div>
                    <a href="{{ route('payments.show', $payment) }}" class="font-medium hover:text-primary-600">{{ $payment->customer->name }}</a>
                    <p class="text-xs text-gray-500">{{ $payment->payment_date->format('Y/m/d') }}</p>
                </div>
                <x-money :amount="$payment->amount" class="text-green-600" />
            </div>
        @empty
            <p class="text-sm text-gray-500">لا توجد مدفوعات</p>
        @endforelse
    </div>
</div>

<div class="card mt-6">
    <h2 class="mb-4 font-semibold">آخر النشاطات</h2>
    <div class="space-y-3">
        @foreach ($recentActivity as $log)
            <div class="flex items-start gap-3 text-sm">
                <span class="mt-0.5 h-2 w-2 shrink-0 rounded-full bg-primary-500"></span>
                <div>
                    <p>{{ $log->description }}</p>
                    <p class="text-xs text-gray-500">{{ $log->created_at->diffForHumans() }} — {{ $log->user?->name ?? 'النظام' }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
