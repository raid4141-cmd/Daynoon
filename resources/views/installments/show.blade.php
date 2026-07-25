@extends('layouts.app')

@section('title', 'قسط #' . $installment->installment_number)

@section('content')
<x-page-header :title="'قسط #' . $installment->installment_number" :subtitle="'عقد: ' . $installment->contract->contract_number">
    @if ($installment->remaining_amount > 0)
        <x-slot:actions>
            <a href="{{ route('payments.create', ['contract_id' => $installment->contract_id, 'customer_id' => $installment->contract->customer_id, 'installment_id' => $installment->id]) }}" class="btn-primary">تسجيل دفعة</a>
        </x-slot:actions>
    @endif
</x-page-header>

<p class="-mt-4 mb-8 text-sm">العميل: <a href="{{ route('customers.show', $installment->contract->customer) }}" class="link-primary">{{ $installment->contract->customer->name }}</a></p>

<div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <x-stat-card label="المبلغ"><x-money :amount="$installment->amount" /></x-stat-card>
    <x-stat-card label="المدفوع" accent><span class="text-emerald-600"><x-money :amount="$installment->paid_amount" /></span></x-stat-card>
    <x-stat-card label="المتبقي"><span class="text-red-600"><x-money :amount="$installment->remaining_amount" /></span></x-stat-card>
    <x-stat-card label="تاريخ الاستحقاق">{{ $installment->due_date->format('Y/m/d') }}</x-stat-card>
</div>

<div class="card">
    <div class="mb-4 flex items-center justify-between">
        <h2 class="section-title">المدفوعات المرتبطة</h2>
        <x-status-badge :color="$installment->status->color()">{{ $installment->status->label() }}</x-status-badge>
    </div>
    <div class="divide-y divide-gray-100 dark:divide-gray-700/80">
        @forelse ($installment->payments as $payment)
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
