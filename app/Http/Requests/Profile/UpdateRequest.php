<?php

namespace App\Http\Requests\Profile;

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
            'name' => 'required',
            'avatar' => 'nullable|file|mimes:png,jpeg,jpg|max:2048'
        ];
    }

    public function getData()
    {
        return collect($this->safe()->except(['avatar']))
            ->merge([
            ])
            ->toArray();
    }
}
