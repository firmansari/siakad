<?php

namespace App\Http\Requests\Mahasiswa;

use Illuminate\Foundation\Http\FormRequest;

class StoreKrsRequest extends FormRequest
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
            'kelas' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'kelas.required' => 'Silahkan pilih mata kuliah'
        ];
    }

    public function getData()
    {
        return collect($this->validated())
            ->merge([])
            ->toArray();
    }
}
