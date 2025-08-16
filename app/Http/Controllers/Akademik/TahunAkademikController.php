<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use App\Models\TahunAjaran;
use App\Services\SemesterService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TahunAkademikController extends Controller
{
    public function __construct(private SemesterService $service)
    {
        
    }

    public function index(Request $request, SemesterService $semesterService)
    {
        if ($request->ajax()) {        
            $search = $request->search ?? '';
            $offset = $request->start;
            $limit = $request->length;
            
            $orderBy = 'id_semester';
            $orderSort = 'desc';
            if ($request->order) {
                $indexOrder = $request->order[0]['column'];
                if ($request->columns[$indexOrder]['orderable'] == 'true') {
                    $orderBy = $request->columns[$indexOrder]['data'];
                    $orderSort = $request->order[0]['dir'];
                }
            }

            $data = $semesterService->getDataSemester($search, $limit, $offset, $orderBy, $orderSort);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);

        }

        return view('akademik.tahun_akademik.index');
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

        } catch (\Exception $th) {
            Log::error($th->getMessage());
            DB::rollBack();
            return ResponseFormatter::error(null, $th->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'tgl_mulai' => 'nullable',
            'tgl_selesai' => 'nullable',
            'tgl_mulai_krs' => 'nullable',
            'tgl_selesai_krs' => 'nullable',
            'tgl_mulai_nilai' => 'nullable',
            'tgl_mulai_nilai_s2' => 'nullable',
            'tgl_selesai_nilai' => 'nullable',
            'tgl_selesai_nilai_s2' => 'nullable',
            'tgl_mulai_akt_mhs' => 'nullable',
            'tgl_selesai_akt_mhs' => 'nullable',
        ]);

        $result = $this->service->update($id, $data);

        if ($result['status']) {
            return ResponseFormatter::success(null, $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function updateStatus($id)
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
