@extends('layouts.app')

@section('title', 'العملاء')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold">العملاء</h1>
        <p class="text-sm text-gray-500">إدارة بيانات العملاء</p>
    </div>
    <a href="{{ route('customers.create') }}" class="btn-primary">إضافة عميل</a>
</div>

<form method="GET" class="mb-4">
    <div class="flex gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="بحث بالاسم، الهاتف، الهوية..." class="form-input max-w-md">
        <button type="submit" class="btn-secondary">بحث</button>
    </div>
</form>

<div class="card overflow-x-auto p-0">
    <table class="w-full text-sm">
        <thead class="border-b border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-900/50">
            <tr>
                <th class="px-4 py-3 text-right font-medium">الاسم</th>
                <th class="px-4 py-3 text-right font-medium">الهاتف</th>
                <th class="px-4 py-3 text-right font-medium">العقود</th>
                <th class="px-4 py-3 text-right font-medium">الحالة</th>
                <th class="px-4 py-3 text-right font-medium">إجراءات</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
            @forelse ($customers as $customer)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                    <td class="px-4 py-3">
                        <a href="{{ route('customers.show', $customer) }}" class="font-medium hover:text-primary-600">{{ $customer->name }}</a>
                    </td>
                    <td class="px-4 py-3">
                        <x-whatsapp-link :phone="$customer->phone" :url="$customer->whatsappUrl()" />
                    </td>
                    <td class="px-4 py-3">{{ $customer->contracts_count }}</td>
                    <td class="px-4 py-3">
                        <x-status-badge :color="$customer->is_active ? 'green' : 'gray'">{{ $customer->is_active ? 'نشط' : 'غير نشط' }}</x-status-badge>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('customers.edit', $customer) }}" class="text-primary-600 hover:underline">تعديل</a>
                            <a href="{{ route('contracts.create', ['customer_id' => $customer->id]) }}" class="text-green-600 hover:underline">عقد</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">لا يوجد عملاء</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $customers->links() }}</div>
@endsection
