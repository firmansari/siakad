<?php 

namespace App\Services;

use App\Models\Kalender;
use Illuminate\Support\Collection;

class KalenderService
{
    public function getData($search, $limit, $offset, $orderBy = '', $orderSort = 'asc', $filters = [])
    {
        $items = new Collection();
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $datas = Kalender::query();
        $recordsTotal = $datas->count('id_kal_akd');
        if ($search) {
            $datas = $datas->where('keterangan', 'like', '%'.$search.'%');
        }

        if (!empty($filters)) {

        }

        $recordsFiltered = $datas->count('id_kal_akd');

        if ($orderBy) {
            $datas = $datas->orderBy($orderBy, $orderSort);
        }

        $datas = $datas->offset($offset)->limit($limit)->get();

        foreach($datas as $row) {
            $items->push([
                'id' => $row->id_kal_akd,
                'DT_RowId' => 'row_'.$row->id_kal_akd,
                'thn_ajar' => $row->thn_ajar,
                'keterangan' => $row->keterangan,
                'mulai' => $row->mulai,
                'selesai' => $row->selesai,
                'color' => $row->color,
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function insert($data)
    {
        $newItem = Kalender::create($data);

        return [
            'status' => 1,
            'message' => 'Data berhasil ditambahkan',
            'data' => $newItem
        ];
    }

    public function update($id, $data)
    {
        $item = Kalender::find($id);

        $item->update($data);

        return [
            'status' => 1,
            'message' => 'Data berhasil diupdate',
            'data' => $item
        ];
    }

    public function delete($id)
    {
        $item = Kalender::find($id);
        $item->delete();

        return [
            'status' => 1,
            'message' => 'Data berhasil dihapus'
        ];
    }
}