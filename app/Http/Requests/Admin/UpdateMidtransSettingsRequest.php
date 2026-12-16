<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMidtransSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->is_admin;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'merchant_id' => ['required', 'string', 'max:255'],
            'client_key' => ['required', 'string', 'max:255'],
            'server_key' => ['required', 'string', 'max:255'],
            'is_production' => ['required', 'boolean'],
            'is_sanitized' => ['required', 'boolean'],
            'is_3ds' => ['required', 'boolean'],
            'sandbox_on_live' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'merchant_id.required' => 'Merchant ID wajib diisi.',
            'client_key.required' => 'Client Key wajib diisi.',
            'server_key.required' => 'Server Key wajib diisi.',
        ];
    }
}
