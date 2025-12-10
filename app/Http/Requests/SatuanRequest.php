<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SatuanRequest extends FormRequest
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
        $id = $this->route('satuan');
        return [
            'nama_satuan' => [
                'required',
                'string',
                'max:20',
                Rule::unique('satuan', 'nama_satuan')->ignore($id, 'id_satuan'), // kolom PK di DB
            ],
            'keterangan' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_satuan.required' => 'Nama satuan barang wajib diisi',
            'nama_satuan.max' => 'Maksimum nama satuan barang 20 karakter',
            'nama_satuan.unique' => 'Nama satuan barang sudah ada',
        ];
    }
}
