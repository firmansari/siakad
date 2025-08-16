<?php

namespace App\Http\Requests\AktivitasMhs;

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
            'id_sms' => 'required',
            'id_jns_akt_mhs' => 'required',
            'judul_akt_mhs' => 'required',
            'lokasi_kegiatan' => 'nullable|string',
            'sk_tugas' => 'nullable',
            'tgl_sk_tugas' => 'nullable',
            'a_komunal' => 'required',
            'ket_akt' => 'nullable'
        ];
    }

    public function messages()
    {
        return [
            'id_sms.required' => 'Program Studi harus diisi',
            'id_jns_akt_mhs.required' => 'Jenis Aktivitas Mahasiswa',
            'judul_akt_mhs.required' => 'Judul harus diisi',
            'a_komunal.required' => 'Jenis Anggota harus dipilih'
        ];
    }

    public function getData()
    {
        return collect($this->safe()->except(['id_smt']))
            ->merge([
                'soft_delete' => 0,
                'is_ambildata' => 0,
            ])
            ->toArray();
    }
}
