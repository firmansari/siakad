<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TugasDosenRequest extends FormRequest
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
            'id_thn_ajaran' => 'required',
            'no_srt_tgs' => 'required',
            'tgl_srt_tgs' => 'nullable',
            'tmt_srt_tgs' => 'nullable',
            'id_sdm' => 'required',
            'id_sms' => 'required',
            'a_sp_homebase' => 'nullable'
        ];
    }

    public function messages()
    {
        return [
            'id_thn_ajaran.required' => 'Tahun Ajaran harus diisi',
            'no_srt_tgs.required' => 'No SK harus diisi',
            'id_sdm.required' => 'Dosen harus dipilih'
        ];
    }
}
