<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Models\HistoryPendidikan;
use App\Models\IsiKrs;
use App\Models\NilaiSemester;
use App\Models\Prodi;
use App\Models\Semester;
use App\Services\KrsService;
use App\Services\MahasiswaService;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApprovalKRSController extends Controller
{
    public function __construct(private PermissionService $permissionService,
        private KrsService $krsService, private MahasiswaService $mhsService)
    {
        
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search ?? '';
            $offset = $request->start;
            $limit = $request->length;

            $prodi = $request->prodi ?? '';
            $status = $request->status ?? '';
            $lokasi = $request->lokasi;
            $angkatan = $request->angkatan ?? '';

            $semester = Semester::aktif()->first();

            $filters = [
                'prodi' => $prodi,
                'semester' => $semester->id_semester,
                'lokasi' => $lokasi,
                'angkatan' => $angkatan
            ];

            if ($status != 'all') {
                $filters = array_merge($filters, ['status' => $status]);
            }
            

            $data = $this->krsService->getKrsApproval($search, $limit, $offset, 'a.nm_mhs', 'asc', $filters);
            $permission = $this->permissionService->getPermission(auth()->user(), 'krs_approval');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission
            ]);
        }

        // prodi
        $prodis = Prodi::gici()->with('jenjang')->where('id_jns_sms', 3)->where('soft_delete', 0)
            ->orderBy('id_jenj_didik')->get();

        // angkatan
        $angkatan = DB::select("SELECT distinct thn_angkatan as tahun FROM tb_mhs WHERE thn_angkatan != '0000' ORDER BY thn_angkatan DESC");

        return view('akademik.approvekrs.index', [
            'prodis' => $prodis,
            'angkatan' => $angkatan
        ]);
    }

    public function show($id)
    {
        $isiKrs = IsiKrs::where('id', $id)->first();

        $mahasiswa = DB::select("SELECT * FROM v_mahasiswa WHERE id_pd = ?", [$isiKrs->id_pd]);
        $idSms = $mahasiswa[0]->id_sms;
        $semesterAktif = Semester::aktif()->first();

        $dataKrs = $this->krsService->getKrs($mahasiswa[0]->id_pd, $semesterAktif->id_semester, $idSms, $mahasiswa[0]->kode_lokasi);


        return view('akademik.approvekrs.show', [
            'mahasiswa' => $mahasiswa[0],
            'dataKrs' => $dataKrs,
        ]);
    }

    public function getKrsMhs(Request $request, $id)
    {
        $semester = $request->semester ?? '';

        $data = $this->krsService->getMyKrs($id, $semester);

        return ResponseFormatter::success($data, "");
    }

    public function approveKRS(Request $request, $id)
    {
        $data = IsiKrs::find($id);

        if ($data == null) {
            return ResponseFormatter::error(null, 'Data tidak tersedia');
        }

        try {
            DB::beginTransaction();

            // update table nilai_smt_mhs, soft_delete = 0
            $datas = DB::select("SELECT id_kls, id_reg_pd FROM v_nilai_akhir WHERE id_reg_pd = ? AND id_smt = ?", [$data->id_reg_pd, $data->id_smt]);
            foreach ($datas as $row) {
                $affected = DB::update("UPDATE nilai_smt_mhs set soft_delete = 0 
                    WHERE id_kls = ? AND id_reg_pd = ?", [
                        $row->id_kls,
                        $row->id_reg_pd
                    ]);
            }

            // update table isi_krs, status = 2
            $data->update(['status' => 2]);

            DB::commit();

            return ResponseFormatter::success(null, 'Data berhasil diapprove');

        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseFormatter::error(null, $th->getMessage());
        }
    }

    public function getLastIpk(Request $request, $id)
    {
        $nilaiIPSSebelumnya = 0;

        $historyPendidikan = HistoryPendidikan::where('soft_delete', 0)
            ->where('id_pd', $id)->first();

        $semesterAktif = Semester::aktif()->first();

        $dataAktivitas = $this->mhsService->getAktivitas($historyPendidikan->id_reg_pd, $semesterAktif->id_semester);

        $totalData = count($dataAktivitas);
        if ($totalData > 0) {
            $collection = collect($dataAktivitas);
            $collection = $collection->last();
            
            $nilaiIPSSebelumnya = round($collection->ips, 2);
        }



        // $datas = $this->krsService->getTranskripSementara($id);

        // $ipk = 0;

        // $sks = 0;
        // $km = 0;

        // foreach ($datas as $row) {
        //     $sks += $row->sks_mk;
        //     $km += ($row->sks_mk * $row->nilai_indeks);
        // }

        // if ($km > 0) {
        //     $ipk = number_format($km/$sks, 2);
        // }

        return ResponseFormatter::success(['ipk' => $nilaiIPSSebelumnya], 'Data berhasil diambil');
    }
}
