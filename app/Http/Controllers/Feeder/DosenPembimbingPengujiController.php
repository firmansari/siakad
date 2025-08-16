<?php

namespace App\Http\Controllers\Feeder;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessBimbingUjiAktivitasMahasiswaFeeder;
use App\Models\AktivitasMahasiswaPembimbing;
use App\Models\AktivitasMahasiswaPenguji;
use App\Models\Dosen;
use App\Models\Semester;
use App\Services\FeederAktivitasMahasiswaService;
use App\Services\FeederService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;

class DosenPembimbingPengujiController extends Controller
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
                'status' => $request->status ?? '',
                'jenis' => $request->jenis ?? ''
            ];

            $semesterAktif = Semester::aktif()->first();

            $data = $this->feederService->getAktivitasDosen($semesterAktif->id_semester, $search, $limit, $offset,
                $orderBy, $orderSort, $filters);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);
        }
        return view('feeder.pembimbing_penguji.index');
    }

    public function ambilDataPembimbing(Request $request)
    {
        $dataSemester = Semester::aktif()->first();

        $semester = $dataSemester->id_semester;

        $limit = $request->offset ?? 1;

        $totalError = 0;
        $totalSukses = 0;
        $errorMsg = '';

        $query = "SELECT a.id_bimb_mhs, b.id_smt, b.id_akt_mhs, c.nidn, c.nm_sdm, a.urutan_promotor, a.id_katgiat, d.kode_prodi
            FROM bimbing_mhs a
            INNER JOIN akt_mhs b ON b.id_akt_mhs = a.id_akt_mhs
            INNER JOIN sdm c ON c.id_sdm = a.id_sdm
            INNER JOIN sms d ON d.id_sms = b.id_sms
            WHERE b.id_smt = ? AND a.is_ambildata = 0 LIMIT ?";

        $datas = DB::select($query, [$semester, $limit]);
        foreach ($datas as $row) {
            $semester = $row->id_smt;
            $kodeJurusan = $row->kode_prodi;
            $nidn = $row->nidn;
            $idAktivitas = $row->id_akt_mhs;
            $namaDosen = $row->nm_sdm;
            $urutan = $row->urutan_promotor;
            $kategoriKegiatan = $row->id_katgiat;
            $jenis = 1;

            $existData = DB::select("SELECT * FROM imp_gici.aktivitas_bimbing_uji WHERE id_aktivitas = ? AND nidn_dosen = ?", [$idAktivitas, $nidn]);
            if (count($existData) > 0) {
                $insert = [
                    'error' => "{ 'id_jenis_akt': $idAktivitas , 'semester': $semester , 'nidn: $nidn , 'module': 'dosen pembimbing & penguji' }",
                    'dchange' => date('Y-m-d H:i:s'),
                ];
                DB::table('imp_gici.error')->insert($insert);
                $totalError++;
            } else {
                $insert = [
                    'semester' => $semester,
                    'nidn_dosen' => $nidn,
                    'id_aktivitas' => $idAktivitas,
                    'nama_dosen' => $namaDosen,
                    'urutan' => $urutan,
                    'kategori_kegiatan' => $kategoriKegiatan,
                    'jenis' => $jenis,
                    'kode_jurusan' => $kodeJurusan
                ];

                DB::table('imp_gici.aktivitas_bimbing_uji')->insert($insert);

                DB::table('bimbing_mhs')
                    ->where('id_bimb_mhs', $row->id_bimb_mhs)
                    ->update([
                        'is_ambildata' => 1
                    ]);

                $totalSukses++;
            }
        }

        return ResponseFormatter::success(null, "$totalSukses data yang akan di kirim ke Feeder. \n
            $totalError data tidak bisa kirim karena sudah terdaftar pada list untuk pengiriman");
    }

    public function ambilDataPenguji(Request $request)
    {
        $dataSemester = Semester::aktif()->first();

        $semester = $dataSemester->id_semester;

        $limit = $request->offset ?? 1;

        $totalError = 0;
        $totalSukses = 0;
        $errorMsg = '';

        $query = "SELECT a.id_uji_mhs, b.id_smt, b.id_akt_mhs, c.nidn, c.nm_sdm, a.urutan_uji, a.id_katgiat, d.kode_prodi
            FROM uji_mhs a
            INNER JOIN akt_mhs b ON b.id_akt_mhs = a.id_akt_mhs
            INNER JOIN sdm c ON c.id_sdm = a.id_sdm
            INNER JOIN sms d ON d.id_sms = b.id_sms
            WHERE b.id_smt = ? AND a.is_ambildata = 0 LIMIT ?";

        $datas = DB::select($query, [$semester, $limit]);
        foreach ($datas as $row) {
            $semester = $row->id_smt;
            $kodeJurusan = $row->kode_prodi;
            $nidn = $row->nidn;
            $idAktivitas = $row->id_akt_mhs;
            $namaDosen = $row->nm_sdm;
            $urutan = $row->urutan_uji;
            $kategoriKegiatan = $row->id_katgiat;
            $jenis = 2;

            $existData = DB::select("SELECT * FROM imp_gici.aktivitas_bimbing_uji WHERE id_aktivitas = ? AND nidn_dosen = ? AND jenis=2", [$idAktivitas, $nidn]);
            if (count($existData) > 0) {
                $insert = [
                    'error' => "{ 'id_jenis_akt': $idAktivitas , 'semester': $semester , 'nidn: $nidn , 'module': 'dosen pembimbing & penguji' }",
                    'dchange' => date('Y-m-d H:i:s'),
                ];
                DB::table('imp_gici.error')->insert($insert);
                $totalError++;
            } else {
                $insert = [
                    'semester' => $semester,
                    'nidn_dosen' => $nidn,
                    'id_aktivitas' => $idAktivitas,
                    'nama_dosen' => $namaDosen,
                    'urutan' => $urutan,
                    'kategori_kegiatan' => $kategoriKegiatan,
                    'jenis' => $jenis,
                    'kode_jurusan' => $kodeJurusan
                ];

                DB::table('imp_gici.aktivitas_bimbing_uji')->insert($insert);

                DB::table('uji_mhs')
                    ->where('id_uji_mhs', $row->id_uji_mhs)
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

        $query = "SELECT a.*, b.id_aktivitas_feeder, b.judul
            FROM imp_gici.aktivitas_bimbing_uji a
            INNER JOIN imp_gici.aktivitas_mahasiswa b ON b.ket = a.id_aktivitas
            INNER JOIN imp_gici.jurusan c ON c.kode_jurusan = a.kode_jurusan
            WHERE b.semester = ? AND a.status_error != 1 AND a.jenis = ?";

        $datas = DB::select($query, [$semester, 1]);

        $jobs = [];
        foreach ($datas as $row) {
            $jobs[] = new ProcessBimbingUjiAktivitasMahasiswaFeeder($row, 1);
        }

        $batch1 = Bus::batch($jobs)
            ->name('Sync Pembimbing Aktivitas Mahasiswa untuk feeder')
            ->dispatch();

        $dataPenguji = DB::select($query, [$semester, 2]);
        $jobs = [];
        foreach ($dataPenguji as $row) {
            $jobs[] = new ProcessBimbingUjiAktivitasMahasiswaFeeder($row, 2);
        }

        $batch2 = Bus::batch($jobs)
            ->name('Sync Penguji Aktivitas Mahasiswa untuk feeder')
            ->dispatch();

        return ResponseFormatter::success([$batch1, $batch2], 'Proses synkron data pembimbing / penguji aktivitas mahasiswa ke feeder berhasil dijadwalkan.');
    }

    public function syncItem(Request $request, $id)
    {
        $dataSemester = Semester::aktif()->first();
        $semester = $dataSemester->id_semester;

        $errorCount = 0;
        $successCount = 0;
        $errorMsg = '';

        $query = "SELECT a.*, b.id_aktivitas_feeder, b.judul
        FROM imp_gici.aktivitas_bimbing_uji a
        INNER JOIN imp_gici.aktivitas_mahasiswa b ON b.ket = a.id_aktivitas
        INNER JOIN imp_gici.jurusan c ON c.kode_jurusan = a.kode_jurusan
        WHERE b.semester = ? AND a.status_error != 1 AND a.id = ?";

        $datas = DB::select($query, [$semester, $id]);

        foreach ($datas as $row) {
            if ($row->jenis == 1) {
                $result = $this->feederAktivitasMahasiswaService->syncPembimbingAktivitasMahasiswa($row);
            } elseif ($row->jenis == 2) {
                $result = $this->feederAktivitasMahasiswaService->syncPengujiAktivitasMahasiswa($row);
            }

            $error_msg = $result->error_msg;

            if ($result->error_count == 0) {
                if ($row->jenis == 1) {
                    DB::table('imp_gici.aktivitas_bimbing_uji')
                        ->where('id', $id)
                        ->update([
                            'keterangan' => '',
                            'status_error' => 1,
                            'id_bimbing_mahasiswa_feeder' => $result->id_pembimbing_mahasiswa,
                        ]);
                } elseif ($row->jenis == 2) {
                    DB::table('imp_gici.aktivitas_bimbing_uji')
                        ->where('id', $id)
                        ->update([
                            'keterangan' => '',
                            'status_error' => 1,
                            'id_uji_feeder' => $result->id_uji,
                        ]);
                } 

                $successCount++;
            } else {
                DB::table('imp_gici.aktivitas_bimbing_uji')
                    ->where('id', $id)
                    ->update([
                        'keterangan' => $error_msg,
                        'status_error' => 2
                    ]);

                $errorCount++;
            }
        }

        if ($successCount == 0) {
            if ($errorCount > 0) {
                return ResponseFormatter::error(null, $errorMsg);
            } else {
                return ResponseFormatter::error(null, 'Data tidak ada yang di sync');
            }
        } else {
            return ResponseFormatter::success(null, 'Data berhasil di sync');
        }
    }

    public function hapus(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $item = DB::table('imp_gici.aktivitas_bimbing_uji')->select('id', 'id_aktivitas', 'nidn_dosen', 'jenis')->where('id', $id)->first();

            DB::table('imp_gici.aktivitas_bimbing_uji')->where('id', $id)
                ->where('status_error', '!=', 1)
                ->delete();

            $sdm = Dosen::where('nidn', $item->nidn_dosen)->first();

            if ($item->jenis == 1) {
                $bimbingAktMhs = AktivitasMahasiswaPembimbing::where('id_akt_mhs', $item->id_aktivitas)
                    ->where('id_sdm', $sdm->id_sdm)->first();

                $bimbingAktMhs->update([
                    'is_ambildata' => 0
                ]);
            } elseif ($item->jenis == 2) {
                $ujiAktMhs = AktivitasMahasiswaPenguji::where('id_akt_mhs', $item->id_aktivitas)
                    ->where('id_sdm', $sdm->id_sdm)->first();

                $ujiAktMhs->update([
                    'is_ambildata' => 0
                ]);
            }

            DB::commit();

            return ResponseFormatter::success(null, 'Data berhasil dihapus');

        } catch (\Throwable $th) {
            DB::rollBack();

            return ResponseFormatter::error(null, 'Terjadi Error. Error: '.$th->getMessage());
            //throw $th;
        }
    }
}
