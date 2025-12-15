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

    /**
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

    public function rules(): array
    {
        $rules = [
            'id_user'      => 'required|exists:users,id',
            'tanggal'      => 'required|date',
            'jumlah_modal' => 'required|numeric|min:0',
        ];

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
}
