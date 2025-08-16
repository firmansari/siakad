<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserAdminRequest extends FormRequest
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
            'name' => 'required',
            'email' => [
                'required',
                Rule::unique('gici_users', 'email')->ignore($this->user->id),
            ],
            'roles' => 'required|array',
            'lokasi' => 'required',
            'dob' => 'nullable',
            'prodis' => 'nullable|array'
        ];

        return $rules;
    }

    public function getData()
    {
        return collect($this->safe()->except(['roles', 'prodis']))
            ->merge([])
            ->toArray();
    }
}
