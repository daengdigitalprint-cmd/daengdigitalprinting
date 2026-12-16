<?php

namespace App\Http\Requests\Admin;

use App\Support\Payments;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdatePaymentSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'merchant_id' => trim((string) $this->input('merchant_id')),
            'client_key' => trim((string) $this->input('client_key')),
            'server_key' => trim((string) $this->input('server_key')),
        ]);
    }

    public function rules(): array
    {
        return [
            'merchant_id' => ['required', 'string', 'max:64', 'regex:/^[A-Za-z0-9_-]+$/'],
            'client_key' => ['required', 'string', 'max:255', 'regex:/^(SB-)?Mid-client-[A-Za-z0-9_-]+$/'],
            // Kosong = tetap memakai server key yang tersimpan
            'server_key' => [
                Rule::requiredIf(fn () => (string) config('midtrans.server_key') === ''),
                'nullable', 'string', 'max:255', 'regex:/^(SB-)?Mid-server-[A-Za-z0-9_-]+$/',
            ],
            'is_production' => ['required', 'boolean'],
            'sandbox_on_live' => ['sometimes', 'boolean'],
            'channels' => ['required', 'array', 'min:1'],
            'channels.*' => ['string', Rule::in(array_keys(Payments::CHANNELS))],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $production = $this->boolean('is_production');
                $serverKey = $this->input('server_key') ?: (string) config('midtrans.server_key');
                $keys = ['client_key' => $this->input('client_key'), 'server_key' => $serverKey];

                foreach ($keys as $field => $key) {
                    $label = $field === 'client_key' ? 'Client Key' : 'Server Key';
                    if ($production && Payments::isSandboxKey($key)) {
                        $validator->errors()->add($field, "{$label} ini kunci sandbox (diawali SB-). Untuk mode production, salin kunci dari dashboard Midtrans bagian Production.");
                    }
                    if (! $production && ! Payments::isSandboxKey($key)) {
                        $validator->errors()->add($field, "{$label} ini kunci production. Centang \"Mode Production\" atau pakai kunci sandbox (diawali SB-).");
                    }
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'merchant_id.required' => 'Merchant ID wajib diisi.',
            'merchant_id.regex' => 'Merchant ID hanya berisi huruf, angka, - atau _ (contoh: G123456789).',
            'client_key.required' => 'Client Key wajib diisi.',
            'client_key.regex' => 'Client Key tidak valid. Formatnya Mid-client-... (production) atau SB-Mid-client-... (sandbox).',
            'server_key.required' => 'Server Key wajib diisi.',
            'server_key.regex' => 'Server Key tidak valid. Formatnya Mid-server-... (production) atau SB-Mid-server-... (sandbox).',
            'channels.required' => 'Pilih minimal satu metode pembayaran.',
            'channels.min' => 'Pilih minimal satu metode pembayaran.',
        ];
    }
}
