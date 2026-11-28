<?php

namespace App\Http\Requests;

use App\Models\LaundryService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreLaundryServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', LaundryService::class);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('laundry_services', 'name')],
            'price_per_kg' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama layanan wajib diisi.',
            'name.unique' => 'Nama layanan ini sudah ada.',
            'price_per_kg.required' => 'Tarif per kilogram wajib diisi.',
            'price_per_kg.numeric' => 'Tarif harus berupa angka.',
            'price_per_kg.min' => 'Tarif tidak boleh negatif.',
        ];
    }
}
