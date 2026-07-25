@extends('layouts.app')

@section('title', 'العقود')

@section('fab')
    <a href="{{ route('contracts.create') }}" class="fab" title="عقد جديد" aria-label="عقد جديد">
        <svg class="mx-auto h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    </a>
@endsection

@section('content')
<x-page-header title="العقود" subtitle="إدارة عقود الأقساط والمتابعة المالية">
    <x-slot:actions><a href="{{ route('contracts.create') }}" class="btn-primary">عقد جديد</a></x-slot:actions>
</x-page-header>

<x-list-toolbar :filterKeys="['q', 'status', 'sort', 'dir']" results="{{ $contracts->total() }} نتيجة">
    <x-slot:filters>
        <div>
            <label class="form-label">الحالة</label>
            <select name="status" class="form-input">
                <option value="">الكل</option>
                @foreach (\App\Enums\ContractStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
        </div>
    </x-slot:filters>
</x-list-toolbar>

<div class="data-table-wrap">
    <div class="table-responsive">
        <table class="data-table">
            <thead class="data-table-head">
                <tr>
                    <x-sort-th column="contract_number" label="رقم العقد" />
                    <th class="data-table-th">العميل</th>
                    <x-sort-th column="total_amount" label="المبلغ" />
                    <x-sort-th column="remaining" label="المتبقي" />
                    <th class="data-table-th">الحالة</th>
                    <th class="data-table-th">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($contracts as $contract)
                    <tr class="data-table-row">
                        <td class="data-table-td">
                            <a href="{{ route('contracts.show', $contract) }}" class="link-primary">{{ $contract->contract_number }}</a>
                            <p class="mt-0.5 text-xs text-ink-400">{{ $contract->title }}</p>
                        </td>
                        <td class="data-table-td"><a href="{{ route('customers.show', $contract->customer) }}" class="link-primary">{{ $contract->customer->name }}</a></td>
                        <td class="data-table-td"><x-money :amount="$contract->total_amount" /></td>
                        <td class="data-table-td"><x-money :amount="$contract->remaining_balance" class="font-semibold text-rose-500" /></td>
                        <td class="data-table-td"><x-status-badge :color="$contract->status->color()">{{ $contract->status->label() }}</x-status-badge></td>
                        <td class="data-table-td"><a href="{{ route('contracts.edit', $contract) }}" class="link-primary text-sm">تعديل</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-empty-state title="لا توجد عقود" message="أنشئ عقداً جديداً لبدء جدولة الأقساط."><x-slot:action><a href="{{ route('contracts.create') }}" class="btn-primary">عقد جديد</a></x-slot:action></x-empty-state></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-8">{{ $contracts->links() }}</div>
@endsection
