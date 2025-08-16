<?php

namespace App\Services;

use App\Models\HistoryPendidikan;
use App\Models\IsiKrs;
use App\Models\JadwalKrs;
use App\Models\NilaiSemester;
use App\Models\NilaiTransfer;
use App\Models\Prodi2;
use App\Models\Semester;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class KrsService 
{
    public function getKrsHistory($id_reg_pd)
    {
        $items = new Collection();

        $semesterAktif = Semester::aktif()->first();

        $dataGroup = DB::select("SELECT DISTINCT id_smt, rs.nm_smt 
            FROM v_nilai_akhir vna 
            INNER JOIN ref_semester rs ON vna.id_smt = rs.id_semester 
            WHERE id_reg_pd = ? AND id_smt != ?", [$id_reg_pd, $semesterAktif->id_semester]);

        foreach ($dataGroup as $rowGroup) {
            $data = DB::select("SELECT id_kls, id_mk, kode_mk, nm_mk, nm_kls, sks_mk, nilai_angka, nilai_huruf, 
                nilai_indeks, id_smt, last_update  
                FROM v_nilai_akhir vna 
                WHERE id_reg_pd = ?
                AND id_smt = ?
                ORDER BY kode_mk", [$id_reg_pd, $rowGroup->id_smt]);

            $items->push([
                'group_id' => $rowGroup->id_smt,
                'group_name' => $rowGroup->nm_smt,
                'items' => $data
            ]);
        }

        return $items;
    }

    public function getKrsByMhs($id_reg_pd, $id_smt)
    {
        $datas = DB::select("SELECT * FROM v_nilai_akhir WHERE id_reg_pd = ? AND id_smt = ? AND soft_delete = 0", [
            $id_reg_pd,
            $id_smt
        ]);

        return $datas;
    }

    public function getTotalKrsPerSemester($idRegPd, $idSmt)
    {
        $result = DB::select("SELECT sum(sks_mk) as total FROM v_nilai_akhir WHERE id_reg_pd = ? AND id_smt = ? AND soft_delete = 0",[
            $idRegPd,
            $idSmt
        ]);

        $total = $result ? $result[0]->total : 0;

        return (int)$total;
    }

    public function getKhsMhs($id_pd)
    {
        $items = new Collection();

        $historyPendidikan = HistoryPendidikan::where('id_pd', $id_pd)
            ->where('soft_delete', 0)->first();

        $dataGroups = DB::select("SELECT id_smt FROM v_nilai_akhir
        WHERE id_reg_pd = ? 
        GROUP BY id_smt", [$historyPendidikan->id_reg_pd]);

        foreach($dataGroups as $rowGroup) {
            $semester = Semester::where('id_semester', $rowGroup->id_smt)->first();

            $dataNilai = DB::select("SELECT * FROM v_nilai_akhir 
            WHERE soft_delete = 0 AND id_reg_pd = ? AND id_smt = ?", [
                $historyPendidikan->id_reg_pd,
                $rowGroup->id_smt
            ]);

            // $rowItems = new Collection();
            // foreach($dataNilai as $rowNilai) {
            //     $rowItems->push([
            //         'kode_mk' => $rowNilai->kode_mk,
            //         'nm_mk' => $rowNilai->nm_mk,
            //         'sks_mk' => $rowNilai->sks_mk,
            //     ]);
            // }

            $items->push([
                'group_id' => $rowGroup->id_smt,
                'group_name' => $semester->nm_smt,
                'items' => $dataNilai
            ]);
        }

        return $items;
    }

    public function getKhsMhs2($id_pd)
    {
        // menampilkan data nilai setelah proses penilaian selesai
        $items = new Collection();

        $semesterAktif = Semester::aktif()->first();

        $historyPendidikan = HistoryPendidikan::where('id_pd', $id_pd)
            ->where('soft_delete', 0)->first();

        $dataGroups = DB::select("SELECT id_smt FROM v_nilai_akhir
        WHERE id_reg_pd = ? 
        GROUP BY id_smt", [$historyPendidikan->id_reg_pd]);

        $excludeSemester = '';
        
        // khusus S2
        $prodi = Prodi2::where('id_sms', $historyPendidikan->id_sms)->first();
        if ($prodi->kode_prodi == '61101') {
            if ($semesterAktif->tgl_selesai_nilai_s2 > Carbon::today()) {
                $excludeSemester = $semesterAktif->id_semester;
            }
        } else {
            if ($semesterAktif->tgl_selesai_nilai > Carbon::today()) {
                $excludeSemester = $semesterAktif->id_semester;
            }
        }

        foreach($dataGroups as $rowGroup) {
            if ($rowGroup->id_smt != $excludeSemester) {
                $semester = Semester::where('id_semester', $rowGroup->id_smt)->first();
    
                $dataNilai = DB::select("SELECT * FROM v_nilai_akhir 
                WHERE soft_delete = 0 AND id_reg_pd = ? AND id_smt = ?", [
                    $historyPendidikan->id_reg_pd,
                    $rowGroup->id_smt
                ]);
    
                // $rowItems = new Collection();
                // foreach($dataNilai as $rowNilai) {
                //     $rowItems->push([
                //         'kode_mk' => $rowNilai->kode_mk,
                //         'nm_mk' => $rowNilai->nm_mk,
                //         'sks_mk' => $rowNilai->sks_mk,
                //     ]);
                // }
    
                $items->push([
                    'group_id' => $rowGroup->id_smt,
                    'group_name' => $semester->nm_smt,
                    'items' => $dataNilai
                ]);
            }
        }

        return $items;
    }

    public function getKhsMhsBySmt($id_pd, $id_smt)
    {
        $items = new Collection();

        $historyPendidikan = HistoryPendidikan::where('id_pd', $id_pd)
            ->where('soft_delete', 0)->first();

        $semester = Semester::where('id_semester', $id_smt)->first();

        $dataNilai = DB::select("SELECT * FROM v_nilai_akhir 
        WHERE soft_delete = 0 AND id_reg_pd = ? AND id_smt = ?", [
            $historyPendidikan->id_reg_pd,
            $id_smt
        ]);

        $items->push([
            'group_id' => $id_smt,
            'group_name' => $semester->nm_smt,
            'items' => $dataNilai
        ]);

        return $items;
    }

    public function getTranskripSementara($id_pd)
    {
        $historyPendidikan = HistoryPendidikan::where('id_pd', $id_pd)
            ->where('soft_delete', 0)->first();

        $data = DB::select("SELECT * from v_nilai_akhir 
            WHERE is_mengulang = 0 AND soft_delete = 0 AND nilai_huruf is not null AND id_reg_pd = ?
            ORDER BY id_smt asc", [
            $historyPendidikan->id_reg_pd
        ]);

        return $data;
    }

    public function getTranskripSementara2($id_pd)
    {
        $semesterAktif = Semester::aktif()->first();

        $historyPendidikan = HistoryPendidikan::where('id_pd', $id_pd)
            ->where('soft_delete', 0)->first();

        $excludeSemester = '';

        $prodi = Prodi2::where('id_sms', $historyPendidikan->id_sms)->first();
        if ($prodi->kode_prodi == '61101') {
            if ($semesterAktif->tgl_selesai_nilai_s2 > Carbon::today()) {
                $excludeSemester = $semesterAktif->id_semester;
            }
        } else {
            if ($semesterAktif->tgl_selesai_nilai > Carbon::today()) {
                $excludeSemester = $semesterAktif->id_semester;
            }
        }



        

        if ($excludeSemester) {
            $data = DB::select("SELECT * from v_nilai_akhir 
                WHERE is_mengulang = 0 AND soft_delete = 0 AND nilai_huruf is not null AND id_reg_pd = ?
                AND id_smt != ?
                ORDER BY id_smt asc", [
                $historyPendidikan->id_reg_pd,
                $excludeSemester
            ]);
        } else {
            $data = DB::select("SELECT * from v_nilai_akhir 
                WHERE is_mengulang = 0 AND soft_delete = 0 AND nilai_huruf is not null AND id_reg_pd = ?
                ORDER BY id_smt asc", [
                $historyPendidikan->id_reg_pd
            ]);

        }

        return $data;
    }

    public function getKrsAktifMhs($id_pd, $semester)
    {
        $historyPendidikan = HistoryPendidikan::where('id_pd', $id_pd)
            ->where('soft_delete', 0)->first();

        $data = DB::select("SELECT * FROM v_nilai_akhir
            WHERE id_reg_pd = ? and id_smt = ?", [
            $historyPendidikan->id_reg_pd,
            $semester
        ]);

        return $data;
    }

    public function getKrs($id_pd, $id_smt, $id_sms, $kode_lokasi, $search = '')
    {
        $datas = new Collection();

        $sql = "SELECT a.id_kls, a.id_sms, a.id_smt, a.nm_kls, b.kode_mk, b.nm_mk, b.sks_mk, c.nm_lemb, b.id_mk
        FROM kelas_kuliah a
        INNER JOIN matkul b ON a.id_mk = b.id_mk
        INNER JOIN sms c ON c.id_sms = a.id_sms
        WHERE a.id_smt = ? AND a.soft_delete = 0 AND a.id_sms = ? and a.kode_lokasi = ?
        AND (b.nm_mk LIKE ?)";

        $items = DB::select($sql, [$id_smt, $id_sms, $kode_lokasi, '%'.$search.'%']);

        $historyPendidikan = HistoryPendidikan::where('id_pd', $id_pd)->first();

        foreach($items as $row) {
            $dataDosen = DB::select("SELECT * FROM v_dosen_kelas WHERE id_kls = ? ", [$row->id_kls]);
            $dataJadwal = DB::select("SELECT * FROM tbl_jadwalkuliah WHERE id_kls = ? AND id_smt = ?", [$row->id_kls, $id_smt]);

            $krsExist = NilaiSemester::where('id_kls', $row->id_kls)->where('id_reg_pd', $historyPendidikan->id_reg_pd)
                ->where('soft_delete', 9)->exists();

            $status = 0;
            if ($krsExist) {
                $status = 2; // batal
            } else {
                $krsExist = NilaiSemester::where('id_kls', $row->id_kls)->where('id_reg_pd', $historyPendidikan->id_reg_pd)
                    ->where('soft_delete', 0)->exists();

                if ($krsExist) {
                    $status = 1;
                } else {
                    $status = 0;
                }
            }

            $infoDosen = [];
            foreach ($dataDosen as $rowDosen) {
                $infoDosen[] = [
                    'nama' => $rowDosen->nm_sdm
                ];
            }

            $infoJadwal = [];
            foreach ($dataJadwal as $rowJadwal) {
                $infoJadwal[] = [
                    'hari' => nama_hari($rowJadwal->hari),
                    'jam_mulai' => $rowJadwal->mulai,
                    'jam_akhir' => $rowJadwal->akhir,
                ];
            }

            $datas->push([
                'id_kls' => $row->id_kls,
                'id_sms' => $row->id_sms,
                'nm_kls' => $row->nm_kls,
                'id_mk' => $row->id_mk,
                'kode_mk' => $row->kode_mk,
                'nm_mk' => $row->nm_mk,
                'sks' => (int)$row->sks_mk,
                'prodi' => $row->nm_lemb,
                'status' => $status,
                'dosen' => $infoDosen,
                'jadwal' => $infoJadwal
            ]);
        }

        return $datas;
    }

    public function getNilaiTransfer($id_pd)
    {
        $historyPendidikan = HistoryPendidikan::where('id_pd', $id_pd)->first();

        $datas = NilaiTransfer::with(['matkul'])->where('id_reg_pd', $historyPendidikan->id_reg_pd)
            ->where('soft_delete', 0)
            ->get();

        return $datas;
    }

    public function getMyKrs($id_pd, $semester)
    {
        $datas = new Collection();

        $historyPendidikan = HistoryPendidikan::where('id_pd', $id_pd)->where('soft_delete', 0)->first();

        $items = DB::select("SELECT * FROM v_nilai_akhir
            WHERE id_reg_pd = ? and id_smt = ?", [
            $historyPendidikan->id_reg_pd,
            $semester
        ]);

        foreach ($items as $row) {
            $dataDosen = DB::select("SELECT * FROM v_dosen_kelas WHERE id_kls = ? ", [$row->id_kls]);
            $dataJadwal = DB::select("SELECT * FROM tbl_jadwalkuliah WHERE id_kls = ? AND id_smt = ?", [$row->id_kls, $semester]);

            $infoDosen = [];
            foreach ($dataDosen as $rowDosen) {
                $infoDosen[] = [
                    'nama' => $rowDosen->nm_sdm
                ];
            }

            $infoJadwal = [];
            foreach ($dataJadwal as $rowJadwal) {
                $infoJadwal[] = [
                    'hari' => nama_hari($rowJadwal->hari),
                    'jam_mulai' => $rowJadwal->mulai,
                    'jam_akhir' => $rowJadwal->akhir,
                ];
            }

            if ($row->soft_delete == 9) {
                $status = 2;
            }

            $datas->push([
                'id_kls' => $row->id_kls,
                'id_sms' => $row->id_sms,
                'nm_kls' => $row->nm_kls,
                'id_mk' => $row->id_mk,
                'kode_mk' => $row->kode_mk,
                'nm_mk' => $row->nm_mk,
                'sks' => (int)$row->sks_mk,
                'status' => $status,
                'dosen' => $infoDosen,
                'jadwal' => $infoJadwal
            ]);
        }

        return $datas;
    }

    public function getKrsApproval($search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [])
    {
        $items = new Collection();
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $search = $search ?? '';

        $allWhere = '';
        $queryCount = "SELECT count(*) as total FROM isi_krs a
            INNER JOIN v_mahasiswa b ON a.id_pd = b.id_pd";
        
        $allQuery = "SELECT a.id, a.id_pd, a.id_reg_pd, b.nim, b.nm_mhs, b.no_hp, b.email, b.prodi, b.jenjang, b.jenjangprodi, b.lokasi, 
        b.kode_lokasi, b.id_sms, a.status, a.id_smt, a.created_at, b.lokasi, b.kode_lokasi, b.thn_angkatan
        FROM isi_krs a
        INNER JOIN v_mahasiswa b ON a.id_pd = b.id_pd";

        $extraWhere = $allWhere;

        $recordsTotal = DB::scalar($queryCount);
        
        if ($search) {
            $extraWhere .= ($extraWhere ? " AND " : ""). "(b.nim LIKE '%".$search."%' or b.nm_mhs LIKE '%".$search."%')";
        }

        if (!empty($filters)) {
            $filters = collect($filters);

            if ($filters->get('prodi')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(b.id_sms = '".$filters->get('prodi')."')";
            }

            if ($filters->get('semester')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(a.id_smt = '".$filters->get('semester')."')";
            }

            if ($filters->get('status') == 1 || $filters->get('status') == 2 || $filters->get('status') == -1) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(a.status = ".$filters->get('status').")";
            }

            if ($filters->get('angkatan')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(b.thn_angkatan = '".$filters->get('angkatan')."')";
            }
        }

        $query = $allQuery;
        if ($extraWhere) $query .= " WHERE ".$extraWhere;

        if ($extraWhere) {
            $queryCount = "SELECT count(*) as total FROM isi_krs a
            INNER JOIN v_mahasiswa b ON a.id_pd = b.id_pd";
            $queryCount .= " WHERE ".$extraWhere;
        }

        $recordsFiltered = DB::scalar($queryCount);
        $datas = DB::select($query);

        $query .= " LIMIT ".$limit." OFFSET ".$offset;
        
        foreach ($datas as $row) {


            $items->push([
                'id' => $row->id,
                'DT_RowId' => 'row_'.$row->id,
                'id_pd' => $row->id_pd,
                'id_reg_pd' => $row->id_reg_pd,
                'nim' => $row->nim,
                'nm_mhs' => $row->nm_mhs,
                'no_hp' => $row->no_hp,
                'email' => $row->email,
                'jenjangprodi' => $row->jenjangprodi,
                'status' => $row->status,
                'id_smt' => $row->id_smt,
                'status_text' => statusAmbilKrs($row->status),
                'created_at' => Carbon::parse($row->created_at)->format('Y-m-d H:i'),
                'lokasi' => $row->lokasi,
                'kode_lokasi' => $row->kode_lokasi,
                'thn_angkatan' => $row->thn_angkatan
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function jadwalInput()
    {
        return JadwalKrs::orderBy('dchange', 'desc')->first();
    }

    public function isJadwalInput()
    {
        $semester = Semester::aktif()->first();

        $now = Carbon::parse(date('Y-m-d'));

        $tglMulai = $semester->tgl_mulai_krs->format('Y-m-d'); //$item->tgl_mulai->format('Y-m-d');
        $tglSelesai = $semester->tgl_selesai_krs->format('Y-m-d'); //$item->tgl_selesai->format('Y-m-d');

        $result1 = $now->gte($tglMulai);
        $result2 = $now->lte($tglSelesai);

        return $result1 && $result2;
    }

    public function exportDataMhsKrs($semester, $angkatan, $prodi, $sort_by = 'nim', $sort_order = 'asc')
    {
        $filterProdi = '';
        if ($prodi) {
            $filterProdi = " AND (c.kd_prodi = $prodi) ";
        }

        $filterAngkatan = '';
        if ($angkatan) {
            $filterAngkatan = " AND (c.thn_angkatan = $angkatan) ";
        }

        $datas = DB::select("SELECT c.nim, c.nm_mhs, b.id_pd, c.sttaktif, c.thn_angkatan, c.jenjangprodi, c.kd_prodi,
            count(a.id_kls) as total_kelas, sum(a.sks_mk) as total_sks, c.kode_lokasi
            FROM v_nilai_akhir a
            INNER JOIN reg_pd b ON a.id_reg_pd = b.id_reg_pd AND b.soft_delete = 0
            INNER JOIN v_mahasiswa c ON c.id_pd = b.id_pd
            WHERE a.id_smt = ? AND a.soft_delete = 0 $filterAngkatan $filterProdi
            GROUP BY c.nim, c.nm_mhs, b.id_pd, c.sttaktif, c.thn_angkatan, c.jenjangprodi, c.kd_prodi, c.kode_lokasi
            ORDER BY $sort_by $sort_order", [
                $semester,
            ]);

        $items = new Collection();
        foreach ($datas as $row) {
            $items->push([
                'id_pd' => $row->id_pd,
                'nim' => $row->nim,
                'nama' => strtoupper($row->nm_mhs),
                'prodi' => $row->jenjangprodi,
                'thn_angkatan' => $row->thn_angkatan,
                'total_kelas' => $row->total_kelas,
                'total_sks' => $row->total_sks,
                'kode_lokasi' => $row->kode_lokasi,
                'lokasi' => nama_lokasi($row->kode_lokasi),
            ]);
        }

        return $items;
    }
}