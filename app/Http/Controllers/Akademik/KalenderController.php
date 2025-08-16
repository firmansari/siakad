<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Http\Requests\Kalender\StoreRequest;
use App\Http\Requests\Kalender\UpdateRequest;
use App\Models\TahunAjaran;
use App\Services\KalenderService;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;

class KalenderController extends Controller
{
    public function __construct(private KalenderService $kalenderService,
        private PermissionService $permissionService)
    {
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;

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

            $data = $this->kalenderService->getData($search, $limit, $offset, $orderBy, $orderSort, $filters);
            $permission = $this->permissionService->getPermission(auth()->user(), 'kalender');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
            ]);
        }

        $ta = TahunAjaran::where('id_thn_ajaran', '<=', date('Y'))
            ->orderBy('id_thn_ajaran', 'desc')->get();

        return view('akademik.kalender.index', [
            'ta' => $ta
        ]);
    }

    public function store(StoreRequest $request)
    {
        $data = $request->getData();

        $result = $this->kalenderService->insert($data);
        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function update(UpdateRequest $request, $id)
    {
        $data = $request->getData();

        $result = $this->kalenderService->update($id, $data);
        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function destroy($id)
    {
        $result = $this->kalenderService->delete($id);
        if ($result['status']) {
            return ResponseFormatter::success(null, $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }
}
