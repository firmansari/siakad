<?php

namespace App\Http\Requests\KomponenNilai;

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
        return auth()->user()->can('data.kompnilai.update');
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
            'tahun' => 'required',
            'bobot' => 'required|array',
            'kode' => 'nullable|array'
        ];

        return $rules;
    }

    public function getData()
    {
        return collect($this->validated())
            ->merge([
            ])
            ->toArray();
    }
}
