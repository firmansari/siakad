<?php

namespace App\Http\Controllers\Feeder;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessAktivitasMahasiswaFeeder;
use App\Models\AktivitasMahasiswa;
use App\Models\Dosen;
use App\Models\Semester;
use App\Services\FeederAktivitasMahasiswaService;
use App\Services\FeederService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;

class AktivitasMahasiswaController extends Controller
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

            $data = $this->feederService->getAktivitasMahasiswa($semesterAktif->id_semester, $search, $limit, $offset,
                $orderBy, $orderSort, $filters);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);
        }
        return view('feeder.aktivitas_mahasiswa.index');
    }

    public function ambilData(Request $request)
    {
        $dataSemester = Semester::aktif()->first();
        $semester = $dataSemester->id_semester;

        $limit = $request->offset ?? 1;

        $totalError = 0;
        $totalSukses = 0;
        $errorMsg = '';

        $query = "SELECT a.*, b.kode_prodi
            FROM akt_mhs a 
            INNER JOIN sms b ON b.id_sms = a.id_sms
            WHERE a.id_smt = ? AND a.is_ambildata = 0 LIMIT ?";

        $datas = DB::select($query, [$semester, $limit]);

        foreach ($datas as $row) {
            $semester = $row->id_smt;
            $kodeJurusan = $row->kode_prodi;
            $judul = $row->judul_akt_mhs;
            $lokasi = $row->lokasi_kegiatan ?? '';
            $nomorSk = $row->sk_tugas ?? '';
            $tanggalSk = $row->tgl_sk_tugas ?? '';
            $jenisAnggota = $row->a_komunal;
            $idJenisAkt = $row->id_jns_akt_mhs;
            $ket = $row->id_akt_mhs;

            $existData = DB::select("SELECT * FROM imp_gici.aktivitas_mahasiswa WHERE ket = ?", [$ket]);

            if (count($existData) > 0) {
                $insert = [
                    'error' => "{ 'id_jenis_akt' : '$ket', 'semester': '$semester', 'judul': '$judul', 'module': 'aktivitas mahasiswa', 'dchange': '".date('Y-m-d H:i:s')."'}",
                    'dchange' => date('Y-m-d H:i:s')
                ];
                DB::table('imp_gici.error', $insert);
                $totalError++;
            } else {
                $insert = [
                    'semester' => $semester,
                    'kode_jurusan' => $kodeJurusan,
                    'judul' => $judul,
                    'lokasi' => $lokasi,
                    'nomor_sk' => $nomorSk,
                    'tanggal_sk' => $tanggalSk,
                    'jenis_anggota' => $jenisAnggota,
                    'id_jenis_akt' => $idJenisAkt,
                    'ket' => $ket,
                    'status_error' => 0,
                    'keterangan' => ''
                ];

                DB::table('imp_gici.aktivitas_mahasiswa')->insert($insert);

                // // insert mahasiswa
                // $dataMhs = DB::select("SELECT * FROM anggota_akt_mhs WHERE id_akt_mhs=?", [$row->id_akt_mhs]);
                // foreach ($dataMhs as $rowMhs) {
                //     $insertAnggota = [
                //         'semester' => $semester,
                //         'kode_jurusan' => $kodeJurusan,
                //         'id_aktivitas' => $ket,
                //         'nim' => $rowMhs->nipd,
                //         'nama' => $rowMhs->nm_pd,
                //         'jenis_peran' => $rowMhs->jns_peran_mhs,
                //         'status_error' => 0,
                //     ];

                //     DB::table('imp_gici.aktivitas_anggota')->insert($insertAnggota);
                // }
                
                DB::table('akt_mhs')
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

        $query = "SELECT a.*, b.id_sms
            FROM imp_gici.aktivitas_mahasiswa a
            INNER JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            WHERE a.semester = ? AND a.status_error != 1";

        $datas = DB::select($query, [$semester]);

        $jobs = [];

        foreach ($datas as $row) {
            $jobs[] = new ProcessAktivitasMahasiswaFeeder($row);
        }

        $batch = Bus::batch($jobs)
            ->name('Sync Aktivitas Mahasiswa untuk feeder')
            ->dispatch();

        return ResponseFormatter::success($batch, 'Proses synkron data aktivitas mahasiswa ke feeder berhasil dijadwalkan.');
    }

    public function syncItem(Request $request, $id)
    {
        $dataSemester = Semester::aktif()->first();
        $semester = $dataSemester->id_semester;

        $errorCount = 0;
        $successCount = 0;
        $errorMsg = '';

        $query = "SELECT a.*, b.id_sms
            FROM imp_gici.aktivitas_mahasiswa a 
            INNER JOIN imp_gici.jurusan b ON a.kode_jurusan = b.kode_jurusan
            WHERE a.semester = ? AND a.id = ? AND status_error != 1";

        $datas = DB::select($query, [$semester, $id]);

        foreach ($datas as $row) {
            $result = $this->feederAktivitasMahasiswaService->syncAktivitasMahasiswa($row);
            $error_msg = $result->error_msg;

            if ($result->error_count == 0) {
                DB::table('imp_gici.aktivitas_mahasiswa')
                    ->where('id', $id)
                    ->update([
                        'keterangan' => '',
                        'status_error' => 1,
                        'id_aktivitas_feeder' => $result->id_aktivitas,
                    ]);

                $successCount++;
            } else {
                DB::table('imp_gici.aktivitas_mahasiswa')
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
        $item = DB::table('imp_gici.aktivitas_mahasiswa')->select('id', 'ket')->where('id', $id)->first();

        DB::table('imp_gici.aktivitas_mahasiswa')->where('id', $id)->where('status_error', '!=', 1)->delete();

        $aktMahasiswa = AktivitasMahasiswa::where('id_akt_mhs', $item->ket)->first();
        $aktMahasiswa->update([
            'is_ambildata' => 0
        ]);

        return ResponseFormatter::success(null, 'Data berhasil dihapus');
    }
}
