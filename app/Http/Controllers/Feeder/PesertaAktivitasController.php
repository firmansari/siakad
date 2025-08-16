<?php

namespace App\Http\Controllers\Feeder;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessAnggotaAktivitasMahasiswaFeeder;
use App\Models\AnggotaAktivitasMahasiswa;
use App\Models\Semester;
use App\Services\FeederAktivitasMahasiswaService;
use App\Services\FeederService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;

class PesertaAktivitasController extends Controller
{
    public function __construct(private FeederService $feederService,
        private FeederAktivitasMahasiswaService $feederAktivitasMahasiswaService)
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

            $data = $this->feederService->getPesertaAktivitas($semesterAktif->id_semester, $search, $limit, $offset, $orderBy, $orderSort, $filters);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);
        }

        return view('feeder.peserta_aktivitas.index');
    }

    public function ambilData(Request $request)
    {
        $dataSemester = Semester::aktif()->first();

        $semester = $dataSemester->id_semester;

        $limit = $request->offset ?? 1;

        $totalError = 0;
        $totalSukses = 0;
        $errorMsg = '';

        $query = "SELECT b.id_smt, a.id_akt_mhs,d.nipd,a.id_reg_pd,a.nm_pd,a.jns_peran_mhs,b.id_sms,c.kode_prodi
            FROM anggota_akt_mhs a
            INNER JOIN akt_mhs b ON b.id_akt_mhs = a.id_akt_mhs
            INNER JOIN sms c ON c.id_sms = b.id_sms
            INNER JOIN reg_pd d ON d.id_reg_pd = a.id_reg_pd AND d.soft_delete = 0
            WHERE b.id_smt = '$semester' AND a.is_ambildata = 0 LIMIT $limit";

        $datas = DB::select($query);

        foreach ($datas as $row) {
            $semester = $row->id_smt;
            $kodeJurusan = $row->kode_prodi;
            $nim = $row->nipd;
            $nama = $row->nm_pd;
            $jenisPeran = $row->jns_peran_mhs;

            $existData = DB::select("SELECT * FROM imp_gici.aktivitas_anggota WHERE id_aktivitas = '$row->id_akt_mhs'");

            if (count($existData) > 0) {
                $insert = [
                    'error' => "{'id_jenis_akt' : $row->id_akt_mhs,'semester ':$row->id_smt,'nim:' $row->nipd ,'module':anggota aktivitas mahasiswa}",
                    'dchange' => date('Y-m-d H:i:s')
                ];
                DB::table('imp_gici.error')->insert($insert);
                $totalError++;
            } else {
                $insert = [
                    'semester' => $semester,
                    'kode_jurusan' => $kodeJurusan,
                    'id_aktivitas' => $row->id_akt_mhs,
                    'nim' => $nim,
                    'nama' => $nama,
                    'jenis_peran' => $jenisPeran,
                ];

                DB::table('imp_gici.aktivitas_anggota')->insert($insert);

                DB::table('anggota_akt_mhs')
                    ->where('id_akt_mhs', $row->id_akt_mhs)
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

        $query = "SELECT a.*, c.id_sms, b.id_aktivitas_feeder
            FROM imp_gici.aktivitas_anggota a
            INNER JOIN imp_gici.aktivitas_mahasiswa b ON b.ket = a.id_aktivitas
            INNER JOIN imp_gici.jurusan c ON c.kode_jurusan = a.kode_jurusan
            WHERE b.semester = ? AND a.status_error != 1";
        
        $datas = DB::select($query, [$semester]);
        
        $jobs = [];

        foreach ($datas as $row) {
            $jobs[] = new ProcessAnggotaAktivitasMahasiswaFeeder($row);
        }

        $batch = Bus::batch($jobs)
            ->name('Sync Anggota / Peserta Aktivitas Mahasiswa untuk feeder')
            ->dispatch();

        return ResponseFormatter::success($batch, 'Proses synkron data anggota / peserta aktivitas mahasiswa ke feeder berhasil dijadwalkan.');
    }

    public function syncItem(Request $request, $id)
    {
        $dataSemester = Semester::aktif()->first();
        $semester = $dataSemester->id_semester;

        $errorCount = 0;
        $successCount = 0;
        $errorMsg = '';

        $query = "SELECT a.*, c.id_sms, b.id_aktivitas_feeder
            FROM imp_gici.aktivitas_anggota a
            INNER JOIN imp_gici.aktivitas_mahasiswa b ON b.ket = a.id_aktivitas
            INNER JOIN imp_gici.jurusan c ON c.kode_jurusan = a.kode_jurusan
            WHERE b.semester = ? AND a.status_error != 1 AND a.id = ?";

        $datas = DB::select($query, [$semester, $id]);

        foreach ($datas as $row) {
            $result = $this->feederAktivitasMahasiswaService->syncPesertaAktivitasMahasiswa($row);
            $error_msg = $result->error_msg;

            if ($result->error_count == 0) {
                DB::table('imp_gici.aktivitas_anggota')
                    ->where('id', $id)
                    ->update([
                        'keterangan' => '',
                        'status_error' => 1,
                        'id_anggota_feeder' => $result->id_anggota,
                    ]);

                $successCount++;
            } else {
                DB::table('imp_gici.aktivitas_anggota')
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
        $item = DB::table('imp_gici.aktivitas_anggota')->select('id', 'id_aktivitas')->where('id', $id)->where('status_error', '!=', 1)->first();

        DB::table('imp_gici.aktivitas_anggota')->where('id', $id)->where('status_error', '!=', 1)->delete();

        $anggotaAktMhs = AnggotaAktivitasMahasiswa::where('id_akt_mhs', $item->id_aktivitas)->first();
        $anggotaAktMhs->update([
            'is_ambildata' => 0
        ]);

        return ResponseFormatter::success(null, 'Data berhasil dihapus');
    }
}
