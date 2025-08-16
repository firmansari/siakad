<?php

namespace App\Http\Requests\DosenPa;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Auth::user()->can('data.dosenpa.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'no_srt_tgs' => 'required',
            'id_sdm' => 'required',
            'tgl_srt_tgs' => 'required',
            'tmt_srt_tgs' => 'required',
            'id_sms' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'no_srt_tgs.required' => 'No SK wajib diisi',
            'id_sdm.required' => 'Dosen harus dipilih',
            'tgl_srt_tgs' => 'Tanggal Surat Tugas wajib diisi',
            'tmt_srt_tgs' => 'TMT Surat Tugas wajib diisi',
            'id_sms' => 'Prodi harus dipilih'
        ];
    }

    public function getData()
    {
        return collect($this->validated())
            ->merge([
                'id_ikatan_kerja' => 'A',
                'id_stat_pegawai' => 99,
                'id_sp' => config('services.gicilab.id_sp'),
                'soft_delete' => 0,
                'id_updater' => 0,
            ])
            ->toArray();
    }
}
