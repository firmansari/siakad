<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Pejabat;
use App\Models\Prodi;
use App\Models\User;
use App\Services\KrsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KhsController extends Controller
{
    public function __construct(private KrsService $krsService)
    {
    }

    public function index()
    {
        $user = auth()->user();

        if (!$user->is_active) {
            $notif = [
                'message' => 'Tidak bisa akses. Silahkan hubungi Akademik.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notif);
        }

        $mhs = Mahasiswa::where('user_id', auth()->user()->id)->first();

        if ($mhs == null) {
            return abort(404);
        }

        $mahasiswa = DB::select("SELECT * FROM v_mahasiswa WHERE id_pd = ? ", [
        $mhs->id_pd
        ]);

        $prodi = Prodi::where('id_sms', $mahasiswa[0]->id_sms)->first();

        $data = $this->krsService->getKhsMhs2($mhs->id_pd);
        
        return view('mhs.khs.index', [
            'mahasiswa' => $mahasiswa[0],
            'prodi' => $prodi,
            'data' => $data
        ]);
    }

    public function print(Request $request, $id)
    {
        $mhs = Mahasiswa::where('user_id', auth()->user()->id)->first();
        $mahasiswa = DB::select("SELECT * FROM v_mahasiswa WHERE id_pd = ? ", [
            $mhs->id_pd
        ]);

        $prodi = Prodi::where('id_sms', $mahasiswa[0]->id_sms)->first();

        $data = $this->krsService->getKhsMhsBySmt($mhs->id_pd, $id);

        $namaFile = 'KHS_'.$mahasiswa[0]->nim.'_'.$mahasiswa[0]->nm_mhs;
        $namaFile = Str::slug($namaFile, '_').'.pdf';

        $tanggalCetak = $request->tanggal_cetak ?? '';
        $waket1 = '';
        $ttd = '';
        $filterTanggal = date('Y-m-d');
        if ($tanggalCetak) {
            $filterTanggal = $tanggalCetak;
        }

        $dataPejabat = Pejabat::where('tipe', 'WAKET1')
            ->whereRaw('? between tanggal_mulai and tanggal_selesai', [$filterTanggal])
            ->first();

        if ($dataPejabat) {
            $waket1 = $dataPejabat->nama;
            // $ttd = $dataPejabat->ttd_image ? asset($dataPejabat->ttd_image) : '';
        }

        $pdf = Pdf::loadView('print.khs', [
            'mahasiswa' => $mahasiswa[0],
            'data' => $data,
            'prodi' => $prodi,
            'tanggal_cetak' => $tanggalCetak,
            'waket1' => $waket1,
            'ttd' => ''
        ]);

        return $pdf->stream($namaFile);
    }
}
