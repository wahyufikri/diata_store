<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PengelolaanModalRequest extends FormRequest
{
    /**
     * Tentukan apakah user boleh melakukan request ini
     */
    public function authorize(): bool
    {
        return auth()->check()
            && auth()->user()->detailUser
            && auth()->user()->detailUser->role === 'kasir';
    }

    /**
     * Aturan validasi data
     */
    public function rules(): array
    {
        return [
            // HANYA INPUT DARI FORM
            'jumlah_modal' => 'required|numeric|min:0',
        ];
    }

    /**
     * Pesan error custom
     */
    public function messages(): array
    {
        return [
            'jumlah_modal.required' => 'Jumlah modal wajib diisi.',
            'jumlah_modal.numeric'  => 'Jumlah modal harus berupa angka.',
            'jumlah_modal.min'      => 'Jumlah modal tidak boleh kurang dari 0.',
        ];
    }

    /**
     * Data yang tervalidasi (opsional, tapi rapi)
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'jumlah_modal' => (int) $this->jumlah_modal,
        ]);
    }
}
