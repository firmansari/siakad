<?php 

namespace App\Services;

use App\Models\JadwalKuliah;
use App\Models\MataKuliah;
use App\Models\Prodi;
use App\Models\Semester;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class JadwalKuliahService
{
    public function getByMhs($id_reg_pd) {
        $semester = Semester::aktif()->first();

        $items = DB::select("SELECT a.id_kls, a.id_reg_pd, a.id_smt, b.hari, b.jamke, b.mulai, b.akhir, b.id_sms,
        b.id_ruang, a.id_mk, a.nm_kls, a.kode_mk, a.nm_mk
        FROM v_nilai_akhir a 
        INNER JOIN tbl_jadwalkuliah b ON b.id_kls = a.id_kls AND b.soft_delete = 0
        WHERE a.id_reg_pd = ? AND a.id_smt = ?
        ORDER BY b.hari asc, b.jamke asc", [
            $id_reg_pd,
            $semester->id_semester
        ]);

        return $items;
    }

    public function getData($search, $limit, $offset, $orderBy = '', $orderSort = 'asc', $filters = [])
    {
        $items = new Collection();
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $search = $search ?? '';
        $datas = JadwalKuliah::query()->with(['kelas', 'ruangan', 'semester']);
        $datas = $datas->where('soft_delete', 0);

        if (!empty($filters)) {
            $filters = collect($filters);
            if ($filters->get('semester')) {
                $datas = $datas->whereSemester($filters->get('semester'));
            }
        }
        $recordsTotal = $datas->count('id_jadwal');

        if ($search) {

        }

        if (!empty($filters)) {
            $datas = $datas->applyFilters($filters);
        }

        $recordsFiltered = $datas->count('id_jadwal');

        $datas = $datas->offset($offset)->limit($limit)->get();

        $prodis = Prodi::gici()->with('jenjang')->get();
        $dataProdi = collect($prodis);

        foreach ($datas as $row) {
            $dataDosen = DB::select("SELECT nm_sdm, nidn FROM v_dosen_kelas WHERE id_kls = ?", [$row->id_kls]);

            $dataMatkul = MataKuliah::where('id_mk', $row->kelas->id_mk)->first();
            $matkul = [];
            if ($dataMatkul) {
                $matkul = [
                    'kode_mk' => $dataMatkul->kode_mk,
                    'nm_mk' => $dataMatkul->nm_mk
                ];
            }

            $prodi = $dataProdi->where('id_sms', $row->id_sms)->first();

            $totalSiswa = DB::select("SELECT count(*) as total FROM nilai_smt_mhs WHERE id_kls = ? ", [$row->id_kls]);

            $items->push([
                'id' => $row->id_jadwal,
                'DT_RowId' => 'row_'. $row->id_jadwal,
                'hari' => $row->hari,
                'nama_hari' => nama_hari($row->hari),
                'jamke' => $row->jamke,
                'mulai' => $row->mulai ? Carbon::createFromFormat('H:i:s', $row->mulai)->format('h:i') : '',
                'akhir' => $row->mulai ? Carbon::createFromFormat('H:i:s', $row->akhir)->format('h:i') : '',
                'kode_lokasi' => $row->kode_lokasi,
                'nm_kls' => $row->kelas->nm_kls,
                'sks_mk' => $row->kelas->sks_mk,
                'matkul' => $matkul,
                'prodi' => $prodi->jenjang->nm_jenj_didik ." ". $prodi->nm_lemb,
                'id_sms' => $row->id_sms,
                'id_kls' => $row->id_kls,
                'dosen' => $dataDosen,
                'total_peserta' => $totalSiswa[0]->total,
                'ruangan' => $row->ruangan->keterangan,
                'id_ruang' => $row->id_ruang,
                'semester' => $row->semester->nm_smt,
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
        $newItem = JadwalKuliah::create($data);
        
        return [
            'status' => 1,
            'message' => 'Data berhasil ditambahkan',
            'data' => $newItem
        ];
    }

    public function update($id, $data)
    {

    }

    public function delete($id)
    {
        
    }
}