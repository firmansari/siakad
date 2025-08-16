<?php

namespace App\Services;

use App\Models\Kaprodi;
use Illuminate\Support\Collection;

class KaprodiService 
{
    public function getData($search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [])
    {
        $search = $search ?? '';

        $datas = Kaprodi::query()->with(['sem_mulai', 'sem_selesai', 'prodi']);
        $recordsTotal = $datas->count('id');

        if ($search) {
            $datas = $datas->where('nama', 'like', '%'.$search.'%');
        }

        $recordsFiltered = $datas->count('id');

        if ($orderBy) {
            $datas = $datas->orderBy($orderBy, $orderSort);
        }

        $datas = $datas->offset($offset)->limit($limit)->get();
        $items = new Collection();
        foreach ($datas as $row) {
            $items->push([
                'id' => $row->id,
                'DT_RowId' => 'row_'.$row->id,
                'nama' => $row->nama,
                'semester_mulai' => $row->semester_mulai,
                'semester_selesai' => $row->semester_selesai,
                'prodi_id' => $row->prodi_id,
                'prodi' => $row->prodi,
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
        ];
    }

    public function insert($data)
    {
        $newItem = Kaprodi::create($data);
        return [
            'status' => 1,
            'message' => 'Data berhasil dibuat',
            'data' => $newItem
        ];
    }

    public function update($id, $data)
    {
        $item = Kaprodi::where('id', $id)->first();
        if ($item == null) {
            return ['status' => 0, 'message' => 'Data tidak ditemukan'];
        }

        $item->update($data);

        return [
            'status' => 1,
            'message' => 'Data berhasil diupdate',
            'data' => $item
        ];
    }

    public function delete($id)
    {
        $data = Kaprodi::where('id', $id)->first();
        if ($data == null) {
            return ['status' => 0, 'message' => 'Data tidak ditemukan'];
        }

        $data->delete();

        return ['status' => 1, 'message' => 'Data berhasil dihapus'];
    }
}