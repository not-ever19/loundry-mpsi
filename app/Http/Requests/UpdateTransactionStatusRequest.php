<?php

namespace App\Http\Requests;

use App\Models\LaundryTransaction;
use App\TransactionStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateTransactionStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        $transaction = $this->route('transaction');

        return $transaction instanceof LaundryTransaction
            && Gate::allows('updateStatus', $transaction);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(array_map(
                fn (TransactionStatus $status): string => $status->value,
                TransactionStatus::cases(),
            ))],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak dikenal.',
            'notes.max' => 'Catatan maksimal 500 karakter.',
        ];
    }

    /**
     * @return list<\Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('status')) {
                    return;
                }

                $transaction = $this->route('transaction');
                $nextStatus = TransactionStatus::tryFrom($this->string('status')->toString());

                if (! $transaction instanceof LaundryTransaction
                    || $nextStatus === null
                    || ! $transaction->status->canTransitionTo($nextStatus)) {
                    $validator->errors()->add(
                        'status',
                        'Status hanya dapat dilanjutkan ke tahap berikutnya.',
                    );
                }
            },
        ];
    }
}
