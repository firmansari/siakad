<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SemesterService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Semester;
use App\Models\TahunAjaran;

class TahunAkademikController extends Controller
{
    public function index(Request $request, SemesterService $semesterService)
    {
        if ($request->ajax()) {        
            $data = $semesterService->getData();

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);
        }

        return view('admin.tahun_akademik.index');
    }

    public function store(Request $request)
    {
        $latestSemester = Semester::orderBy('tahun', 'desc')->first();

        try {
            DB::beginTransaction();

            $new = ($latestSemester->tahun + 1);
            $new2 = ($latestSemester->tahun + 2);

            Semester::create([
                'id_semester' => $new . '1',
                'tahun' => $new,
                'semester' => 1,
                'aktif' => '0',
                'nm_smt' => $new.'/'.$new2.' Ganjil',
                'kurikulum' => ''
            ]);
            Semester::create([
                'id_semester' => $new . '2',
                'tahun' => $new,
                'semester' => 2,
                'aktif' => '0',
                'nm_smt' => $new.'/'.$new2.' Genap',
                'kurikulum' => ''
            ]);

            TahunAjaran::create([
                'id_thn_ajaran' => $new,
                'nm_thn_ajaran' => $new.'/'.$new2,
                'a_periode_aktif' => 0,
                'tgl_mulai' => date('Y-m-d H:i:s', strtotime('null')),
                'tgl_selesai' => date('Y-m-d H:i:s', strtotime('null'))
            ]);

            DB::commit();

            return ResponseFormatter::success(null, 'Tahun Akademik berhasil ditambahkan');

        } catch (\Exception $ex) {
            Log::error($ex->getMessage());
            DB::rollBack();
            return ResponseFormatter::error(null, $ex->getMessage());
        }
    }

    public function update($id)
    {
        $semester = Semester::where('id_semester', $id)->first();
        if ($semester == null) {
            return ResponseFormatter::error(null, 'Data tidak tersedia');
        }
        
        try {
            DB::beginTransaction();

            $thn = substr($id, 0, 4);

            DB::table('ref_semester')->update(['aktif' => '0']);
            DB::table('ref_semester')->where('id_semester', $id)->update(['aktif' => '1']);

            DB::table('tahun_ajaran')->update(['a_periode_aktif' => 0]);
            DB::table('tahun_ajaran')->where('id_thn_ajaran', $thn)->update(['a_periode_aktif' => 1]);

            DB::commit();

            return ResponseFormatter::success($semester, 'Tahun Akademik berhasil di update');
        } catch (\Exception $th) {
            DB::rollBack();
            Log::error($th->getMessage());
            return ResponseFormatter::error(null, $th->getMessage());
        }
    }
}
