<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DosenPa;
use App\Models\Prodi;
use App\Models\TahunAjaran;
use App\Services\DosenService;
use App\Services\MahasiswaService;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use App\Http\Requests\DosenPa\StoreMhsRequest;
use App\Http\Requests\DosenPa\StoreRequest;
use App\Models\Dosen;

class PenugasanDosenController extends Controller
{
    public function __construct(private DosenService $dosenService,
        private PermissionService $permissionService, private MahasiswaService $mhsService)
    {
        $this->middleware('permission:data.dosenpa.view');
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;
            $prodi = $request->prodi;
            
            $orderBy = '';
            $orderSort = 'asc';
            if ($request->order[0]) {
                $indexOrder = $request->order[0]['column'];
                if ($request->columns[$indexOrder]['orderable'] == 'true') {
                    $orderBy = $request->columns[$indexOrder]['data'];
                    $orderSort = $request->order[0]['dir'];
                }
            }

            $filters = [
                'prodi' => $prodi
            ];

            $data = $this->dosenService->getPA($search, $limit, $offset, $orderBy, $orderSort, $filters);
            $permission = $this->permissionService->getPermission(auth()->user(), 'dosenpa');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
            ]);
        }

        $prodis = Prodi::with('jenjang')->gici()->orderBy('id_sms')->get();

        $dosens = Dosen::orderBy('nm_sdm')->get();

        return view('admin.dosen_pa.index', [
            'prodis' => $prodis,
            'dosens' => $dosens,
        ]);
    }

    public function dataMhs(Request $request, $id)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;

            $dosenPa = DosenPa::where('id', $id)->first();

            $data = $this->dosenService->getPAMhs($dosenPa->id_sdm, $search, $limit, $offset);
            $permission = $this->permissionService->getPermission(auth()->user(), 'dosenpa');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
            ]);
        }
    }

    public function dataMhsProdi(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;
    
            $filters = [
                'angkatan' => $request->angkatan,
                'prodi' => $request->prodi
            ];   
    
            $data = $this->mhsService->getMhsActive($search, $limit, $offset, 'nm_mhs', 'asc', $filters);
    
            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
            ]);
        }
    }

    public function show($id)
    {
        $item = DosenPa::where('id', $id)->first();
        $prodi = Prodi::with('jenjang')->where('id_sms', $item->id_sms)->first();

        $tahunAjaran = TahunAjaran::orderBy('id_thn_ajaran', 'desc')->get();

        return view('admin.dosen_pa.show', [
            'item' => $item,
            'prodi' => $prodi,
            'tahun_ajaran' => $tahunAjaran
        ]);
    }

    public function store(StoreRequest $request)
    {
        $data = $request->getData();

        $result = $this->dosenService->insertTugas($data);
        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }
        return ResponseFormatter::error(null, $result['message']);
    }

    public function storeMhs(StoreMhsRequest $request)
    {
        $id_pd = $request->id_pd;
        $id_sdm = $request->id_sdm;

        $result = $this->dosenService->insertDosenPaMhs($id_sdm, $id_pd);
        if ($result['status']) {
            return ResponseFormatter::success(null, $result['message']);
        }
        return ResponseFormatter::error(null, $result['message']);
    }

    public function destroy($id)
    {
        $result = $this->dosenService->deleteDosenPa($id);
        if ($result['status']) {
            return ResponseFormatter::success(null, $result['message']);
        }
        return ResponseFormatter::error(null, $result['message']);
    }

    public function destroyMhs(Request $request, $id)
    {
        $id_pd = $request->id_pd;
        $result = $this->dosenService->deleteDosenPaMhs($id, $id_pd);
        if ($result['status']) {
            return ResponseFormatter::success(null, $result['message']);
        }
        return ResponseFormatter::error(null, $result['message']);
    }
}
