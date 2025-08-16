<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\KelasKuliah\StoreMhsRequest;
use App\Http\Requests\KelasKuliah\UpdateRequest;
use App\Http\Requests\StoreKelasKuliahRequest;
use App\Http\Requests\StorePengajaranRequest;
use App\Http\Requests\UpdatePengajaranRequest;
use App\Models\KelasKuliah;
use App\Models\Lokasi;
use App\Models\Prodi;
use App\Models\Semester;
use App\Services\KelasKuliahService;
use App\Services\MatkulService;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KelasKuliahController extends Controller
{
    public function __construct(private PermissionService $permissionService,
        private KelasKuliahService $kelasKuliahService, private MatkulService $matkulService)
    {
        $this->middleware('permission:data.kelaskuliah.view');
    }

    public function index(Request $request)
    {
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
        
        $prodis = Prodi::with('jenjang')->gici()->orderBy('smt_mulai')->get();
        $semesters = Semester::where('tahun', '<=', date('Y'))->orderBy('tahun', 'desc')->get();
        $semesterAktif = Semester::aktif()->first();
        $lokasi = Lokasi::where('kode', '<>', 'Z')->get();

        return view('admin.kelas_kuliah.index', [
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

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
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
            $prodi = $request->prodi;
            $filters = ['prodi' => $prodi];

            $items = null;
            if ($prodi) {
                $datas = $this->matkulService->getPerPage($search, 10, 0, 'kode_mk', 'asc', $filters);
               $items = $datas['items'];
            }

            return response()->json($items);
        }
    }

    public function store(StoreKelasKuliahRequest $request)
    {
        $data = $request->getData();
        $result = $this->kelasKuliahService->insert($data);

        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function storePengajaran(StorePengajaranRequest $request, $id)
    {
        $data = $request->getData();

        $data['id_kls'] = $id;

        $result = $this->kelasKuliahService->insertPengajaran($data);

        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function storeMhs(StoreMhsRequest $request, $id)
    {
        $data = $request->getData();
        $data['id_kls'] = $id;

        $result = $this->kelasKuliahService->insertMahasiswa($data);

        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function show($id)
    {
        $item = KelasKuliah::with(['matkul', 'semester'])->where('soft_delete', 0)->where('id_kls', $id)->first();
        $prodi = Prodi::with('jenjang')->where('id_sms', $item->id_sms)->first();

        $angkatans = DB::select("select distinct thn_angkatan as tahun from 
        v_mahasiswa where sttaktif is null order by thn_angkatan desc");

        $semesterAktif = Semester::aktif()->first();
        $semesters = Semester::where('tahun', '<=', date('Y'))->orderBy('tahun', 'desc')->get();
        $lokasi = Lokasi::where('kode', '<>', 'Z')->get();
        $prodis = Prodi::gici()->with('jenjang')->orderBy('smt_mulai')->get();

        return view('admin.kelas_kuliah.show', [
            'item' => $item,
            'prodi' => $prodi,
            'angkatans' => $angkatans,
            'semesterAktif' => $semesterAktif,
            'semesters' => $semesters,
            'lokasi' => $lokasi,
            'prodis' => $prodis,
        ]);
    }

    public function update(UpdateRequest $request, $id)
    {
        $data = $request->getData();

        $result = $this->kelasKuliahService->update($id, $data);

        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function updatePengajaran(UpdatePengajaranRequest $request, $id)
    {
        $data = $request->getData();

        $result = $this->kelasKuliahService->updatePenugasan($id, $data);

        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function destroy($id)
    {
        $result = $this->kelasKuliahService->delete($id);

        if ($result) {
            return ResponseFormatter::success(null, 'Data berhasil dihapus');
        }
    }

    public function destroyPengajaran($id)
    {
        $result = $this->kelasKuliahService->deletePengajaran($id);

        if ($result) {
            return ResponseFormatter::success(null, 'Data berhasil dihapus');
        }
    }

    public function destroyMhs(Request $request, $id)
    {
        $id_reg_pd = $request->id_reg_pd;

        $result = $this->kelasKuliahService->deleteMhs($id, $id_reg_pd);

        if ($result) {
            return ResponseFormatter::success(null, 'Data berhasil dihapus');
        }
    }
}
