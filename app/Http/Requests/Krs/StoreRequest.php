<?php

namespace App\Http\Requests\Krs;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true; // TODO : sesuaikan dengan jadwal pengisian krs
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'kls' => 'required|array'
        ];
    }

    public function messages()
    {
        return [
            'kls.required' => 'Mata Kuliah harus dipilih'
        ];
    }

    public function getData()
    {
        return collect($this->validated())
            ->merge([])
            ->toArray();
    }
}
