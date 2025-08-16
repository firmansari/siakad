<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AktivitasMahasiswaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $tglSkTugas = '';
        if ($this->tgl_sk_tugas) {
            $tglSkTugas = $this->tgl_sk_tugas->format('d-m-Y');
            if ($tglSkTugas == '01-01-1970') {
                $tglSkTugas = '';
            }
        }
        return [
            'id' => $this->id_akt_mhs,
            'DT_RowId' => 'row_'.$this->id_akt_mhs,
            'judul_akt_mhs' => $this->judul_akt_mhs,
            'prodi' => $this->prodi->jenjang .' '. $this->prodi->nm_lemb,
            'id_smt' => $this->id_smt,
            'nm_smt' => $this->semester->nm_smt,
            'lokasi_kegiatan' => $this->lokasi_kegiatan,
            'sk_tugas' => $this->sk_tugas,
            'tgl_sk_tugas' => $tglSkTugas,
            'a_komunal' => $this->a_komunal,
            'id_jns_akt_mhs' => $this->id_jns_akt_mhs,
            'nm_jns_akt_mhs' => $this->jenis->nm_jns_akt_mhs,
            'lokasi_kegiatan' => $this->lokasi_kegiatan,
            'ket_akt' => $this->ket_akt,
        ];
    }
}
