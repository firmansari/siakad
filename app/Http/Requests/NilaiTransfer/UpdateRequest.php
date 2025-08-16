<?php

namespace App\Http\Requests\NilaiTransfer;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true; // TODO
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
            'sks_asal' => 'required',
            'nilai_huruf_asal' => 'required',
            'id_mk' => 'required',
            'nilai_huruf_asal' => 'required',
            'nilai_angka_diakui' => 'required',
        ];
    }

    public function getData()
    {
        return collect($this->validated())
            ->merge([

            ])
            ->toArray();
    }
}
