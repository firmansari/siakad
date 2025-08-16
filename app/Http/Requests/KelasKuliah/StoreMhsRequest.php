<?php

namespace App\Http\Requests\KelasKuliah;

use App\Models\HistoryPendidikan;
use Illuminate\Foundation\Http\FormRequest;

class StoreMhsRequest extends FormRequest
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
            'id_pd' => 'required'
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'id_pd.required' => 'Mahasiswa harus dipilih'
        ];
    }

    public function getData()
    {
        $historyPendidikan = HistoryPendidikan::where('soft_delete', 0)
            ->where('id_pd', $this->id_pd)->first();

        return collect($this->safe()->except('id_pd'))
            ->merge([
                'id_reg_pd' => $historyPendidikan->id_reg_pd,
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
