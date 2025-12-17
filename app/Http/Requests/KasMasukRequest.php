<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KasMasukRequest extends FormRequest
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
            'tanggal'   => 'required|date',
            'jumlah_penerimaan'       => 'required|decimal:0|min:0',
            'keterangan'       => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal.required' => 'Tanggal wajib dipilih.',
            'tanggal.date'   => 'Tanggal tidak valid.',

            'jumlah_penerimaan.required' => 'Jumlah penerimaan wajib diisi.',
            'jumlah_penerimaan.decimal:0'  => 'Jumlah penerimaan harus berupa angka.',
            'jumlah_penerimaan.min'      => 'Jumlah penerimaan minimal 0.',

            'keterangan.string'      => 'Keterangan harus berupa teks.',
            'keterangan.required'      => 'Keterangan wajib diisi.',
        ];
    }
}
