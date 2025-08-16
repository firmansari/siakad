<?php

namespace App\Http\Requests;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\SatuanPendidikan;
use App\Models\Semester;
use Illuminate\Foundation\Http\FormRequest;

class StoreHistoryPendidikanRequest extends FormRequest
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
            'id_jns_daftar' => 'required|integer',
            'id_jalur_masuk' => 'required|integer',
            'tgl_masuk_sp' => 'required',
            'id_pembiayaan' => 'required|integer',
            'sks_diakui' => 'nullable|integer',
            'id_sms' => 'required',
            'id_sp_asal' => 'nullable',
            'id_sms_asal' => 'nullable',
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'id_jns_daftar.required' => 'Jenis Pendaftaran harus dipilih',
            'id_jalur_masuk.required' => 'Jalur Pendaftaran harus dipilih',
            'tgl_masuk_sp.required' => 'Tanggal masuk harus diisi',
            'id_pembiayaan.required' => 'Pembiayaan Awal harus dipilih',
            'id_sms.required' => 'Program Studi harus dipilih',
        ];
    }

    public function getData()
    {
        $id_pt_asal = '';
        $nm_pt_asal = '';
        $nm_prodi_asal = '';
        $id_prodi_asal = '';

        $semesterAktif = Semester::aktif()->first();
        
        $satuanPendidikan = SatuanPendidikan::where('id_sp', $this->id_sp_asal)->first();
        if ($satuanPendidikan) {
            $id_pt_asal = $satuanPendidikan->id_sp;
            $nm_pt_asal = $satuanPendidikan->nm_lemb;
        }
        
        $prodiAsal = Prodi::where('id_sms', $this->id_sms_asal)->first();
        if ($prodiAsal) {
            $nm_prodi_asal = $prodiAsal->nm_lemb;
            $id_prodi_asal = $prodiAsal->id_sms;
        }
        $prodi = Prodi::where('id_sms', $this->id_sms)->first();

        return collect($this->validated())
            ->merge([
                'id_sp' => config('services.gicilab.id_sp'),
                'mulai_smt' => $semesterAktif->id_semester,
                'thn_masuk' => $semesterAktif->tahun,
                'thn_angkatan' => $semesterAktif->tahun,
                'id_pt_asal' => $id_pt_asal,
                'nm_pt_asal' => $nm_pt_asal,
                'nm_prodi_asal' => $nm_prodi_asal,
                'id_prodi_asal' => $id_prodi_asal,
                'kd_prodi' => $prodi->kode_prodi,
            ])
            ->toArray();
    }
}
