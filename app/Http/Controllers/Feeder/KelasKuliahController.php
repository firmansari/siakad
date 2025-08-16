<?php

namespace App\Http\Controllers\Feeder;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessKelasKuliahFeeder;
use App\Models\Semester;
use App\Services\FeederKelasService;
use App\Services\FeederService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;

class KelasKuliahController extends Controller
{
    public function __construct(private FeederService $feederService, private FeederKelasService $feederKelasService)
    {
        
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;

            $indexOrder = $request->order[0]['column'];
            $orderBy = '';
            $orderSort = 'asc';
            if ($request->columns[$indexOrder]['orderable'] == 'true') {
                $orderBy = $request->columns[$indexOrder]['data'];
                $orderSort = $request->order[0]['dir'];
            }

            $filters = [
                'status' => $request->status ?? ''
            ];

            $semesterAktif = Semester::aktif()->first();

            $data = $this->feederService->getKelasKuliah($semesterAktif->id_semester, $search, $limit, $offset, $orderBy, $orderSort, $filters);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);

        }
        
        return view('feeder.kelas_kuliah.index');
    }

    public function kirimFeeder(Request $request)
    {
        $dataSemester = Semester::aktif()->first();
        $semester = $dataSemester->id_semester;

        $query = "SELECT imp_gici.kelas_kuliah.id as id_kelas, imp_gici.kelas_kuliah.*, imp_gici.jurusan.kode_jurusan, id_sms
            FROM imp_gici.kelas_kuliah
            INNER JOIN imp_gici.jurusan ON imp_gici.kelas_kuliah.kode_jurusan = imp_gici.jurusan.kode_jurusan 
            WHERE imp_gici.kelas_kuliah.id IS NOT NULL AND status_error != 1 
            AND imp_gici.kelas_kuliah.semester=?";

        $dataKelas = DB::select($query, [$semester]);

        $jobs = [];

        foreach ($dataKelas as $row) {
            $jobs[] = new ProcessKelasKuliahFeeder($row);
        }

        $batch = Bus::batch($jobs)
            ->name('Sync kelas kuliah untuk feeder')
            ->dispatch();

        return ResponseFormatter::success($batch, 'Proses sinkron data kelas kuliah ke feeder berhasil dijadwalkan.');
    }

    public function ambilData(Request $request)
    {
        $dataSemester = Semester::aktif()->first();
        $semester = $dataSemester->id_semester;

        $query = "SELECT id_smt, matkul.kode_mk, matkul.nm_mk,
            nm_kls, tgl_mulai_koas, tgl_selesai_koas, sms.kode_prodi,
            lingkup, mode
            FROM kelas_kuliah
            INNER JOIN sms ON sms.id_sms = kelas_kuliah.id_sms
            INNER JOIN matkul ON kelas_kuliah.id_mk = matkul.id_mk
            WHERE id_smt = ? AND kelas_kuliah.soft_delete = 0";

        $datas = DB::select($query, [$semester]);

        foreach ($datas as $row) {
            $exitsKelas = DB::table('imp_gici.kelas_kuliah')
                ->where('kode_mk', $row->kode_mk)
                ->where('semester', $row->id_smt)
                ->where('nama_kelas', $row->nm_kls)
                ->exists();

            if ($exitsKelas) {
                $updateData = [
                    'semester' => $row->id_smt,
                    'kode_mk' => $row->kode_mk,
                    'nama_mk' => $row->nm_mk,
                    'nama_kelas' => $row->nm_kls,
                    'kode_jurusan' => $row->kode_prodi,
                    'bahasan_case' => $row->nm_mk,
                    'tgl_mulai_koas' => $row->tgl_mulai_koas,
                    'tgl_selesai_koas' => $row->tgl_selesai_koas,
                    'lingkup' => $row->lingkup,
                    'mode' => $row->mode,
                    'status_error' => 0
                ];

                DB::table('imp_gici.kelas_kuliah')
                    ->where('kode_mk', $row->kode_mk)
                    ->where('semester', $row->id_smt)
                    ->where('nama_kelas', $row->nm_kls)
                    ->update($updateData);
            } else {
                $insertData = [
                    'semester' => $row->id_smt,
                    'kode_mk' => $row->kode_mk,
                    'nama_mk' => $row->nm_mk,
                    'nama_kelas' => $row->nm_kls,
                    'kode_jurusan' => $row->kode_prodi,
                    'bahasan_case' => $row->nm_mk,
                    'tgl_mulai_koas' => $row->tgl_mulai_koas,
                    'tgl_selesai_koas' => $row->tgl_selesai_koas,
                    'lingkup' => $row->lingkup,
                    'mode' => $row->mode,
                    'status_error' => 0
                ];

                DB::table('imp_gici.kelas_kuliah')
                    ->insert($insertData);
            }
        }

        return ResponseFormatter::success(null, 'Data Kelas berhasil diambil');
    }

    public function syncItem(Request $request, $id)
    {
        $errorCount = 0;
        $successCount = 0;
        $errorMsg = '';

        $query = "SELECT imp_gici.kelas_kuliah.id as id_kelas, imp_gici.kelas_kuliah.*, imp_gici.jurusan.kode_jurusan, id_sms 
            FROM imp_gici.kelas_kuliah
            INNER JOIN imp_gici.jurusan ON imp_gici.kelas_kuliah.kode_jurusan=imp_gici.jurusan.kode_jurusan 
            WHERE imp_gici.kelas_kuliah.id = ? AND status_error != 1";

        $dataKelas = DB::select($query, [$id]);

        foreach ($dataKelas as $row) {
            $result = $this->feederKelasService->syncKelas($row);
            if ($result->error_count == 0) {
                DB::table('imp_gici.kelas_kuliah')
                    ->where('id', $id)
                    ->update([
                        'keterangan' => '',
                        'status_error' => 1
                    ]);

                $successCount++;
            } else {
                DB::table('imp_gici.kelas_kuliah')
                    ->where('id', $id)
                    ->update([
                        'keterangan' => $result->error_msg,
                        'status_error' => 2
                    ]);

                $errorCount++;
            }
        }

        if ($errorCount > 0) {
            return ResponseFormatter::error(null, $errorMsg);
        } else {
            return ResponseFormatter::success(null, 'Data berhasil di sync');
        }
    }
}
