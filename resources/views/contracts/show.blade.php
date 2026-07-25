@extends('layouts.app')

@section('title', $contract->contract_number)

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold">{{ $contract->title }}</h1>
        <p class="text-sm text-gray-500">{{ $contract->contract_number }}</p>
        <p class="mt-1">العميل: <a href="{{ route('customers.show', $contract->customer) }}" class="text-primary-600 hover:underline">{{ $contract->customer->name }}</a></p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('contracts.edit', $contract) }}" class="btn-secondary">تعديل</a>
        <a href="{{ route('payments.create', ['contract_id' => $contract->id, 'customer_id' => $contract->customer_id]) }}" class="btn-primary">تسجيل دفعة</a>
    </div>
</div>

<div class="mb-6 grid gap-4 sm:grid-cols-4">
    <div class="card"><p class="text-sm text-gray-500">الإجمالي</p><p class="text-xl font-bold"><x-money :amount="$contract->total_amount" /></p></div>
    <div class="card"><p class="text-sm text-gray-500">المدفوع</p><p class="text-xl font-bold text-green-600"><x-money :amount="$contract->paid_amount" /></p></div>
    <div class="card"><p class="text-sm text-gray-500">المتبقي</p><p class="text-xl font-bold text-red-600"><x-money :amount="$contract->remaining_balance" /></p></div>
    <div class="card"><p class="text-sm text-gray-500">الحالة</p><p class="mt-2"><x-status-badge :color="$contract->status->color()">{{ $contract->status->label() }}</x-status-badge></p></div>
</div>

<div class="card mb-6 overflow-x-auto p-0">
    <div class="border-b px-4 py-3 dark:border-gray-700"><h2 class="font-semibold">جدول الأقساط</h2></div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 dark:bg-gray-900/50">
            <tr>
                <th class="px-4 py-2 text-right">#</th>
                <th class="px-4 py-2 text-right">المبلغ</th>
                <th class="px-4 py-2 text-right">تاريخ الاستحقاق</th>
                <th class="px-4 py-2 text-right">المدفوع</th>
                <th class="px-4 py-2 text-right">المتبقي</th>
                <th class="px-4 py-2 text-right">الحالة</th>
            </tr>
        </thead>
        <tbody class="divide-y dark:divide-gray-700">
            @foreach ($contract->installments as $installment)
                <tr>
                    <td class="px-4 py-2"><a href="{{ route('installments.show', $installment) }}" class="hover:text-primary-600">{{ $installment->installment_number }}</a></td>
                    <td class="px-4 py-2"><x-money :amount="$installment->amount" /></td>
                    <td class="px-4 py-2">{{ $installment->due_date->format('Y/m/d') }}</td>
                    <td class="px-4 py-2"><x-money :amount="$installment->paid_amount" /></td>
                    <td class="px-4 py-2"><x-money :amount="$installment->remaining_amount" /></td>
                    <td class="px-4 py-2"><x-status-badge :color="$installment->status->color()">{{ $installment->status->label() }}</x-status-badge></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="card">
    <h2 class="mb-4 font-semibold">سجل المدفوعات</h2>
    @forelse ($contract->payments as $payment)
        <div class="flex justify-between border-b py-2 last:border-0 dark:border-gray-700">
            <a href="{{ route('payments.show', $payment) }}" class="hover:text-primary-600">{{ $payment->payment_date->format('Y/m/d') }} — {{ $payment->payment_method->label() }}</a>
            <x-money :amount="$payment->amount" />
        </div>
    @empty
        <p class="text-sm text-gray-500">لا توجد مدفوعات</p>
    @endforelse
</div>
@endsection
