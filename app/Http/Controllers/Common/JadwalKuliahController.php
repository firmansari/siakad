<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use App\Models\HistoryPendidikan;
use App\Models\Mahasiswa;
use App\Models\Semester;
use App\Services\JadwalKuliahService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JadwalKuliahController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request, JadwalKuliahService $jadwalKuliahService)
    {
        $mhs = Mahasiswa::where('user_id', auth()->user()->id)->first();
        if ($mhs == null) {
            return ResponseFormatter::error(null, 'not found', 404);
        }
        
        $historyPendidikan = HistoryPendidikan::where('id_pd', $mhs->id_pd)->first();

        $items = $jadwalKuliahService->getByMhs($historyPendidikan->id_reg_pd);

        return ResponseFormatter::success($items, 'Ok');
    }
}
