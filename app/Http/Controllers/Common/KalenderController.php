<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use App\Models\Kalender;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class KalenderController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $datas = Kalender::where('thn_ajar', '>=', date('Y'))->orderBy('start')->get();

        $items = new Collection();

        foreach ($datas as $row) {
            $items->push([
                'id' => $row->id_kal_akd,
                'keterangan' => $row->keterangan,
                'mulai' => $row->mulai,
                'selesai' => $row->selesai,
            ]);
        }

        return ResponseFormatter::success($items, 'success');
    }
}
