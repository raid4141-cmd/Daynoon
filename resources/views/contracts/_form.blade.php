<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="customer_id" class="form-label">العميل *</label>
        <select name="customer_id" id="customer_id" class="form-input" required>
            <option value="">اختر العميل</option>
            @foreach ($customers as $c)
                <option value="{{ $c->id }}" @selected(old('customer_id', $contract->customer_id ?? $selectedCustomer?->id ?? '') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="title" class="form-label">عنوان العقد *</label>
        <input type="text" name="title" id="title" value="{{ old('title', $contract->title ?? '') }}" class="form-input" required>
    </div>
    <div>
        <label for="total_amount" class="form-label">المبلغ الإجمالي *</label>
        <input type="number" step="0.01" min="0" name="total_amount" id="total_amount" value="{{ old('total_amount', $contract->total_amount ?? '') }}" class="form-input" required>
    </div>
    <div>
        <label for="down_payment" class="form-label">الدفعة المقدمة</label>
        <input type="number" step="0.01" min="0" name="down_payment" id="down_payment" value="{{ old('down_payment', $contract->down_payment ?? 0) }}" class="form-input">
    </div>
    <div>
        <label for="start_date" class="form-label">تاريخ البداية *</label>
        <input type="date" name="start_date" id="start_date" value="{{ old('start_date', isset($contract) ? $contract->start_date->format('Y-m-d') : now()->format('Y-m-d')) }}" class="form-input" required>
    </div>
    <div>
        <label for="end_date" class="form-label">تاريخ النهاية</label>
        <input type="date" name="end_date" id="end_date" value="{{ old('end_date', isset($contract?->end_date) ? $contract->end_date->format('Y-m-d') : '') }}" class="form-input">
    </div>

    @if (!isset($contract))
    <div>
        <label for="installment_count" class="form-label">عدد الأقساط</label>
        <input type="number" min="1" max="360" name="installment_count" id="installment_count" value="{{ old('installment_count', 12) }}" class="form-input">
    </div>
    <div>
        <label for="installment_frequency" class="form-label">دورية الأقساط</label>
        <select name="installment_frequency" id="installment_frequency" class="form-input">
            <option value="monthly" @selected(old('installment_frequency') === 'monthly')>شهري</option>
            <option value="weekly" @selected(old('installment_frequency') === 'weekly')>أسبوعي</option>
            <option value="quarterly" @selected(old('installment_frequency') === 'quarterly')>ربع سنوي</option>
        </select>
    </div>
    <div>
        <label for="first_due_date" class="form-label">تاريخ أول قسط</label>
        <input type="date" name="first_due_date" id="first_due_date" value="{{ old('first_due_date') }}" class="form-input">
    </div>
    @else
    <div>
        <label for="status" class="form-label">الحالة</label>
        <select name="status" id="status" class="form-input">
            @foreach (\App\Enums\ContractStatus::cases() as $status)
                <option value="{{ $status->value }}" @selected(old('status', $contract->status->value) === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
    </div>
    @endif

    <div class="sm:col-span-2">
        <label for="notes" class="form-label">ملاحظات</label>
        <textarea name="notes" id="notes" rows="2" class="form-input">{{ old('notes', $contract->notes ?? '') }}</textarea>
    </div>
</div>
