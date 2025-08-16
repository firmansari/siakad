<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePengajaranRequest extends FormRequest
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
            'id_reg_ptk' => 'required',
            'sks_subst_tot' => 'required|integer',
            'jml_tm_renc' => 'required|integer',
            'jml_tm_real' => 'integer'
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'id_reg_ptk.required' => 'ID REG PTK harus diisi',
            'sks_subst_tot.required' => 'SKS harus diisi',
            'jml_tm_renc.required' => 'Jumlah Rencana Tatap Muka harus diisi',
            'jml_tm_real.integer' => 'Jumlah Realisasi Tatap Muka harus integer'
        ];
    }

    public function getData()
    {
        return collect($this->validated())
            ->merge([
                'id_katgiat' => '110100',
                'id_jns_eval' => '1',
                'soft_delete' => 0,
                'last_update' => now()
            ])
            ->toArray();
    }
}
