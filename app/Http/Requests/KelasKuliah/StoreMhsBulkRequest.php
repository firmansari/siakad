<?php

namespace App\Http\Requests\KelasKuliah;

use Illuminate\Foundation\Http\FormRequest;

class StoreMhsBulkRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'id_pd' => 'required'
        ];

        return $rules;
    }

    public function getData()
    {
        return collect($this->safe())
            ->merge([
                'asal_data' => 9,
                'last_update' => now(),
                'soft_delete' => 0,
                'id_updater' => auth()->user()->id,
                'last_sync' => null,
                'csf' => 0
            ])
            ->toArray();
    }
}
