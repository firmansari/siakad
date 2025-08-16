<?php

namespace App\Http\Requests\Pejabat;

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
            'tipe' => 'required',
            'nama' => 'required',
            'kd_prodi' => 'nullable',
            'tanggal_mulai' => 'required',
            'tanggal_selesai' => 'required',
            'ttd_image' => 'nullable',
        ];
    }

    public function getData()
    {
        return collect($this->validated())
            ->merge([])
            ->toArray();
    }
}
