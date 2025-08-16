<?php 

namespace App\Services;

use App\Models\AktivitasAjarDosen;
use App\Models\HistoryPendidikan;
use App\Models\KelasKuliah;
use App\Models\NilaiSemester;
use App\Models\Semester;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class KelasKuliahService {

    public function getperPage($search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [])
    {
        $items = new Collection();
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $search = $search ?? '';

        if (count($filters) > 0) {
            $datas = KelasKuliah::query()->with(['matkul']);
            $datas = $datas->where('soft_delete', 0)->applyFilters($filters);
            $recordsTotal = $datas->count('id_kls');

            if ($search) {
                $datas = $datas->where(function($query) use($search) {
                    $query->where('nm_kls', 'like', '%'.$search.'%')
                        ->orWhereHas('matkul', function ($query2) use ($search) {
                            $query2->where('nm_mk', 'like', '%'.$search.'%');
                        });
                });
            }

            $recordsFiltered = $datas->count('id_kls');

            $datas = $datas->orderBy('id_smt', 'desc');
            if ($orderBy) {
                $datas = $datas->orderBy($orderBy, $orderSort);
            }

            $datas = $datas->offset($offset)->limit($limit)->get();

            foreach ($datas as $row) {
                $dataPeserta = DB::select("SELECT count(*) as total FROM nilai_smt_mhs WHERE id_kls = ? AND soft_delete=0", [$row->id_kls]);
                $dataDosen = DB::select("SELECT * FROM v_dosen_kelas WHERE id_kls = ?", [$row->id_kls]);
    
                $dosen = new Collection();
                foreach ($dataDosen as $itemDosen) {
                    $dosen->push([
                        'nm_sdm' => $itemDosen->nm_sdm
                    ]);
                }
    
                $totalPeserta = $dataPeserta[0]->total;
    
                $items->push([
                    'id' => $row->id_kls,
                    'kode_mk' => $row->matkul->kode_mk,
                    'nm_mk' => $row->matkul->nm_mk,
                    'nm_kls' => $row->nm_kls,
                    'sks_mk' => $row->sks_mk,
                    'dosen' => $dosen,
                    'total_peserta' => $totalPeserta,
                    'lingkup' => $row->lingkup,
                    'lingkup_text' => $row->lingkup_text,
                    'mode' => $row->mode,
                    'mode_text' => $row->mode_text,
                    'lokasi' => nama_lokasi($row->kode_lokasi)
                ]);
            }
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function getMhsInKls($id_kls)
    {
        $items = new Collection();
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $datas = DB::select("SELECT * FROM nilai_smt_mhs WHERE soft_delete = 0 AND id_kls = ?", [
            $id_kls
        ]);

        foreach($datas as $row) {
            $regPd = HistoryPendidikan::where('id_reg_pd', $row->id_reg_pd)->first();

            if ($regPd) {
                $mhs = DB::select("SELECT * FROM v_mahasiswa WHERE nim=?", [
                    $regPd->nipd
                ]);

                $nilaiDetail = DB::select("SELECT komponen, nilai, bobot, nilai_abs
                FROM tb_nilai_detail WHERE nim = ? AND id_kls = ?", [
                    $regPd->id_reg_pd,
                    $id_kls
                ]);
                
                $items->push([
                    'DT_RowId' => 'row_'.$row->id_kls.'_'.$row->id_reg_pd,
                    'id' => $row->id_kls.'_'.$row->id_reg_pd,
                    'id_kls' => $row->id_kls,
                    'id_reg_pd' => $row->id_reg_pd,
                    'asal_data' => $row->asal_data,
                    'nim' => $mhs[0]->nim,
                    'nm_mhs' => $mhs[0]->nm_mhs,
                    'id_kelamin' => $mhs[0]->id_kelamin,
                    'prodi' => $mhs[0]->jenjangprodi,
                    'thn_angkatan' => $mhs[0]->thn_angkatan,
                    'nilai_angka' => $row->nilai_angka,
                    'nilai_huruf' => $row->nilai_huruf,
                    'nilai_indeks' => $row->nilai_indeks,
                    'nilai_detail' => $nilaiDetail,
                    'nilai_cp_1' => $row->nilai_cp_1,
                    'nilai_cp_2' => $row->nilai_cp_2,
                    'nilai_cp_3' => $row->nilai_cp_3,
                    'nilai_cp_4' => $row->nilai_cp_4,
                    'nilai_cp_rata' => $row->nilai_cp_rata,
                    'nilai_cp_kriteria' => $row->nilai_cp_rata ? kriteriaCP($row->nilai_cp_rata) : '',
                ]);
            }
        }

        $recordsTotal = count($items);
        $recordsFiltered = $recordsTotal;

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function getDosenInKls($id_kls)
    {
        $items = new Collection();
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $datas = DB::select("SELECT * FROM akt_ajar_dosen WHERE soft_delete = 0 AND id_kls = ?", [$id_kls]);

        foreach ($datas as $row) {
            $dataPenugasanDosen = DB::select("SELECT * FROM v_penugasan_dosen WHERE id_reg_ptk = ? ", [
                $row->id_reg_ptk
            ]);
            
            if (count($dataPenugasanDosen) > 0) {
                $penugasanDosen = $dataPenugasanDosen[0];
            }

            $items->push([
                'id' => $row->id_ajar,
                'DT_RowId' => $row->id_ajar,
                'nidn' => $penugasanDosen->nidn,
                'nm_sdm' => $penugasanDosen->nm_sdm,
                'sks_subst_tot' => (int)$row->sks_subst_tot,
                'jml_tm_renc' => (int)$row->jml_tm_renc,
                'jml_tm_real' => (int)$row->jml_tm_real,
                'jenis_evaluasi' => 'Evaluasi Akademik'
            ]);
        }

        $recordsTotal = count($items);
        $recordsFiltered = $recordsTotal;

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function getPenugasanDosen()
    {
        $items = new Collection();

        $recordsTotal = 0;
        $recordsFiltered = 0;

        $semesterAktif = Semester::aktif()->first();

        $datas = DB::select("SELECT * FROM v_penugasan_dosen WHERE id_thn_ajaran = ?", [$semesterAktif->tahun]);

        foreach ($datas as $row) {
            $items->push([
                'id' => $row->id_reg_ptk,
                'id_sdm' => $row->id_sdm,
                'DT_RowId' => 'row_'.$row->id_reg_ptk,
                'nidn' => $row->nidn,
                'nm_sdm' => $row->nm_sdm,
            ]);
        }

        $recordsTotal = count($items);
        $recordsFiltered = $recordsTotal;

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function insert($data)
    {
        $newKelasKuliah = KelasKuliah::create($data);

        return [
            'status' => 1,
            'message' => 'Kelas Perkuliahan berhasil dibuat',
            'data' => $newKelasKuliah
        ];
    }

    public function insertMahasiswa($data)
    {
        $newData = NilaiSemester::create($data);

        return [
            'status' => 1,
            'message' => 'Data berhasil ditambahkan',
            'data' => $newData
        ];
    }

    public function insertPengajaran($data)
    {
        $existData = AktivitasAjarDosen::where('soft_delete', 0)
            ->where('id_kls', $data['id_kls'])
            ->where('id_reg_ptk', $data['id_reg_ptk'])
            ->first();

        if ($existData) {
            return [
                'status' => 0,
                'message' => 'Penambahan dosen gagal karena sudah terdaftar.'
            ];
        }

        $newData = AktivitasAjarDosen::create($data);

        return [
            'status' => 1,
            'message' => 'Dosen Pengajar berhasil ditambahkan',
            'data' => $newData
        ];
    }

    public function update($id, $data)
    {
        $item = KelasKuliah::where('id_kls', $id)->first();

        if ($item == null) {
            return [
                'status' => 0,
                'message' => 'Data tidak tersedia'
            ];
        }

        $item->update($data);

        return [
            'status' => 1,
            'message' => 'Data berhasil diupdate',
            'data' => $item
        ];
    }

    public function updatePenugasan($id, $data)
    {
        $item = AktivitasAjarDosen::where('id_ajar', $id)->first();

        if ($item == null) {
            return [
                'status' => 0,
                'message' => 'Data tidak tersedia'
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
        $totalMhs = DB::scalar("SELECT COUNT(*) FROM nilai_smt_mhs 
        WHERE soft_delete = 0 AND id_kls = ?", [$id]);

        if($totalMhs > 0) {
            return [
                'status' => 0,
                'message' => 'Kelas tidak bisa dihapus karena sudah ada data nilai mahasiswa. silahkan hapus data mhs nya terlebih dahulu.'
            ];
        }

        KelasKuliah::where('id_kls', $id)->update([
            'soft_delete' => 1,
            'last_update' => now(),
            'id_updater' => auth()->user()->id
        ]);

        AktivitasAjarDosen::where('id_kls', $id)->update([
            'soft_delete' => 1,
            'last_update' => now(),
        ]);

        return [
            'status' => 1,
            'message' => 'Data berhasil dihapus'
        ];
    }

    public function deletePengajaran($id_ajar)
    {
        $item = AktivitasAjarDosen::where('id_ajar', $id_ajar)->first();

        $item->update([
            'soft_delete' => 1,
            'last_update' => now(),
            'id_updater' => auth()->user()->id
        ]);

        return true;
    }

    public function deleteMhs($id_kls, $id_reg_pd)
    {
        
        NilaiSemester::where('id_kls', $id_kls)->where('id_reg_pd', $id_reg_pd)->update([
            'soft_delete' => 1,
            'last_update' => now(),
            'id_updater' => auth()->user()->id
        ]);

        return true;
    }
}