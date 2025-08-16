<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Http\Requests\JadwalPenilaianRequest;
use App\Models\JadwalPenilaian;
use App\Models\Semester;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;

class JadwalPenilaianController extends Controller
{
    public function index()
    {
        $semester = Semester::aktif()->first();

        return view('akademik.jadwal_penilaian.index', [
            'semester' => $semester,
        ]);
    }

    public function store(JadwalPenilaianRequest $request)
    {
        $item = JadwalPenilaian::orderBy('dchange', 'desc')->first();
        if ($item) {
            $item->update([
                'tgl_mulai' => $request->tgl_mulai,
                'tgl_selesai' => $request->tgl_selesai,
                'dchange' => now()
            ]);
        } else {
            $item = JadwalPenilaian::create([
                'tgl_mulai' => $request->tgl_mulai,
                'tgl_selesai' => $request->tgl_selesai,
                'dchange' => now()
            ]);
        }

        return ResponseFormatter::success($item, 'Jadwal Penilaian berhasil diupdate');
    }
}
