@extends('layouts.app')

@section('title', 'قسط #' . $installment->installment_number)

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold">قسط #{{ $installment->installment_number }}</h1>
        <p class="text-sm text-gray-500">عقد: <a href="{{ route('contracts.show', $installment->contract) }}" class="text-primary-600">{{ $installment->contract->contract_number }}</a></p>
        <p class="text-sm">العميل: <a href="{{ route('customers.show', $installment->contract->customer) }}" class="text-primary-600">{{ $installment->contract->customer->name }}</a></p>
    </div>
    @if ($installment->remaining_amount > 0)
        <a href="{{ route('payments.create', ['contract_id' => $installment->contract_id, 'customer_id' => $installment->contract->customer_id, 'installment_id' => $installment->id]) }}" class="btn-primary">تسجيل دفعة</a>
    @endif
</div>

<div class="mb-6 grid gap-4 sm:grid-cols-4">
    <div class="card"><p class="text-sm text-gray-500">المبلغ</p><p class="text-xl font-bold"><x-money :amount="$installment->amount" /></p></div>
    <div class="card"><p class="text-sm text-gray-500">المدفوع</p><p class="text-xl font-bold text-green-600"><x-money :amount="$installment->paid_amount" /></p></div>
    <div class="card"><p class="text-sm text-gray-500">المتبقي</p><p class="text-xl font-bold text-red-600"><x-money :amount="$installment->remaining_amount" /></p></div>
    <div class="card"><p class="text-sm text-gray-500">تاريخ الاستحقاق</p><p class="text-lg font-bold">{{ $installment->due_date->format('Y/m/d') }}</p></div>
</div>

<div class="card">
    <h2 class="mb-4 font-semibold">المدفوعات المرتبطة</h2>
    @forelse ($installment->payments as $payment)
        <div class="flex justify-between border-b py-2 last:border-0 dark:border-gray-700">
            <a href="{{ route('payments.show', $payment) }}" class="hover:text-primary-600">{{ $payment->payment_date->format('Y/m/d') }}</a>
            <x-money :amount="$payment->amount" />
        </div>
    @empty
        <p class="text-sm text-gray-500">لا توجد مدفوعات</p>
    @endforelse
</div>
@endsection
