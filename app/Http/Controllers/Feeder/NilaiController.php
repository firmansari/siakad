<?php

namespace App\Http\Controllers\Feeder;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessAmbilNilaiFeeder;
use App\Jobs\ProcessKirimNilaiFeeder;
use App\Models\FeederImportLog;
use App\Models\Semester;
use App\Services\FeederService;
use App\Space\NeoFeeder;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NilaiController extends Controller
{
    public function __construct(private FeederService $feederService)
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

            $data = $this->feederService->getNilaiSemester($semesterAktif->id_semester, $search, $limit, $offset, $orderBy, $orderSort, $filters);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);
        }

        return view('feeder.nilai.index');
    }

    public function getJumlah(Request $request)
    {
        $semester = session('ses_smt');

        $query = "SELECT count(*) as jumlah
            FROM imp_gici.nilai 
            INNER JOIN imp_gici.jurusan ON imp_gici.nilai.kode_jurusan = imp_gici.jurusan.kode_jurusan
            WHERE imp_gici.nilai.id IS NOT NULL AND SEMESTER = ? AND status_error != 1";

        $data = DB::select($query, [$semester]);

        return response()->json([
            'jumlah' => $data[0]->jumlah
        ]);
    }

    public function getJumlahAmbilData()
    {
        $dataSemester = Semester::aktif()->first();

        $semester = $dataSemester->id_semester;

        $query = "SELECT count(*) as jumlah
            FROM v_nilai_akhir
            INNER JOIN reg_pd on reg_pd.id_reg_pd = v_nilai_akhir.id_reg_pd
            INNER JOIN sms on sms.id_sms = v_nilai_akhir.id_sms
            INNER JOIN tb_mhs on tb_mhs.id_pd = reg_pd.id_pd
            WHERE (nilai_huruf <> '') AND v_nilai_akhir.soft_delete = 0
            AND id_smt = ?";

        $data = DB::select($query, [$semester]);
        return response()->json([
            'jumlah' => $data[0]->jumlah
        ]);
    }

    public function ambilData(Request $request)
    {
        $dataSemester = Semester::aktif()->first();
        $semester = $dataSemester->id_semester;

        $currentUser = auth()->user();

        $dataCollection = new Collection();

        $datas = DB::table('v_nilai_akhir')
            ->selectRaw("v_nilai_akhir.id_kls, v_nilai_akhir.id_reg_pd, reg_pd.nipd,tb_mhs.nm_mhs,v_nilai_akhir.id_smt,v_nilai_akhir.kode_mk,v_nilai_akhir.nm_mk,v_nilai_akhir.nm_kls,sms.kode_prodi,v_nilai_akhir.nilai_huruf,v_nilai_akhir.nilai_angka,v_nilai_akhir.nilai_indeks")
            ->join('reg_pd', 'reg_pd.id_reg_pd','=','v_nilai_akhir.id_reg_pd')
            ->join('sms', 'sms.id_sms', '=', 'v_nilai_akhir.id_sms')
            ->join('tb_mhs', 'tb_mhs.id_pd', '=', 'reg_pd.id_pd')
            ->where('v_nilai_akhir.nilai_huruf', '<>', '')
            ->where('v_nilai_akhir.soft_delete', 0)
            ->where('id_smt', $semester)
            ->where('v_nilai_akhir.is_ambildata', 0)
            ->orderBy('reg_pd.nipd')
            ->get();

        $groupData = collect($datas)->groupBy('nipd');
        $jobs = [];
        foreach ($groupData as $rows) {
            $jobs[] = new ProcessAmbilNilaiFeeder($rows, $currentUser);
        }

        $batch = Bus::batch($jobs)->name('AmbilNilai untuk feeder')->dispatch();

        return ResponseFormatter::success($batch, 'Proses ambil data berhasil dijadwalkan.');
    }

    public function kirimFeeder(Request $request)
    {
        $dataSemester = Semester::aktif()->first();
        $semester = $dataSemester->id_semester;

        $datas = DB::table('imp_gici.nilai')
            ->selectRaw('imp_gici.nilai.*, id_sms')
            ->join('imp_gici.jurusan', 'imp_gici.jurusan.kode_jurusan', '=', 'imp_gici.nilai.kode_jurusan')
            ->where('semester', $semester)
            ->where('status_error', '!=', 1)
            ->get();
        $groupData = collect($datas)->groupBy('nim');
        $jobs = [];

        foreach ($groupData as $rows) {
            $jobs[] = new ProcessKirimNilaiFeeder($rows);
        }

        $batch = Bus::batch($jobs)
            ->name('KirimNilai untuk feeder')
            ->dispatch();

        return ResponseFormatter::success($batch, 'Proses kirim nilai ke feeder berhasil dijadwalkan.');
    }

    public function syncItem(Request $request, $id)
    {
        $errorCount = 0;
        $successCount = 0;
        $errorMsg = '';
        $idKelasFeeder = array();

        $query = "SELECT id_sms, kode_mk, nama_kelas, semester
            FROM imp_gici.nilai
            INNER JOIN imp_gici.jurusan ON imp_gici.nilai.kode_jurusan = imp_gici.jurusan.kode_jurusan
            WHERE imp_gici.nilai.id = ?
            GROUP BY id_sms, imp_gici.jurusan.kode_jurusan, kode_mk, nama_kelas, semester";

        $dataNilais = DB::select($query, [$id]);

        foreach ($dataNilais as $row) {
            $idProdi = $row->id_sms;
            $kodeMk = trim($row->kode_mk);
            $kelas = trim($row->nama_kelas);
            $semester = $row->semester;

            $filterKelas = "id_prodi='$idProdi' and kode_mata_kuliah='$kodeMk' and nama_kelas_kuliah LIKE '$kelas%' and id_semester='$semester' ";
            $resultKelasKuliah = $this->getListKelasKuliah($filterKelas);
            if ($resultKelasKuliah['error_code'] == '0') {
                $resultKelasKuliah = (object)$resultKelasKuliah['data'][0];
                if ($resultKelasKuliah) {
                    $idKelasFeeder[$idProdi.$kodeMk.$kelas.$semester] = $resultKelasKuliah->id_kelas_kuliah;
                }
            } else {
                $errorCount++;
                $errorMsg = $resultKelasKuliah['error_desc'];
            }
        }

        $query = "SELECT *, imp_gici.nilai.id as id_krs
            FROM imp_gici.nilai 
            INNER JOIN imp_gici.jurusan ON imp_gici.nilai.kode_jurusan = imp_gici.jurusan.kode_jurusan 
            WHERE imp_gici.nilai.id = ?";

        $data = DB::select($query, [$id]);

        foreach ($data as $row) {
            $result = $this->syncRow($row, $idKelasFeeder);
            if ($result->error_count == 0) {
                DB::table('imp_gici.nilai')
                    ->where('id', $id)
                    ->update([
                        'keterangan' => '',
                        'status_error' => 1
                    ]);

                $successCount++;
            } else {
                DB::table('imp_gici.nilai')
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

    private function syncRow($row, $idKelasFeeder)
    {
        $errorCount = 0;
        $errorMsg = '';

        $nim = trim($row->nim);
        $idProdi = $row->id_sms;
        $kodeMk = trim($row->kode_mk);
        $kelas = trim($row->nama_kelas);
        $semester = $row->semester;
        $idSp = config('services.gicilab.id_sp');

        $filterMhs = "nim='$nim' and id_perguruan_tinggi='$idSp'";
        $resultMahasiswa = $this->getListMahasiswa($filterMhs);

        if ($resultMahasiswa['error_code'] == '0') {
            $resultMahasiswa = (object)$resultMahasiswa['data'][0];
            if ($resultMahasiswa) {
                $idRegistrasiMahasiswa = $resultMahasiswa->id_registrasi_mahasiswa;
    
                if (in_array($idProdi.$kodeMk.$kelas.$semester, array_keys($idKelasFeeder))) {
                    $idKelasKuliah = $idKelasFeeder[$idProdi.$kodeMk.$kelas.$semester];
    
                    $dataNilai = array(
                        'nilai_angka' => $row->nilai_angka,
                        'nilai_huruf' => $row->nilai_huruf,
                        'nilai_indeks' => $row->nilai_indek
                    );
                } else {
                    $errorMsg = "Pastikan kelas sudah dibuat";
                    $errorCount++;
                }
            } else {
                $errorMsg = "Mahasiswa ini tidak ada di feeder";
                $errorCount++;
            }
        } else {
            $errorMsg = $resultMahasiswa['error_desc'];
            $errorCount++;
        }

        if ($errorCount == 0) {
            $result = $this->updateNilaiPerkuliahanKelas($idKelasKuliah, $idRegistrasiMahasiswa, $dataNilai);
            $saveResult = $result;
            if ($result['error_code'] == '0') {
                $result = (object)$result['data'];
                $idKelasKuliah = $result->id_kelas_kuliah;
                $idRegistrasiMahasiswa = $result->id_registrasi_mahasiswa;

                FeederImportLog::create([
                    'act' => 'UpdateNilaiPerkuliahanKelas',
                    'status' => 'success',
                    'description' => 'Nilai berhasil di import ke feeder',
                    'response_data' => $saveResult
                ]);

            } else {
                $errorMsg = $result['error_desc'];
                $errorCount++;

                FeederImportLog::create([
                    'act' => 'UpdateNilaiPerkuliahanKelas',
                    'status' => 'error',
                    'description' => 'Nilai gagal di import ke feeder',
                    'response_data' => $saveResult
                ]);
            }
        }

        return (object) array(
            'error_count' => $errorCount,
            'error_msg' => $errorMsg
        );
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

    private function updateNilaiPerkuliahanKelas($idKelasKuliah, $idRegistrasiMahasiswa, $data)
    {
        // demo
        // return [
        //     'error_code' => 0,
        //     'error_desc' => '',
        //     'data' => [
        //         'id_registrasi_mahasiswa' => 'ee16a45b-c169-4132-9b70-1e87bdf4e6cd',
        //         'id_kelas_kuliah' => '71be5601-64e9-4e7d-b15f-0afa5b4732b9',
        //     ]
        // ];

        $getDictionary = new NeoFeeder([
            'act' => 'UpdateNilaiPerkuliahanKelas',
            'key' => array(
                'id_kelas_kuliah' => $idKelasKuliah,
                'id_registrasi_mahasiswa' => $idRegistrasiMahasiswa
            ),
            'record' => $data
        ]);

        return $getDictionary->getData();
    }
}
