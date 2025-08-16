<?php

namespace App\Http\Requests\Kurikulum;

use App\Models\Prodi;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->user()->can('data.kurikulum.update');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [
            'nm_kurikulum_sp' => 'required|max:60',
            'id_sms' => 'required',
            'id_smt' => 'required',
            'jml_sks_wajib' => 'required',
            'jml_sks_pilihan' => 'required',
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'nm_kurikulum_sp.required' => 'Nama Kurikulum harus diisi',
            'id_sms.required' => 'Program Studi harus dipilih',
            'id_smt.required' => 'Mulai Berlaku harus dipilih',
            'jml_sks_wajib.required' => 'Jumlah SKS Wajib harus diisi',
            'jml_sks_pilihan.required' => 'Jumlah SKS Pilihan harus diisi',
        ];
    }

    public function getData()
    {
        $prodi = Prodi::where('id_sms', $this->id_sms)->first();

        return collect($this->validated())
            ->merge([
                'jml_sks_lulus' => $this->jml_sks_wajib + $this->jml_sks_pilihan,
                'id_jenj_didik' => $prodi->id_jenj_didik,
                'jml_sem_normal' => 0,
                'soft_delete' => 0,
            ])
            ->toArray();
    }
}
