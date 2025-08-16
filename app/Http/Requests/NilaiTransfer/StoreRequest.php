<?php

namespace App\Http\Requests\NilaiTransfer;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
        return [
            'kode_mk_asal' => 'required',
            'nm_mk_asal' => 'required',
            'sks_asal' => 'required|integer',
            'sks_diakui' => 'required|integer',
            'nilai_huruf_asal' => 'required',
            'id_mk' => 'required',
            'nilai_huruf_diakui' => 'required',
            'nilai_angka_diakui' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'kode_mk_asal.required' => 'Kode MK Asal harus diisi',
        ];
    }

    public function getData()
    {
        return collect($this->validated())
            ->merge([
                'soft_delete' => 0,
            ])
            ->toArray();
    }
}
