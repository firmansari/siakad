<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Http\Requests\NilaiTransfer\StoreRequest;
use App\Http\Requests\NilaiTransfer\UpdateRequest;
use App\Models\Semester;
use App\Services\NilaiTransferService;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class NilaiTransferController extends Controller
{
    public function __construct(private PermissionService $permissionService,
        private NilaiTransferService $nilaiTransferService)
    {
        
    }

    public function dataByMhs(Request $request, $id)
    {
        if ($request->ajax()) {
            $items = $this->nilaiTransferService->getDataByMhs($id);
            $recordsTotal = count($items);
            $recordsFiltered = count($items);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => $items,
            ]);
        }
    }

    public function store(StoreRequest $request, $id_pd)
    {
        try {
            $data = $request->getData();
    
            $item = $this->nilaiTransferService->save($id_pd, $data);
    
            return ResponseFormatter::success($item, 'Data berhasil ditambahkan');
        } catch (\Throwable $th) {
            return ResponseFormatter::success(null, $th->getMessage());
        }
    }

    public function update(UpdateRequest $request, $id)
    {
        try {
            $data = $request->getData();

            $item = $this->nilaiTransferService->update($id, $data);

            return ResponseFormatter::success($item, 'Data berhasil diupdate');
        } catch (\Throwable $th) {
            return ResponseFormatter::error(null, $th->getMessage());
        }
    }

    public function destroy($id)
    {
        $result = $this->nilaiTransferService->delete($id);

        if (!$result) {
            return ResponseFormatter::error(null, 'Data tidak bisa dihapus');
        }

        return ResponseFormatter::success(null, 'Data berhasil dihapus');
    }

    public function print(Request $request, $id_pd)
    {
        $detail = DB::select("SELECT * FROM v_mahasiswa WHERE id_pd = ? ", [
            $id_pd
        ]);
        $semesterAktif = Semester::aktif()->first();

        $items = $this->nilaiTransferService->getDataByMhs($id_pd);

        $pdf = Pdf::loadview('print.nilaitransfer', [
            'title' => 'Nilai Konversi',
            'mahasiswa' => $detail[0],
            'semesterAktif' => $semesterAktif,
            'data' => $items,
        ]);

        return $pdf->stream();
    }
}
