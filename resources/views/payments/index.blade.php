@extends('layouts.app')

@section('title', 'المدفوعات')

@section('fab')
    <a href="{{ route('payments.create') }}" class="fab" title="تسجيل دفعة" aria-label="تسجيل دفعة">
        <svg class="mx-auto h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    </a>
@endsection

@section('content')
<x-page-header title="المدفوعات" subtitle="سجل جميع المدفوعات والتحصيلات">
    <x-slot:actions><a href="{{ route('payments.create') }}" class="btn-primary">تسجيل دفعة</a></x-slot:actions>
</x-page-header>

<x-list-toolbar :filterKeys="['q', 'method', 'from', 'to', 'sort', 'dir']" results="{{ $payments->total() }} نتيجة">
    <x-slot:filters>
        <div>
            <label class="form-label">الطريقة</label>
            <select name="method" class="form-input">
                <option value="">الكل</option>
                @foreach (\App\Enums\PaymentMethod::cases() as $method)
                    <option value="{{ $method->value }}" @selected(request('method') === $method->value)>{{ $method->label() }}</option>
                @endforeach
            </select>
        </div>
        <div><label class="form-label">من</label><input type="date" name="from" value="{{ request('from') }}" class="form-input"></div>
        <div><label class="form-label">إلى</label><input type="date" name="to" value="{{ request('to') }}" class="form-input"></div>
    </x-slot:filters>
</x-list-toolbar>

<div class="data-table-wrap">
    <div class="table-responsive">
        <table class="data-table">
            <thead class="data-table-head">
                <tr>
                    <x-sort-th column="payment_date" label="التاريخ" />
                    <th class="data-table-th">العميل</th>
                    <th class="data-table-th">العقد</th>
                    <x-sort-th column="amount" label="المبلغ" />
                    <th class="data-table-th">الطريقة</th>
                    <th class="data-table-th">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $payment)
                    <tr class="data-table-row">
                        <td class="data-table-td">{{ $payment->payment_date->format('Y/m/d') }}</td>
                        <td class="data-table-td"><a href="{{ route('customers.show', $payment->customer) }}" class="link-primary">{{ $payment->customer->name }}</a></td>
                        <td class="data-table-td"><a href="{{ route('contracts.show', $payment->contract) }}" class="link-primary">{{ $payment->contract->contract_number }}</a></td>
                        <td class="data-table-td"><x-money :amount="$payment->amount" class="font-semibold text-mint-600" /></td>
                        <td class="data-table-td">{{ $payment->payment_method->label() }}</td>
                        <td class="data-table-td"><a href="{{ route('payments.show', $payment) }}" class="link-primary text-sm">عرض</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-empty-state title="لا توجد مدفوعات" message="سجّل أول دفعة لبدء متابعة التحصيل."><x-slot:action><a href="{{ route('payments.create') }}" class="btn-primary">تسجيل دفعة</a></x-slot:action></x-empty-state></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-8">{{ $payments->links() }}</div>
@endsection
