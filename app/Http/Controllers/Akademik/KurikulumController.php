<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Http\Requests\Kurikulum\{StoreMatkulRequest, StoreRequest, UpdateRequest};
use App\Models\Prodi;
use App\Models\Semester;
use App\Services\KurikulumService;
use App\Services\MatkulService;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KurikulumController extends Controller
{
    public function __construct(private KurikulumService $kurikulumService)
    {
    }

    public function index(Request $request, PermissionService $permissionService)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;
            $prodi = $request->prodi;

            $orderBy = '';
            $orderSort = 'asc';
            if ($request->order) {
                $indexOrder = $request->order[0]['column'];
                if ($request->columns[$indexOrder]['orderable'] == 'true') {
                    $orderBy = $request->columns[$indexOrder]['data'];
                    $orderSort = $request->order[0]['dir'];
                }
            }

            $filters = [
                'prodi' => $prodi
            ];

            $data = $this->kurikulumService->getPerPage($search, $limit, $offset, $orderBy, $orderSort, $filters);
            $permission = $permissionService->getPermission(auth()->user(), 'kurikulum');
            
            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
            ]);
        }

        $prodis = Prodi::query()->with('jenjang')->gici()->get();
        $semesters = Semester::orderBy('id_semester', 'desc')->get();
        
        return view('akademik.kurikulum.index', [
            'prodis' => $prodis,
            'semesters' => $semesters
        ]);
    }

    public function dataMataKuliah(Request $request, $id)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;

            $data = $this->kurikulumService->getMataKuliah($id, $search, $limit, $offset);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);
        }
    }

    public function dataListMK(Request $request, MatkulService $matkulService)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;
            $prodi = $request->prodi;

            $orderBy = '';
            $orderSort = 'asc';
            if ($request->order) {
                $indexOrder = $request->order[0]['column'];
                if ($request->columns[$indexOrder]['orderable'] == 'true') {
                    $orderBy = $request->columns[$indexOrder]['data'];
                    $orderSort = $request->order[0]['dir'];
                }
            }

            $filters = [
                'prodi' => $prodi
            ];

            $data = $matkulService->getPerPage($search, $limit, $offset, $orderBy, $orderSort, $filters);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);
        }
    }

    public function show($id)
    {
        $kurikulum = DB::select("SELECT * FROM v_kurikulum WHERE id_kurikulum_sp = ? ", [
            $id
        ]);

        if ($kurikulum == null) {
            return abort('404');
        }

        $prodis = Prodi::query()->with('jenjang')->gici()->get();
        $semesters = Semester::orderBy('id_semester', 'desc')->get();

        return view('akademik.kurikulum.show', [
            'kurikulum' => $kurikulum[0],
            'prodis' => $prodis,
            'semesters' => $semesters,
        ]);
    }

    public function store(StoreRequest $request)
    {
        $data = $request->getData();

        $result = $this->kurikulumService->insert($data);

        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function update(UpdateRequest $request, $id)
    {
        $data = $request->getData();

        $result = $this->kurikulumService->update($id, $data);

        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function storeMk(StoreMatkulRequest $request, $id)
    {
        $data = $request->getData();

        $result = $this->kurikulumService->insertMatkul($id, $data);

        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function destroyMk($id, $id_mk)
    {
        $result = $this->kurikulumService->deleteMatkul($id, $id_mk);
        if ($result['status']) {
            return ResponseFormatter::success(null, $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function destroy($id)
    {
        $result = $this->kurikulumService->delete($id);
        if ($result['status']) {
            return ResponseFormatter::success(null, $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function updateStatus(Request $request, $id)
    {
        $data = [
            'is_active' => $request->is_active
        ];

        $result = $this->kurikulumService->update($id, $data);

        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }
}
