@extends('layouts.app')

@section('title', 'المدفوعات')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold">المدفوعات</h1>
        <p class="text-sm text-gray-500">سجل جميع المدفوعات</p>
    </div>
    <a href="{{ route('payments.create') }}" class="btn-primary">تسجيل دفعة</a>
</div>

<form method="GET" class="mb-4">
    <div class="flex gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="بحث..." class="form-input max-w-md">
        <button type="submit" class="btn-secondary">بحث</button>
    </div>
</form>

<div class="card overflow-x-auto p-0">
    <table class="w-full text-sm">
        <thead class="border-b bg-gray-50 dark:border-gray-700 dark:bg-gray-900/50">
            <tr>
                <th class="px-4 py-3 text-right">التاريخ</th>
                <th class="px-4 py-3 text-right">العميل</th>
                <th class="px-4 py-3 text-right">العقد</th>
                <th class="px-4 py-3 text-right">المبلغ</th>
                <th class="px-4 py-3 text-right">الطريقة</th>
                <th class="px-4 py-3 text-right">إجراءات</th>
            </tr>
        </thead>
        <tbody class="divide-y dark:divide-gray-700">
            @forelse ($payments as $payment)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                    <td class="px-4 py-3">{{ $payment->payment_date->format('Y/m/d') }}</td>
                    <td class="px-4 py-3"><a href="{{ route('customers.show', $payment->customer) }}" class="hover:text-primary-600">{{ $payment->customer->name }}</a></td>
                    <td class="px-4 py-3"><a href="{{ route('contracts.show', $payment->contract) }}" class="hover:text-primary-600">{{ $payment->contract->contract_number }}</a></td>
                    <td class="px-4 py-3"><x-money :amount="$payment->amount" class="text-green-600" /></td>
                    <td class="px-4 py-3">{{ $payment->payment_method->label() }}</td>
                    <td class="px-4 py-3"><a href="{{ route('payments.show', $payment) }}" class="text-primary-600 hover:underline">عرض</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">لا توجد مدفوعات</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $payments->links() }}</div>
@endsection
