<?php

namespace App\Http\Controllers;

use App\Models\HistoryPendidikan;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\Semester;
use App\Services\JadwalKuliahService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JadwalKuliahController extends Controller
{
    public function index(Request $request, JadwalKuliahService $jadwalKuliahService)
    {
        $mhs = Mahasiswa::where('user_id', auth()->user()->id)->first();
        $mahasiswa = DB::select("SELECT * FROM v_mahasiswa WHERE id_pd = ?", [$mhs->id_pd]);
        $historyPendidikan = HistoryPendidikan::where('id_pd', $mhs->id_pd)->first();
        $prodi = Prodi::where('id_sms', $mahasiswa[0]->id_sms)->first();

        $semester = Semester::aktif()->first();

        // $dataJadwal = DB::select("SELECT a.id_kls, a.id_reg_pd, a.id_smt, b.hari, b.jamke, b.mulai, b.akhir, b.id_sms,
        // b.id_ruang, a.id_mk, a.nm_kls, a.kode_mk, a.nm_mk
        // FROM v_nilai_akhir a 
        // INNER JOIN tbl_jadwalkuliah b ON b.id_kls = a.id_kls AND b.soft_delete = 0
        // WHERE a.id_reg_pd = ? AND a.id_smt = ?
        // ORDER BY b.hari asc, b.jamke asc", [
        //     $historyPendidikan->id_reg_pd,
        //     $semester->id_semester
        // ]);

        $dataJadwal = $jadwalKuliahService->getByMhs($historyPendidikan->id_reg_pd);

        return view('mhs.jadwal.index', [
            'mahasiswa' => $mahasiswa[0],
            'prodi' => $prodi,
            'semester' => $semester,
            'data' => $dataJadwal
        ]);
    }
}
