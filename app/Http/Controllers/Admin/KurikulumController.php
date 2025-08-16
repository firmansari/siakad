<?php

namespace App\Http\Controllers\Admin;

use App\Exports\KurikulumExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Kurikulum\{StoreRequest, StoreMatkulRequest, UpdateRequest};
use App\Models\Prodi;
use App\Models\Semester;
use App\Services\KurikulumService;
use App\Services\MatkulService;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class KurikulumController extends Controller
{
    public function __construct(private KurikulumService $kurikulumService, 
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
            $permission = $this->permissionService->getPermission(auth()->user(), 'kurikulum');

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

        return view('admin.kurikulum.index', [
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
            $permission = $this->permissionService->getPermission(auth()->user(), 'kurikulum');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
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
            $permission = $this->permissionService->getPermission(auth()->user(), 'kurikulum');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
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

        return view('admin.kurikulum.show', [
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

    public function print(Request $request, $title)
    {
        $search = $request->search;
        $data = $this->kurikulumService->getPerPage($search, 1000, 0);

        $datas = $data['items'];
        $columns = json_decode($request->columns_str);
        $items = $this->dataPrint($datas, $columns);

        $pdf = Pdf::loadView('admin.kurikulum.print', [
            'columns' => $columns,
            'items' => $items,
            'title' => $request->title,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream();
    }

    public function download(Request $request, $title)
    {
        $search = $request->search;
        
        $data = $this->kurikulumService->getPerPage($search, $request->length, $request->start);

        $datas = $data['items'];
        $columns = json_decode($request->columns_str);
        $items = $this->dataPrint($datas, $columns);

        return Excel::download(new KurikulumExport($columns, $items, $request->title), $title);
    }

    private function dataPrint($datas, $columns)
    {
        $items = new Collection();

        foreach ($datas as $index => $row) {
            $itemRow = ['no' => $index + 1];

            foreach ($columns as $kol) {
                $kolom_nm = $kol->field;
                $data = array_merge($itemRow, [
                    "$kolom_nm" => $row[$kol->field]
                ]);
                $itemRow = $data;
            }

            $items->push($itemRow);
        }
        return $items;
    }
}
