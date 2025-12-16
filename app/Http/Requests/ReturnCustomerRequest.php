<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReturnCustomerRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        if ($this->routeIs('return.store')) {
            return [
                'no_nota' => 'required|string',
                'tanggal' => 'required|date',
            ];
        }

        if ($this->routeIs('return.addItem')) {
            return [
                'kode_barang' => 'required|string',
                'quantity'    => 'required|numeric|min:1',
            ];
        }

        if ($this->routeIs('return.getBarang')) {
            return [
                'kode_barang' => 'required|string',
            ];
        }

        return [];
    }

    public function messages()
    {
        return [
            'kode_barang.required' => 'Kode barang wajib diisi',
            'quantity.required'    => 'Qty wajib diisi',
            'quantity.min'         => 'Qty minimal 1',
            'no_nota.required'     => 'No nota wajib diisi',
        ];
    }
}
