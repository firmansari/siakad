<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Http\Requests\Kaprodi\StoreRequest;
use App\Http\Requests\Kaprodi\UpdateRequest;
use App\Models\Prodi2;
use App\Models\Semester;
use App\Services\KaprodiService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;

class KaprodiController extends Controller
{
    public function __construct(private KaprodiService $kaprodiService)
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

            $data = $this->kaprodiService->getData($search, $limit, $offset, $orderBy, $orderSort);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
            ]);
        }

        $prodis = Prodi2::all();
        $semesters = Semester::orderBy('id_semester', 'desc')->get();

        return view('akademik.kaprodi.index', [
            'prodis' => $prodis,
            'semesters' => $semesters,
        ]);
    }

    public function store(StoreRequest $request)
    {
        $data = $request->getData();

        $result = $this->kaprodiService->insert($data);

        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function update(UpdateRequest $request, $id)
    {
        $data = $request->getData();

        $result = $this->kaprodiService->update($id, $data);

        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function destroy($id)
    {
        $result = $this->kaprodiService->delete($id);
        if ($result['status']) {
            return ResponseFormatter::success(null, $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }
}
