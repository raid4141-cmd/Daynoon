<?php

namespace App\Http\Requests;

use App\Enums\ContractStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContractRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'title' => ['required', 'string', 'max:255'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'down_payment' => ['nullable', 'numeric', 'min:0'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['nullable', Rule::enum(ContractStatus::class)],
            'notes' => ['nullable', 'string'],
            'installment_count' => ['nullable', 'integer', 'min:1', 'max:360'],
            'installment_frequency' => ['nullable', 'in:weekly,monthly,quarterly'],
            'first_due_date' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_id.required' => 'يجب اختيار العميل',
            'title.required' => 'عنوان العقد مطلوب',
            'total_amount.required' => 'المبلغ الإجمالي مطلوب',
            'start_date.required' => 'تاريخ البداية مطلوب',
        ];
    }
}
