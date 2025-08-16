<?php

namespace App\Http\Requests\AktivitasMhs;

use Illuminate\Foundation\Http\FormRequest;

class StorePesertaRequest extends FormRequest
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
            'id_pd' => 'required',
            'jns_peran_mhs' => 'required'
        ];
    }

    public function getData()
    {
        return collect($this->safe()->except(['id_pd']))
            ->merge([
                'soft_delete' => 0,
                'last_update' => date('Y-m-d H:i:s')
            ])
            ->toArray();
    }
}
