<?php

namespace App\Services;

use App\Models\HistoryPendidikan;
use App\Models\NilaiTransfer;
use Illuminate\Support\Collection;

class NilaiTransferService
{
    public function getDataByMhs($id_pd)
    {
        $historyPendidikan = HistoryPendidikan::where('id_pd', $id_pd)->first();

        $datas = NilaiTransfer::with(['matkul'])
            ->where('id_reg_pd', $historyPendidikan->id_reg_pd)
            ->where('soft_delete', 0)
            ->get();

        $items = new Collection();
        foreach($datas as $row) {
            $items->push([
                'DT_RowId' => 'row_'.$row->id_ekuivalensi,
                'id_ekuivalensi' => $row->id_ekuivalensi,
                'kode_mk_asal' => $row->kode_mk_asal,
                'nm_mk_asal' => $row->nm_mk_asal,
                'sks_asal' => $row->sks_asal,
                'nilai_huruf_asal' => $row->nilai_huruf_asal,
                'matkul' => [
                    'id_mk' => $row->matkul->id_mk,
                    'kode_mk' => $row->matkul->kode_mk,
                    'nm_mk' => $row->matkul->nm_mk,
                    'sks_mk' => $row->matkul->sks_mk
                ],
                'sks_diakui' => $row->sks_diakui,
                'nilai_huruf_diakui' => $row->nilai_huruf_diakui,
                'nilai_angka_diakui' => $row->nilai_angka_diakui,
            ]);
        }

        return $items;
    }

    public function save($id_pd, $data)
    {
        $historyPendidikan = HistoryPendidikan::where('id_pd', $id_pd)
            ->where('soft_delete', 0)
            ->first();

        $data['id_reg_pd'] = $historyPendidikan->id_reg_pd;

        $result = NilaiTransfer::create($data);

        return $result;
    }

    public function update($id, $data)
    {
        $item = NilaiTransfer::where('id_ekuivalensi', $id)->first();

        $item->update($data);

        return $item;
    }

    public function delete($id)
    {
        $item = NilaiTransfer::where('id_ekuivalensi', $id)->first();

        $item->soft_delete = 1;
        $item->save();

        return true;
    }
}