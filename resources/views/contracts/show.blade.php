@extends('layouts.app')

@section('title', $contract->contract_number)

@section('content')
<x-page-header :title="$contract->title" :subtitle="$contract->contract_number">
    <x-slot:actions>
        <a href="{{ route('contracts.edit', $contract) }}" class="btn-secondary">تعديل</a>
        <a href="{{ route('payments.create', ['contract_id' => $contract->id, 'customer_id' => $contract->customer_id]) }}" class="btn-primary">تسجيل دفعة</a>
        <form method="POST" action="{{ route('contracts.destroy', $contract) }}" data-confirm="هل أنت متأكد من حذف هذا العقد؟ سيتم حذف الأقساط والمدفوعات المرتبطة." data-confirm-title="حذف العقد">
            @csrf @method('DELETE')
            <button type="submit" class="btn-danger">حذف</button>
        </form>
    </x-slot:actions>
</x-page-header>

<p class="-mt-4 mb-8 text-sm">العميل: <a href="{{ route('customers.show', $contract->customer) }}" class="link-primary">{{ $contract->customer->name }}</a></p>

<div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <x-stat-card label="الإجمالي"><x-money :amount="$contract->total_amount" /></x-stat-card>
    <x-stat-card label="المدفوع" accent><span class="text-emerald-600"><x-money :amount="$contract->paid_amount" /></span></x-stat-card>
    <x-stat-card label="المتبقي"><span class="text-red-600"><x-money :amount="$contract->remaining_balance" /></span></x-stat-card>
    <div class="stat-card flex flex-col justify-center">
        <p class="text-sm font-medium text-gray-500">الحالة</p>
        <div class="mt-2"><x-status-badge :color="$contract->status->color()">{{ $contract->status->label() }}</x-status-badge></div>
    </div>
</div>

<div class="data-table-wrap mb-6">
    <div class="border-b border-gray-100 px-5 py-4 dark:border-gray-700/80">
        <h2 class="section-title">جدول الأقساط</h2>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead class="data-table-head">
                <tr>
                    <th class="data-table-th">#</th>
                    <th class="data-table-th">المبلغ</th>
                    <th class="data-table-th">تاريخ الاستحقاق</th>
                    <th class="data-table-th">المدفوع</th>
                    <th class="data-table-th">المتبقي</th>
                    <th class="data-table-th">الحالة</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700/80">
                @foreach ($contract->installments as $installment)
                    <tr class="data-table-row">
                        <td class="data-table-td"><a href="{{ route('installments.show', $installment) }}" class="link-primary">{{ $installment->installment_number }}</a></td>
                        <td class="data-table-td"><x-money :amount="$installment->amount" /></td>
                        <td class="data-table-td">{{ $installment->due_date->format('Y/m/d') }}</td>
                        <td class="data-table-td"><x-money :amount="$installment->paid_amount" /></td>
                        <td class="data-table-td"><x-money :amount="$installment->remaining_amount" /></td>
                        <td class="data-table-td"><x-status-badge :color="$installment->status->color()">{{ $installment->status->label() }}</x-status-badge></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h2 class="section-title mb-4">سجل المدفوعات</h2>
    <div class="divide-y divide-gray-100 dark:divide-gray-700/80">
        @forelse ($contract->payments as $payment)
            <div class="flex justify-between py-3 first:pt-0 last:pb-0">
                <a href="{{ route('payments.show', $payment) }}" class="link-primary">{{ $payment->payment_date->format('Y/m/d') }} — {{ $payment->payment_method->label() }}</a>
                <x-money :amount="$payment->amount" class="font-semibold" />
            </div>
        @empty
            <x-empty-state title="لا توجد مدفوعات" />
        @endforelse
    </div>
</div>
@endsection
