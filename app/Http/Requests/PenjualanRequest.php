<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PenjualanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $toInt = function ($v) {
            $s = trim((string) ($v ?? ''));
            if ($s === '') return null; // biar nullable bisa jalan
            return (int) preg_replace('/[^\d]/', '', $s); // "15.000" => 15000
        };

        $toFloat = function ($v) {
            $s = trim((string) ($v ?? ''));
            if ($s === '') return null;
            // hilangkan pemisah ribuan dan ubah koma jadi titik
            $s = str_replace('.', '', $s);   // "1.234,56" => "1234,56"
            $s = str_replace(',', '.', $s);  // => "1234.56"
            return is_numeric($s) ? (float) $s : null;
        };

        $this->merge([
            // rupiah (integer)
            'sub_total_pembayaran' => $toInt($this->sub_total_pembayaran),
            'diskon_rupiah'        => $toInt($this->diskon_rupiah),
            'total_pembayaran'     => $toInt($this->total_pembayaran),
            'jumlah_bayar'         => $toInt($this->jumlah_bayar),
            'kembalian'            => $toInt($this->kembalian),

            // persen bisa "15,38"
            'diskon_persen'        => $toFloat($this->diskon_persen),
        ]);
    }

    public function rules(): array
    {
        return [
            'cart_key' => 'required|uuid',
            'no_nota' => 'required|string|max:50|unique:penjualan,no_nota',
            'tanggal' => 'required|date',
            'id_member' => 'nullable|exists:member,id_member',
            'print_nota' => 'nullable|boolean',
            'id_ktg_pembayaran' => 'required|exists:ktg_pembayaran,id_ktg_pembayaran',

            // setelah disanitize jadi numeric beneran
            'diskon_persen' => 'nullable|numeric|min:0|max:100',
            'sub_total_pembayaran' => 'required|numeric|min:0',
            'diskon_rupiah' => 'nullable|numeric|min:0',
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
            'diskon_persen.numeric' => 'Diskon persen harus berupa angka.',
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
