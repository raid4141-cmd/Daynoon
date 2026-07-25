@extends('layouts.app')

@section('title', 'تفاصيل الدفعة')

@section('content')
<x-page-header :title="'دفعة — ' . number_format($payment->amount, 2)" :subtitle="$payment->payment_date->format('Y/m/d')">
    <x-slot:actions>
        <form method="POST" action="{{ route('payments.destroy', $payment) }}" data-confirm="هل أنت متأكد من حذف هذه الدفعة؟ سيتم عكس تأثيرها على العقد والأقساط." data-confirm-title="حذف الدفعة">
            @csrf @method('DELETE')
            <button type="submit" class="btn-danger">حذف</button>
        </form>
    </x-slot:actions>
</x-page-header>

<div class="card max-w-2xl animate-fade-in">
    <dl class="grid gap-4 sm:grid-cols-2">
        <div class="rounded-xl bg-gray-50 p-4 dark:bg-surface-900/50">
            <dt class="text-xs font-medium text-gray-500">العميل</dt>
            <dd class="mt-1 font-semibold"><a href="{{ route('customers.show', $payment->customer) }}" class="link-primary">{{ $payment->customer->name }}</a></dd>
        </div>
        <div class="rounded-xl bg-gray-50 p-4 dark:bg-surface-900/50">
            <dt class="text-xs font-medium text-gray-500">العقد</dt>
            <dd class="mt-1 font-semibold"><a href="{{ route('contracts.show', $payment->contract) }}" class="link-primary">{{ $payment->contract->contract_number }}</a></dd>
        </div>
        <div class="rounded-xl bg-gray-50 p-4 dark:bg-surface-900/50">
            <dt class="text-xs font-medium text-gray-500">القسط</dt>
            <dd class="mt-1 font-semibold">@if($payment->installment)<a href="{{ route('installments.show', $payment->installment) }}" class="link-primary">#{{ $payment->installment->installment_number }}</a>@else — @endif</dd>
        </div>
        <div class="rounded-xl bg-gray-50 p-4 dark:bg-surface-900/50">
            <dt class="text-xs font-medium text-gray-500">طريقة الدفع</dt>
            <dd class="mt-1 font-semibold">{{ $payment->payment_method->label() }}</dd>
        </div>
        <div class="rounded-xl bg-gray-50 p-4 dark:bg-surface-900/50">
            <dt class="text-xs font-medium text-gray-500">المبلغ</dt>
            <dd class="mt-1 text-lg font-bold text-emerald-600"><x-money :amount="$payment->amount" /></dd>
        </div>
        <div class="rounded-xl bg-gray-50 p-4 dark:bg-surface-900/50">
            <dt class="text-xs font-medium text-gray-500">رقم المرجع</dt>
            <dd class="mt-1 font-semibold">{{ $payment->reference_number ?? '—' }}</dd>
        </div>
        <div class="rounded-xl bg-gray-50 p-4 dark:bg-surface-900/50">
            <dt class="text-xs font-medium text-gray-500">سجّل بواسطة</dt>
            <dd class="mt-1 font-semibold">{{ $payment->recorder?->name ?? '—' }}</dd>
        </div>
        @if ($payment->notes)
            <div class="rounded-xl bg-gray-50 p-4 sm:col-span-2 dark:bg-surface-900/50">
                <dt class="text-xs font-medium text-gray-500">ملاحظات</dt>
                <dd class="mt-1">{{ $payment->notes }}</dd>
            </div>
        @endif
    </dl>
</div>
@endsection
