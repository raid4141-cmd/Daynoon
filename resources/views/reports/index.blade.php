@extends('layouts.app')

@section('title', 'التقارير')

@section('content')
<div class="mb-6 flex flex-col gap-4 print:hidden sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold">التقارير</h1>
        <p class="text-sm text-gray-500">{{ $appSettings['company_name'] ?? $brand['name']['ar'] }} — {{ $brand['tagline']['ar'] }}</p>
    </div>
    <button type="button" onclick="window.print()" class="btn-secondary">طباعة</button>
</div>

<x-print-header print-title="تقرير المدفوعات" />

<form method="GET" class="card mb-6 flex flex-wrap items-end gap-4 print:hidden">
    <div>
        <label class="form-label">الفترة</label>
        <select name="period" class="form-input">
            <option value="day" @selected($period === 'day')>يومي</option>
            <option value="month" @selected($period === 'month')>شهري</option>
            <option value="year" @selected($period === 'year')>سنوي</option>
        </select>
    </div>
    <div>
        <label class="form-label">السنة</label>
        <input type="number" name="year" value="{{ $year }}" class="form-input w-28">
    </div>
    @if ($period !== 'year')
    <div>
        <label class="form-label">الشهر</label>
        <input type="number" name="month" min="1" max="12" value="{{ $month }}" class="form-input w-20">
    </div>
    @endif
    @if ($period === 'day')
    <div>
        <label class="form-label">اليوم</label>
        <input type="number" name="day" min="1" max="31" value="{{ $day }}" class="form-input w-20">
    </div>
    @endif
    <button type="submit" class="btn-primary">عرض</button>
</form>

<div class="mb-6 grid gap-4 sm:grid-cols-3">
    <div class="card"><p class="text-sm text-gray-500">عدد المدفوعات</p><p class="text-2xl font-bold">{{ $summary['count'] }}</p></div>
    <div class="card"><p class="text-sm text-gray-500">إجمالي التحصيل</p><p class="text-2xl font-bold text-green-600"><x-money :amount="$summary['total']" /></p></div>
    <div class="card">
        <p class="text-sm text-gray-500 mb-2">حسب طريقة الدفع</p>
        @foreach ($summary['by_method'] as $method => $total)
            <div class="flex justify-between text-sm"><span>{{ $method }}</span><x-money :amount="$total" /></div>
        @endforeach
    </div>
</div>

<div class="card overflow-x-auto p-0">
    <table class="w-full text-sm">
        <thead class="border-b bg-gray-50 dark:border-gray-700 dark:bg-gray-900/50">
            <tr>
                <th class="px-4 py-3 text-right">التاريخ</th>
                <th class="px-4 py-3 text-right">العميل</th>
                <th class="px-4 py-3 text-right">العقد</th>
                <th class="px-4 py-3 text-right">المبلغ</th>
                <th class="px-4 py-3 text-right">الطريقة</th>
            </tr>
        </thead>
        <tbody class="divide-y dark:divide-gray-700">
            @forelse ($payments as $payment)
                <tr>
                    <td class="px-4 py-3">{{ $payment->payment_date->format('Y/m/d') }}</td>
                    <td class="px-4 py-3">{{ $payment->customer->name }}</td>
                    <td class="px-4 py-3">{{ $payment->contract->contract_number }}</td>
                    <td class="px-4 py-3"><x-money :amount="$payment->amount" /></td>
                    <td class="px-4 py-3">{{ $payment->payment_method->label() }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">لا توجد بيانات</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
