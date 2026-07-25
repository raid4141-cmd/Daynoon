@extends('layouts.app')

@section('title', 'تسجيل دفعة')

@section('content')
<x-page-header title="تسجيل دفعة جديدة" subtitle="أدخل تفاصيل الدفعة واربطها بالعقد المناسب" />

<div class="card max-w-2xl animate-fade-in">
    <form method="POST" action="{{ route('payments.store') }}" class="space-y-4">
        @csrf
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="contract_id" class="form-label">العقد *</label>
                <select name="contract_id" id="contract_id" class="form-input" required>
                    <option value="">اختر العقد</option>
                    @foreach ($contracts as $contract)
                        <option value="{{ $contract->id }}" data-customer-id="{{ $contract->customer_id }}"
                            @selected(old('contract_id', request('contract_id')) == $contract->id)>
                            {{ $contract->contract_number }} — {{ $contract->customer->name }} (متبقي: {{ number_format($contract->remaining_balance, 2) }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="customer_id" class="form-label">العميل *</label>
                <select name="customer_id" id="customer_id" class="form-input" required>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" @selected(old('customer_id', request('customer_id')) == $customer->id)>{{ $customer->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="installment_id" class="form-label">القسط (اختياري)</label>
                <select name="installment_id" id="installment_id" class="form-input">
                    <option value="">— بدون ربط —</option>
                    @foreach ($installments as $installment)
                        <option value="{{ $installment->id }}" @selected(old('installment_id', request('installment_id')) == $installment->id)>
                            #{{ $installment->installment_number }} — متبقي: {{ number_format($installment->remaining_amount, 2) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="amount" class="form-label">المبلغ *</label>
                <input type="number" step="0.01" min="0.01" name="amount" id="amount" value="{{ old('amount') }}" class="form-input" required>
            </div>
            <div>
                <label for="payment_date" class="form-label">تاريخ الدفع *</label>
                <input type="date" name="payment_date" id="payment_date" value="{{ old('payment_date', now()->format('Y-m-d')) }}" class="form-input" required>
            </div>
            <div>
                <label for="payment_method" class="form-label">طريقة الدفع *</label>
                <select name="payment_method" id="payment_method" class="form-input" required>
                    @foreach ($paymentMethods as $method)
                        <option value="{{ $method->value }}" @selected(old('payment_method') === $method->value)>{{ $method->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="reference_number" class="form-label">رقم المرجع</label>
                <input type="text" name="reference_number" id="reference_number" value="{{ old('reference_number') }}" class="form-input">
            </div>
            <div class="sm:col-span-2">
                <label for="notes" class="form-label">ملاحظات</label>
                <textarea name="notes" id="notes" rows="2" class="form-input">{{ old('notes') }}</textarea>
            </div>
        </div>
        <div class="flex gap-2 border-t border-gray-100 pt-6 dark:border-gray-700/80">
            <button type="submit" class="btn-primary">تسجيل الدفعة</button>
            <a href="{{ route('payments.index') }}" class="btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection
