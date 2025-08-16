<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeleteHistoryPendidikanRequest extends FormRequest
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
            'id_pd' => 'nullable|array',
            'id_pd.*' => 'required'
        ];

        return $rules;
    }

    public function getData()
    {
        return collect($this->validated())
            ->toArray();
    }
}
