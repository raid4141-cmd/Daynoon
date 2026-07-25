@extends('layouts.app')

@section('title', 'تفاصيل الدفعة')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold">دفعة — <x-money :amount="$payment->amount" /></h1>
        <p class="text-sm text-gray-500">{{ $payment->payment_date->format('Y/m/d') }}</p>
    </div>
    <form method="POST" action="{{ route('payments.destroy', $payment) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذه الدفعة؟')">
        @csrf @method('DELETE')
        <button type="submit" class="btn-danger">حذف</button>
    </form>
</div>

<div class="card max-w-2xl">
    <dl class="grid gap-4 sm:grid-cols-2 text-sm">
        <div><dt class="text-gray-500">العميل</dt><dd class="font-medium"><a href="{{ route('customers.show', $payment->customer) }}" class="text-primary-600">{{ $payment->customer->name }}</a></dd></div>
        <div><dt class="text-gray-500">العقد</dt><dd><a href="{{ route('contracts.show', $payment->contract) }}" class="text-primary-600">{{ $payment->contract->contract_number }}</a></dd></div>
        <div><dt class="text-gray-500">القسط</dt><dd>@if($payment->installment)<a href="{{ route('installments.show', $payment->installment) }}" class="text-primary-600">#{{ $payment->installment->installment_number }}</a>@else — @endif</dd></div>
        <div><dt class="text-gray-500">طريقة الدفع</dt><dd>{{ $payment->payment_method->label() }}</dd></div>
        <div><dt class="text-gray-500">رقم المرجع</dt><dd>{{ $payment->reference_number ?? '—' }}</dd></div>
        <div><dt class="text-gray-500">سجّل بواسطة</dt><dd>{{ $payment->recorder?->name ?? '—' }}</dd></div>
        @if ($payment->notes)
            <div class="sm:col-span-2"><dt class="text-gray-500">ملاحظات</dt><dd>{{ $payment->notes }}</dd></div>
        @endif
    </dl>
</div>
@endsection
