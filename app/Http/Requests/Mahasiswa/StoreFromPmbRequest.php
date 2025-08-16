<?php

namespace App\Http\Requests\Mahasiswa;

use App\Models\Semester;
use Illuminate\Foundation\Http\FormRequest;

class StoreFromPmbRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->user()->can('data.mhs.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'tgl_masuk_sp' => 'required|date',
            'nim' => 'nullable|array',
            'nim.*' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'tgl_masuk_sp.required' => 'Tanggal pendaftaran harus diisi',
            'nim.*.required' => 'Mahasiswa harus dipilih'
        ];
    }

    public function getData()
    {
        $semester = Semester::aktif()->first();

        return collect($this->validated())
            ->merge([
                'id_sp' => config('services.gicilab.id_sp'),
                'mulai_smt' => $semester->id_semester,
                'thn_masuk' => $semester->tahun,
                'thn_angkatan' => $semester->tahun,
            ])
            ->toArray();
    }
}
