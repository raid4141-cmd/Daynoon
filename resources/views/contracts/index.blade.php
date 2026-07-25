@extends('layouts.app')

@section('title', 'العقود')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold">العقود</h1>
        <p class="text-sm text-gray-500">إدارة عقود الأقساط</p>
    </div>
    <a href="{{ route('contracts.create') }}" class="btn-primary">عقد جديد</a>
</div>

<form method="GET" class="mb-4">
    <div class="flex gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="بحث..." class="form-input max-w-md">
        <button type="submit" class="btn-secondary">بحث</button>
    </div>
</form>

<div class="card overflow-x-auto p-0">
    <table class="w-full text-sm">
        <thead class="border-b border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-900/50">
            <tr>
                <th class="px-4 py-3 text-right font-medium">رقم العقد</th>
                <th class="px-4 py-3 text-right font-medium">العميل</th>
                <th class="px-4 py-3 text-right font-medium">المبلغ</th>
                <th class="px-4 py-3 text-right font-medium">المتبقي</th>
                <th class="px-4 py-3 text-right font-medium">الحالة</th>
                <th class="px-4 py-3 text-right font-medium">إجراءات</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
            @forelse ($contracts as $contract)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                    <td class="px-4 py-3">
                        <a href="{{ route('contracts.show', $contract) }}" class="font-medium hover:text-primary-600">{{ $contract->contract_number }}</a>
                        <p class="text-xs text-gray-500">{{ $contract->title }}</p>
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('customers.show', $contract->customer) }}" class="hover:text-primary-600">{{ $contract->customer->name }}</a>
                    </td>
                    <td class="px-4 py-3"><x-money :amount="$contract->total_amount" /></td>
                    <td class="px-4 py-3"><x-money :amount="$contract->remaining_balance" class="text-red-600" /></td>
                    <td class="px-4 py-3"><x-status-badge :color="$contract->status->color()">{{ $contract->status->label() }}</x-status-badge></td>
                    <td class="px-4 py-3"><a href="{{ route('contracts.edit', $contract) }}" class="text-primary-600 hover:underline">تعديل</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">لا توجد عقود</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $contracts->links() }}</div>
@endsection
