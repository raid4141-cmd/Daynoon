@extends('layouts.app')

@section('title', 'الأقساط')

@section('content')
<x-page-header title="الأقساط" subtitle="متابعة جدول الأقساط والمتأخرات">
    <x-slot:actions><a href="{{ route('payments.create') }}" class="btn-primary">تسجيل دفعة</a></x-slot:actions>
</x-page-header>

<x-list-toolbar :filterKeys="['q', 'status', 'due_from', 'due_to', 'sort', 'dir']" results="{{ $installments->total() }} نتيجة">
    <x-slot:filters>
        <div>
            <label class="form-label">الحالة</label>
            <select name="status" class="form-input">
                <option value="">كل الحالات</option>
                <option value="overdue" @selected(request('status') === 'overdue')>متأخر</option>
                @foreach (\App\Enums\InstallmentStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
        </div>
        <div><label class="form-label">استحقاق من</label><input type="date" name="due_from" value="{{ request('due_from') }}" class="form-input"></div>
        <div><label class="form-label">استحقاق إلى</label><input type="date" name="due_to" value="{{ request('due_to') }}" class="form-input"></div>
    </x-slot:filters>
</x-list-toolbar>

<div class="data-table-wrap">
    <div class="table-responsive">
        <table class="data-table">
            <thead class="data-table-head">
                <tr>
                    <th class="data-table-th">العميل</th>
                    <x-sort-th column="installment_number" label="القسط" />
                    <x-sort-th column="amount" label="المبلغ" />
                    <x-sort-th column="due_date" label="الاستحقاق" />
                    <th class="data-table-th">المتبقي</th>
                    <th class="data-table-th">الحالة</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($installments as $installment)
                    <tr class="data-table-row">
                        <td class="data-table-td"><a href="{{ route('customers.show', $installment->contract->customer) }}" class="link-primary">{{ $installment->contract->customer->name }}</a></td>
                        <td class="data-table-td"><a href="{{ route('installments.show', $installment) }}" class="link-primary">#{{ $installment->installment_number }}</a></td>
                        <td class="data-table-td"><x-money :amount="$installment->amount" /></td>
                        <td class="data-table-td">{{ $installment->due_date->format('Y/m/d') }}</td>
                        <td class="data-table-td"><x-money :amount="$installment->remaining_amount" /></td>
                        <td class="data-table-td"><x-status-badge :color="$installment->status->color()">{{ $installment->status->label() }}</x-status-badge></td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-empty-state title="لا توجد أقساط" message="يتم إنشاء الأقساط تلقائياً عند إضافة عقد جديد."><x-slot:action><a href="{{ route('contracts.create') }}" class="btn-primary">إنشاء عقد</a></x-slot:action></x-empty-state></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-8">{{ $installments->links() }}</div>
@endsection
