<?php

namespace App\Http\Requests\KelasKuliah;

use App\Models\MataKuliah;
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
        return auth()->user()->can('data.kelaskuliah.create');;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'id_smt' => 'required',
            'id_kurikulum_sp' => 'required',
            'kode_lokasi' => 'required',
            'id_sms' => 'required',
            'id_mk' => 'required',
            'nm_kls' => 'required',
            'thn_angkatan' => 'required',
            'bahasan_case' => 'nullable',
            'tgl_mulai_koas' => 'required',
            'tgl_selesai_koas' => 'required',
            'lingkup' => 'required',
            'mode' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'id_smt.required' => 'Semester harus diisi',
            'kode_lokasi.required' => 'Lokasi Kampus harus dipilih',
            'id_sms.required' => 'Program Studi harus dipilih',
            'id_kurikulum_sp.required' => 'Kurikulum harus dipilih',
            'id_mk.required' => 'Mata Kuliah harus dipilih',
            'nm_kls.required' => 'Nama Kelas harus diisi',
            'tgl_mulai_koas.required' => 'Tgl Mulai Efektif harus diisi',
            'tgl_selesai_koas.required' => 'Tgl Selesai Efektif harus diisi',
            'lingkup.required' => 'Lingkup harus dipilih',
            'mode.required' => 'Mode Kuliah harus dipilih'
        ];
    }

    public function getData()
    {
        $mataKuliah = MataKuliah::where('id_mk', $this->id_mk)->first();

        return collect($this->validated())
            ->merge([
                'sks_mk' => $mataKuliah->sks_mk,
                'sks_tm' => $mataKuliah->sks_tm,
                'sks_prak' => $mataKuliah->sks_prak,
                'sks_prak_lap' => $mataKuliah->sks_prak_lap,
                'sks_sim' => $mataKuliah->sks_sim,
                'soft_delete' => 0
            ])
            ->toArray();
    }
}
