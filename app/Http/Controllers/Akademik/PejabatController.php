<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pejabat\StoreRequest;
use App\Http\Requests\Pejabat\UpdateRequest;
use App\Models\Prodi2;
use App\Services\PejabatService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;

class PejabatController extends Controller
{
    public function __construct(private PejabatService $pejabatService)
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
            if ($request->order) {
                $indexOrder = $request->order[0]['column'];
                if ($request->columns[$indexOrder]['orderable'] == 'true') {
                    $orderBy = $request->columns[$indexOrder]['data'];
                    $orderSort = $request->order[0]['dir'];
                }
            }

            $data = $this->pejabatService->getData($search, $limit, $offset, $orderBy, $orderSort);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
            ]);
        }

        $prodis = Prodi2::all();

        return view('akademik.pejabat.index', [
            'prodis' => $prodis,
        ]);
    }

    public function store(StoreRequest $request)
    {
        $data = $request->getData();

        $result = $this->pejabatService->insert($data);

        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function update(UpdateRequest $request, $id)
    {
        $data = $request->getData();

        $result = $this->pejabatService->update($id, $data);

        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function destroy($id)
    {
        $result = $this->pejabatService->delete($id);
        if ($result['status']) {
            return ResponseFormatter::success(null, $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }
}
