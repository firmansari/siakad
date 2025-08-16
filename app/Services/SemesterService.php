<?php

namespace App\Services;

use App\Models\Semester;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SemesterService {

    public function getDataSemester($search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [])
    {
        $items = new Collection();
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $datas = Semester::query();
        $recordsTotal = $datas->count('id_semester');

        if ($search) {
            $datas = $datas->where('id_semester', 'like', '%'.$search.'%')
                ->orWhere('nm_smt', 'like', '%'.$search.'%');
        }

        $recordsFiltered = $datas->count('id_semester');

        // Apply sorting
        if (!empty($orderBy)) {
            $datas = $datas->orderBy($orderBy, $orderSort);
        }

        // 🔥 Apply limit and offset (this is essential)
        $datas = $datas->skip($offset)->take($limit)->get();

        foreach ($datas as $row) {
            $items->push([
                'DT_RowId' => 'row_'.$row->id_semester,
                'id_semester' => $row->id_semester,
                'tahun' => $row->tahun,
                'semester' => $row->semester,
                'nm_smt' => $row->nm_smt,
                'aktif' => $row->aktif,
                'tgl_mulai' => $row->tgl_mulai ? $row->tgl_mulai->translatedFormat('Y-m-d') : '',
                'tgl_selesai' => $row->tgl_selesai ? $row->tgl_selesai->translatedFormat('Y-m-d') : '',
                'tgl_mulai_krs' => $row->tgl_mulai_krs ? $row->tgl_mulai_krs->translatedFormat('Y-m-d') : '',
                'tgl_selesai_krs' => $row->tgl_selesai_krs ? $row->tgl_selesai_krs->translatedFormat('Y-m-d') : '',
                'tgl_mulai_nilai' => $row->tgl_mulai_nilai ? $row->tgl_mulai_nilai->translatedFormat('Y-m-d') : '',
                'tgl_mulai_nilai_s2' => $row->tgl_mulai_nilai_s2 ? $row->tgl_mulai_nilai_s2->translatedFormat('Y-m-d') : '',
                'tgl_selesai_nilai' => $row->tgl_selesai_nilai ? $row->tgl_selesai_nilai->translatedFormat('Y-m-d') : '',
                'tgl_selesai_nilai_s2' => $row->tgl_selesai_nilai_s2 ? $row->tgl_selesai_nilai_s2->translatedFormat('Y-m-d') : '',
                'tgl_mulai_akt_mhs' => $row->tgl_mulai_akt_mhs ? $row->tgl_mulai_akt_mhs->translatedFormat('Y-m-d') : '',
                'tgl_selesai_akt_mhs' => $row->tgl_selesai_akt_mhs ? $row->tgl_selesai_akt_mhs->translatedFormat('Y-m-d') : '',
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function getData()
    {
        $search = $search ?? '';
        $items = new Collection();
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $datas = DB::select("SELECT distinct tahun FROM ref_semester ORDER BY tahun DESC");
        $recordsTotal = count($datas);

        $semesterAktif = Semester::aktif()->first();

        foreach($datas as $row) {
            $idSemester = $semesterAktif->id_semester;
            $thnSelected = substr($idSemester, 0, 4);
            $semester = substr($idSemester, 4, 1);

            $items->push([
                'tahun' => (int)$row->tahun,
                'semester' => (int)$semester,
                'tahun_aktif' => (int)$thnSelected,
                'id_semester' => $idSemester
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsTotal
        ];
    }

    public function update($id, $data)
    {
        $semester = Semester::where('id_semester', $id)->first();

        if (!$semester) {
            return [
                'status' => 0,
                'message' => 'Data tidak ditemukan',
            ];
        }

        $semester->update($data);

        return [
            'status' => 1,
            'message' => 'Data berhasil diubah',
        ];
    }
}