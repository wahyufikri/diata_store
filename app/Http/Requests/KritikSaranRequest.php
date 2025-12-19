<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KritikSaranRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'kritik' => 'nullable|string',
            'saran'  => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'kritik.string' => 'Kritik harus berupa teks',
            'saran.string'  => 'Saran harus berupa teks',
        ];
    }
}
