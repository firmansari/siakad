<?php

namespace App\Http\Controllers\Feeder;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessKrsFeeder;
use App\Models\Mahasiswa;
use App\Models\NilaiSemester;
use App\Models\Semester;
use App\Services\FeederKrsService;
use App\Services\FeederService;
use App\Space\NeoFeeder;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;

class KRSController extends Controller
{
    public function __construct(private FeederService $feederService, private FeederKrsService $feederKrsService)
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

            $data = $this->feederService->getKrs($semesterAktif->id_semester, $search, $limit, $offset, $orderBy, $orderSort, $filters);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);
        }
        return view('feeder.krs.index');
    }

    public function ambilData(Request $request)
    {
        $dataSemester = Semester::aktif()->first();
        $semester = $dataSemester->id_semester;

        $limit = $request->offset ?? 1;

        $totalError = 0;
        $totalSukses = 0;
        $errorMsg = '';

        $query = "SELECT a.id_kls, a.id_reg_pd, b.nipd, a.id_smt, a.kode_mk, a.nm_mk, a.nm_kls, c.kode_prodi, a.nilai_huruf, a.nilai_angka,
        a.nilai_indeks
        FROM v_nilai_akhir a
        INNER JOIN reg_pd b ON b.id_reg_pd = a.id_reg_pd
        INNER JOIN sms c ON c.id_sms = a.id_sms
        WHERE a.id_smt = ? AND a.soft_delete = 0 AND a.is_ambildata = 0 LIMIT ?";

        $datas = DB::select($query, [$semester, $limit]);

        foreach ($datas as $row) {
            $kodeMk = $row->kode_mk;
            $idSmt = $row->id_smt;
            $nipd = $row->nipd;
            $nipd = str_replace(' ', '', $row->nipd);

            $mhs = Mahasiswa::where('nim', $nipd)->first();

            $existData = DB::select("SELECT * FROM imp_gici.krs
                WHERE kode_mk = ? AND semester = ? AND nim = ?",
                [$kodeMk, $idSmt, $nipd]);

            if (count($existData) > 0) {
                $insert = [
                    'error' => "{'nim' : ".$nipd.", 'kode_mk': ".$kodeMk.", 'semester': ".$idSmt.", 'module: 'krs'}",
                    'dchange' => date('Y-m-d H:i:s')
                ];
                DB::table('imp_gici.error')->insert($insert);
                $totalError++;
            } else {
                $insert = [
                    'nim' => $nipd,
                    'nama' => $mhs->nm_mhs,
                    'kode_mk' => $row->kode_mk,
                    'nama_mk' => $row->nm_mk,
                    'nama_kelas' => $row->nm_kls,
                    'semester' => $row->id_smt,
                    'kode_jurusan' => $row->kode_prodi,
                ];
                DB::table('imp_gici.krs')->insert($insert);

                DB::table('nilai_smt_mhs')
                    ->where('id_kls', $row->id_kls)
                    ->where('id_reg_pd', $row->id_reg_pd)
                    ->where('soft_delete', 0)
                    ->update([
                        'is_ambildata' => 1,
                    ]);

                $totalSukses++;
            }

            // $all_id[] = $nipd;
        }

        return ResponseFormatter::success(null, "$totalSukses data yang akan di kirim ke Feeder. \n
            $totalError data tidak bisa kirim karena sudah terdaftar pada list untuk pengiriman");

        // $jumlahSukses = (int)$request->jumlah_sukses + $totalSukses;
        // $jumlahError = (int)$request->jumlah_error + $totalError;

        // $result['all_id'] = $all_id;
        // $result['jumlah_error'] = $jumlahError;
        // $result['jumlah_sukses'] = $jumlahSukses;
        // $result['error_msg'] = $errorMsg;

        // $msg = "<div class=\"alert alert-warning \" role=\"alert\">
		// 		<font color=\"#3c763d\">" . $jumlahSukses . " data yang akan di kirim ke Feeder</font><br />
		// 		<font color=\"#ce4844\" >" . $jumlahError . " data tidak bisa kirim karena sudah terdaftar pada list untuk pengiriman</font>";
        // $msg .= "</div>";

        // $result['last_notif'] = $msg;
        // $result['offset'] = $request->offset;

        // return response()->json($result);
    }

    public function kirimFeeder(Request $request)
    {
        $dataSemester = Semester::aktif()->first();
        $semester = $dataSemester->id_semester;

        $query = "SELECT *, krs.id as id_krs 
                FROM imp_gici.krs 
                INNER JOIN imp_gici.jurusan ON imp_gici.krs.kode_jurusan = imp_gici.jurusan.kode_jurusan
                WHERE imp_gici.krs.semester = ? AND imp_gici.krs.status_error != 1 LIMIT 1000";

        $datas = DB::select($query,[$semester]);

        $jobs = [];
        foreach ($datas as $row) {
            $jobs[] = new ProcessKrsFeeder($row);
        }
        
        $batch = Bus::batch($jobs)
            ->name('Sync krs untuk feeder')
            ->dispatch();

        return ResponseFormatter::success($batch, 'Proses kirim krs ke feeder berhasil dijadwalkan.');
    }

    public function syncItem(Request $request, $id)
    {
        $errorCount = 0;
        $successCount = 0;
        $errorMsg = '';

        $query = "SELECT *, krs.id as id_krs 
                FROM imp_gici.krs 
                INNER JOIN imp_gici.jurusan ON imp_gici.krs.kode_jurusan = imp_gici.jurusan.kode_jurusan
                WHERE imp_gici.krs.id = ?";

        $datas = DB::select($query,[$id]);

        foreach ($datas as $row) {
            $idProdi = $row->id_sms;
            $kodeMk = trim($row->kode_mk);
            $kelas = trim($row->nama_kelas);
            $semester = $row->semester;

            $filterKelas = "id_prodi='$idProdi' and kode_mata_kuliah='$kodeMk' and nama_kelas_kuliah LIKE '$kelas%' and id_semester='$semester' ";
            $resultKelasKuliah = $this->getListKelasKuliah($filterKelas);

            if (isset($resultKelasKuliah['data']) && $resultKelasKuliah['data'] !== []) {
                $kelasKuliahFeeder = (object)$resultKelasKuliah['data'][0];
                $idKelasFeeder[$idProdi.$kodeMk.$kelas.$semester] = $kelasKuliahFeeder->id_kelas_kuliah;
            }

            $result = $this->feederKrsService->syncKrs($row, $idKelasFeeder);
            $error_msg = $result->error_msg;

            if ($result->error_count == 0) {
                DB::table('imp_gici.krs')
                    ->where('id', $id)
                    ->update([
                        'keterangan' => '',
                        'status_error' => 1
                    ]);

                $successCount++;
            } else {
                DB::table('imp_gici.krs')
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

    private function getListKelasKuliah($filter)
    {
        $getDictionary = new NeoFeeder([
            'act' => 'GetListKelasKuliah',
            'filter' => $filter
        ]);

        return $getDictionary->getData();
    }

    private function getListMahasiswa($filter)
    {
        $getDictionary = new NeoFeeder([
            'act' => 'GetListMahasiswa',
            'filter' => $filter
        ]);

        return $getDictionary->getData();
    }

    
}
