<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="name" class="form-label">الاسم *</label>
        <input type="text" name="name" id="name" value="{{ old('name', $customer->name ?? '') }}" class="form-input" required>
    </div>
    <div>
        <label for="phone" class="form-label">رقم الهاتف *</label>
        <input type="text" name="phone" id="phone" value="{{ old('phone', $customer->phone ?? '') }}" class="form-input" required>
    </div>
    <div>
        <label for="email" class="form-label">البريد الإلكتروني</label>
        <input type="email" name="email" id="email" value="{{ old('email', $customer->email ?? '') }}" class="form-input">
    </div>
    <div>
        <label for="national_id" class="form-label">رقم الهوية</label>
        <input type="text" name="national_id" id="national_id" value="{{ old('national_id', $customer->national_id ?? '') }}" class="form-input">
    </div>
    <div class="sm:col-span-2">
        <label for="address" class="form-label">العنوان</label>
        <textarea name="address" id="address" rows="2" class="form-input">{{ old('address', $customer->address ?? '') }}</textarea>
    </div>
    <div class="sm:col-span-2">
        <label for="notes" class="form-label">ملاحظات</label>
        <textarea name="notes" id="notes" rows="2" class="form-input">{{ old('notes', $customer->notes ?? '') }}</textarea>
    </div>
    <div>
        <label class="flex min-h-11 cursor-pointer items-center gap-2.5 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 dark:border-gray-700 dark:bg-surface-900/50">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $customer->is_active ?? true) ? 'checked' : '' }} class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
            <span class="text-sm font-semibold">عميل نشط</span>
        </label>
    </div>
</div>
