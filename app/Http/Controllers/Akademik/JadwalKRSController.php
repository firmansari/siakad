<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Http\Requests\JadwalKRSRequest;
use App\Models\JadwalKrs;
use App\Models\Semester;
use App\Space\ResponseFormatter;
use Exception;
use Illuminate\Http\Request;

class JadwalKRSController extends Controller
{
    public function index()
    {
        $semester = Semester::aktif()->first();

        return view('akademik.jadwal_krs.index', [
            'semester' => $semester,
        ]);
    }

    public function store(JadwalKRSRequest $request)
    {
        $item = JadwalKrs::orderBy('dchange', 'desc')->first();
        if ($item) {
            $item->update([
                'tgl_mulai' => $request->tgl_mulai,
                'tgl_selesai' => $request->tgl_selesai,
                'dchange' => now()
            ]);
        } else {
            $item = JadwalKrs::create([
                'tgl_mulai' => $request->tgl_mulai,
                'tgl_selesai' => $request->tgl_selesai,
                'dchange' => now()
            ]);
        }

        return ResponseFormatter::success($item, 'Jadwal KRS berhasil diupdate');
    }
}
