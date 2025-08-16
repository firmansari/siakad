<?php

namespace App\Http\Requests\Nilai;

use Illuminate\Foundation\Http\FormRequest;

class MassUpdateRequest extends FormRequest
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
            'id_sms' => 'required',
            'id_smt' => 'required',
            'id_mk' => 'required',
            'mhs' => 'required|array',
            'bobot' => 'required|array',
            'nilai' => 'required|array',
            'komponen' => 'required|array',
            'nilai_cp_1' => 'required|array',
            'nilai_cp_2' => 'required|array',
            'nilai_cp_3' => 'required|array',
            'nilai_cp_4' => 'required|array',
        ];
    }

    public function getData()
    {
        return collect($this->validated())
            ->merge([
            ])
            ->toArray();
    }
}
