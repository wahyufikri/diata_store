<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserDetailRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name_lengkap' => 'required|string|max:50',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_telp' => 'nullable|string|max:15',
            'alamat' => 'required|string|max:255',
        ];
    }

    public function messages()
    {
        return [
          'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
          'jenis_kelamin.required' => 'Jenis kelamin wajib diisi.',
          'no_telp.max' => 'Nomor telepon maksimal 15 karakter.',
          'no_telp.required' => 'Nomor telepon wajib diisi.',
          'alamat.required' => 'Alamat wajib diisi.',
        ];
    }
}
