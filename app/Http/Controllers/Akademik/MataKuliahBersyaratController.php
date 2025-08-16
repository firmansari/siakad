<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Http\Requests\MataKuliahBersyarat\StoreRequest;
use App\Http\Requests\MataKuliahBersyarat\UpdateRequest;
use App\Services\MatkulService;
use Illuminate\Http\Request;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;

class MataKuliahBersyaratController extends Controller
{
    public function __construct(private PermissionService $permissionService,
        private MatkulService $matkulService)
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

            $data = $this->matkulService->getDataMatkulSyarat($search, $limit, $offset, $orderBy, $orderSort);
            $permission = $this->permissionService->getPermission(auth()->user(), 'matkul_syarat');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
            ]);
        }

        return view('akademik.matkul_syarat.index');
    }

    public function store(StoreRequest $request)
    {
        $data = $request->getData();

        $result = $this->matkulService->insertMatkulBersyarat($data);
        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }
        return ResponseFormatter::error(null, $result['message']);
    }

    public function update(UpdateRequest $request, $id)
    {
        $data = $request->getData();
        
        $result = $this->matkulService->updateMatkulBersyarat($id, $data);
        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }
        return ResponseFormatter::error(null, $result['message']);
    }

    public function destroy($id)
    {
        $result = $this->matkulService->deleteMatkulBersyarat($id);
        if ($result['status']) {
            return ResponseFormatter::success(null, $result['message']);
        }
        return ResponseFormatter::error(null, $result['message']);
    }
}
