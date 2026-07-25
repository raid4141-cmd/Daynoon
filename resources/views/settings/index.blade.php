@extends('layouts.app')

@section('title', 'الإعدادات')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">الإعدادات</h1>
    <p class="text-sm text-gray-500">{{ $appSettings['company_name'] ?? $brand['name']['ar'] }} — {{ $appSettings['company_name_en'] ?? $brand['name']['en'] }}</p>
</div>

<div class="card max-w-2xl">
    <form method="POST" action="{{ route('settings.update') }}" class="space-y-4">
        @csrf @method('PUT')
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="company_name" class="form-label">اسم التطبيق (عربي)</label>
                <input type="text" name="company_name" id="company_name" value="{{ old('company_name', $settings['company_name']) }}" class="form-input" required>
            </div>
            <div>
                <label for="company_name_en" class="form-label">اسم التطبيق (English)</label>
                <input type="text" name="company_name_en" id="company_name_en" value="{{ old('company_name_en', $settings['company_name_en'] ?? $brand['name']['en']) }}" class="form-input" required>
            </div>
            <div>
                <label for="company_phone" class="form-label">هاتف الشركة</label>
                <input type="text" name="company_phone" id="company_phone" value="{{ old('company_phone', $settings['company_phone']) }}" class="form-input">
            </div>
            <div>
                <label for="company_email" class="form-label">بريد الشركة</label>
                <input type="email" name="company_email" id="company_email" value="{{ old('company_email', $settings['company_email']) }}" class="form-input">
            </div>
            <div class="sm:col-span-2">
                <label for="company_address" class="form-label">عنوان الشركة</label>
                <textarea name="company_address" id="company_address" rows="2" class="form-input">{{ old('company_address', $settings['company_address']) }}</textarea>
            </div>
            <div>
                <label for="currency" class="form-label">العملة</label>
                <input type="text" name="currency" id="currency" value="{{ old('currency', $settings['currency']) }}" class="form-input" required>
            </div>
            <div>
                <label for="whatsapp_country_code" class="form-label">رمز الدولة (واتساب)</label>
                <input type="text" name="whatsapp_country_code" id="whatsapp_country_code" value="{{ old('whatsapp_country_code', $settings['whatsapp_country_code']) }}" class="form-input" required>
            </div>
            <div>
                <label for="backup_email" class="form-label">بريد النسخ الاحتياطي</label>
                <input type="email" name="backup_email" id="backup_email" value="{{ old('backup_email', $settings['backup_email']) }}" class="form-input">
            </div>
            <div>
                <label for="overdue_alert_days" class="form-label">أيام تنبيه التأخير</label>
                <input type="number" min="1" max="30" name="overdue_alert_days" id="overdue_alert_days" value="{{ old('overdue_alert_days', $settings['overdue_alert_days']) }}" class="form-input" required>
            </div>
        </div>
        <div class="pt-4">
            <button type="submit" class="btn-primary">حفظ الإعدادات</button>
        </div>
    </form>
</div>
@endsection
