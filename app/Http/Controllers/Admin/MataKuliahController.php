<?php

namespace App\Http\Controllers\Admin;

use App\Exports\MatkulExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMatkulRequest;
use App\Http\Requests\UpdateMatkulRequest;
use App\Models\JenisMataKuliah;
use App\Models\KelompokMataKuliah;
use App\Models\MataKuliah;
use App\Models\Prodi;
use App\Services\MatkulService;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class MataKuliahController extends Controller
{
    public function index(Request $request, MatkulService $matkulService, PermissionService $permissionService)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;
            $prodi = $request->prodi;
            $jenis = $request->jenis;
            $kelompok = $request->kelompok;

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
                'prodi' => $prodi,
                'jenis' => $jenis,
                'kelompok' => $kelompok
            ];

            $data = $matkulService->getPerPage($search, $limit, $offset, $orderBy, $orderSort, $filters);
            $permission = $permissionService->getPermission(auth()->user(), 'matkul');
            
            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
            ]);
        }

        $prodis = Prodi::gici()->with('jenjang')->get();
        $jenisMK = JenisMataKuliah::get();
        $kelompokMK = KelompokMataKuliah::get();
        
        return view('admin.matakuliah.index', [
            'prodis' => $prodis,
            'jenis_mk' => $jenisMK,
            'kelompok_mk' => $kelompokMK
        ]);
    }

    public function store(StoreMatkulRequest $request, MatkulService $matkulService)
    {
        $data = $request->getData();

        $result = $matkulService->insert($data);

        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function update(UpdateMatkulRequest $request, $id,  MatkulService $matkulService)
    {
        $data = $request->getData();

        $result = $matkulService->update($id, $data);

        if ($result['status']) {
            return ResponseFormatter::success($result['data'], $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function updateCommand(Request $request, $id, MatkulService $matkulService)
    {
        $matkul = MataKuliah::where('id_mk', $id)->first();
        if ($matkul == null) {
            return ResponseFormatter::error(null, 'Data tidak tersedia');
        }

        switch ($request->type) {
            case 'remove':
                if (!auth()->user()->can('data.matkul.delete')) {
                    return ResponseFormatter::error(null, 'Anda tidak diizinkan untuk menghapus data.');
                }

                $result = $matkulService->delete($id);

                if ($result['status']) {
                    return ResponseFormatter::success(null, 'Data berhasil dihapus');
                } 

                return ResponseFormatter::error(null, $result['message']);
                break;
            
            default:
                return ResponseFormatter::error(null, 'Tipe tidak valid');
                break;
        }
    }

    public function print(Request $request, $title, MatkulService $matkulService)
    {
        $search = $request->search;
            $prodi = $request->prodi;
            $jenis = $request->jenis;
            $kelompok = $request->kelompok;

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
                'prodi' => $prodi,
                'jenis' => $jenis,
                'kelompok' => $kelompok
            ];

        $data = $matkulService->getPerPage($search, 1000, 0, $orderBy, $orderSort, $filters);

        $datas = $data['items'];
        $columns = json_decode($request->columns_str);
        $items = $this->dataPrint($datas, $columns);

        $pdf = PDF::loadView('admin.matakuliah.print', [
            'columns' => $columns,
            'items' => $items,
            'title' => $request->title,
        ]);

        return $pdf->stream();
    }

    public function download(Request $request, $title, MatkulService $matkulService)
    {
        $search = $request->search;
        $data = $matkulService->getPerPage($search, $request->length, $request->start);

        $datas = $data['items'];
        $columns = json_decode($request->columns_str);
        $items = $this->dataPrint($datas, $columns);

        return Excel::download(new MatkulExport($columns, $items, $request->title), $title);
    }

    private function dataPrint($datas, $kolom)
    {
        $items = new Collection();

        foreach($datas as $index => $row) {
            $itemRow = [
                'no' => $index + 1
            ];

            foreach($kolom as $kol) {
                $kolom_nm = $kol->field;
                if ($kolom_nm == 'kode_mk') {
                    $data = array_merge($itemRow, [
                        "kode_mk" => $row['kode_mk']
                    ]);
                    $itemRow = $data;
                }
                if ($kolom_nm == 'nm_mk') {
                    $data = array_merge($itemRow, [
                        "nm_mk" => $row['nm_mk']
                    ]);
                    $itemRow = $data;
                }
                if ($kolom_nm == 'sks_mk') {
                    $data = array_merge($itemRow, [
                        "sks_mk" => $row['sks_mk']
                    ]);
                    $itemRow = $data;
                }
                if ($kolom_nm == 'nama_prodi') {
                    $data = array_merge($itemRow, [
                        "nama_prodi" => $row['nama_prodi']
                    ]);
                    $itemRow = $data;
                }
                if ($kolom_nm == 'jenis_mk') {
                    $data = array_merge($itemRow, [
                        "jenis_mk" => $row['jenis_mk']
                    ]);
                    $itemRow = $data;
                }
                if ($kolom_nm == 'kelompok_mk') {
                    $data = array_merge($itemRow, [
                        "kelompok_mk" => $row['kelompok_mk']
                    ]);
                    $itemRow = $data;
                }
            }

            $items->push($itemRow);
        }

        return $items;
    }
}
