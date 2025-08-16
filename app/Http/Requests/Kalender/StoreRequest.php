<?php

namespace App\Http\Requests\Kalender;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Auth::user()->can('data.kalender.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [
            'thn_ajar' => 'required',
            'keterangan' => 'required',
            'start' => 'required',
            'end' => 'required',
            'color' => 'nullable',
        ];

        return $rules;
    }

    public function getData()
    {
        return collect($this->validated())
            ->merge([
                'semester' => '',
                'term' => 0,
                'waktu' => '',
                'urutan' => 0,
                'mulai' => date('Y-m-d', strtotime($this->start)),
                'selesai' => date('Y-m-d', strtotime($this->end .' -1 day'))
            ])
            ->toArray();
    }
}
