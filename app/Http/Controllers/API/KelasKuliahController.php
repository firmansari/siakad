<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\KelasKuliahCollection;
use App\Http\Resources\KelasKuliahResource;
use App\Models\KelasKuliah;
use App\Models\Semester;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;

class KelasKuliahController extends Controller
{
    public function index(Request $request)
    {
        $semesterAktif = Semester::aktif()->first();

        $kelasKuliahs = KelasKuliah::query()->with(['matkul']);
        $kelasKuliahs = $kelasKuliahs->where('soft_delete', 0)
            ->where('id_smt', $semesterAktif->id_semester);

        $kelasKuliahs = $kelasKuliahs->paginate(10);

        $data = KelasKuliahCollection::make($kelasKuliahs);

        return ResponseFormatter::success($data, 'Data berhasil diambil');
    }
}
