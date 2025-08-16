<?php

namespace App\Http\Requests\Mahasiswa;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSekolahRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->user()->can('data.mhs.update');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [
            'slta_nama' => [
                'nullable',
                'string',
                'max:50'
            ],
            'slta_alamat' => [
                'nullable',
                'string'
            ],
            'slta_jenis' => [
                'nullable',
                'string',
                'max:3'
            ],
            'slta_jurusan' => [
                'nullable',
                'string',
                'max:50'
            ]
        ];

        return $rules;
    }

    public function getData()
    {
        $data = $this->validated();
        
        return collect($data)->toArray();
    }
}
