<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PenjualanRequest extends FormRequest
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
            'cart_key' => 'required|uuid', // ✅ tambahan
            'no_nota' => 'required|string|max:50|unique:penjualan,no_nota',
            'tanggal' => 'required|date',
            'id_member' => 'nullable|exists:member,id_member',
            'print_nota' => 'nullable|boolean',
            'id_ktg_pembayaran' => 'required|exists:ktg_pembayaran,id_ktg_pembayaran',
            'diskon_persen' => 'nullable|min:0|max:100',
            'sub_total_pembayaran' => 'required|numeric|min:0',
            'diskon_rupiah' => 'nullable|min:0',
            'total_pembayaran' => 'required|numeric|min:0',
            'jumlah_bayar' => 'required|numeric|min:0',
            'kembalian' => 'required|numeric|min:0',
        ];
    }
    public function messages(): array
    {
        return [
            'cart_key.required' => 'cart_key dibutuhkan',
            'cart_key.uuid' => 'cart_key tidak valid.',
            'no_nota.required' => 'No. Nota wajib diisi.',
            'no_nota.unique' => 'No. Nota sudah digunakan.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'id_member.exists' => 'Member tidak ditemukan.',
            'id_ktg_pembayaran.required' => 'Kategori pembayaran wajib diisi.',
            'id_ktg_pembayaran.exists' => 'Kategori pembayaran tidak ditemukan.',
            // 'diskon_persen.numeric' => 'Diskon persen harus berupa angka.',
            'diskon_persen.min' => 'Diskon persen minimal 0%.',
            'diskon_persen.max' => 'Diskon persen maksimal 100%.',
            'sub_total_pembayaran.required' => 'Sub total pembayaran wajib diisi.',
            'sub_total_pembayaran.numeric' => 'Sub total pembayaran harus berupa angka.',
            'total_pembayaran.required' => 'Total pembayaran wajib diisi.',
            'total_pembayaran.numeric' => 'Total pembayaran harus berupa angka.',
            'jumlah_bayar.required' => 'Jumlah bayar wajib diisi.',
            'jumlah_bayar.numeric' => 'Jumlah bayar harus berupa angka.',
            'kembalian.required' => 'Kembalian wajib diisi.',
            'kembalian.numeric' => 'Kembalian harus berupa angka.',
        ];
    }
}
