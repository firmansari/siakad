<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Pejabat;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\KrsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class TranskripController extends Controller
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

        $data = $this->krsService->getTranskripSementara2($mhs->id_pd);

        return view('mhs.transkrip.index', [
            'mahasiswa' => $mahasiswa[0],
            'prodi' => $prodi,
            'data' => $data
        ]);
    }

    public function print()
    {
        $mhs = Mahasiswa::where('user_id', auth()->user()->id)->first();
        $mahasiswa = DB::select("SELECT * FROM v_mahasiswa WHERE id_pd = ? ", [
            $mhs->id_pd
        ]);

        $prodi = Prodi::where('id_sms', $mahasiswa[0]->id_sms)->first();

        $data = $this->krsService->getTranskripSementara($mhs->id_pd);

        $waket1 = '';
        $filterTanggal = date('Y-m-d');
        $dataPejabat = Pejabat::where('tipe', 'WAKET1')
            ->whereRaw('? between tanggal_mulai and tanggal_selesai', [$filterTanggal])
            ->first();

        if ($dataPejabat) {
            $waket1 = $dataPejabat->nama;
        }

        $pdf = Pdf::loadView('print.ipk', [
            'mahasiswa' => $mahasiswa[0],
            'prodi' => $prodi,
            'data' => $data,
            'tanggal_cetak' => '',
            'waket1' => $waket1,
            'ttd' => ''
        ]);

        $namaFile = 'IPK_'.$mahasiswa[0]->nim.'_'.$mahasiswa[0]->nm_mhs;
        $namaFile = Str::slug($namaFile, '_').'.pdf';

        return $pdf->stream($namaFile);
    }
}
