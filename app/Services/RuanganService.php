<?php 

namespace App\Services;

use App\Models\Ruangan;
use Illuminate\Support\Collection;

class RuanganService
{
    public function getPerPage($search, $limit, $offset, $orderBy = '', $orderSort = '', $lokasi = '')
    {
        $items = new Collection();
        $search = $search ?? '';

        $datas = Ruangan::query();
        $recordsTotal = $datas->count('id_ruang');

        if ($search) {
            $datas = $datas->where('keterangan', 'like', '%'.$search.'%');
        }

        $recordsFiltered = $datas->count('id_ruang');

        $datas = $datas->orderBY('kode_lokasi', 'asc');
        if ($orderBy) {
            $datas = $datas->orderBy($orderBy, $orderSort);
        }

        $datas = $datas->offset($offset)->limit($limit)->get();

        foreach($datas as $row) {
            $items->push([
                'id' => $row->id_ruang,
                'keterangan' => $row->keterangan,
                'urutan' => $row->urutan,
                'kode_lokasi' => $row->kode_lokasi,
                'lokasi' => nama_lokasi($row->kode_lokasi)
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }
}