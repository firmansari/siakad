<?php

namespace App\Http\Requests\SkalaNilai;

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
        return auth()->user()->can('data.skalanilai.update');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [
            'id_sms' => 'required',
            'nilai_huruf' => 'required|max:3',
            'nilai_indeks' => 'required',
            'bobot_nilai_min' => 'required',
            'bobot_nilai_maks' => 'required',
            'tgl_mulai_efektif' => 'required',
            'tgl_akhir_efektif' => 'nullable'
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'id_sms.required' => 'Program Studi harus dipilih',
            'nilai_huruf.required' => 'Nilai Huruf harus diisi',
            'nilai_indeks.required' => 'Nilai Index harus diisi',
            'bobot_nilai_min.required' => 'Bobot Nilai Minimum harus diisi',
            'bobot_nilai_maks.required' => 'Bobot Nilai Maksimal harus diisi',
            'tgl_mulai_efektif.required' => 'Tanggal Mulai Efektif harus diisi'
        ];
    }

    public function getData()
    {
        return collect($this->validated())
            ->merge([
                'soft_delete' => 0
            ])
            ->toArray();
    }
}
