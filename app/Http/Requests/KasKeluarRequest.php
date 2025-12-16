<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KasKeluarRequest extends FormRequest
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
            'jumlah_pengeluaran'       => 'required|decimal:0|min:0',
            'keterangan'       => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal.required' => 'Tanggal wajib dipilih.',
            'tanggal.date'   => 'Tanggal tidak valid.',

            'jumlah_pengeluaran.required' => 'Jumlah pengeluaran wajib diisi.',
            'jumlah_pengeluaran.decimal:0'  => 'Jumlah pengeluaran harus berupa angka.',
            'jumlah_pengeluaran.min'      => 'Jumlah pengeluaran minimal 0.',

            'keterangan.string'      => 'Keterangan harus berupa teks.',
            'keterangan.required'      => 'Keterangan wajib diisi.',
        ];
    }
}
