<?php

namespace App\Http\Requests\Mahasiswa;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBiodataRequest extends FormRequest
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
            // 'nim' => ['required', 'max:15'],
            'nisn' => 'nullable|max:10',
            'nik' => 'required|max:16',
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
            'ds_kel' => 'required|string|max:50',
            'kode_pos' => 'nullable|string:max:5',
            'id_stt_tmp_tinggal' => 'nullable|max:3',
            'id_alat_transport' => 'nullable|integer',
            'telepon_rumah' => 'nullable|max:20',
            'kode_lokasi' => 'required|max:1',
            'id_wilayah' => 'required|max:8',
            'biaya_masuk_kuliah' => 'required|integer'
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'nim.required' => 'Nomor Induk Mahasiswa harus diisi',
            'nik.required' => 'NIK harus diisi',
            'nm_mhs.required' => 'Nama Mahasiswa harus diisi',
            'tmp_lahir.required' => 'Tempat Lahir harus diisi',
            'tgl_lahir.required' => 'Tanggal Lahir harus diis',
            'id_kelamin.required' => 'Jenis Kelamin harus diisi',
            'no_hp.required' => 'No Hp harus diisi',
            'email.required' => 'Email harus diisi',
            'id_agama.required' => 'Agama harus diisi',
            'kwn.required' => 'Kewarganegaraan harus diisi',
            'id_stt_nikah.required' => 'Status Pribadi harus diisi',
            'kode_lokasi.required' => 'Lokasi harus diisi',
            'id_wilayah.required' => 'Kecamatan harus diisi',
            'biaya_masuk_kuliah.required' => 'Biaya Kuliah Masuk harus diisi',
            'id_biaya_studi.required' => 'Biaya Studi harus diisi',
            'ds_kel.required' => 'Desa / Kelurahan harus diisi',
        ];
    }

    public function getBiodataPayload()
    {
        return collect($this->safe()->except(['nim']))->toArray();
    }
}
