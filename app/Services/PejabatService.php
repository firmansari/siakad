<?php

namespace App\Services;

use App\Models\Pejabat;
use Illuminate\Support\Collection;

class PejabatService
{
    public function getData($search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [])
    {
        $search = $search ?? '';
        $datas = Pejabat::query()->with('prodi');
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
                'tipe' => $row->tipe,
                'nama' => $row->nama,
                'tanggal_mulai' => $row->tanggal_mulai->format('Y-m-d') ?? '',
                'tanggal_mulai_format' => $row->tanggal_mulai ? $row->tanggal_mulai->translatedFormat('d-M-Y') : '',
                'tanggal_selesai' => $row->tanggal_selesai->format('Y-m-d') ?? '',
                'tanggal_selesai_format' => $row->tanggal_selesai ? $row->tanggal_selesai->translatedFormat('d-M-Y') : '',
                'kd_prodi' => $row->kd_prodi,
                'prodi' => $row->prodi,
                'ttd_image' => $row->ttd_image ? $row->ttd_image  : '',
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
        $newItem = Pejabat::create($data);
        return [
            'status' => 1,
            'message' => 'Data berhasil dibuat',
            'data' => $newItem
        ];
    }

    public function update($id, $data)
    {
        $item = Pejabat::find($id);
        if ($data == null) {
            return [
                'status' => 0,
                'message' => 'Data tidak ditemukan'
            ];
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
        $data = Pejabat::find($id);
        if ($data == null) {
            return [
                'status' => 0,
                'message' => 'Data tidak ditemukan'
            ];
        }

        $data->delete();

        return [
            'status' => 1,
            'message' => 'Data berhasil dihapus'
        ];
    }
}