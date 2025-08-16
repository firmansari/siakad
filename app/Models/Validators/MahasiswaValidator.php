<?php

namespace App\Models\Validators;

use App\Models\Mahasiswa;
use Illuminate\Validation\Rule;

class MahasiswaValidator
{
    public function validate(Mahasiswa $mhs, array $attributes): array
    {
        return validator($attributes, [
            'demo' => 'required',
            'nim' => ['required', 'max:15'],
            'nisn' => 'nullable|max:10',
            'nik' => 'nullable|max:16',
            'nm_mhs' => 'required|max:150',
            'tmp_lahir' => 'required|max:20',
            'tgl_lahir' => 'required|date',
            'id_kelamin' => ['required', 'max:1', Rule::in(['L', 'P'])],
            'no_hp' => 'required|max:20',
            'email' => 'required|max:50',
            'anak_ke' => 'nullable|integer',
            'anak_dari' => 'nullable|integer',
            'id_agama' => 'required|max:20',
            'kwn' => 'required',
            'id_stt_nikah' => 'required|max:3',
            'olahraga' => 'nullable|string',
            'olahraga_stt' => 'nullable|max:2',
            'kesenian' => 'nullable|string',
            'kesenian_stt' => 'nullable|max:2',
            'id_biaya_studi' => 'required',
            'a_terima_kps' => 'nullable|integer',
            'no_kps' => 'nullable|string|max:40',
            'jln' => 'nullable|string|max:80',
            'rt' => 'nullable|integer',
            'rw' => 'nullable|integer',
            'nm_dsn' => 'nullable|string|max:50',
            'ds_kel' => 'nullable|string|max:50',
            'kode_pos' => 'nullable|string:max:5',
            'id_stt_tmp_tinggal' => 'nullable|max:3',
            'id_alat_transport' => 'nullable|integer',
            'telepon_rumah' => 'nullable|max:20',
            'kode_lokasi' => 'required|max:1',
            'id_wilayah' => 'required|max:8',
            'biaya_masuk_kuliah' => 'required|integer'
        ])->validate();
    }
}