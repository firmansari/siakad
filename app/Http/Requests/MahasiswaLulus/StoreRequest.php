<?php

namespace App\Http\Requests\MahasiswaLulus;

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
            'nim' => 'required',
            'id_jns_keluar' => 'required',
            'tgl_keluar' => 'required',
            'periode_keluar' => 'required',
            'ket' => 'nullable|string',
            'tgl_sk_yudisium' => 'nullable',
            'ipk' => 'nullable',
            'no_seri_ijazah' => 'nullable',
        ];
    }

    public function getData()
    {
        return collect($this->except(['nim']))
            ->merge([])
            ->toArray();
    }
}
