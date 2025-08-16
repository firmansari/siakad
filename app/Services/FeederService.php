<?php

namespace App\Services;

use App\Models\FeederImportLog;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class FeederService
{
    public function getLogImports($search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [])
    {
        $items = new Collection();
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $datas = FeederImportLog::query();

        $recordsTotal = $datas->count('id');

        if ($search) {
            $datas = $datas->where('act', 'like', '%'.$search.'%');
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
                'act' => $row->act,
                'status' => $row->status,
                'description' => $row->description,
                'created_at' => $row->created_at->translatedFormat('Y-m-d H:i'),
                'response_data' => json_encode($row->response_data),
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    // Mahasiswa
    public function getMhs($semester, $search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters)
    {
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $search = $search ?? '';

        // Get records total
        $recordsTotal = DB::scalar("SELECT count(*) as total
            FROM imp_gici.mhs a
            LEFT JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            WHERE a.mulai_smt = ?", [$semester]);

        $additionalWhere = '';
        $paramsFilter = [$semester, '%'.$search.'%', '%'.$search.'%', '%'.$search.'%', $limit, $offset];

        if (!empty($filters)) {
            $filters = collect($filters);
            if ($filters->get('status')) {
                switch ($filters->get('status')) {
                    case 1:
                        $additionalWhere = ' AND status_error = 0';
                        break;
                    case 2:
                        $additionalWhere = ' AND status_error = 1';
                        break;
                    case 3:
                        $additionalWhere = ' AND status_error NOT IN(1,0)';
                        break;

                    default:
                        $additionalWhere = '';
                        break;
                }
            }
        }

        // Get Filter data
        $datas = DB::select("SELECT a.id, a.nipd, a.nm_pd, a.jk, a.tmpt_lahir, a.tgl_lahir, b.nama_jurusan, a.status_error, a.keterangan, b.jenjang,
            a.nm_ibu_kandung, a.biaya_masuk_kuliah, a.keterangan, a.mulai_smt
            FROM imp_gici.mhs a
            LEFT JOIN imp_gici.jurusan b on a.kode_jurusan = b.kode_jurusan
            WHERE a.mulai_smt = ? AND (a.nm_pd LIKE ? OR a.nipd LIKE ? OR a.nm_ibu_kandung LIKE ?) $additionalWhere
            ORDER BY nm_pd
            LIMIT ? OFFSET ?",
            $paramsFilter);


        $recordsFiltered = DB::scalar("SELECT count(*) as total
            FROM imp_gici.mhs a
            LEFT JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            WHERE a.mulai_smt = ? AND (a.nm_pd LIKE ? OR a.nipd LIKE ? OR a.nm_ibu_kandung LIKE ?) $additionalWhere
            ORDER BY nm_pd", [$semester, '%'.$search.'%', '%'.$search.'%', '%'.$search.'%']);


        return [
            'items' => $datas,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    // Kelas Kuliah
    public function getKelasKuliah($semester, $search, $limit, $offset, $orderBy = 'a.nama_kelas', $orderSort = 'asc', array $filters = [])
    {
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $search = $search ?? '';

        // Get records total
        $recordsTotal = DB::scalar("SELECT count(*) as total
            FROM imp_gici.kelas_kuliah a
            LEFT JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            WHERE a.semester = ?", [$semester]);

        $additionalWhere = '';
        $paramsFilter = [$semester, '%'.$search.'%', '%'.$search.'%', '%'.$search.'%', $orderBy, $limit, $offset];

        if (!empty($filters)) {
            $filters = collect($filters);
            if ($filters->get('status')) {
                switch ($filters->get('status')) {
                    case 1:
                        $additionalWhere = ' AND status_error = 0';
                        break;
                    case 2:
                        $additionalWhere = ' AND status_error = 1';
                        break;
                    case 3:
                        $additionalWhere = ' AND status_error NOT IN(1,0)';
                        break;

                    default:
                        $additionalWhere = '';
                        break;
                }
            }
        }

        // Get filter data
        $datas = DB::select("SELECT a.id, a.semester, a.kode_mk, a.nama_mk, a.nama_kelas, b.nama_jurusan, b.jenjang, a.status_error, a.keterangan
            FROM imp_gici.kelas_kuliah a
            LEFT JOIN imp_gici.jurusan b ON b.kode_jurusan = a.kode_jurusan
            WHERE a.semester = ? AND (a.kode_mk LIKE ? OR a.nama_mk LIKE ? OR a.nama_kelas LIKE ?) $additionalWhere
            ORDER BY ?
            LIMIT ? OFFSET ?
            ", $paramsFilter);

        $recordsFiltered = DB::scalar("SELECT count(*) as total
            FROM imp_gici.kelas_kuliah a
            LEFT JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            WHERE a.semester = ? AND (a.kode_mk LIKE ? OR a.nama_mk LIKE ? OR a.nama_kelas LIKE ?) $additionalWhere
            ", [$semester, '%'.$search.'%', '%'.$search.'%', '%'.$search.'%']);

        return [
            'items' => $datas,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    // KRS
    public function getKrs($semester, $search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [])
    {
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $search = $search ?? '';

        // Get records total
        $recordsTotal = DB::scalar("SELECT count(*) as total
            FROM imp_gici.krs a
            LEFT JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            WHERE a.semester = ?", [$semester]);

        $additionalWhere = '';
        $paramsFilter = [$semester, '%'.$search.'%', '%'.$search.'%', '%'.$search.'%', $orderBy, $limit, $offset];

        if (!empty($filters)) {
            $filters = collect($filters);
            if ($filters->get('status')) {
                switch ($filters->get('status')) {
                    case 1:
                        $additionalWhere = ' AND status_error = 0';
                        break;
                    case 2:
                        $additionalWhere = ' AND status_error = 1';
                        break;
                    case 3:
                        $additionalWhere = ' AND status_error NOT IN(1,0)';
                        break;

                    default:
                        $additionalWhere = '';
                        break;
                }
            }
        }

        // Get filter data
        $datas = DB::select("SELECT a.id, a.semester, a.nim, a.nama, a.kode_mk, a.nama_mk, a.nama_kelas, a.status_error, a.keterangan, b.nama_jurusan, b.jenjang
            FROM imp_gici.krs a
            LEFT JOIN imp_gici.jurusan b ON b.kode_jurusan = a.kode_jurusan
            WHERE a.semester = ? AND (a.kode_mk LIKE ? OR a.nama_mk LIKE ? OR a.nama_kelas LIKE ?) $additionalWhere
            ORDER BY ?
            LIMIT ? OFFSET ?
            ", $paramsFilter);

        $recordsFiltered = DB::scalar("SELECT count(*) as total
            FROM imp_gici.krs a
            LEFT JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            WHERE a.semester = ? AND (a.kode_mk LIKE ? OR a.nama_mk LIKE ? OR a.nama_kelas LIKE ?) $additionalWhere
            ", [$semester, '%'.$search.'%', '%'.$search.'%', '%'.$search.'%']);

        return [
            'items' => $datas,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    // Dosen Ajar
    public function getDosenAjar($semester, $search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [])
    {
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $search = $search ?? '';

        // Get records total
        $recordsTotal = DB::scalar("SELECT count(*) as total
            FROM imp_gici.ajar_dosen a
            LEFT JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            WHERE a.semester = ?", [$semester]);

        $additionalWhere = '';
        $paramsFilter = [$semester, '%'.$search.'%', '%'.$search.'%', '%'.$search.'%', '%'.$search.'%', $orderBy, $limit, $offset];

        if (!empty($filters)) {
            $filters = collect($filters);
            if ($filters->get('status')) {
                switch ($filters->get('status')) {
                    case 1:
                        $additionalWhere = ' AND status_error = 0';
                        break;
                    case 2:
                        $additionalWhere = ' AND status_error = 1';
                        break;
                    case 3:
                        $additionalWhere = ' AND status_error NOT IN(1,0)';
                        break;

                    default:
                        $additionalWhere = '';
                        break;
                }
            }
        }

        // Get filter data
        $datas = DB::select("SELECT a.*, b.nama_jurusan, b.jenjang
            FROM imp_gici.ajar_dosen a
            LEFT JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            WHERE a.semester = ? AND (a.nidn LIKE ? OR a.nama_dosen LIKE ? OR a.kode_mk LIKE ? OR a.nama_mk LIKE ?) $additionalWhere
            ORDER BY ?
            LIMIT ? OFFSET ?
        ", $paramsFilter);

        $recordsFiltered = DB::scalar("SELECT count(*) as total
            FROM imp_gici.ajar_dosen a
            LEFT JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            WHERE a.semester = ? AND (a.nidn LIKE ? OR a.nama_dosen LIKE ? OR a.kode_mk LIKE ? OR a.nama_mk LIKE ?) $additionalWhere
            ", [$semester, '%'.$search.'%', '%'.$search.'%', '%'.$search.'%', '%'.$search.'%']);

        return [
            'items' => $datas,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    // Get Nilai Semester
    public function getNilaiSemester($semester, $search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [])
    {
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $search = $search ?? '';

        // Get records total
        $recordsTotal = DB::scalar("SELECT count(*) as total
            FROM imp_gici.nilai a
            LEFT JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            WHERE a.semester = ?", [$semester]);

        $additionalWhere = '';
        $paramsFilter = [$semester, '%'.$search.'%', '%'.$search.'%', '%'.$search.'%', '%'.$search.'%', $orderBy, $limit, $offset];

        if (!empty($filters)) {
            $filters = collect($filters);
            if ($filters->get('status')) {
                switch ($filters->get('status')) {
                    case 1:
                        $additionalWhere = ' AND status_error = 0';
                        break;
                    case 2:
                        $additionalWhere = ' AND status_error = 1';
                        break;
                    case 3:
                        $additionalWhere = ' AND status_error NOT IN(1,0)';
                        break;

                    default:
                        $additionalWhere = '';
                        break;
                }
            }
        }

        // Get filter data
        $datas = DB::select("SELECT a.*, b.nama_jurusan, b.jenjang
            FROM imp_gici.nilai a
            LEFT JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            WHERE a.semester = ? AND (a.nim LIKE ? OR a.nama LIKE ? OR a.kode_mk LIKE ? OR a.nama_mk LIKE ?) $additionalWhere
            ORDER BY ?
            LIMIT ? OFFSET ?
        ", $paramsFilter);

        $recordsFiltered = DB::scalar("SELECT count(*) as total
            FROM imp_gici.nilai a
            LEFT JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            WHERE a.semester = ? AND (a.nim LIKE ? OR a.nama LIKE ? OR a.kode_mk LIKE ? OR a.nama_mk LIKE ?) $additionalWhere
            ", [$semester, '%'.$search.'%', '%'.$search.'%', '%'.$search.'%', '%'.$search.'%']);

        return [
            'items' => $datas,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    // Nilai Transfer
    public function getNilaiTransfer($semester, $search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [])
    {
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $search = $search ?? '';

        // Get records total
        $recordsTotal = DB::scalar("SELECT count(*) as total
            FROM imp_gici.nilai_transfer a
            LEFT JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan");

        $additionalWhere = '';
        $paramsFilter = ['%'.$search.'%', '%'.$search.'%', $orderBy, $limit, $offset];

        if (!empty($filters)) {
            $filters = collect($filters);
            if ($filters->get('status')) {
                switch ($filters->get('status')) {
                    case 1:
                        $additionalWhere = ' AND status_error = 0';
                        break;
                    case 2:
                        $additionalWhere = ' AND status_error = 1';
                        break;
                    case 3:
                        $additionalWhere = ' AND status_error NOT IN(1,0)';
                        break;

                    default:
                        $additionalWhere = '';
                        break;
                }
            }
        }

        // Get filter data
        $datas = DB::select("SELECT a.*, b.nama_jurusan, b.jenjang
            FROM imp_gici.nilai_transfer a
            LEFT JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            WHERE (a.nim LIKE ? OR a.nama LIKE ?) $additionalWhere
            ORDER BY ?
            LIMIT ? OFFSET ?", $paramsFilter);

        $recordsFiltered = DB::scalar("SELECT count(*) as total
            FROM imp_gici.nilai_transfer a
            LEFT JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            WHERE (a.nim LIKE ? OR a.nama LIKE ?) $additionalWhere ",[
            '%'.$search.'%', '%'.$search.'%'
        ]);

        return [
            'items' => $datas,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    // Aktivitas Mahasiswa (Skripsi)
    public function getAktivitasMahasiswa($semester, $search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [])
    {
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $search = $search ?? '';

        // Get records total
        $recordsTotal = DB::scalar("SELECT count(*) as total
            FROM imp_gici.aktivitas_mahasiswa a
            INNER JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            INNER JOIN imp_gici.jenis_akt_mhs c ON a.id_jenis_akt = id_jns_akt_mhs
            WHERE a.semester = ?", [$semester]);

        $additionalWhere = '';
        $paramsFilter = [$semester, '%'.$search.'%', $orderBy, $limit, $offset];

        if (!empty($filters)) {
            $filters = collect($filters);
            if ($filters->get('status')) {
                switch ($filters->get('status')) {
                    case 1:
                        $additionalWhere = ' AND status_error = 0';
                        break;
                    case 2:
                        $additionalWhere = ' AND status_error = 1';
                        break;
                    case 3:
                        $additionalWhere = ' AND status_error NOT IN(1,0)';
                        break;

                    default:
                        $additionalWhere = '';
                        break;
                }
            }
        }

        // Get filter data
        $datas = DB::select("SELECT a.*, b.jenjang, b.nama_jurusan, c.nm_jns_akt_mhs 
            FROM imp_gici.aktivitas_mahasiswa a
            INNER JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            INNER JOIN imp_gici.jenis_akt_mhs c ON a.id_jenis_akt = id_jns_akt_mhs
            WHERE a.semester = ? AND (a.judul LIKE ?) $additionalWhere
            ORDER BY ?
            LIMIT ? OFFSET ?", $paramsFilter);

        $recordsFiltered = DB::scalar("SELECT count(*) as total
            FROM imp_gici.aktivitas_mahasiswa a
            INNER JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            INNER JOIN imp_gici.jenis_akt_mhs c ON a.id_jenis_akt = id_jns_akt_mhs
            WHERE a.semester = ? AND (a.judul LIKE ?) $additionalWhere
            ", [$semester, '%'.$search.'%']);

        return [
            'items' => $datas,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function getPesertaAktivitas($semester, $search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [])
    {
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $search = $search ?? '';

        // Get records total
        $recordsTotal = DB::scalar("SELECT count(*) as total
            FROM imp_gici.aktivitas_anggota a
            INNER JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            WHERE a.semester = ?", [$semester]);

        $additionalWhere = '';
        $paramsFilter = [$semester, '%'.$search.'%', '%'.$search.'%', $orderBy, $limit, $offset];

        if (!empty($filters)) {
            $filters = collect($filters);
            if ($filters->get('status')) {
                switch ($filters->get('status')) {
                    case 1:
                        $additionalWhere = ' AND status_error = 0';
                        break;
                    case 2:
                        $additionalWhere = ' AND status_error = 1';
                        break;
                    case 3:
                        $additionalWhere = ' AND status_error NOT IN(1,0)';
                        break;

                    default:
                        $additionalWhere = '';
                        break;
                }
            }
        }

        // Get filter data
        $datas = DB::select("SELECT a.*, b.jenjang, b.nama_jurusan
            FROM imp_gici.aktivitas_anggota a
            INNER JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            WHERE a.semester = ? AND (a.nim LIKE ? OR a.nama LIKE ?) $additionalWhere
            ORDER BY ?
            LIMIT ? OFFSET ?", $paramsFilter);

        $recordsFiltered = DB::scalar("SELECT count(*) as total
            FROM imp_gici.aktivitas_anggota a
            INNER JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            WHERE a.semester = ? AND (a.nim LIKE ? OR a.nama LIKE ?) $additionalWhere
            ", [$semester, '%'.$search.'%', '%'.$search.'%']);

        return [
            'items' => $datas,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function getAktivitasDosen($semester, $search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [])
    {
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $search = $search ?? '';

        // Get records total
        $recordsTotal = DB::scalar("SELECT count(*) as total
            FROM imp_gici.aktivitas_bimbing_uji a
            INNER JOIN imp_gici.aktivitas_mahasiswa b ON b.ket = a.id_aktivitas
            INNER JOIN imp_gici.jurusan c ON a.kode_jurusan = c.kode_jurusan
            INNER JOIN imp_gici.jenis_akt_mhs d ON d.id_jns_akt_mhs = b.id_jenis_akt
            WHERE a.semester = ?", [$semester]);

        $additionalWhere = '';
        $paramsFilter = [$semester, '%'.$search.'%', $orderBy, $limit, $offset];

        if (!empty($filters)) {
            $filters = collect($filters);
            if ($filters->get('status')) {
                switch ($filters->get('status')) {
                    case 1:
                        $additionalWhere = ' AND a.status_error = 0';
                        break;
                    case 2:
                        $additionalWhere = ' AND a.status_error = 1';
                        break;
                    case 3:
                        $additionalWhere = ' AND a.status_error NOT IN(1,0)';
                        break;

                    default:
                        $additionalWhere = '';
                        break;
                }
            }

            if ($filters->get('jenis')) {
                $filterJenis = $filters->get('jenis');
                $additionalWhere .= " AND jenis = $filterJenis";
            }
        }

        // Get filter data
        $datas = DB::select("SELECT a.*, c.jenjang, c.nama_jurusan
            FROM imp_gici.aktivitas_bimbing_uji a
            INNER JOIN imp_gici.aktivitas_mahasiswa b on b.ket = a.id_aktivitas
            INNER JOIN imp_gici.jurusan c on a.kode_jurusan = c.kode_jurusan
            INNER JOIN imp_gici.jenis_akt_mhs d on d.id_jns_akt_mhs = b.id_jenis_akt
            WHERE a.semester = ? AND (a.nama_dosen LIKE ?) $additionalWhere
            ORDER BY ?
            LIMIT ? OFFSET ?", $paramsFilter);

        $recordsFiltered = DB::scalar("SELECT count(*) as total
            FROM imp_gici.aktivitas_bimbing_uji a
            INNER JOIN imp_gici.aktivitas_mahasiswa b on b.ket = a.id_aktivitas
            INNER JOIN imp_gici.jurusan c on a.kode_jurusan = c.kode_jurusan
            INNER JOIN imp_gici.jenis_akt_mhs d on d.id_jns_akt_mhs = b.id_jenis_akt
            WHERE a.semester = ? AND (a.nama_dosen LIKE ?) $additionalWhere",
            [$semester, '%'.$search.'%']);

        return [
            'items' => $datas,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }
}
