@extends('layouts.app')

@section('title', 'التقارير')

@section('content')
<x-page-header title="التقارير" :subtitle="($appSettings['company_name'] ?? $brand['name']['ar']) . ' — تحليل التحصيل والمدفوعات'">
    <x-slot:actions>
        <div class="flex flex-wrap gap-2 print:hidden">
            <a href="{{ route('reports.export.pdf', request()->query()) }}" class="btn-secondary">PDF</a>
            <a href="{{ route('reports.export.csv', request()->query()) }}" class="btn-secondary">CSV</a>
            <button type="button" onclick="window.print()" class="btn-primary">طباعة</button>
        </div>
    </x-slot:actions>
</x-page-header>

<x-print-header print-title="تقرير المدفوعات" />

<form method="GET" class="filter-bar print:hidden">
    <div><label class="form-label">الفترة</label>
        <select name="period" class="form-input">
            <option value="day" @selected($period === 'day')>يومي</option>
            <option value="month" @selected($period === 'month')>شهري</option>
            <option value="year" @selected($period === 'year')>سنوي</option>
        </select>
    </div>
    <div><label class="form-label">السنة</label><input type="number" name="year" value="{{ $year }}" class="form-input w-28"></div>
    @if ($period !== 'year')<div><label class="form-label">الشهر</label><input type="number" name="month" min="1" max="12" value="{{ $month }}" class="form-input w-20"></div>@endif
    @if ($period === 'day')<div><label class="form-label">اليوم</label><input type="number" name="day" min="1" max="31" value="{{ $day }}" class="form-input w-20"></div>@endif
    <button type="submit" class="btn-primary">عرض</button>
</form>

<div class="mb-10 grid gap-5 sm:grid-cols-3">
    <x-stat-card label="عدد المدفوعات">{{ $summary['count'] }}</x-stat-card>
    <x-stat-card label="إجمالي التحصيل" accent><span class="metric-value text-mint-600"><x-money :amount="$summary['total']" /></span></x-stat-card>
    <div class="card">
        <p class="section-label mb-3">حسب طريقة الدفع</p>
        @forelse ($summary['by_method'] as $method => $total)
            <div class="mb-2 flex justify-between rounded-xl bg-ink-50/80 px-3 py-2 text-sm dark:bg-white/5"><span>{{ $method }}</span><x-money :amount="$total" class="font-semibold" /></div>
        @empty
            <p class="text-sm text-ink-400">—</p>
        @endforelse
    </div>
</div>

@if ($chartData->isNotEmpty())
<div class="chart-panel mb-10 print:hidden">
    <p class="section-label">رسم بياني</p>
    <h2 class="section-title mt-1 mb-4">التحصيل اليومي</h2>
    <canvas data-chart="line" data-height="220" data-values='@json(['labels' => $chartData->keys()->values(), 'values' => $chartData->values()->values()])' class="w-full"></canvas>
</div>
@endif

<div class="data-table-wrap">
    <div class="table-responsive">
        <table class="data-table">
            <thead class="data-table-head">
                <tr>
                    <th class="data-table-th">التاريخ</th>
                    <th class="data-table-th">العميل</th>
                    <th class="data-table-th">العقد</th>
                    <th class="data-table-th">المبلغ</th>
                    <th class="data-table-th">الطريقة</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $payment)
                    <tr class="data-table-row">
                        <td class="data-table-td">{{ $payment->payment_date->format('Y/m/d') }}</td>
                        <td class="data-table-td">{{ $payment->customer->name }}</td>
                        <td class="data-table-td">{{ $payment->contract->contract_number }}</td>
                        <td class="data-table-td"><x-money :amount="$payment->amount" class="font-semibold text-mint-600" /></td>
                        <td class="data-table-td">{{ $payment->payment_method->label() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5"><x-empty-state title="لا توجد بيانات" message="غيّر الفترة أو سجّل مدفوعات جديدة."><x-slot:action><a href="{{ route('payments.create') }}" class="btn-primary">تسجيل دفعة</a></x-slot:action></x-empty-state></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>document.addEventListener('DOMContentLoaded',()=>{document.querySelectorAll('[data-chart]').forEach(el=>typeof drawChart==='function'&&drawChart(el));});</script>
@endpush
