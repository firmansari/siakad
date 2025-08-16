<?php

namespace App\Http\Requests\JadwalKuliah;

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
        return Auth::user()->can('data.jadwal_kuliah.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [
            'kode_lokasi' => 'required',
            'id_sms' => 'required',
            'id_smt' => 'required',
            'id_kls' => 'required',
            'id_ruang' => 'required',
            'hari' => 'required',
            'jamke' => 'required',
            'mulai' => 'required',
            'akhir' => 'required',
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'kode_lokasi.required' => 'Lokasi harus dipilih',
            'id_sms.required' => 'Program Studi harus dipilih',
            'id_smt.required' => 'Semester harus dipilih',
            'id_kls.required' => 'Kelas Kuliah harus dipilih',
            'id_ruang.required' => 'Ruang Kuliah harus dipilih',
            'hari.required' => 'Hari harus dipilih',
            'jamke.required' => 'Jam Ke harus dipilih',
            'mulai.required' => 'Dari Jam harus diisi',
            'akhir.required' => 'Sampai Jam harus diisi',
        ];
    }

    public function getData()
    {
        return collect($this->validated())
            ->merge([
                'dchange' => now(),
                'uchange' => auth()->user()->id
            ])
            ->toArray();
    }
}
