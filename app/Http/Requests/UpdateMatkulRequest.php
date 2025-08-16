<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Prodi;

class UpdateMatkulRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->user()->can('data.matkul.update');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [
            'kode_mk' => 'required',
            'nm_mk' => 'required',
            'id_sms' => 'required',
            'jns_mk' => 'required',
            'kel_mk' => 'nullable|string',
            'sks_mk' => 'required|integer',
            'sks_tm' => 'nullable|integer',
            'sks_prak' => 'nullable|integer',
            'sks_prak_lap' => 'nullable|integer',
            'sks_sim' => 'nullable|integer',
            'metode_pelaksanaan_kuliah' => 'nullable|string',
            'a_sap' => 'nullable',
            'a_silabus' => 'nullable',
            'a_bahan_ajar' => 'nullable',
            'acara_prak' => 'nullable',
            'a_diktat' => 'nullable',
            'tgl_mulai_efektif' => 'nullable',
            'tgl_akhir_efektif' => 'nullable',
        ];

        return $rules;
    }

    public function getData()
    {
        $prodi = Prodi::where('id_sms', $this->id_sms)->first();
        
        return collect($this->validated())
            ->merge([
                'id_jenj_didik' => $prodi->id_jenj_didik,
                'soft_delete' => 0,
            ])
            ->toArray();
    }
}
