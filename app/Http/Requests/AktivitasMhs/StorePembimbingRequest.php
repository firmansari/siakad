<?php

namespace App\Http\Requests\AktivitasMhs;

use Illuminate\Foundation\Http\FormRequest;

class StorePembimbingRequest extends FormRequest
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
            'id_akt_mhs' => 'required',
            'id_sdm' => 'required',
            'urutan_promotor' => 'required|integer',
            'id_katgiat' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'id_sdm.required' => 'Dosen harus dipilih',
            'urutan_promotor.required' => 'Pembimbing Ke harus diisi',
            'id_katgiat.required' => 'Kategori Kegiatan harus diisi'
        ];
    }

    public function getData()
    {
        return collect($this->safe()->except('id_sdm'))
            ->merge([
                'soft_delete' => 0,
                'a_klaim_bkd' => 0,
                'a_klaim_pak' => 0,
                'last_update' => date('Y-m-d H:i:s')
            ])
            ->toArray();
    }
}
