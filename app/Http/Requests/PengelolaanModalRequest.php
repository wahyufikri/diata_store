<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PengelolaanModalRequest extends FormRequest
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
            'kode_modal'   => 'required|string|max:5|unique:pengelolaan_modals,kode_modal',
            'id_user'      => 'required|exists:users,id',
            'tanggal'      => 'required|date',
            'jumlah_modal' => 'required|numeric|min:0',
        ];
    }


    public function messages()
    {
        return [
            // 'kode_modal.required' => 'Kode modal wajib diisi.',
            'kode_modal.max' => 'Kode modal maksimal 5 karakter.',
            'kode_modal.unique' => 'Kode modal sudah digunakan.',
            'id_user.required' => 'User wajib dipilih.',
            'id_user.exists' => 'User tidak ditemukan.',
            // 'tanggal.required' => 'Tanggal wajib diisi.',
            'jumlah_modal.required' => 'Jumlah modal wajib diisi.',
            'jumlah_modal.numeric' => 'Jumlah modal harus berupa angka.',
            'jumlah_modal.min' => 'Jumlah modal tidak boleh kurang dari 0.',
        ];
    }
}
