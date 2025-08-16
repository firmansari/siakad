<?php 

namespace App\Services;

use App\Models\MataKuliah;
use App\Models\MataKuliahBersyarat;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MatkulService {

    public function getDataMatkulSyarat($search, $limit, $offset, $orderBy = '', $orderSort, array $filters = [])
    {
        $items = new Collection();
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $datas = MataKuliahBersyarat::query()->with(['prodi', 'matkul']);
        $recordsTotal = $datas->count('id');

        if ($search) {

        }

        $recordsFiltered = $datas->count('id');

        if ($orderBy) {
            $datas = $datas->orderBy($orderBy, $orderSort);
        }

        $datas = $datas->offset($offset)->limit($limit)->get();

        foreach ($datas as $row) {
            $items->push([
                'id' => $row->id,
                'DT_RowId' => 'row_'.$row->id,
                'id_tahun' => $row->id_tahun,
                'id_sms' => $row->id_sms,
                'prodi' => [
                    'nm_lemb' => $row->prodi->nm_lemb
                ],
                'jenis' => $row->jenis,
                'id_mk' => $row->id_mk,
                'matkul' => [
                    'kode_mk' => $row->matkul->kode_mk,
                    'nm_mk' => $row->matkul->nm_mk
                ],
                'id_mk_syarat' => $row->id_mk_syarat,
                'sks' => $row->sks,
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function getPerPage($search, $limit, $offset, $orderBy = 'kode_mk', $orderSort = 'asc', array $filters = [])
    {
        $search = $search ?? '';

        $queryCount = "SELECT count(*) as total FROM v_matkul";
        $recordsTotal = DB::scalar($queryCount);

        $allQuery = "SELECT * FROM v_matkul";
        $allWhere = '';

        $extraWhere = $allWhere;
        if ($search) {
            $extraWhere .= ($extraWhere ? " AND " : "") . "(kode_mk LIKE '%".$search."%' OR nm_mk LIKE '%".$search."%')";
        }

        if (!empty($filters)) {
            $filters = collect($filters);

            if ($filters->get('prodi')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(id_sms = '".$filters->get('prodi')."')";
            }

            if ($filters->get('jenis')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(jns_mk = '".$filters->get('jenis')."')";
            }

            if ($filters->get('kelompok')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(kel_mk = '".$filters->get('kelompok')."')";
            }
        }

        $query = $allQuery;
        if ($extraWhere) $query .= " WHERE ".$extraWhere;

        if ($orderBy) {
            $query .= " ORDER BY ".$orderBy." ".$orderSort;
        } else {
            $query .= " ORDER BY id_mk desc";
        }
        $query .= " LIMIT ".$limit." OFFSET ". $offset;

        if ($extraWhere) $queryCount .= " WHERE ".$extraWhere;

        $recordsFiltered = DB::scalar($queryCount);

        $datas = DB::select($query);
        $items = new Collection();

        foreach ($datas as $row) {
             $items->push([
                'id' => $row->id_mk,
                'DT_RowId' => 'row_'.$row->id_mk,
                'kode_mk' => $row->kode_mk,
                'nm_mk' => $row->nm_mk,
                'sks_mk' => (int)$row->sks_mk,
                'id_sms' => $row->id_sms,
                'nama_prodi' => $row->jenjangprodi,
                'jenis_mk' => $row->jenis,
                'jns_mk' => $row->jns_mk,
                'kelompok_mk' => $row->kelompok ?? '',
                'kel_mk' => $row->kel_mk,
                'metode_pelaksanaan_kuliah' => $row->metode_pelaksanaan_kuliah ?? '',
                'a_sap' => (integer)$row->a_sap,
                'a_silabus' => (integer)$row->a_silabus,
                'a_bahan_ajar' => (integer)$row->a_bahan_ajar,
                'acara_prak' => (integer)$row->acara_prak,
                'a_diktat' => (integer)$row->a_diktat,
                'tgl_mulai_efektif' => $row->tgl_mulai_efektif ? $row->tgl_mulai_efektif : '',
                'tgl_akhir_efektif' => $row->tgl_akhir_efektif ? $row->tgl_akhir_efektif : '',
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
        $newMatkul = MataKuliah::create($data);

        return [
            'status' => 1,
            'message' => 'Mata Kuliah berhasil dibuat',
            'data' => $newMatkul
        ];
    }

    public function insertMatkulBersyarat($data)
    {
        $newItem = MataKuliahBersyarat::create($data);

        return [
            'status' => 1,
            'message' => 'Mata Kuliah Bersyarat berhasil dibuat',
            'data' => $newItem
        ];
    }

    public function update($id, $data)
    {
        $matkul = MataKuliah::where('id_mk', $id)->first();

        $matkul->update($data);

        return [
            'status' => 1,
            'message' => 'Mata Kuliah berhasil diubah',
            'data' => $matkul
        ];
    }

    public function updateMatkulBersyarat($id, $data)
    {
        $item = MataKuliahBersyarat::find($id);
        $item->update($data);

        return [
            'status' => 1,
            'message' => 'Mata Kuliah Bersyarat berhasil diubah',
            'data' => $item
        ];
    }

    public function delete($id)
    {
        $matkul = MataKuliah::where('id_mk', $id)->first();
        $matkul->update([
            'soft_delete' => 1,
            'last_update' => now()
        ]);

        return [
            'status' => 1,
            'message' => 'Mata Kuliah berhasil dihapus',
        ];
    }

    public function deleteMatkulBersyarat($id)
    {
        $item = MataKuliahBersyarat::find($id);
        $item->delete($id);

        return [
            'status' => 1,
            'message' => 'Mata Kuliah Bersyarat berhasil dihapus',
        ];
    }

    public function getMatkul($search)
    {
        $query = "SELECT a.id_mk, a.kode_mk, a.nm_mk, cast(a.sks_mk as unsigned) as sks_mk, b.nm_kurikulum_sp
            FROM matkul_kurikulum c 
            INNER JOIN matkul a ON a.id_mk = c.id_mk 
            INNER JOIN kurikulum_sp b ON b.id_kurikulum_sp = c.id_kurikulum_sp 
            WHERE a.kode_mk LIKE ? OR a.nm_mk LIKE ? ";

        $params = ['%'.$search.'%', '%'.$search.'%'];

        $datas = DB::select($query, $params);

        return $datas;
    }

    public function getMatkulKurikulum($id_kurikulum_sp, $search)
    {
        $query = "SELECT a.id_kurikulum_sp, a.id_mk, b.kode_mk, b.nm_mk, cast(a.smt as unsigned) as smt, a.sks_mk
        FROM matkul_kurikulum a 
        INNER JOIN matkul b ON a.id_mk = b.id_mk
        WHERE a.id_kurikulum_sp=? AND b.soft_delete = 0 AND (b.kode_mk LIKE ? OR b.nm_mk LIKE ?)
        ORDER BY a.smt";

        $params = [$id_kurikulum_sp, '%'.$search.'%', '%'.$search.'%'];

        $datas = DB::select($query, $params);

        return $datas;
    }
}