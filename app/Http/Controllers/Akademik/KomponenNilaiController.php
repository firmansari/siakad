<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Http\Requests\KomponenNilai\StoreRequest;
use App\Http\Requests\KomponenNilai\UpdateRequest;
use App\Models\Bobot;
use App\Models\BobotIsi;
use App\Models\Prodi;
use App\Models\Semester;
use App\Models\TahunAjaran;
use App\Services\KomponenPenilaianService;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;

class KomponenNilaiController extends Controller
{
    public function __construct(private KomponenPenilaianService $komponenPenilaianService,
        private PermissionService $permissionService)
    {
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $idSms = $request->prodi;
            $tahun = $request->tahun;

            $data = $this->komponenPenilaianService->getData($idSms, $tahun);
            $permission = $this->permissionService->getPermission(auth()->user(), 'komponen_nilai');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
            ]);
        }

        $semesterAktif = Semester::aktif()->first();
        $tahunAjaran = TahunAjaran::where('id_thn_ajaran', '>=', $semesterAktif->tahun)->get();
        $prodis = Prodi::gici()->with('jenjang')->get();
        $bobots = Bobot::orderBy('urutan')->get();
        
        return view('akademik.komp_nilai.index', [
            'tahun_ajaran' => $tahunAjaran,
            'prodis' => $prodis,
            'bobots' => $bobots
        ]);
    }

    public function store(StoreRequest $request)
    {
        $data = $request->getData();

        $result = $this->komponenPenilaianService->insert($data);

        if ($result['status'] == 1) {
            return ResponseFormatter::success(null, $result['message']);
        } else {
            return ResponseFormatter::error(null, $result['message']);
        }

    }

    public function update(UpdateRequest $request, $id)
    {
        $data = $request->getData();

        $result = $this->komponenPenilaianService->update($id, $data);

        if ($result['status'] == 1) {
            return ResponseFormatter::success(null, $result['message']);
        } else {
            return ResponseFormatter::error(null, $result['message']);
        }
    }

    public function destroy(Request $request, $id)
    {
        $tahun = $request->tahun;

        $result = $this->komponenPenilaianService->delete($id, $tahun);

        if ($result) {
            return ResponseFormatter::success(null, 'Data berhasil dihapus');
        }
    }
}
