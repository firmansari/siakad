<?php 

namespace App\Services;

use App\Models\Kurikulum;
use App\Models\KurikulumMatkul;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class KurikulumService {
    
    public function getPerPage($search, $limit, $offset, $orderBy = 'id_smt', $orderSort = 'asc', array $filters= [])
    {
        $search = $search ?? '';

        $queryCount = "SELECT count(*) as total FROM v_kurikulum";
        $recordsTotal = DB::scalar($queryCount);

        $allQuery = "SELECT * FROM v_kurikulum";
        $allWhere = '';

        $extraWhere = $allWhere;
        if ($search) {
            $extraWhere .= ($extraWhere ? " AND " : ""). "(nm_kurikulum_sp LIKE '%".$search."%')";
        }

        if (!empty($filters)) {
            $filters = collect($filters);

            if ($filters->get('prodi')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(id_sms = '".$filters->get('prodi')."')";
            }
        }

        $query = $allQuery;
        if ($extraWhere) $query .= " WHERE ".$extraWhere;

        if ($orderBy) {
            $query .= " ORDER BY ".$orderBy." ".$orderSort;
        } else {
            $query .= " ORDER BY id_smt desc";
        }
        $query .= " LIMIT ".$limit." OFFSET ". $offset;

        if ($extraWhere) $queryCount .= " WHERE ".$extraWhere;

        $recordsFiltered = DB::scalar($queryCount);

        $datas = DB::select($query);
        $items = new Collection();

        // get totalsks mata kuliah
        $dataSKS = DB::select("select id_kurikulum_sp, sum(if(a_wajib=1,sks_mk,0)) as wajib ,sum(if(a_wajib=0,sks_mk,0)) as pilihan
        from matkul_kurikulum
        where soft_delete=0
        group by `id_kurikulum_sp`");

        foreach ($datas as $row) {
            $sks_matkul_wajib = 0;
            $sks_matkul_pilihan = 0;

            $dataSKSCollect = collect($dataSKS);

            $filteredDataSks = $dataSKSCollect->where('id_kurikulum_sp', $row->id_kurikulum_sp)->first();
            if ($filteredDataSks) {
                $sks_matkul_wajib = $filteredDataSks->wajib;
                $sks_matkul_pilihan = $filteredDataSks->pilihan;
            }

            $items->push([
                'DT_RowId' => 'row_'.$row->id_kurikulum_sp,
                'id' => $row->id_kurikulum_sp,
                'id_sms' => $row->id_sms,
                'jenjangprodi' => $row->jenjangprodi,
                'nm_kurikulum_sp' => $row->nm_kurikulum_sp,
                'id_smt' => $row->id_smt,
                'nm_smt' => $row->nm_smt,
                'jml_sks_lulus' => (int)$row->jml_sks_lulus,
                'jml_sks_wajib' => (int)$row->jml_sks_wajib,
                'jml_sks_pilihan' => (int)$row->jml_sks_pilihan,
                'sks_matkul_wajib' => (int)$sks_matkul_wajib,
                'sks_matkul_pilihan' => (int)$sks_matkul_pilihan,
                'is_active' => $row->is_active,
                'is_active_text' => $row->is_active ? '<span class="badge bg-success">AKTIF</span>' : '<span class="badge bg-secondary">NON AKTIF</span>',
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function getMataKuliah($id_kurikulum_sp, $search, $limit, $offset)
    {
        $search = $search ?? '';

        $datas = KurikulumMatkul::query()->with(['matkul']);
        $datas = $datas->where('id_kurikulum_sp', $id_kurikulum_sp);
        $recordsTotal = $datas->count('id_kurikulum_sp');

        if ($search) {
            $datas = $datas->whereHas('matkul', function($q) use ($search) {
                $q->where('kode_mk', 'LIKE', '%'.$search.'%')
                    ->orWhere('nm_mk', 'LIKE', '%'.$search.'%');
            });
        }

        $recordsFiltered = $datas->count('id_kurikulum_sp');

        $datas = $datas->orderBy('smt');
        $datas = $datas->offset($offset)->limit($limit)->get();

        $items = new Collection();
        foreach($datas as $row) {
            $items->push([
                'id' => $row->id_kurikulum_sp,
                'DT_RowId' => $row->id_kurikulum_sp,
                'id_mk' => $row->id_mk,
                'kode_mk' => $row->matkul->kode_mk,
                'nm_mk' => $row->matkul->nm_mk,
                'smt' => (int)$row->smt,
                'sks_mk' => (int)$row->sks_mk,
                'sks_tm' => (int)$row->sks_tm,
                'sks_prak' => (int)$row->sks_prak,
                'sks_prak_lap' => (int)$row->sks_prak_lap,
                'sks_sim' => (int)$row->sks_sim,
                'a_wajib' => (int)$row->a_wajib,
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function getPaged($search, $limit, $offset, $orderBy = '', $orderSort = 'asc', $prodi = '') {
        $search = $search ?? '';

        $datas = Kurikulum::query()->with(['prodi', 'semester']);
        $recordsTotal = $datas->count('id_kurikulum_sp');

        if ($search) {
            $datas = $datas->where('nm_kurikulum_sp', 'LIKE', '%'.$search.'%');
        }

        if ($prodi) {
            $filterProdi = explode(",", $prodi);
            $datas = $datas->whereIn('id_sms', $filterProdi);
        }

        $recordsFiltered = $datas->count('id_kurikulum_sp');

        if ($orderBy) {
            $datas = $datas->orderBy($orderBy, $orderSort);
        }

        $datas = $datas->offset($offset)->limit($limit)->get();

        $items = new Collection();

        // get totalsks mata kuliah
        $dataSKS = DB::select("select id_kurikulum_sp, sum(if(a_wajib=1,sks_mk,0)) as wajib ,sum(if(a_wajib=0,sks_mk,0)) as pilihan
        from matkul_kurikulum
        where soft_delete=0
        group by `id_kurikulum_sp`");

        foreach($datas as $row) {
            $sks_matkul_wajib = 0;
            $sks_matkul_pilihan = 0;

            $dataSKSCollect = collect($dataSKS);

            $filteredDataSks = $dataSKSCollect->where('id_kurikulum_sp', $row->id_kurikulum_sp)->first();
            if ($filteredDataSks) {
                $sks_matkul_wajib = $filteredDataSks->wajib;
                $sks_matkul_pilihan = $filteredDataSks->pilihan;
            }

            $items->push([
                'id' => $row->id_kurikulum_sp,
                'DT_RowId' => 'row_'.$row->id_kurikulum_sp,
                'nm_kurikulum_sp' => $row->nm_kurikulum_sp,
                'id_sms' => $row->id_sms,
                'nama_semester' => $row->semester->nm_smt,
                'nama_prodi' => $row->prodi->jenjang->nm_jenj_didik .' '. $row->prodi->nm_lemb,
                'jml_sks_lulus' => $row->jml_sks_lulus,
                'jml_sks_wajib' => $row->jml_sks_wajib,
                'jml_sks_pilihan' => $row->jml_sks_pilihan,
                'sks_matkul_wajib' => (int)$sks_matkul_wajib,
                'sks_matkul_pilihan' => (int)$sks_matkul_pilihan,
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
        $newItem = Kurikulum::create($data);
        return [
            'status' => 1,
            'message' => 'Kurikulum berhasil dibuat',
            'data' => $newItem
        ];
    }

    public function insertMatkul($id, $data)
    {
        $kurikulum = Kurikulum::where('id_kurikulum_sp', $id)->first();

        $data['id_kurikulum_sp'] = $kurikulum->id_kurikulum_sp;

        $existMk = KurikulumMatkul::where('id_kurikulum_sp', $kurikulum->id_kurikulum_sp)
            ->where('id_mk', $data['id_mk'])
            ->first();
        
        if ($existMk) {
            return ['status' => 0, 'message' => 'Mata Kuliah sudah ada.'];
        }
        
        $kurikulumMatkul = KurikulumMatkul::create($data);

        return ['status' => 1, 'message' => 'Mata Kuliah berhasil ditambahkan', 'data' => $kurikulumMatkul];
    }

    public function update($id, $data)
    {
        $kurikulum = Kurikulum::where('id_kurikulum_sp', $id)->first();

        if ($kurikulum == null) {
            return ['status' => 0, 'message' => 'Data tidak ditemukan'];
        }

        $kurikulum->update($data);

        return ['status' => 1, 'message' => 'Data berhasil diupdate', 'data' => $kurikulum];
    }

    public function delete($id)
    {
        $data = Kurikulum::where('id_kurikulum_sp', $id)->first();

        if ($data == null) {
            return ['status' => 0, 'message' => 'Data tidak ditemukan'];
        }

        $data->update([
            'soft_delete' => 1
        ]);
        KurikulumMatkul::where('id_kurikulum_sp', $id)->update([
            'soft_delete' => 1
        ]);

        return ['status' => 1, 'message' => 'Data berhasil dihapus'];
    }

    public function deleteMatkul($id, $id_mk)
    {
        $data = KurikulumMatkul::where('id_kurikulum_sp', $id)
            ->where('id_mk', $id_mk)->first();

        if ($data == null) {
            return ['status' => 0, 'message' => 'Data tidak ditemukan'];
        }

        KurikulumMatkul::where('id_kurikulum_sp', $id)->where('id_mk', $id_mk)->delete();

        return ['status' => 1, 'message' => 'Data berhasil dihapus'];
    }
}