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
<<<<<<< HEAD
     * Bersihkan format rupiah sebelum validasi
     */
    protected function prepareForValidation()
    {
        if ($this->has('jumlah_modal')) {
            $this->merge([
                'jumlah_modal' => str_replace('.', '', $this->jumlah_modal),
            ]);
        }
    }

=======
     * Aturan validasi data
     */
>>>>>>> 5a4ef1f0a0fa83e8d5361fe1504d79398092e92f
    public function rules(): array
    {
        return [
            // HANYA INPUT DARI FORM
            'jumlah_modal' => 'required|numeric|min:0',
        ];
<<<<<<< HEAD

        if ($this->route('pengelolaan_modal')) {
            $rules['kode_modal'] = [
                'required',
                'string',
                'max:5',
                Rule::unique('pengelolaan_modals', 'kode_modal')
                    ->ignore($this->route('pengelolaan_modal'), 'id_modal'),
            ];
        } else {
            $rules['kode_modal'] = 'required|string|max:5|unique:pengelolaan_modals,kode_modal';
        }

        return $rules;
    }
=======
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
>>>>>>> 5a4ef1f0a0fa83e8d5361fe1504d79398092e92f
}
