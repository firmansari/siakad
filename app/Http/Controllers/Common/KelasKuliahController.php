<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use App\Models\KelasKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class KelasKuliahController extends Controller
{
    public function data(Request $request)
    {
        $search = $request->search;
        $prodi = $request->prodi;
        $semester = $request->semester;
        $lokasi = $request->lokasi;

        $filters = [
            'prodi' => $prodi,
            'semester' => $semester,
            'lokasi' => $lokasi,
        ];

        if (count($filters) > 0) {
            $datas = KelasKuliah::query()->with(['matkul']);
            $datas = $datas->where('soft_delete', 0)->applyFilters($filters);

            if ($search) {
                $datas = $datas->where('nm_kls', 'like', '%'.$search.'%')
                    ->orWhereHas('matkul', function ($q) use($search) {
                        $q->where('nm_mk', 'like', '%'.$search.'%');
                    });
            }

            $datas = $datas->simplePaginate(10);

            $items = new Collection();
            foreach($datas as $row) {
                $dataDosen = DB::select("SELECT * FROM v_dosen_kelas WHERE id_kls = ?", [$row->id_kls]);
    
                $dosen = new Collection();
                foreach ($dataDosen as $itemDosen) {
                    $dosen->push([
                        'nm_sdm' => $itemDosen->nm_sdm
                    ]);
                }

                $items->push([
                    'id' => $row->id_kls,
                    'kode_mk' => $row->matkul->kode_mk,
                    'nm_mk' => $row->matkul->nm_mk,
                    'nm_kls' => $row->nm_kls,
                    'dosen' => $dosen,
                ]);
            }

            $morePages = true;
            if (empty($datas->nextPageUrl())) {
                $morePages = false;
            }

            $results = [
                'results' => $items,
                'pagination' => [
                    'more' => $morePages
                ]
            ];

            return response()->json($results);
        }

        return response()->json([]);
    }
}