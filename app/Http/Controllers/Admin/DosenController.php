<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dosen\StoreRequest;
use App\Models\Agama;
use App\Models\Dosen;
use App\Models\StatusKerjaDosen;
use App\Models\StatusPegawai;
use App\Services\DosenService;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class DosenController extends Controller
{
    public function __construct(private PermissionService $permissionService,
        private DosenService $dosenService)
    {
        $this->middleware('permission:data.dosen.view');
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;
            $status = $request->status_dosen;
            $jk = $request->jk;
            $agama = $request->agama;

            $indexOrder = $request->order[0]['column'];
            $orderBy = '';
            $orderSort = 'asc';
            if ($request->columns[$indexOrder]['orderable'] == 'true') {
                $orderBy = $request->columns[$indexOrder]['data'];
                $orderSort = $request->order[0]['dir'];
            }

            $data = $this->dosenService->getPerPage($search, $limit, $offset, $orderBy, $orderSort, $status, $jk, $agama);
            
            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);
        }

        $listStatusPegawai = StatusPegawai::orderBy('id_stat_aktif')->get();
        $listAgama = Agama::orderBy('urutan')->get();
        $listStatusKerjaDosen = StatusKerjaDosen::orderBy('urutan')->get();

        return view('admin.dosen.index', [
            'list_status_pegawai' => $listStatusPegawai,
            'list_agama' => $listAgama,
            'list_status_kerja_dosen' => $listStatusKerjaDosen
        ]);
    }

    public function dataForSelect(Request $request, DosenService $dosenService)
    {
        $search = $request->search ?? '';

        $datas = $dosenService->getAll($search);
        $items = new Collection();
        foreach ($datas as $row) {
            $items->push([
                'id_sdm' => $row->id_sdm,
                'nm_sdm' => $row->nm_sdm,
                'nidn' => $row->nidn
            ]);
        }

        return response()->json($items);
    }

    public function store(StoreRequest $request)
    {
        $data = $request->getData();

        $data['nm_ibu_kandung'] = $data['nm_ibu_kandung'] ?? '';
        $data['ds_kel'] = $data['ds_kel'] ?? '-';

        $result = $this->dosenService->insert($data);
        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }
        return ResponseFormatter::error(null, $result['message']);
    }

    public function show($id)
    {
        $dosen = Dosen::with(['user'])->where('id_sdm', $id)->first();

        return view('admin.dosen.show', [
            'dosen' => $dosen
        ]);
    }

    public function generateUser(Request $request)
    {
        $result = $this->dosenService->generateUser($request->nidn);

        if ($result['status']) {
            return redirect()->route('admin.dosen.show', $result['data'])->with([
                'type' => 'success',
                'message' => $result['message']
            ]);
        }

        return redirect()->route('admin.dosen.show', $result['data'])->with([
            'type' => 'error',
            'message' => $result['message']
        ]);
    }
}
