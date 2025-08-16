<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserAdminRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [
            'name' => 'required',
            'email' => 'required|unique:gici_users,email',
            'lokasi' => 'required',
            'roles' => 'required',
            'username' => 'required|unique:gici_users,username',
            'dob' => 'nullable',
            'prodis' => 'nullable|array'
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'name.required' => 'Nama Lengkap harus diisi',
            'email.required' => 'Email harus diisi',
            'email.unique' => 'Email sudah digunakan, silahkan gunakan email lain',
            'lokasi.required' => 'Lokasi Kampus harus diisi',
            'roles.required' => 'Grup Pengguna harus diisi',
            'username.required' => 'Username harus diisi',
            'username.unique' => 'Username sudah digunakan, silahkan gunakan username lain'
        ];
    }

    public function getData()
    {
        return collect($this->safe()->except(['roles', 'prodis']))
            ->merge([
                'password' => bcrypt($this->username),
                'user_type' => 'admin'
            ])
            ->toArray();
    }
}
