<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePengajaranRequest extends FormRequest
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
        $rules = [
            'jml_tm_renc' => 'required|integer',
            'jml_tm_real' => 'required|integer',
        ];

        return $rules;
    }

    public function getData()
    {
        return collect($this->validated())
            ->merge([
                'last_update' => now()
            ])
            ->toArray();
    }
}
