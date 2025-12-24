<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DetailPenjualanRequest extends FormRequest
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
            'id_penjualan' => ['required', 'integer', 'exists:penjualan,id_penjualan'],
            'id_barang' => ['required', 'integer', 'exists:barang,id_barang'],
            'qty' => ['required', 'integer', 'min:1'],
            'harga_jual' => ['required', 'numeric', 'regex:/^\\d{1,13}(\\.\\d{1,2})?$/', 'min:0'],
            'diskon' => ['nullable', 'numeric', 'regex:/^\\d{1,6}(\\.\\d{1,2})?$/', 'min:0'],
            'sub_total' => ['required', 'numeric', 'regex:/^\\d{1,13}(\\.\\d{1,2})?$/', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_penjualan.required' => 'ID penjualan wajib diisi.',
            'id_penjualan.integer' => 'ID penjualan harus berupa angka.',
            'id_penjualan.exists' => 'ID penjualan tidak ditemukan di database.',
            'id_barang.required' => 'ID barang wajib diisi.',
            'id_barang.integer' => 'ID barang harus berupa angka.',
            'id_barang.exists' => 'ID barang tidak ditemukan di database.',
            'qty.required' => 'Kuantitas wajib diisi.',
            'qty.integer' => 'Kuantitas harus berupa angka.',
            'qty.min' => 'Kuantitas minimal adalah 1.',
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'harga_jual.numeric' => 'Harga jual harus berupa angka.',
            'harga_jual.regex' => 'Harga jual tidak valid. Maksimal 13 digit sebelum desimal dan 2 digit setelah desimal.',
            'harga_jual.min' => 'Harga jual minimal adalah 0.',
            'diskon.numeric' => 'Diskon harus berupa angka.',
            'diskon.regex' => 'Diskon tidak valid. Maksimal 6 digit sebelum desimal dan 2 digit setelah desimal.',
            'diskon.min' => 'Diskon minimal adalah 0.',
            'sub_total.required' => 'Sub total wajib diisi.',
            'sub_total.numeric' => 'Sub total harus berupa angka.',
            'sub_total.regex' => 'Sub total tidak valid. Maksimal 13 digit sebelum desimal dan 2 digit setelah desimal.',
            'sub_total.min' => 'Sub total minimal adalah 0.',
        ];
    }
}
