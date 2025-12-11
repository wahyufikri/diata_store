<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PengelolaanModalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'id_user'      => 'required|exists:users,id',
            'tanggal'      => 'required|date',
            'jumlah_modal' => 'required|numeric|min:0',
        ];

        // Jika sedang update (ada parameter ID di route)
        if ($this->route('pengelolaan_modal')) {
            $rules['kode_modal'] = [
                'required',
                'string',
                'max:5',
                Rule::unique('pengelolaan_modals', 'kode_modal')
                    ->ignore($this->route('pengelolaan_modal'), 'id_modal')
            ];
        } else {
            // Untuk create
            $rules['kode_modal'] = 'required|string|max:5|unique:pengelolaan_modals,kode_modal';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'kode_modal.max' => 'Kode modal maksimal 5 karakter.',
            'kode_modal.unique' => 'Kode modal sudah digunakan.',
            'id_user.required' => 'User wajib dipilih.',
            'id_user.exists' => 'User tidak ditemukan.',
            'jumlah_modal.required' => 'Jumlah modal wajib diisi.',
            'jumlah_modal.numeric' => 'Jumlah modal harus berupa angka.',
            'jumlah_modal.min' => 'Jumlah modal tidak boleh kurang dari 0.',
        ];
    }
}
