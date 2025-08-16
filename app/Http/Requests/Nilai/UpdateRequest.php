<?php

namespace App\Http\Requests\Nilai;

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
        return auth()->user()->can('data.nilai.update');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'id_reg_pd' => 'required',
            'id_sms' => 'required',
            'id_smt' => 'required',
            'id_mk' => 'required',
            'bobot' => 'required|array',
            'nilai' => 'required|array',
            'komponen' => 'required|array',
            'nilai_cp_1' => 'required',
            'nilai_cp_2' => 'required',
            'nilai_cp_3' => 'required',
            'nilai_cp_4' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'nilai.required' => 'Nilai harus diiisi',
            'nilai_cp_1.required' => 'Nilai Sikap harus diisi',
            'nilai_cp_2.required' => 'Nilai Pengetahuan harus diisi',
            'nilai_cp_3.required' => 'Nilai Keterampilan Umum harus diisi',
            'nilai_cp_4.required' => 'Nilai Keterampilan Khusus harus diisi',
        ];
    }

    public function getData()
    {
        return collect($this->safe())
            ->merge([
            ])
            ->toArray();
    }
}
