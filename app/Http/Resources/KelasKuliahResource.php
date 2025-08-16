<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KelasKuliahResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id_kls' => $this->id_kls,
            'nm_kls' => $this->nm_kls,
            'sks_mk' => $this->sks_mk,
            'tgl_mulai_koas' => $this->tgl_mulai_koas ? $this->tgl_mulai_koas->format('Y-m-d') : '',
            'tgl_selesai_koas' => $this->tgl_selesai_koas ? $this->tgl_selesai_koas->format('Y-m-d') : '',
            'id_mk' => $this->id_mk,
            'kode_lokasi' => $this->kode_lokasi,
            'lingkup' => $this->lingkup,
            'mode' => $this->mode,
            'kode_mk' => $this->matkul->kode_mk,
            'nm_mk' => $this->matkul->nm_mk,
        ];
    }
}
