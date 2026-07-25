@extends('layouts.app')

@section('title', 'العملاء')

@section('fab')
    <a href="{{ route('customers.create') }}" class="fab" title="إضافة عميل" aria-label="إضافة عميل">
        <svg class="mx-auto h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    </a>
@endsection

@section('content')
<x-page-header title="العملاء" subtitle="إدارة بيانات العملاء ومتابعة حساباتهم">
    <x-slot:actions>
        <a href="{{ route('customers.create') }}" class="btn-primary">إضافة عميل</a>
    </x-slot:actions>
</x-page-header>

<x-list-toolbar :filterKeys="['q', 'active', 'sort', 'dir']" results="{{ $customers->total() }} نتيجة">
    <x-slot:filters>
        <div>
            <label class="form-label">الحالة</label>
            <select name="active" class="form-input">
                <option value="">الكل</option>
                <option value="1" @selected(request('active') === '1')>نشط</option>
                <option value="0" @selected(request('active') === '0')>غير نشط</option>
            </select>
        </div>
    </x-slot:filters>
</x-list-toolbar>

<div class="data-table-wrap">
    <div class="table-responsive">
        <table class="data-table">
            <thead class="data-table-head">
                <tr>
                    <x-sort-th column="name" label="الاسم" />
                    <x-sort-th column="phone" label="الهاتف" />
                    <x-sort-th column="contracts_count" label="العقود" />
                    <th class="data-table-th">الحالة</th>
                    <th class="data-table-th">إجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink-100/80 dark:divide-white/[0.04]">
                @forelse ($customers as $customer)
                    <tr class="data-table-row">
                        <td class="data-table-td"><a href="{{ route('customers.show', $customer) }}" class="link-primary">{{ $customer->name }}</a></td>
                        <td class="data-table-td"><x-whatsapp-link :phone="$customer->phone" :url="$customer->whatsappUrl()" /></td>
                        <td class="data-table-td font-semibold">{{ $customer->contracts_count }}</td>
                        <td class="data-table-td"><x-status-badge :color="$customer->is_active ? 'green' : 'gray'">{{ $customer->is_active ? 'نشط' : 'غير نشط' }}</x-status-badge></td>
                        <td class="data-table-td">
                            <div class="flex gap-3">
                                <a href="{{ route('customers.edit', $customer) }}" class="link-primary text-sm">تعديل</a>
                                <a href="{{ route('contracts.create', ['customer_id' => $customer->id]) }}" class="text-sm font-semibold text-mint-600">عقد</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">
                        <x-empty-state title="لا يوجد عملاء" message="ابدأ بإضافة أول عميل لتسجيل العقود والأقساط.">
                            <x-slot:action><a href="{{ route('customers.create') }}" class="btn-primary">إضافة عميل</a></x-slot:action>
                        </x-empty-state>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-8">{{ $customers->links() }}</div>
@endsection
