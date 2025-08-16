<?php

namespace App\Http\Controllers\Feeder;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessAjarDosenFeeder;
use App\Models\AktivitasAjarDosen;
use App\Models\Semester;
use App\Services\FeederDosenService;
use App\Services\FeederService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;

class DosenAjarController extends Controller
{
    public function __construct(private FeederService $feederService, private FeederDosenService $feederDosenService)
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

            $data = $this->feederService->getDosenAjar($semesterAktif->id_semester, $search, $limit, $offset, $orderBy, $orderSort, $filters);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);
        }
        return view('feeder.dosen_ajar.index');
    }

    public function ambilData(Request $request)
    {
        $dataSemester = Semester::aktif()->first();
        $semester = $dataSemester->id_semester;

        $limit = $request->offset ?? 1;

        $totalError = 0;
        $totalSukses = 0;
        $errorMsg = '';

        $query = "SELECT * FROM v_dosen_kelas
            WHERE id_smt = ? AND is_ambildata = 0 LIMIT ?";

        $datas = DB::select($query, [$semester, $limit]);

        foreach ($datas as $row) {
            $nidn = str_replace(" ", "", $row->nidn);
            $nuptk = str_replace(" ", "", $row->nuptk);
            $namaDosen = $row->nm_sdm;
            $idSmt = $row->id_smt;
            $kodeMk = $row->kode_mk;
            $namaMk = $row->nm_mk;
            $namaKelas = $row->nm_kls;
            $rencanaTatapMuka = $row->rencana;
            $tatapMukaReal = $row->realisasi;
            $kodeJurusan = $row->kode_prodi;
            $sksAjar = $row->sks_mk;

            $existData = DB::select("SELECT * FROM imp_gici.ajar_dosen
                WHERE kode_mk = ? AND semester = ? AND nidn = ? AND nuptk = ? AND nama_kelas = ?", [
                    $kodeMk,
                    $idSmt,
                    $nidn,
                    $nuptk,
                    $namaKelas
                ]);

            if (count($existData) > 0) {
                $insert = [
                    'error' => "{'nidn' : " . $nidn . ",'kdmk' :" . $kodeMk . ",'semester ':" . $idSmt . ",'nmkls:'" . $namaKelas . "'module':dosen",
                    'dchange' => date('Y-m-d H:i:s')
                ];
                DB::table('imp_gici.error')->insert($insert);
                $totalError++;
            } else {
                $insert = [
                    'nidn' => $nidn,
                    'nuptk' => $nuptk,
                    'nama_dosen' => $namaDosen,
                    'semester' => $idSmt,
                    'kode_mk' => $kodeMk,
                    'nama_mk' => $namaMk,
                    'nama_kelas' => $namaKelas,
                    'rencana_tatap_muka' => $rencanaTatapMuka,
                    'tatap_muka_real' => $tatapMukaReal,
                    'kode_jurusan' => $kodeJurusan,
                    'sks_ajar' => $sksAjar
                ];

                DB::table('imp_gici.ajar_dosen')->insert($insert);

                DB::table('akt_ajar_dosen')
                    ->where('id_ajar', $row->id_ajar)
                    ->update([
                        'is_ambildata' => 1
                    ]);

                $totalSukses++;
            }
        }

        return ResponseFormatter::success(null, "$totalSukses data yang akan di kirim ke Feeder. \n
            $totalError data tidak bisa kirim karena sudah terdaftar pada list untuk pengiriman");
    }

    public function kirimFeeder(Request $request)
    {
        $dataSemester = Semester::aktif()->first();
        $semester = $dataSemester->id_semester;

        $query = "SELECT left(semester, 4) as tahun, id_sms, ajar_dosen.id as id_dosen_ajar, imp_gici.ajar_dosen.*, jurusan.kode_jurusan
            FROM imp_gici.ajar_dosen
            INNER JOIN imp_gici.jurusan ON imp_gici.ajar_dosen.kode_jurusan = imp_gici.jurusan.kode_jurusan
            WHERE imp_gici.ajar_dosen.id IS NOT NULL 
            AND imp_gici.ajar_dosen.semester=? AND status_error != 1";

        $datas = DB::select($query, [$semester]);

        $jobs = [];

        foreach ($datas as $row) {
            $jobs[] = new ProcessAjarDosenFeeder($row);
        }

        $batch = Bus::batch($jobs)
            ->name('Sync Dosen Ajar untuk feeder')
            ->dispatch();

        return ResponseFormatter::success($batch, 'Proses sinkron data dosen ajar ke feeder berhasil dijadwalkan.');
    }

    public function syncItem(Request $request, $id)
    {
        $dataSemester = Semester::aktif()->first();
        $semester = $dataSemester->id_semester;

        $errorCount = 0;
        $successCount = 0;
        $errorMsg = '';

        $query = "SELECT left(semester, 4) as tahun, id_sms, ajar_dosen.id as id_dosen_ajar, imp_gici.ajar_dosen.*, jurusan.kode_jurusan
            FROM imp_gici.ajar_dosen
            INNER JOIN imp_gici.jurusan ON imp_gici.ajar_dosen.kode_jurusan = imp_gici.jurusan.kode_jurusan
            WHERE imp_gici.ajar_dosen.id IS NOT NULL 
            AND imp_gici.ajar_dosen.semester=? AND imp_gici.ajar_dosen.id=? AND status_error != 1";

        $datas = DB::select($query, [$semester, $id]);

        foreach ($datas as $row) {
            $result = $this->feederDosenService->syncDosen($row);
            $error_msg = $result->error_msg;

            if ($result->error_count == 0) {
                DB::table('imp_gici.ajar_dosen')
                    ->where('id', $id)
                    ->update([
                        'keterangan' => '',
                        'status_error' => 1
                    ]);

                $successCount++;
            } else {
                DB::table('imp_gici.ajar_dosen')
                    ->where('id', $id)
                    ->update([
                        'keterangan' => $error_msg,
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

    public function hapus($id)
    {
        $ajarDosen = DB::table('imp_gici.ajar_dosen')->select('id', 'id_ajar')->where('id', $id)->first();

        DB::table('imp_gici.ajar_dosen')->where('id',$id)->where('status_error', '!=', 1)->delete();

        $aktAjarDosen = AktivitasAjarDosen::where('id_ajar', $ajarDosen->id_ajar)->first();
        $aktAjarDosen->update([
            'is_ambildata' => 0
        ]);

        return ResponseFormatter::success(null, 'Data berhasil dihapus');
    }
}
