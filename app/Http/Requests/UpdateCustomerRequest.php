<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return (new StoreCustomerRequest)->rules();
    }

    public function messages(): array
    {
        return (new StoreCustomerRequest)->messages();
    }
}
