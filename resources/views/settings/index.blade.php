@extends('layouts.app')

@section('title', 'الإعدادات')

@section('content')
<x-page-header title="الإعدادات" :subtitle="($appSettings['company_name'] ?? $brand['name']['ar']) . ' — إدارة النظام والنسخ الاحتياطي'" />

<div data-tabs>
    <nav class="tabs-nav print:hidden">
        <button type="button" data-tab-btn="general" class="tab-btn tab-btn-active">عام</button>
        <button type="button" data-tab-btn="backup" class="tab-btn tab-btn-inactive">النسخ الاحتياطي</button>
        <button type="button" data-tab-btn="import-export" class="tab-btn tab-btn-inactive">استيراد وتصدير</button>
    </nav>

    <div data-tab-panel="general">
        <div class="card max-w-3xl animate-fade-in">
            <div class="mb-6 flex items-center gap-3 border-b border-gray-100 pb-4 dark:border-gray-700/80">
                <div class="icon-box-primary">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                </div>
                <div>
                    <h2 class="section-title">الإعدادات العامة</h2>
                    <p class="text-sm text-gray-500">معلومات الشركة والتخصيص</p>
                </div>
            </div>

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
                <div class="flex gap-2 border-t border-gray-100 pt-6 dark:border-gray-700/80">
                    <button type="submit" class="btn-primary">حفظ الإعدادات</button>
                </div>
            </form>
        </div>
    </div>

    <div data-tab-panel="backup" class="hidden">
        <div class="grid gap-6 lg:grid-cols-2 animate-fade-in">
            <div class="card">
                <div class="mb-5 flex items-center gap-3">
                    <div class="icon-box-primary">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    </div>
                    <div>
                        <h2 class="section-title">النسخ الاحتياطي</h2>
                        <p class="text-sm text-gray-500">حماية بياناتك المالية</p>
                    </div>
                </div>
                <p class="mb-4 text-sm leading-relaxed text-gray-600 dark:text-gray-400">
                    يتم إرسال النسخ الاحتياطية إلى البريد المُعرّف في الإعدادات العامة. تأكد من تحديث بريد النسخ الاحتياطي قبل طلب نسخة جديدة.
                </p>
                <dl class="space-y-3 rounded-xl bg-gray-50 p-4 text-sm dark:bg-surface-900/50">
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">بريد الاستلام</dt>
                        <dd class="font-semibold">{{ $settings['backup_email'] ?: 'غير مُعرّف' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">اسم الملف</dt>
                        <dd class="font-mono text-xs">{{ brand_backup_filename() }}.zip</dd>
                    </div>
                </dl>
                <div class="mt-6">
                    <button type="button" data-tab-btn="general" class="btn-secondary">تحديث بريد النسخ</button>
                </div>
            </div>

            <div class="card">
                <div class="mb-5 flex items-center gap-3">
                    <div class="icon-box-success">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <h2 class="section-title">أمان البيانات</h2>
                        <p class="text-sm text-gray-500">ممارسات موصى بها</p>
                    </div>
                </div>
                <ul class="space-y-3 text-sm text-gray-600 dark:text-gray-400">
                    <li class="flex gap-2"><span class="text-emerald-500">✓</span> احتفظ بنسخة احتياطية أسبوعية على الأقل</li>
                    <li class="flex gap-2"><span class="text-emerald-500">✓</span> استخدم بريداً إلكترونياً موثوقاً للاستلام</li>
                    <li class="flex gap-2"><span class="text-emerald-500">✓</span> راجع سجل النشاط بانتظام</li>
                </ul>
            </div>
        </div>
    </div>

    <div data-tab-panel="import-export" class="hidden">
        <div class="grid gap-6 lg:grid-cols-2 animate-fade-in">
            <div class="card">
                <div class="mb-5 flex items-center gap-3">
                    <div class="icon-box-primary">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    </div>
                    <div>
                        <h2 class="section-title">تصدير البيانات</h2>
                        <p class="text-sm text-gray-500">تقارير وملفات قابلة للمشاركة</p>
                    </div>
                </div>
                <p class="mb-4 text-sm text-gray-600 dark:text-gray-400">صدّر تقارير المدفوعات للطباعة أو المشاركة مع المحاسبة.</p>
                <dl class="mb-6 space-y-2 rounded-xl bg-gray-50 p-4 text-sm dark:bg-surface-900/50">
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">اسم ملف التقرير</dt>
                        <dd class="font-mono text-xs">{{ brand_export_filename('report') }}.pdf</dd>
                    </div>
                </dl>
                <a href="{{ route('reports.index') }}" class="btn-primary">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    فتح التقارير
                </a>
            </div>

            <div class="card">
                <div class="mb-5 flex items-center gap-3">
                    <div class="icon-box-warning">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    </div>
                    <div>
                        <h2 class="section-title">استيراد البيانات</h2>
                        <p class="text-sm text-gray-500">استيراد من ملفات خارجية</p>
                    </div>
                </div>
                <p class="mb-4 text-sm text-gray-600 dark:text-gray-400">لاستيراد العملاء أو العقود، استخدم ملف Excel بصيغة موحدة. تأكد من صحة البيانات قبل الاستيراد.</p>
                <div class="rounded-xl border-2 border-dashed border-gray-200 p-8 text-center dark:border-gray-700">
                    <div class="icon-box mx-auto mb-3 bg-gray-100 text-gray-400 dark:bg-gray-800">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    </div>
                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300">اسحب الملف هنا أو انقر للاختيار</p>
                    <p class="mt-1 text-xs text-gray-500">CSV, XLSX — حتى 10 ميجابايت</p>
                </div>
                <p class="mt-4 text-xs text-gray-500">للاستيراد اليدوي، أضف العملاء والعقود من صفحاتها مباشرة.</p>
            </div>
        </div>
    </div>
</div>
@endsection
