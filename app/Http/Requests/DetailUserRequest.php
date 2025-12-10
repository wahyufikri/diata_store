<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DetailUserRequest extends FormRequest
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
        $rules = [
            'role' => 'required|in:admin,kasir,spv',
            'nama_lengkap' => 'required|string|max:50',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_telp' => 'required|string|max:15',
            'alamat' => 'required|string|max:255',
        ];

        if ($this->isMethod('post')) {
            // Untuk CREATE - user_id harus unique
            $rules['user_id'] = 'required|exists:users,id|unique:detail_users,user_id';
        } else {
            // Untuk UPDATE - user_id harus unique kecuali untuk record yang sedang diedit
            // Route::resource menggunakan nama singular: detail_user
            $detailUserId = $this->route('detail_user');
            $rules['user_id'] = 'required|exists:users,id|unique:detail_users,user_id,' . $detailUserId . ',id_detail';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'user_id.required' => 'User ID wajib diisi.',
            'user_id.exists' => 'User ID tidak ditemukan.',
            'user_id.unique' => 'User ini sudah memiliki detail user. Silakan pilih user lain atau edit data yang sudah ada.',
            'role.required' => 'Role wajib diisi.',
            'role.in' => 'Role harus salah satu dari: Admin, Kasir, atau Supervisor.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.max' => 'Nama lengkap maksimal 50 karakter.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi.',
            'jenis_kelamin.in' => 'Jenis kelamin harus Laki-laki atau Perempuan.',
            'no_telp.required' => 'Nomor telepon wajib diisi.',
            'no_telp.max' => 'Nomor telepon maksimal 15 karakter.',
            'alamat.required' => 'Alamat wajib diisi.',
            'alamat.max' => 'Alamat maksimal 255 karakter.',
        ];
    }
}
