@extends('layouts.app')

@section('title', $customer->name)

@section('content')
<x-page-header :title="$customer->name">
    <x-slot:actions>
        <a href="{{ route('customers.edit', $customer) }}" class="btn-secondary">تعديل</a>
        <a href="{{ route('contracts.create', ['customer_id' => $customer->id]) }}" class="btn-primary">عقد جديد</a>
        <form method="POST" action="{{ route('customers.destroy', $customer) }}" data-confirm="هل أنت متأكد من حذف هذا العميل؟ لا يمكن التراجع." data-confirm-title="حذف العميل">
            @csrf @method('DELETE')
            <button type="submit" class="btn-danger">حذف</button>
        </form>
    </x-slot:actions>
</x-page-header>

<p class="-mt-4 mb-8"><x-whatsapp-link :phone="$customer->phone" :url="$customer->whatsappUrl()" /></p>

<div class="mb-8 grid gap-4 sm:grid-cols-3">
    <x-stat-card label="إجمالي الديون"><x-money :amount="$customer->total_debt" /></x-stat-card>
    <x-stat-card label="المدفوع" accent><span class="text-emerald-600"><x-money :amount="$customer->total_paid" /></span></x-stat-card>
    <x-stat-card label="المتبقي"><span class="text-red-600"><x-money :amount="$customer->remaining_balance" /></span></x-stat-card>
</div>

@if ($customer->email || $customer->national_id || $customer->address)
<div class="card mb-6">
    <h2 class="section-title mb-4">بيانات إضافية</h2>
    <dl class="grid gap-4 text-sm sm:grid-cols-2">
        @if ($customer->email)<div class="rounded-xl bg-gray-50 p-3 dark:bg-surface-900/50"><dt class="text-xs font-medium text-gray-500">البريد</dt><dd class="mt-1 font-semibold">{{ $customer->email }}</dd></div>@endif
        @if ($customer->national_id)<div class="rounded-xl bg-gray-50 p-3 dark:bg-surface-900/50"><dt class="text-xs font-medium text-gray-500">الهوية</dt><dd class="mt-1 font-semibold">{{ $customer->national_id }}</dd></div>@endif
        @if ($customer->address)<div class="rounded-xl bg-gray-50 p-3 sm:col-span-2 dark:bg-surface-900/50"><dt class="text-xs font-medium text-gray-500">العنوان</dt><dd class="mt-1 font-semibold">{{ $customer->address }}</dd></div>@endif
    </dl>
</div>
@endif

<div class="card mb-6">
    <h2 class="section-title mb-4">العقود</h2>
    <div class="divide-y divide-gray-100 dark:divide-gray-700/80">
        @forelse ($customer->contracts as $contract)
            <div class="flex items-center justify-between gap-4 py-4 first:pt-0 last:pb-0">
                <div class="min-w-0">
                    <a href="{{ route('contracts.show', $contract) }}" class="link-primary">{{ $contract->title }}</a>
                    <p class="mt-0.5 text-xs text-gray-500">{{ $contract->contract_number }}</p>
                </div>
                <div class="text-left">
                    <x-status-badge :color="$contract->status->color()">{{ $contract->status->label() }}</x-status-badge>
                    <p class="mt-1 text-sm font-semibold"><x-money :amount="$contract->remaining_balance" /></p>
                </div>
            </div>
        @empty
            <x-empty-state title="لا توجد عقود" />
        @endforelse
    </div>
</div>

<div class="card">
    <h2 class="section-title mb-4">آخر المدفوعات</h2>
    <div class="divide-y divide-gray-100 dark:divide-gray-700/80">
        @forelse ($customer->payments as $payment)
            <div class="flex justify-between py-3 first:pt-0 last:pb-0">
                <a href="{{ route('payments.show', $payment) }}" class="link-primary">{{ $payment->payment_date->format('Y/m/d') }}</a>
                <x-money :amount="$payment->amount" class="font-semibold" />
            </div>
        @empty
            <x-empty-state title="لا توجد مدفوعات" />
        @endforelse
    </div>
</div>
@endsection
