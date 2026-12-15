<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreConsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $rules = [
            'area' => ['required', Rule::in(array_keys(config('backtofit.areas')))],
            'days' => ['required', 'integer', 'min:0', 'max:3650'],
            'pain' => ['required', 'integer', 'min:1', 'max:10'],
            'age' => ['required', 'integer', 'min:18', 'max:100'],
            'fitness' => ['required', Rule::in(['beginner', 'active'])],
            'equipment' => ['required', Rule::in(['home', 'simple'])],
            'red_flags' => ['required', 'array'],
            'acknowledged' => ['accepted'],
        ];

        foreach (['rf01', 'rf02', 'rf03', 'rf04', 'rf05', 'rf06'] as $code) {
            $rules['red_flags.'.$code] = ['required', Rule::in(['yes', 'no'])];
        }

        return $rules;
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => 'Bagian ini wajib diisi.',
            'red_flags.*.required' => 'Jawab setiap pertanyaan keselamatan.',
            'acknowledged.accepted' => 'Setujui batasan penggunaan sebelum melanjutkan.',
        ];
    }
}
