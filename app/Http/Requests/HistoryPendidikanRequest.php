<?php

namespace App\Http\Requests;

use App\Models\Semester;
use Illuminate\Foundation\Http\FormRequest;

class HistoryPendidikanRequest extends FormRequest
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
            'tgl_masuk_sp' => 'required|date',
            'id_pd' => 'nullable|array',
            'id_pd.*' => 'required',
            'id_jns_daftar' => 'nullable|array',
            'id_jalur_masuk' => 'nullable|array',
            'id_sms' => 'nullable|array',
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'tgl_masuk_sp.required' => 'Tanggal Pendaftaran harus diisi',
            'id_pd.*.required' => 'Mahasiswa harus dipilih',
        ];
    }

    public function getData()
    {
        $semesterAktif = Semester::aktif()->first();

        return collect($this->validated())
            ->merge([
                'id_sp' => config('services.gicilab.id_sp'),
                'mulai_smt' => $semesterAktif->id_semester,
                'thn_masuk' => $semesterAktif->tahun,
                'thn_angkatan' => $semesterAktif->tahun,
            ])
            ->toArray();
    }
}
