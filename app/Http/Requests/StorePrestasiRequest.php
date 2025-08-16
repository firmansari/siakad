<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StorePrestasiRequest extends FormRequest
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
            'id_jns_prestasi' => 'required',
            'id_tkt_prestasi' => 'required',
            'nm_prestasi' => 'required|max:160',
            'thn_prestasi' => 'required|max:4',
            'penyelenggara' => 'required|max:100',
            'peringkat' => 'required'
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'id_jns_prestasi.required' => 'Jenis Prestasi harus dipilih',
            'id_tkt_prestasi.required' => 'Tingkat Prestasi harus dipilih',
            'nm_prestasi.required' => 'Nama Prestasi harus diisi',
            'nm_prestasi.max' => 'Nama Prestasi maksimal 160 karakter',
            'thn_prestasi.required' => 'Tahun Prestasi harus diisi',
            'thn_prestasi.max' => 'Tahun Prestasi maksimal 4 karakter',
            'penyelenggara.required' => 'Penyelenggara harus diisi',
            'penyelenggara.max' => 'Penyelenggara maksimal 100 karakter',
            'peringkat.required' => 'Peringkat harus diisi'
        ];
    }

    public function getData()
    {
        return collect($this->validated())
            ->merge([
                'id_prestasi' => Str::uuid()->toString(),
                'id_sp' => config('services.gicilab.id_sp'),
                'asal_data' => 9,
                'last_update' => now(),
                'soft_delete' => 0,
            ])
            ->toArray();
    }
}
