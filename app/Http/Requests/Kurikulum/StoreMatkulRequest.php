<?php

namespace App\Http\Requests\Kurikulum;

use App\Models\MataKuliah;
use Illuminate\Foundation\Http\FormRequest;

class StoreMatkulRequest extends FormRequest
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
            'id_mk' => 'required',
            'smt' => 'required|integer',
            'a_wajib' => 'nullable',
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'id_mk.required' => 'Mata Kuliah tidak valid',
            'smt.required' => 'Semester harus diisi'
        ];
    }

    public function getData()
    {
        $matkul = MataKuliah::where('id_mk', $this->id_mk)->first();

        return collect($this->validated())
            ->merge([
                'sks_mk' => $matkul->sks_mk,
                'sks_tm' => $matkul->sks_tm,
                'sks_prak' => $matkul->sks_prak,
                'sks_prak_lap' => $matkul->sks_prak_lap,
                'sks_sim' => $matkul->sks_sim,
                'soft_delete' => 0
            ])
            ->toArray();
    }
}
