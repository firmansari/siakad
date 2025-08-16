<?php

namespace App\Services;

use App\Models\Prodi;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProdiService {

    public function getAll() {
        $datas = Prodi::query()->with(['jenjang']);
        $datas = $datas->gici()->get();

        return $datas;
    }

    public function getPaged($search, $offset, $limit, $orderBy = '', $orderSort = 'asc') {
        $search = $search ?? '';

        $datas = DB::select("SELECT a.id_sms, a.kode_prodi, b.nm_jenj_didik, a.nm_lemb, a.tgl_berdiri, a.smt_mulai, a.sk_selenggara
        FROM sms a
        INNER JOIN jenjang_pendidikan b ON a.id_jenj_didik = b.id_jenj_didik 
        WHERE a.id_sp=? AND (a.nm_lemb LIKE ?)
        LIMIT ?, ?", [
            config('services.gicilab.id_sp'),
            '%'.$search.'%',
            $offset,
            $limit
        ]);

        $recordsTotal = count($datas);
        $recordsFiltered = count($datas);
        
        return [
            'items' => $datas,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }
}