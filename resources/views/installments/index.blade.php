@extends('layouts.app')

@section('title', 'الأقساط')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">الأقساط</h1>
    <p class="text-sm text-gray-500">متابعة جدول الأقساط والمتأخرات</p>
</div>

<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="بحث..." class="form-input max-w-xs">
    <select name="status" class="form-input max-w-xs">
        <option value="">كل الحالات</option>
        <option value="overdue" @selected(request('status') === 'overdue')>متأخر</option>
        @foreach (\App\Enums\InstallmentStatus::cases() as $status)
            <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn-secondary">تصفية</button>
</form>

<div class="card overflow-x-auto p-0">
    <table class="w-full text-sm">
        <thead class="border-b bg-gray-50 dark:border-gray-700 dark:bg-gray-900/50">
            <tr>
                <th class="px-4 py-3 text-right">العميل</th>
                <th class="px-4 py-3 text-right">القسط</th>
                <th class="px-4 py-3 text-right">المبلغ</th>
                <th class="px-4 py-3 text-right">الاستحقاق</th>
                <th class="px-4 py-3 text-right">المتبقي</th>
                <th class="px-4 py-3 text-right">الحالة</th>
            </tr>
        </thead>
        <tbody class="divide-y dark:divide-gray-700">
            @forelse ($installments as $installment)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                    <td class="px-4 py-3">
                        <a href="{{ route('customers.show', $installment->contract->customer) }}" class="hover:text-primary-600">{{ $installment->contract->customer->name }}</a>
                    </td>
                    <td class="px-4 py-3"><a href="{{ route('installments.show', $installment) }}" class="font-medium hover:text-primary-600">#{{ $installment->installment_number }}</a></td>
                    <td class="px-4 py-3"><x-money :amount="$installment->amount" /></td>
                    <td class="px-4 py-3">{{ $installment->due_date->format('Y/m/d') }}</td>
                    <td class="px-4 py-3"><x-money :amount="$installment->remaining_amount" /></td>
                    <td class="px-4 py-3"><x-status-badge :color="$installment->status->color()">{{ $installment->status->label() }}</x-status-badge></td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">لا توجد أقساط</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $installments->links() }}</div>
@endsection
