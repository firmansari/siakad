<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MahasiswaController extends Controller
{
    public function data(Request $request)
    {
        $angkatan = $request->angkatan ?? '';
        $lokasi = $request->lokasi ?? '';

        if ($lokasi) {
            $data = DB::select("SELECT * FROM v_mahasiswa WHERE thn_angkatan = ? AND kode_lokasi = ?
            ORDER BY prodi, nim", [$angkatan, $lokasi]);
        } else {
            $data = DB::select("SELECT * FROM v_mahasiswa WHERE thn_angkatan = ? 
                ORDER BY prodi, nim", [$angkatan]);
        }

        

        $items = new Collection();
        foreach ($data as $key => $row) {
            $items->push([
                'id_pd' => $row->id_pd,
                'nim' => trim($row->nim),
                'nama' => Str::title(trim($row->nm_mhs)),
                'thn_angkatan' => $row->thn_angkatan,
                'prodi' => $row->jenjangprodi,
                'kode_prodi' => $row->kd_prodi,
                'lokasi' => $row->lokasi,
                'kode_lokasi' => $row->kode_lokasi,
                'no_hp' => $row->no_hp,
                'thn_masuk' => $row->thn_masuk,
                'smt_masuk' => $row->smt_masuk,
                'email' => $row->email,
                'status_mhs' => $row->sttaktif ?? '',
                'no_formulir' => $row->no_formulir ?? '',
            ]);
        }

        return ResponseFormatter::success([
            'mhs' => $items,
            'total' => count($items)
        ], 'ok');
    }

    public function dataByLulusan(Request $request)
    {
        $lulusan = $request->lulusan ?? '';
        $keyword = $request->keyword ?? '';

        $items = new Collection();
        if ($lulusan) {
            $data = DB::select("SELECT distinct a.id_pd, a.nim, a.nm_mhs, a.thn_angkatan, a.prodi, a.jenjangprodi, a.kd_prodi, a.lokasi, a.kode_lokasi,
                a.sttaktif, b.id_jns_keluar, year(b.tgl_keluar) as lulus_tahun, b.tgl_keluar, b.periode_keluar
                FROM v_mahasiswa a 
                INNER JOIN reg_pd b ON a.id_pd = b.id_pd AND b.soft_delete = 0
                WHERE year(b.tgl_keluar)=? AND id_jns_keluar=1 AND (a.nim LIKE ? OR a.nm_mhs LIKE ?)", [
                    $lulusan,
                    '%'.$keyword.'%',
                    '%'.$keyword.'%',
                ]);

            foreach ($data as $key => $row) {
                $items->push([
                    'id_pd' => $row->id_pd,
                    'nim' => trim($row->nim),
                    'nama' => Str::title(trim($row->nm_mhs)),
                    'thn_angkatan' => $row->thn_angkatan,
                    'prodi' => $row->jenjangprodi,
                    'kode_prodi' => $row->kd_prodi,
                    'lokasi' => $row->lokasi,
                    'kode_lokasi' => $row->kode_lokasi,
                    'status_mhs' => $row->sttaktif ?? '',
                    'lulus_tahun' => $row->lulus_tahun
                ]);
            }
        }

        return ResponseFormatter::success([
            'mhs' => $items,
            'total' => count($items)
        ], 'ok');
    }

    public function dataBySearch(Request $request)
    {
        $keyword = $request->keyword ?? '';

        if ($keyword == '') {
            return ResponseFormatter::error(null, 'Keyword tidak boleh kosong');
        }

        $data = DB::select("SELECT * FROM v_mahasiswa WHERE (nim LIKE ? OR nm_mhs LIKE ?)", 
            ['%'.$keyword.'%', '%'.$keyword.'%'],
        );

        $items = new Collection();

        foreach ($data as $key => $row) {
            $items->push([
                'id_pd' => $row->id_pd,
                'nim' => trim($row->nim),
                'nama' => Str::title(trim($row->nm_mhs)),
                'thn_angkatan' => $row->thn_angkatan,
                'prodi' => $row->jenjangprodi,
                'kode_prodi' => $row->kd_prodi,
                'lokasi' => $row->lokasi,
                'kode_lokasi' => $row->kode_lokasi,
                'no_hp' => $row->no_hp,
                'thn_masuk' => $row->thn_masuk,
                'smt_masuk' => $row->smt_masuk,
                'email' => $row->email,
                'status_mhs' => $row->sttaktif ?? '',
                'no_formulir' => $row->no_formulir ?? '',
            ]);
        }

        return ResponseFormatter::success($items, 'ok');
    }
}
