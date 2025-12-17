<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KtgPembayaranRequest extends FormRequest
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
            'nama_pembayaran' => 'required|string|max:50',
            'keterangan' => 'nullable|string',
        ];
    }
    public function messages(): array
    {
        return [
            'nama_pembayaran.required' => 'Nama pembayaran wajib diisi.',
            'nama_pembayaran.string' => 'Nama pembayaran harus berupa teks.',
            'nama_pembayaran.max' => 'Nama pembayaran tidak boleh lebih dari 50 karakter.',
        ];
    }
}
