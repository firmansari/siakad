<?php

namespace App\Http\Controllers\Feeder;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessMhsBaruFeeder;
use App\Models\FeederImportLog;
use App\Models\HistoryPendidikan;
use App\Models\Semester;
use App\Services\FeederMhsService;
use App\Services\FeederService;
use App\Space\NeoFeeder;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    public function __construct(private FeederService $feederService, private FeederMhsService $feederMhsService)
    {

    }

    public function index(Request $request)
    {
        // $getDictionary = new NeoFeeder([
        //     'act' => 'GetListPenugasanDosen',
        //     'filter' => "NUPTK='7742769670230432'",
        //     // 'filter' => "id_mahasiswa='6de193e3-41ed-42e8-9f52-8a444f661b75'"
        //     // 'filter' => "nama_mahasiswa like 'Ahmad Faisal%' and tanggal_lahir='26-08-1996' and nama_ibu_kandung like 'Cecep Suhender%' "
        //     // 'filter' => "nama_wilayah like '%Pringsewu%' "
        //     // 'filter' => "id_wilayah like '%121000%' "
        //     // 'filter' => "id_induk_wilayah like '%121200%' "
        //     // 'filter' => "id_induk_wilayah like '121200%' "
        // ]);
        // $result = $getDictionary->getData();
        // return $result;

        // $getDictionary = new NeoFeeder([
        //     'act' => 'GetDictionary',
        //     'fungsi' => 'InsertRiwayatPendidikanMahasiswa',
        // ]);
        // return $getDictionary->getData();

        // $getDictionary = new NeoFeeder([
        //     'act' => 'GetListAktivitasMahasiswa',
        //     'filter' => "id_semester='20232'",
        //     // 'filter' => "judul LIKE '%Pengaruh Kualitas Produk, Kualitas Pelayanan Dan Harga Terhadap Kepuasan Konsumen Di Olives Petshop Ranca Ranca Bungur%'",
        //     // 'filter' => "id_aktivitas='dcaa2dde-38e9-44d5-8670-1de2d4226429'",
        //     // "limit" => "10"
        //     // 'filter' => "id_status_aktif=2",
        //     // 'filter' => "id_dosen='071fda58-26ce-457e-9bcb-5f1f92121d12'",
        // ]);
        // // return $getDictionary->getData();
        // $result = $getDictionary->getData();
        // $resultFeeder = $result['data'];

        // $dataAkt = new Collection();

        // foreach ($resultFeeder as $row) {
        //     $item = (object)$row;
        //     $dataAkt->push($item->judul);
        // }

        // $dataAkt2 = collect($dataAkt);

        // $duplicates = $dataAkt2->duplicates();

        // return $duplicates;


        // if (count($resultFeeder) == 0) {
        //     return "not found";
        // } else {
        //     return $resultFeeder;
        // }

        

        // $nama = strtoupper('Muhammad Hafidz');
        // // MUHAMMAD HAFIDZ
        // $getDictionary = new NeoFeeder([
        //     'act' => 'GetListKelasKuliah',
        //     'filter' => "id_prodi='2dd2f7bf-66ec-49d4-86cf-224863b12f16' and kode_mata_kuliah='MPK-M 10-2019' and nama_kelas_kuliah LIKE 'DM1%' and id_semester='20222' "
        // ]);
        // return $getDictionary->getData();

        // $getDictionary = new NeoFeeder([
        //     'act' => 'GetDictionary',
        //     'fungsi' => 'GetCountAktivitasMahasiswa',
        // ]);
        // return $getDictionary->getData();

        // get biodata mahasiswa
        // $getDictionary = new NeoFeeder([
        //     'act' => 'GetBiodataMahasiswa',
        //     // 'filter' => "id_mahasiswa='6de193e3-41ed-42e8-9f52-8a444f661b75'"
        //     // 'filter' => "nama_mahasiswa like 'Galih Darmawan%' and tanggal_lahir='01-10-1983' and nama_ibu_kandung like 'Ratna Komala%' "
        //     // 'filter' => "nik like '3211180110830006%' "
        //     'filter' => "nama_mahasiswa like 'Galih Darmawan%' and tanggal_lahir='01-10-1983' and nama_ibu_kandung like 'Ratna Komala%'"
        // ]);
        // $result = $getDictionary->getData();
        // return $getDictionary->getData();

        // return count($result['data']);
        //return $result['error_code'];
    
        // if (isset($result['data']) && $result['data'] !== []) {
        //     $resultMahasiswa = (object)$result['data'][0];
        //     return $resultMahasiswa->id_mahasiswa;
        // } else {
        //     return 'data is empty';
        // }

        // return $getDictionary->getData();

        // $getDictionary = new NeoFeeder([
        //     'act' => 'GetListRiwayatPendidikanMahasiswa',
        //     'filter' => "id_mahasiswa='6de193e3-41ed-42e8-9f52-8a444f661b75'"
        // ]);
        // return $getDictionary->getData();
        // $getDictionary = new NeoFeeder([
        //     'act' => 'ExportDataMahasiswaKRS',
        //     'filter' => "id_registrasi_mahasiswa='8ecad63d-eae7-4b98-a321-c16f0a551db1'"
        // ]);
        // return $getDictionary->getData();

        // $getDictionary = new NeoFeeder([
        //     'act' => 'ExportDataMahasiswa',
        //     'filter' => "nim='2431500214'"
        // ]);
        // return $getDictionary->getData();

        // $getDictionary = new NeoFeeder([
        //     'act' => 'UpdateBiodataMahasiswa',
        //     'key' => [
        //         'id_mahasiswa' => '5efe1b29-09e4-4ad0-a0b2-8f8a43de74b0'
        //     ],
        //     'record' => [
        //         'nama_mahasiswa' => 'PRAMITHA S TABANAL'
        //     ]
        // ]);
        // return $getDictionary->getData();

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

            $data = $this->feederService->getMhs($semesterAktif->id_semester, $search, $limit, $offset, $orderBy, $orderSort, $filters);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);
        }

        return view('feeder.mahasiswa.index');
    }

    public function countMhs(Request $request)
    {
        $semesterAktif = Semester::aktif()->first();

        $data = DB::scalar("SELECT count(*) FROM v_mahasiswa a INNER JOIN reg_pd b ON a.id_pd = b.id_pd AND
                                                          b.soft_delete = 0
                                                          WHERE b.mulai_smt = ?", [$semesterAktif->id_semester]);

        return response()->json([
            'total' => $data
        ]);
    }

    public function ambilData(Request $request)
    {
        $semesterAktif = Semester::aktif()->first();

        $totalSukses = 0;
        $totalError = 0;

        $data = DB::select("SELECT a.nim, a.nm_mhs, a.tmp_lahir, a.tgl_lahir, a.id_kelamin as jk, a.nik, a.id_agama,
            a.kwn, b.id_jns_daftar, b.id_jalur_masuk, b.tgl_masuk_sp, b.mulai_smt, b.id_pembiayaan, a.id_wilayah, a.nama_wilayah,
            a.kelurahan, a.a_terima_kps, a.nm_ibu_kandung, a.kd_prodi, a.id_negara, a.kode_pos, a.rt, a.rw, a.jln,
            a.nm_dsn, a.biaya_masuk_kuliah, a.nisn, coalesce(b.sks_diakui, 0) as sks_diakui,
            a.email, a.no_hp,
            b.id_reg_pd
            FROM v_mahasiswa a
            INNER JOIN reg_pd b ON a.id_pd = b.id_pd AND b.soft_delete = 0
            WHERE b.is_ambildata = 0 AND b.mulai_smt = ? ", [$semesterAktif->id_semester]);

        foreach ($data as $row) {
            $existMhs = DB::select("SELECT * FROM imp_gici.mhs WHERE nipd = ?", [$row->nim]);

            if ($existMhs) {
                $insert = [
                    'error' => "{'nim' : $row->nim, 'nm_pd' : $row->nm_mhs}",
                    'dchange' => date('Y-m-d H:i:s')
                ];
                DB::table('imp_gici.error')
                    ->insert($insert);
                $totalError++;
            } else {
                $insert = [
                    'nipd' => $row->nim,
                    'nm_pd' => $row->nm_mhs,
                    'tmpt_lahir' => $row->tmp_lahir,
                    'tgl_lahir' => $row->tgl_lahir,
                    'jk' => $row->jk,
                    'nik' => $row->nik ?? '-',
                    'nisn' => $row->nisn,
                    'id_agama' => $row->id_agama,
                    'kewarganegaraan' => $row->id_negara,
                    'kode_jurusan' => $row->kd_prodi,
                    'id_jns_daftar' => $row->id_jns_daftar,
                    'id_jalur_masuk' => $row->id_jalur_masuk,
                    'tgl_masuk_sp' => $row->tgl_masuk_sp,
                    'mulai_smt' => $row->mulai_smt,
                    'ds_kel' => $row->kelurahan ?? '',
                    'id_wil' => $row->id_wilayah,
                    'nm_ibu_kandung' => $row->nm_ibu_kandung,
                    'a_terima_kps' => $row->a_terima_kps ?? 0,
                    'nm_dsn' => $row->nm_dsn,
                    'biaya_masuk_kuliah' => $row->biaya_masuk_kuliah,
                    'sks_diakui' => $row->sks_diakui,
                    'id_pembiayaan' => $row->id_pembiayaan,
                    'stat_pd' => '',
                    'id_kebutuhan_khusus_ayah' => 0,
                    'id_kebutuhan_khusus_ibu' => 0,
                    'email' => $row->email,
                    'no_hp' => $row->no_hp,
                    'status_error' => 0,
                ];

                DB::table('imp_gici.mhs')->insert($insert);

                $historyPendidikan = HistoryPendidikan::where('id_reg_pd', $row->id_reg_pd)->first();
                $historyPendidikan->update([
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
        $query = "SELECT imp_gici.mhs.*, id_sms, year(tgl_masuk_sp) as tahun_masuk, year(tgl_lahir) as tahun_lahir,
        DATE_FORMAT(tgl_lahir,'%d-%m-%Y') as tanggal_lahir  
        FROM imp_gici.mhs
        INNER JOIN imp_gici.jurusan ON imp_gici.mhs.kode_jurusan = imp_gici.jurusan.kode_jurusan
        WHERE status_error != 1";

        $dataMhs = DB::select($query);

        $jobs = [];

        foreach ($dataMhs as $row) {
            $jobs[] = new ProcessMhsBaruFeeder($row);
        }

        $batch = Bus::batch($jobs)
            ->name('Sync mahasiswa baru untuk feeder')
            ->dispatch();

        return ResponseFormatter::success($batch, 'Proses sinkron data mahasiswa baru ke feeder berhasil dijadwalkan.');
    }

    public function syncItem(Request $request, $id)
    {
        $errorCount = 0;
        $successCount = 0;
        $errorMsg = '';

        $query = "SELECT imp_gici.mhs.*, id_sms, year(tgl_masuk_sp) as tahun_masuk, year(tgl_lahir) as tahun_lahir,
        DATE_FORMAT(tgl_lahir,'%d-%m-%Y') as tanggal_lahir  
        FROM imp_gici.mhs
        INNER JOIN imp_gici.jurusan ON imp_gici.mhs.kode_jurusan = imp_gici.jurusan.kode_jurusan
        WHERE imp_gici.mhs.id = ? AND status_error != 1";

        $dataMhs = DB::select($query, [$id]);

        foreach ($dataMhs as $row) {
            $result = $this->feederMhsService->syncMhs($row);
            if ($result->error_count == 0) {
                DB::table('imp_gici.mhs')
                    ->where('id', $id)
                    ->update([
                        'keterangan' => '',
                        'status_error' => 1
                    ]);

                $successCount++;
            } else {
                DB::table('imp_gici.mhs')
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

    public function hapus($id)
    {
        $mhs = DB::table('imp_gici.mhs')->select('id', 'nipd')->where('id', $id)->first();

        DB::table('imp_gici.mhs')->where('id', $id)->where('status_error', '!=', 1)->delete();

        $historyPendidikan = HistoryPendidikan::where('nipd', $mhs->nipd)->first();
        $historyPendidikan->update([
            'is_ambildata' => 0
        ]);

        return ResponseFormatter::success(null, 'Data berhasil dihapus');
    }
}
