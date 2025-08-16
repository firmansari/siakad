<?php

namespace App\Http\Requests\Mahasiswa;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrangTuaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->user()->can('data.mhs.update');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [
            'nm_ayah' => ['nullable', 'string','max:60'],
            'tgl_lahir_ayah' => ['nullable'],
            'id_jenjang_pendidikan_ayah' => ['nullable','integer'],
            'id_pekerjaan_ayah' => ['nullable','integer'],
            'id_penghasilan_ayah' => ['nullable','integer'],
            'nm_ibu_kandung' => ['required', 'string','max:60'],
            'tgl_lahir_ibu' => ['nullable'],
            'id_jenjang_pendidikan_ibu' => ['nullable','integer'],
            'id_pekerjaan_ibu' => ['nullable','integer'],
            'id_penghasilan_ibu' => ['nullable','integer'],
            'nm_wali' => ['nullable', 'string','max:60'],
            'tgl_lahir_wali' => ['nullable'],
            'id_jenjang_pendidikan_wali' => ['nullable','integer'],
            'id_pekerjaan_wali' => ['nullable','integer'],
            'id_penghasilan_wali' => ['nullable','integer'],
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'nm_ayah.max' => 'Nama Ayah maksimal 60 karakter',
            'nm_ibu_kandung.required' => 'Nama Ibu Kandung harus diisi',
            'nm_ibu_kandung.max' => 'Nama Ibu Kandung maksimal 60 karakter'
        ];
    }

    public function getOrangTuaPayload()
    {
        return collect($this->validated())->toArray();
    }
}
