<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BukuKasRequest extends FormRequest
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
    public function rules()
    {
        return [
            'tanggal_dari'   => 'nullable|date',
            'tanggal_sampai' => 'nullable|date|after_or_equal:tanggal_dari',
        ];
    }

    public function messages()
    {
        return [
            'tanggal_sampai.after_or_equal' => 'Tanggal sampai tidak boleh sebelum tanggal dari.',
        ];
    }
}
