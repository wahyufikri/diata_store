<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BarangRequest extends FormRequest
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
        // Ambil ID dari route (resource: barang)
        $id = $this->route('barang');

        // Bedakan create & update
        $isUpdate = in_array($this->method(), ['PUT', 'PATCH']);

        // Untuk create: required, untuk update: nullable
        $fkRuleCreateOrUpdate = $isUpdate ? 'nullable' : 'required';

        return [
            'kode_barang' => [
                'required',
                'string',
                'max:20',
                Rule::unique('barang', 'kode_barang')->ignore($id, 'id_barang'),
            ],

            'nama_barang' => [
                'required',
                'string',
                'max:50',
            ],

            'id_kategori_barang' => [
                $fkRuleCreateOrUpdate,
                'integer',
                'exists:kategori_barang,id_kategori_barang',
            ],

            'id_satuan' => [
                $fkRuleCreateOrUpdate,
                'integer',
                'exists:satuan,id_satuan',
            ],

            'id_kategori_penjualan' => [
                $fkRuleCreateOrUpdate,
                'integer',
                'exists:kategori_penjualans,id_ktg_penjualan',
            ],

            'harga_beli' => [
                'required',
                'numeric',
                'min:0',
            ],

            'harga_jual' => [
                'required',
                'numeric',
                'min:0',
                // kalau mau enforce aturan bisnis: harga_jual >= harga_beli, bisa aktifkan:
                'gte:harga_beli',
            ],

            'persentase_keuntungan' => [
                'required',
                'numeric',
                'regex:/^\d{1,3}(\.\d{1,2})?$/', // Allow up to 2 decimal places
                'between:0,100',
            ],

            'harga_grosir' => [
                'required',
                'numeric',
                'min:0',
            ],

            'diskon' => [
                'nullable',
                'numeric',
                'between:0,100',
            ],

            'tanggal_masuk' => [
                'required',
                'date',
            ],

            'stok' => [
                $isUpdate ? 'nullable' : 'required', // Wajib diisi hanya saat create
                'integer',
                'min:1',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            // kode_barang
            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.string'   => 'Kode barang harus berupa teks.',
            'kode_barang.max'      => 'Kode barang maksimal 20 karakter.',
            'kode_barang.unique'   => 'Kode barang sudah digunakan.',

            // nama_barang
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.string'   => 'Nama barang harus berupa teks.',
            'nama_barang.max'      => 'Nama barang maksimal 50 karakter.',

            // id_kategori_barang
            'id_kategori_barang.required' => 'Kategori barang wajib dipilih.',
            'id_kategori_barang.integer'  => 'Kategori barang tidak valid.',
            'id_kategori_barang.exists'   => 'Kategori barang yang dipilih tidak ditemukan.',

            // id_satuan
            'id_satuan.required' => 'Satuan barang wajib dipilih.',
            'id_satuan.integer'  => 'Satuan barang tidak valid.',
            'id_satuan.exists'   => 'Satuan barang yang dipilih tidak ditemukan.',

            // id_kategori_penjualan
            'id_kategori_penjualan.required' => 'Kategori penjualan wajib dipilih.',
            'id_kategori_penjualan.integer'  => 'Kategori penjualan tidak valid.',
            'id_kategori_penjualan.exists'   => 'Kategori penjualan yang dipilih tidak ditemukan.',

            // harga_beli
            'harga_beli.required' => 'Harga beli wajib diisi.',
            'harga_beli.numeric'  => 'Harga beli harus berupa angka.',
            'harga_beli.min'      => 'Harga beli tidak boleh bernilai negatif.',

            // harga_jual
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'harga_jual.numeric'  => 'Harga jual harus berupa angka.',
            'harga_jual.min'      => 'Harga jual tidak boleh bernilai negatif.',
            'harga_jual.gte'      => 'Harga jual harus lebih besar atau sama dengan harga beli.',

            // persentase_keuntungan
            'persentase_keuntungan.required' => 'Persentase keuntungan wajib diisi.',
            'persentase_keuntungan.numeric'  => 'Persentase keuntungan harus berupa angka.',
            'persentase_keuntungan.between'  => 'Persentase keuntungan harus antara 0 sampai 100%.',

            // harga_grosir
            'harga_grosir.required' => 'Harga grosir wajib diisi.',
            'harga_grosir.numeric'  => 'Harga grosir harus berupa angka.',
            'harga_grosir.min'      => 'Harga grosir tidak boleh bernilai negatif.',

            // diskon
            'diskon.numeric' => 'Diskon harus berupa angka.',
            'diskon.between' => 'Diskon harus antara 0 sampai 100%.',

            // tanggal_masuk
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'tanggal_masuk.date'     => 'Format tanggal masuk tidak valid.',

            //stok
            'stok.required' => 'Stok awal wajib diisi.',
            'stok.integer'  => 'Stok awal harus berupa angka bulat.',
            'stok.min'      => 'Stok awal harus bernilai minimal 1.',
        ];
    }
}
