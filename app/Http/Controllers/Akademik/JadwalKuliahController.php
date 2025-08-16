<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Http\Requests\JadwalKuliah\StoreRequest;
use App\Http\Requests\JadwalKuliah\UpdateRequest;
use App\Models\Lokasi;
use App\Models\Prodi;
use App\Models\Semester;
use App\Services\JadwalKuliahService;
use Illuminate\Http\Request;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Illuminate\Support\Facades\DB;

class JadwalKuliahController extends Controller
{
    public function __construct(private JadwalKuliahService $jadwalKuliahService,
        private PermissionService $permissionService)
    {
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;
            $semester = $request->semester;
            $prodi = $request->prodi;

            $orderBy = '';
            $orderSort = 'asc';
            if ($request->has('order')) {
                $indexOrder = $request->order[0]['column'];
                if ($request->columns[$indexOrder]['orderable'] == 'true') {
                    $orderBy = $request->columns[$indexOrder]['data'];
                    $orderSort = $request->order[0]['dir'];
                }
            }

            $filters = [];
            $filters = [
                'semester' => $semester,
                'prodi' => $prodi,
            ];

            $data = $this->jadwalKuliahService->getData($search, $limit, $offset, $orderBy, $orderSort, $filters);
            $permission = $this->permissionService->getPermission(auth()->user(), 'jadwal_kuliah');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
            ]);
        }

        $semesters = Semester::where('tahun', '<', date('Y'))->orWhere('aktif', '1')
            ->orderBy('tahun', 'desc')->get();

        // Angkatan
        $angkatan = DB::select("SELECT distinct a.thn_angkatan
        FROM tb_mhs a 
        INNER JOIN tbr_lokasi b ON a.kode_lokasi = b.kode
        ORDER BY a.thn_angkatan desc");

        // Semester Aktif
        $semesterAktif = Semester::aktif()->first();

        // Prodi
        $prodis = Prodi::with('jenjang')->gici()->get();

        // Lokasi
        $currentUser = auth()->user();

        if ($currentUser->lokasi == 'Z') {
            $listLokasi = Lokasi::where('kode', '<>', 'z')->orderBy('kode')->get();
        } else {
            $listLokasi = Lokasi::where('kode', $currentUser->lokasi)->orderBy('kode')->get();
        }

        return view('akademik.jadwal_kuliah.index', [
            'semesters' => $semesters,
            'angkatan' => $angkatan,
            'prodis' => $prodis,
            'semester_aktif' => $semesterAktif,
            'locations' => $listLokasi,
        ]);
    }

    public function store(StoreRequest $request)
    {
        $data = $request->getData();
        $result = $this->jadwalKuliahService->insert($data);
        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }
        return ResponseFormatter::error(null, $result['message']);
    }

    public function update(UpdateRequest $request, $id)
    {
        $data = $request->getData();
        $result = $this->jadwalKuliahService->update($id, $data);
        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }
        return ResponseFormatter::error(null, $result['message']);
    }

    public function destroy($id)
    {
        $result = $this->jadwalKuliahService->delete($id);
        if ($result['status']) {
            return ResponseFormatter::success(null, $result['message']);
        }
        return ResponseFormatter::error(null, $result['message']);
    }
}
