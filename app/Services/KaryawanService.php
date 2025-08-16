<?php 

namespace App\Services;

use App\Models\JabatanKaryawan;
use Illuminate\Support\Collection;

class KaryawanService
{
    public function getJabatanAll()
    {

    }

    public function getJabatanPerPage($search, $limit, $offset, $orderBy = '', $orderSort = 'asc')
    {
        $items = new Collection();

        $search = $search ?? '';

        $datas = JabatanKaryawan::query();
        $recordsTotal = $datas->count('id_jabatan_kry');

        if ($search) {
            $datas = $datas->where('keterangan', 'like', '%'.$search.'%')
                ->orWhere('id_jabatan_kry', 'like', '%'.$search.'%');
        }

        $recordsFiltered = $datas->count('id_jabatan_kry');

        if ($orderBy) {
            $datas = $datas->orderBy($orderBy, $orderSort);
        }

        $datas = $datas->offset($offset)->limit($limit)->get();

        foreach ($datas as $row) {
            $items->push([
                'id' => $row->id_jabatan_kry,
                'keterangan' => $row->keterangan,
                'urutan' => $row->urutan
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }
}