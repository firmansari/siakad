<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Http\Requests\KelasKuliah\StoreMhsBulkRequest;
use App\Http\Requests\KelasKuliah\StoreMhsRequest;
use App\Http\Requests\KelasKuliah\UpdateRequest;
use App\Http\Requests\KelasKuliah\StoreRequest;
use App\Http\Requests\StorePengajaranRequest;
use App\Http\Requests\UpdatePengajaranRequest;
use App\Models\HistoryPendidikan;
use App\Models\KelasKuliah;
use App\Models\Kurikulum;
use App\Models\Lokasi;
use App\Models\Mahasiswa;
use App\Models\NilaiSemester;
use App\Models\Prodi;
use App\Models\Prodi2;
use App\Models\Semester;
use App\Services\KelasKuliahService;
use App\Services\KrsService;
use App\Services\MatkulService;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KelasKuliahController extends Controller
{
    public function __construct(private PermissionService $permissionService,
        private KelasKuliahService $kelasKuliahService, private MatkulService $matkulService,
        private KrsService $krsService)
    {
        
    }

    public function index(Request $request)
    {
        $currentUser = auth()->user();

        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;
            $prodi = $request->prodi;
            $semester = $request->semester;
            $lokasi = $request->lokasi;

            $orderBy = '';
            $orderSort = 'asc';
            if ($request->has('order')) {
                $indexOrder = $request->order[0]['column'];
                if ($request->columns[$indexOrder]['orderable'] == 'true') {
                    $orderBy = $request->columns[$indexOrder]['data'];
                    $orderSort = $request->order[0]['dir'];
                }
            }

            if ($currentUser->lokasi == 'Z') {
                $lokasi = $request->lokasi;
            } else {
                $lokasi = $currentUser->lokasi;
            }

            $filters = [
                'prodi' => $prodi,
                'semester' => $semester,
                'lokasi' => $lokasi
            ];

            $data = $this->kelasKuliahService->getPerPage($search, $limit, $offset, $orderBy, $orderSort, $filters);
            $permission = $this->permissionService->getPermission(auth()->user(), 'kelas_kuliah');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission
            ]);
        }

        if ($currentUser->lokasi == 'Z') {
            $lokasi = Lokasi::where('kode', '<>', 'z')->orderBy('kode')->get();
            $prodis = Prodi2::orderBy('smt_mulai')->get();
        } else {
            $lokasi = Lokasi::where('kode', $currentUser->lokasi)->orderBy('kode')->get();
            $prodis = $currentUser->prodis;
        }

        // $prodis = Prodi::gici()->with('jenjang')->orderBy('smt_mulai')->get();

        $semesterAktif = Semester::aktif()->first();
        $semesters = Semester::where('tahun', '<=', date('Y'))->orderBy('tahun', 'desc')->get();
        $permission = $this->permissionService->getPermission(auth()->user(), 'nilai');

        return view('akademik.kelas_kuliah.index', [
            'prodis' => $prodis,
            'semesters' => $semesters,
            'lokasi' => $lokasi,
            'semesterAktif' => $semesterAktif
        ]);
    }

    public function dataMhs(Request $request, $id)
    {
        if ($request->ajax()) {
            
            $data = $this->kelasKuliahService->getMhsInKls($id);
            $permission = $this->permissionService->getPermission(auth()->user(), 'kelas_kuliah');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
            ]);
        }
    }

    public function dataDosen(Request $request, $id, KelasKuliahService $kelasKuliahService)
    {
        if ($request->ajax()) {
            $data = $kelasKuliahService->getDosenInKls($id);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);
        }
    }

    public function dataPenugasanDosen(Request $request, KelasKuliahService $kelasKuliahService)
    {
        if ($request->ajax()) {
            $data = $kelasKuliahService->getPenugasanDosen();

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);
        }
    }

    public function dataMatKul(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $kurikulum = $request->kurikulum;
            
            $items = $this->matkulService->getMatkulKurikulum($kurikulum, $search);

            return response()->json($items);
        }
    }

    public function dataKurikulum(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search ?? '';
            $prodi = $request->prodi;

            $kurikulum = Kurikulum::query();
            $kurikulum = $kurikulum->where('soft_delete', 0)
                ->where('id_sms', $prodi)
                ->where('is_active', 1);

            $kurikulum = $kurikulum->where('nm_kurikulum_sp', 'LIKE', '%'.$search.'%');

            $kurikulum = $kurikulum->select('id_kurikulum_sp', 'nm_kurikulum_sp')->get();
            // $kurikulum = $kurikulum->get();

            return response()->json($kurikulum);
        }
    }

    public function store(StoreRequest $request, KelasKuliahService $kelasKuliahService)
    {
        $data = $request->getData();
        $result = $kelasKuliahService->insert($data);

        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function storePengajaran(StorePengajaranRequest $request, $id, KelasKuliahService $kelasKuliahService)
    {
        $data = $request->getData();

        $data['id_kls'] = $id;

        $result = $kelasKuliahService->insertPengajaran($data);

        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function storeMhs(StoreMhsRequest $request, $id, KelasKuliahService $kelasKuliahService, KrsService $krsService)
    {
        $data = $request->getData();
        $data['id_kls'] = $id;

        // validasi mhs jika sudah ada
        $existData = NilaiSemester::where('id_kls', $id)
            ->where('id_reg_pd', $data['id_reg_pd'])
            ->where('soft_delete', 0)
            ->first();

        if ($existData) {
            return ResponseFormatter::error(null, 'Mahasiswa sudah ada di kelas perkuliahan');
        }

        $semesterAktif = Semester::aktif()->first();
        $totalSks = $krsService->getTotalKrsPerSemester($data['id_reg_pd'], $semesterAktif->id_semester);
        if ($totalSks > 24) {
            return ResponseFormatter::error(null, 'Total KRS maksimal 24 sks. total sks yang sudah diambil '.$totalSks);
        }
        
        $result = $kelasKuliahService->insertMahasiswa($data);

        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function storeMhsBulk(StoreMhsBulkRequest $request, $id, KelasKuliahService $kelasKuliahService, KrsService $krsService)
    {
        $data = $request->getData();
        $data['id_kls'] = $id;

        $idPds = explode(',', $data['id_pd']);

        $errorCount = 0;
        $successCount = 0;
        $errorMessage = '';

        $semesterAktif = Semester::aktif()->first();

        foreach ($idPds as $idPd) {
            $mhs = Mahasiswa::where('id_pd', $idPd)->first();

            $historyPendidikan = HistoryPendidikan::where('soft_delete', 0)
                ->where('id_pd', $idPd)->first();

            if (!$historyPendidikan) {
                $errorCount++;
                $errorMessage = 'Mahasiswa dengan nim '.$mhs->nim.' belum ada history pendidikan. Silahkan cek kembali';
            }

            if ($errorCount > 0) {
                break;
            }

            $existData = NilaiSemester::where('id_kls', $id)
                ->where('id_reg_pd', $historyPendidikan->id_reg_pd)
                ->where('soft_delete', 0)
                ->first();

            if ($existData) {
                $errorCount++;
                $errorMessage = 'Mahasiswa dengan nim '.$historyPendidikan->nipd.' sudah ada di kelas';
            }

            if ($errorCount > 0) {
                break;
            }

            $totalSks = $krsService->getTotalKrsPerSemester($historyPendidikan->id_reg_pd, $semesterAktif->id_semester);
            if ($totalSks > 24) {
                $errorCount++;
                $errorMessage = 'Total KRS '.$mhs->nm_mhs.' maksimal 24 sks. total sks yang sudah diambil '.$totalSks;
            }

            if ($errorCount > 0) {
                break;
            }

            $dataInsert = [
                'id_kls' => $id,
                'id_reg_pd' => $historyPendidikan->id_reg_pd,
                'asal_data' => 9,
                'last_update' => now(),
                'soft_delete' => 0,
                'id_updater' => auth()->user()->id,
                'last_sync' => null,
                'csf' => 0
            ];

            $result = $kelasKuliahService->insertMahasiswa($dataInsert);

            if (!$result['status']) {
                $errorCount++;
                $errorMessage = $result['message'];
            }

            if ($errorCount > 0) {
                break;
            }

            $successCount++;
        }

        return ResponseFormatter::success(null, "$successCount data berhasil ditambahkan.");
    }

    public function show($id)
    {
        $item = KelasKuliah::with(['matkul', 'semester', 'kurikulum'])->where('soft_delete', 0)->where('id_kls', $id)->first();
        $prodi = Prodi::with('jenjang')->where('id_sms', $item->id_sms)->first();

        $angkatans = DB::select("select distinct thn_angkatan as tahun from 
        v_mahasiswa where sttaktif is null order by thn_angkatan desc");

        $semesterAktif = Semester::aktif()->first();
        $semesters = Semester::where('tahun', '<=', date('Y'))->orderBy('tahun', 'desc')->get();

        $currentUser = auth()->user();
        if ($currentUser->lokasi == 'Z') {
            $lokasi = Lokasi::where('kode', '<>', 'z')->orderBy('kode')->get();
        } else {
            $lokasi = Lokasi::where('kode', $currentUser->lokasi)->orderBy('kode')->get();
        }

        $prodis = Prodi::gici()->with('jenjang')->orderBy('smt_mulai')->get();

        $currentUser = Auth::user();

        $isStatusInputKrs = $this->krsService->isJadwalInput();

        return view('akademik.kelas_kuliah.show', [
            'item' => $item,
            'prodi' => $prodi,
            'angkatans' => $angkatans,
            'semesterAktif' => $semesterAktif,
            'semesters' => $semesters,
            'lokasi' => $lokasi,
            'prodis' => $prodis,
            'my_lokasi' => $currentUser->lokasi,
            'is_status_imput_krs' => $isStatusInputKrs
        ]);
    }

    public function update(UpdateRequest $request, $id, KelasKuliahService $kelasKuliahService)
    {
        $data = $request->getData();

        $result = $kelasKuliahService->update($id, $data);

        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function updatePengajaran(UpdatePengajaranRequest $request, $id, KelasKuliahService $kelasKuliahService)
    {
        $data = $request->getData();

        $result = $kelasKuliahService->updatePenugasan($id, $data);

        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function destroy($id, KelasKuliahService $kelasKuliahService)
    {
        $result = $kelasKuliahService->delete($id);

        if ($result['status']) {
            return ResponseFormatter::success(null, 'Data berhasil dihapus');
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function destroyPengajaran($id, KelasKuliahService $kelasKuliahService)
    {
        $result = $kelasKuliahService->deletePengajaran($id);

        if ($result) {
            return ResponseFormatter::success(null, 'Data berhasil dihapus');
        }
    }

    public function destroyMhs(Request $request, $id, KelasKuliahService $kelasKuliahService)
    {
        $id_reg_pd = $request->id_reg_pd;

        $result = $kelasKuliahService->deleteMhs($id, $id_reg_pd);

        if ($result) {
            return ResponseFormatter::success(null, 'Data berhasil dihapus');
        }
    }

    public function destroyMhsBulk(Request $request, $id, KelasKuliahService $kelasKuliahService)
    {
        $idRegPds = explode(',', $request->id_reg_pd);

        $errorCount = 0;
        $successCount = 0;
        $errorMessage = '';

        foreach ($idRegPds as $idRegPd) {
            $result = $kelasKuliahService->deleteMhs($id, $idRegPd);

            if (!$result) {
                $errorCount++;
                $errorMessage = $result['message'];
                break;
            } else {
                $successCount++;
            }
        }

        return ResponseFormatter::success(null, "$successCount data berhasil dihapus");

    }
}
