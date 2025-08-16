<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use App\Models\Wilayah;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class KecamatanController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $search = $request->search;
        $datas = Wilayah::query()->with('kab');
        $datas = $datas->whereLevel(3);
        if ($search) {
            $datas = $datas->where('nm_wil', 'like', '%'.$search.'%');
        }

        $datas = $datas->get();

        $items = new Collection();
        foreach ($datas as $row) {
            $namaKab = '';
            $idKab = 0;
            if ($row->kab) {
                $namaKab = $row->kab->nm_wil;
                $idKab = $row->kab->id_wil;
            }
            $items->push([
                'id' => $row->id_wil,
                'text' => $row->nm_wil,
                'nama_kab' => $namaKab
            ]);
        }

        return response()->json($items);
    }
}
