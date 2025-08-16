<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\HapusRequest;
use App\Models\HistoryPendidikan;
use App\Models\Mahasiswa;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MahasiswaHapusController extends Controller
{
    public function index(Request $request)
    {
        $items = DB::select("SELECT a.*, b.jenjang, b.nm_lemb 
        FROM tb_mhs_trash a
        INNER JOIN prodis b on a.kd_prodi = b.kode_prodi");

        return view('akademik.mahasiswa_hapus.index', [
            'items' => $items
        ]);
    }

    public function searchMhs(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search ?? '';

            $datas = DB::select("SELECT nim, nm_mhs FROM v_mahasiswa
                WHERE id_stt_aktif IS NULL AND (nim LIKE ? OR nm_mhs LIKE ?)", [
                    '%'.$search.'%',
                    '%'.$search.'%',
                ]);

            return response()->json($datas);
        }
    }

    public function hapusData(HapusRequest $request)
    {
        
        try {
            DB::beginTransaction();

            // cek nim mahasiswa
            $mahasiswa = Mahasiswa::where('nim', $request->nim)->first();

            if ($mahasiswa == null) {
                return ResponseFormatter::error(null, 'Data tidak ditemukan');
            }

            $dataInsert = [
                'nim' => $mahasiswa->nim,
                'nm_mhs' => $mahasiswa->nm_mhs,
                'kd_prodi' => $mahasiswa->kd_prodi,
                'tmp_lahir' => $mahasiswa->tmp_lahir,
                'tgl_lahir' => $mahasiswa->tgl_lahir,
                'thn_angkatan' => $mahasiswa->thn_angkatan,
                'smt_masuk' => $mahasiswa->smt_masuk,
                'id_pd' => $mahasiswa->id_pd,
                'kode_lokasi' => $mahasiswa->kode_lokasi
            ];

            // insert ke tabel tb_mhs_trash
            DB::table('tb_mhs_trash')->insert($dataInsert);

            $historyPendidikan = HistoryPendidikan::where('id_pd', $mahasiswa->id_pd)
                ->where('soft_delete', 0)
                ->first();
            
            if ($historyPendidikan) {
                // delete nilai_smt_mhs, update kolom soft_delete = 1
                DB::table('nilai_smt_mhs')->where('id_reg_pd', $historyPendidikan->id_reg_pd)
                    ->update([
                        'soft_delete' => 1
                    ]);
    
                // delete table reg_pd, update kolom soft_delete = 1
                $historyPendidikan->update([
                    'soft_delete' => 1
                ]);
            }

            // delete tabel tb_mhs
            $mahasiswa->delete();

            DB::commit();

            return ResponseFormatter::success(null, 'Data berhasil di hapus');
        } catch (\Throwable $th) {
            //throw $th;
            DB::rollBack();
            return ResponseFormatter::error(null, $th->getMessage());
        }
    }
}
