<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DeleteHistoryPendidikanRequest;
use App\Http\Requests\HistoryPendidikanRequest;
use App\Models\Agama;
use App\Models\HistoryPendidikan;
use App\Models\JalurMasuk;
use App\Models\JenisKeluar;
use App\Models\Lokasi;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Services\MahasiswaService;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RegAkademikController extends Controller
{
    public function __construct(private PermissionService $permissionService,
        private MahasiswaService $mahasiswaService)
    {
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search ?? '';
            $offset = $request->start;
            $limit = $request->length;

            $indexOrder = $request->order[0]['column'];
            $orderBy = '';
            $orderSort = 'asc';
            if ($request->columns[$indexOrder]['orderable'] == 'true') {
                $orderBy = $request->columns[$indexOrder]['data'];
                $orderSort = $request->order[0]['dir'];
            }

            $data = $this->mahasiswaService->getNoProdi($search, $limit, $offset, $orderBy, $orderSort);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);
        }

        $prodis = Prodi::with(['jenjang'])->Gici()->get();
        $itemsProdi = new Collection();
        foreach ($prodis as $row) {
            $itemsProdi->push([
                'id_sms' => $row->id_sms,
                'nama_prodi' => $row->jenjang->nm_jenj_didik .' '. $row->nm_lemb
            ]);
        }

        $jalurMasuks = JalurMasuk::orderBy('id_jalur_masuk')->get();
        $itemsJalur = new Collection();
        foreach ($jalurMasuks as $row) {
            $itemsJalur->push([
                'id_jalur_masuk' => $row->id_jalur_masuk,
                'nm_jalur_masuk' => $row->nm_jalur_masuk,
                'ket_jalur_masuk' => $row->ket_jalur_masuk ?? ''
            ]);
        }

        return view('admin.reg_akademik.index', [
            'prodis' => $itemsProdi,
            'jalurMasuk' => $itemsJalur,
        ]);
    }

    public function store(HistoryPendidikanRequest $request)
    {
        $data = $request->getData();

        try {
            DB::beginTransaction();

            foreach ($data['id_pd'] as $index => $id_pd) {
                $mhs = Mahasiswa::where('id_pd', $id_pd)->first();
                $prodi = Prodi::where('id_sms', $data['id_sms'][$index])->first();
    
                if ($data['id_sms'][$index] == '') {
                    throw new Exception('Program studi untuk mahasiswa '.$mhs->nm_mhs.' belum dipilih');
                    break;
                }
    
                $dataInsert = [
                    'id_pd' => $mhs->id_pd,
                    'id_sp' => $data['id_sp'],
                    'id_sms' => $data['id_sms'][$index],
                    'mulai_smt' => $data['mulai_smt'],
                    'nipd' => $mhs->nim,
                    'tgl_masuk_sp' => $data['tgl_masuk_sp'],
                    'id_jns_daftar' => $data['id_jns_daftar'][$index],
                    'id_jalur_masuk' => $data['id_jalur_masuk'][$index],
                    'last_update' => date('Y-m-d H:i:s'),
                    'asal_data_ijazah' => 0,
                    'a_pernah_paud' => 0,
                    'a_pernah_tk' => 0,
                    'soft_delete' => 0,
                ];

                $historyPendidikan = HistoryPendidikan::create($dataInsert);

                $mhs->update([
                    'kd_prodi' => $prodi->kode_prodi,
                    'thn_masuk' => $data['thn_masuk'],
                    'thn_angkatan' => $data['thn_angkatan'],
                    'smt_masuk' => '',
                    'tgl_masuk' => $data['tgl_masuk_sp'],
                    'id_stt_aktif' => 'A'
                ]);
            }

            DB::commit();
    
            return ResponseFormatter::success(null, 'Registrasi Akademik berhasil diupdate');
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error($th->getMessage());
            return ResponseFormatter::error(null, $th->getMessage());
        }
    }

    public function destroy(DeleteHistoryPendidikanRequest $request)
    {
        $data = $request->getData();

        try {
            DB::beginTransaction();

            $total = 0;
            foreach ($data['id_pd'] as $index => $id_pd) {
                $mhs = Mahasiswa::where('id_pd', $id_pd)->first();
                $mhs->delete();
                $total++;
            }

            if ($total > 0) {
                return ResponseFormatter::success(null, 'Data berhasil dibatalkan / dihapus');
            } else {
                return ResponseFormatter::error(null, 'Data gagal dibatalkan');
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error($th->getMessage());
            return ResponseFormatter::error(null, $th->getMessage());
        }
    }
}
