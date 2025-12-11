<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDataMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('data_member'); 

        return [
            'kode_member'   => 'required|string|max:15|unique:member,kode_member,' . $id . ',id_member',
            'nama_lengkap'  => 'required|string|max:50',
            'no_telp'       => 'required|string|max:15',
            'jenis_kelamin' => 'required|in:L,P',
            'poin'          => 'nullable|integer|min:0',
            'tanggal_daftar'=> 'required|date',
        ];
    }
}
