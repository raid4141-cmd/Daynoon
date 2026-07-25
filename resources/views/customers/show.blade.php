@extends('layouts.app')

@section('title', $customer->name)

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold">{{ $customer->name }}</h1>
        <p class="mt-1"><x-whatsapp-link :phone="$customer->phone" :url="$customer->whatsappUrl()" /></p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('customers.edit', $customer) }}" class="btn-secondary">تعديل</a>
        <a href="{{ route('contracts.create', ['customer_id' => $customer->id]) }}" class="btn-primary">عقد جديد</a>
    </div>
</div>

<div class="mb-6 grid gap-4 sm:grid-cols-3">
    <div class="card"><p class="text-sm text-gray-500">إجمالي الديون</p><p class="text-xl font-bold"><x-money :amount="$customer->total_debt" /></p></div>
    <div class="card"><p class="text-sm text-gray-500">المدفوع</p><p class="text-xl font-bold text-green-600"><x-money :amount="$customer->total_paid" /></p></div>
    <div class="card"><p class="text-sm text-gray-500">المتبقي</p><p class="text-xl font-bold text-red-600"><x-money :amount="$customer->remaining_balance" /></p></div>
</div>

@if ($customer->email || $customer->national_id || $customer->address)
<div class="card mb-6">
    <h2 class="mb-3 font-semibold">بيانات إضافية</h2>
    <dl class="grid gap-2 text-sm sm:grid-cols-2">
        @if ($customer->email)<div><dt class="text-gray-500">البريد</dt><dd>{{ $customer->email }}</dd></div>@endif
        @if ($customer->national_id)<div><dt class="text-gray-500">الهوية</dt><dd>{{ $customer->national_id }}</dd></div>@endif
        @if ($customer->address)<div class="sm:col-span-2"><dt class="text-gray-500">العنوان</dt><dd>{{ $customer->address }}</dd></div>@endif
    </dl>
</div>
@endif

<div class="card mb-6">
    <h2 class="mb-4 font-semibold">العقود</h2>
    @forelse ($customer->contracts as $contract)
        <div class="flex items-center justify-between border-b py-3 last:border-0 dark:border-gray-700">
            <div>
                <a href="{{ route('contracts.show', $contract) }}" class="font-medium hover:text-primary-600">{{ $contract->title }}</a>
                <p class="text-xs text-gray-500">{{ $contract->contract_number }}</p>
            </div>
            <div class="text-left">
                <x-status-badge :color="$contract->status->color()">{{ $contract->status->label() }}</x-status-badge>
                <p class="mt-1 text-sm"><x-money :amount="$contract->remaining_balance" /></p>
            </div>
        </div>
    @empty
        <p class="text-sm text-gray-500">لا توجد عقود</p>
    @endforelse
</div>

<div class="card">
    <h2 class="mb-4 font-semibold">آخر المدفوعات</h2>
    @forelse ($customer->payments as $payment)
        <div class="flex justify-between border-b py-2 last:border-0 dark:border-gray-700">
            <a href="{{ route('payments.show', $payment) }}" class="hover:text-primary-600">{{ $payment->payment_date->format('Y/m/d') }}</a>
            <x-money :amount="$payment->amount" />
        </div>
    @empty
        <p class="text-sm text-gray-500">لا توجد مدفوعات</p>
    @endforelse
</div>
@endsection
