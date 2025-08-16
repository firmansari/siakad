<?php

namespace App\Http\Requests\Dosen;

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
        return auth()->user()->can('data.dosen.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'nidn' => 'required',
            'nik' => 'required',
            'nm_sdm' => 'required',
            'tmpt_lahir' => 'required',
            'tgl_lahir' => 'required',
            'nm_ibu_kandung' => 'nullable',
            'jk' => 'required',
            'id_agama' => 'required',
            'jln' => 'nullable',
            'rt' => 'nullable',
            'rw' => 'nullable',
            'nm_dsn' => 'nullable',
            'ds_kel' => 'nullable',
            'kode_pos' => 'nullable',
            'no_tel_rmh' => 'nullable',
            'no_hp' => 'nullable',
            'email' => 'nullable',
            'id_stt_kerja' => 'required',
            'id_stat_aktif' => 'required',
            'nip' => 'nullable',
        ];
    }

    public function getData()
    {
        return collect($this->validated())
            ->merge([
                'id_jns_sdm' => 12,
                'soft_delete' => 0,
                'stat_kawin' => 0,
                'kewarganegaraan' => 'ID',
                'id_wil' => '',
                'id_pekerjaan_suami_istri' => 0,
                'id_sumber_gaji' => 0,
                'id_lemb_angkat' => 0,
                'mampu_handle_kk' => 0,
                'id_updater' => 0,
            ])
            ->toArray();
    }
}
