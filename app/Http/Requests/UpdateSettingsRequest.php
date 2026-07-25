<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:255'],
            'company_name_en' => ['required', 'string', 'max:255'],
            'company_phone' => ['nullable', 'string', 'max:20'],
            'company_email' => ['nullable', 'email', 'max:255'],
            'company_address' => ['nullable', 'string'],
            'currency' => ['required', 'string', 'max:10'],
            'whatsapp_country_code' => ['required', 'string', 'max:5'],
            'backup_email' => ['nullable', 'email', 'max:255'],
            'overdue_alert_days' => ['required', 'integer', 'min:1', 'max:30'],
        ];
    }
}
