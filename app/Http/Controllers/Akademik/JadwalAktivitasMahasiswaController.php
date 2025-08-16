<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJadwalAktivitasMhsRequest;
use App\Models\JadwalAktivitasMahasiswa;
use App\Models\Semester;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;

class JadwalAktivitasMahasiswaController extends Controller
{
    public function index()
    {
        $semester = Semester::aktif()->first();

        return view('akademik.jadwal_aktivitas_mhs.index', [
            'semester' => $semester
        ]);
    }

    public function store(StoreJadwalAktivitasMhsRequest $request)
    {
        $item = JadwalAktivitasMahasiswa::orderBy('dchange', 'desc')->first();

        if ($item) {
            $item->update([
                'tgl_mulai' => $request->tgl_mulai,
                'tgl_selesai' => $request->tgl_selesai,
                'dchange' => now()
            ]);
        } else {
            $item = JadwalAktivitasMahasiswa::create([
                'tgl_mulai' => $request->tgl_mulai,
                'tgl_selesai' => $request->tgl_selesai,
                'dchange' => now()
            ]);
        }

        return ResponseFormatter::success($item, 'Jadwal Aktivitas Mahasiswa berhasil diupdate');
    }
}
