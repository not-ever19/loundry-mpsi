<?php

namespace App\Http\Requests;

use App\Models\LaundryTransaction;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreLaundryTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', LaundryTransaction::class);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $usesExistingCustomer = $this->filled('customer_id');

        return [
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'new_customer_name' => [
                Rule::when($usesExistingCustomer, ['nullable', 'string', 'max:255'], ['required', 'string', 'max:255']),
            ],
            'new_customer_phone' => [
                Rule::when(
                    $usesExistingCustomer,
                    ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
                    ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
                ),
            ],
            'new_customer_email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('customers', 'email'),
            ],
            'new_customer_address' => ['nullable', 'string', 'max:500'],
            'laundry_service_id' => [
                'required',
                'integer',
                Rule::exists('laundry_services', 'id')->where('is_active', true),
            ],
            'weight_kg' => ['required', 'numeric', 'min:0.01', 'max:1000'],
            'entered_at' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
            'submission_token' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_id.exists' => 'Pelanggan yang dipilih tidak ditemukan.',
            'new_customer_name.required' => 'Nama pelanggan baru wajib diisi.',
            'new_customer_phone.required' => 'Nomor telepon pelanggan baru wajib diisi.',
            'new_customer_phone.regex' => 'Nomor telepon hanya boleh berisi angka, tanda +, tanda hubung, atau spasi.',
            'new_customer_email.unique' => 'Email ini sudah digunakan pelanggan lain.',
            'laundry_service_id.required' => 'Layanan wajib dipilih.',
            'laundry_service_id.exists' => 'Layanan yang dipilih tidak tersedia.',
            'weight_kg.required' => 'Berat cucian wajib diisi.',
            'weight_kg.numeric' => 'Berat cucian harus berupa angka.',
            'weight_kg.min' => 'Berat cucian minimal 0,01 kg.',
            'entered_at.required' => 'Tanggal masuk wajib diisi.',
            'entered_at.date' => 'Format tanggal masuk tidak valid.',
        ];
    }

    /**
     * @return list<\Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $token = $this->input('submission_token');
                $expectedToken = $this->session()->get('transaction_submission_token');
                $activeTokens = (array) $this->session()->get('transaction_submission_tokens', []);

                $matchesLegacyToken = is_string($token)
                    && is_string($expectedToken)
                    && hash_equals($expectedToken, $token);

                $matchesActiveToken = is_string($token) && collect($activeTokens)
                    ->contains(fn (mixed $active): bool => is_string($active) && hash_equals($active, $token));

                if (! $matchesLegacyToken && ! $matchesActiveToken) {
                    $validator->errors()->add(
                        'submission_token',
                        'Formulir sudah diproses. Muat ulang halaman untuk membuat transaksi baru.',
                    );
                }
            },
        ];
    }
}
