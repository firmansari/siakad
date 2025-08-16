<?php

namespace App\Http\Controllers\Akademik;

use App\Exports\RegistrasiUlangExport;
use App\Http\Controllers\Controller;
use App\Models\InfoMahasiswa;
use App\Models\RegistrasiMatkul;
use App\Models\RegistrasiUlang;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class RegistrasiUlangController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $search   = $request->search ?? '';
            $semester = $request->semester ?? '';

            $query = DB::table('registrasi_ulang as a')
                ->join('v_mahasiswa as b', 'a.nim', '=', 'b.nim')
                ->select(
                    'a.id',
                    'a.nim',
                    'a.semester_code',
                    'a.semester',
                    'a.waktu_kuliah',
                    'b.nm_mhs',
                    'b.jenjangprodi',
                    'b.lokasi',
                    'b.kode_lokasi',
                    'a.created_at',
                    'b.thn_angkatan'
                );

            // Search filter
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('a.nim', 'like', "%{$search}%")
                    ->orWhere('b.nm_mhs', 'like', "%{$search}%");
                });
            }

            // Semester filter (if needed)
            if ($semester !== '') {
                $query->where('a.semester', $semester);
            }

            $totalRecords    = $query->count(); // total without pagination
            $filteredRecords = $totalRecords;

            // Add ordering & pagination
            $items = $query
                ->orderByDesc('a.created_at')
                ->offset($request->start ?? 0)
                ->limit($request->length ?? 10)
                ->get();

            return response()->json([
                'draw'            => ($request->draw ?? 0) + 1,
                'recordsTotal'    => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'data'            => $items,
            ]);
        }

        return view('akademik.registrasi_ulang.index');
    }

    public function data(Request $request)
    {
        if ($request->ajax()) {
            $search   = $request->search ?? '';
            $semester = $request->semester ?? '';

            $query = DB::table('registrasi_ulang as a')
                ->join('v_mahasiswa as b', 'a.nim', '=', 'b.nim')
                ->select(
                    'a.id',
                    'a.nim',
                    'a.semester_code',
                    'a.semester',
                    'a.waktu_kuliah',
                    'b.nm_mhs',
                    'b.jenjangprodi',
                    'b.lokasi',
                    'b.kode_lokasi',
                    'a.created_at',
                    'b.thn_angkatan'
                );

            // Search filter
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('a.nim', 'like', "%{$search}%")
                    ->orWhere('b.nm_mhs', 'like', "%{$search}%");
                });
            }

            // Semester filter (if needed)
            if ($semester !== '') {
                $query->where('a.semester', $semester);
            }

            $totalRecords    = $query->count(); // total without pagination
            $filteredRecords = $totalRecords;

            // Add ordering & pagination
            $items = $query
                ->orderByDesc('a.created_at')
                ->offset($request->start ?? 0)
                ->limit($request->length ?? 10)
                ->get();

            return response()->json([
                'draw'            => ($request->draw ?? 0) + 1,
                'recordsTotal'    => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'data'            => $items,
            ]);
        }
    }

    public function show($id)
    {
        $registrasiUlang = RegistrasiUlang::find($id);

        $infoMahasiswa = InfoMahasiswa::where('nim', $registrasiUlang->nim)->first();

        $matkuls = RegistrasiMatkul::where('registrasi_ulang_id', $registrasiUlang->id)->get();

        return view('akademik.registrasi_ulang.show', [
            'item' => $registrasiUlang,
            'infoMhs' => $infoMahasiswa,
            'matkuls' => $matkuls
        ]);
    }

    public function downloadExcel(Request $request, $title)
    {
        $search = $request->search ?? '';
        $semester = $request->semester ?? '';

        $query = DB::table('registrasi_ulang as a')
            ->join('v_mahasiswa as b', 'a.nim', '=', 'b.nim')
            ->select(
                'a.id',
                'a.nim',
                'a.semester_code',
                'a.semester',
                'a.waktu_kuliah',
                'b.nm_mhs',
                'b.jenjangprodi',
                'b.lokasi',
                'b.kode_lokasi',
                'a.created_at',
                'b.thn_angkatan'
            );

        // Search filter
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('a.nim', 'like', "%{$search}%")
                ->orWhere('b.nm_mhs', 'like', "%{$search}%");
            });
        }

        // Semester filter (if needed)
        if ($semester !== '') {
            $query->where('a.semester', $semester);
        }

        $totalRecords    = $query->count(); // total without pagination
        $filteredRecords = $totalRecords;

        // Add ordering & pagination
        $items = $query
            ->orderByDesc('a.created_at')
            ->offset($request->start ?? 0)
            ->limit($request->length ?? 10)
            ->get();

        return Excel::download(new RegistrasiUlangExport($items, $request->title), $title);
    }

    private function dataPrint($data, $columns)
    {
        $items = new Collection();
        foreach ($data as $index => $row) {
            $itemRow = [
                'no' => $index + 1
            ];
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
