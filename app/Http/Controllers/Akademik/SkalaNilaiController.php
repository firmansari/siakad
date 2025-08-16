<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Http\Requests\SkalaNilai\StoreRequest;
use App\Http\Requests\SkalaNilai\UpdateRequest;
use App\Models\Prodi;
use App\Services\SkalaNilaiService;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;

class SkalaNilaiController extends Controller
{
    public function __construct(private SkalaNilaiService $skalaNilaiService,
        private PermissionService $permissionService)
    {
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;
            $prodi = $request->prodi;

            $filters = [
                'prodi' => $prodi
            ];

            $data = $this->skalaNilaiService->getPerPage($search, $limit, $offset, '', 'asc', $filters);
            $permission = $this->permissionService->getPermission(auth()->user(), 'skala_nilai');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
            ]);
        }

        $prodis = Prodi::gici()->with('jenjang')->get();

        return view('akademik.skala_nilai.index', [
            'prodis' => $prodis
        ]);
    }

    public function store(StoreRequest $request)
    {
        $data = $request->getData();

        $bobotNilai = $this->skalaNilaiService->insert($data);

        return ResponseFormatter::success($bobotNilai, 'Data berhasil dibuat');
    }

    public function update(UpdateRequest $request, $id)
    {
        $data = $request->getData();

        $bobotNilai = $this->skalaNilaiService->update($id, $data);

        return ResponseFormatter::success($bobotNilai, 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->skalaNilaiService->delete($id);

        return ResponseFormatter::success(null, 'Data berhasil dihapus');
    }
}
