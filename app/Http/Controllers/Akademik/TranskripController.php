<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use App\Models\Pejabat;
use App\Models\Prodi;
use App\Services\KrsService;
use App\Services\MahasiswaService;
use App\Services\NilaiService;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TranskripController extends Controller
{
    public function __construct(private MahasiswaService $mhsService,
        private PermissionService $permissionService, private KrsService $krsService,
        private NilaiService $nilaiService)
    {
        $this->middleware('permission:data.transkrip.view');    
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;
            $prodi = $request->prodi;
            $angkatan = $request->angkatan;
            $lokasi = $request->lokasi;

            $orderBy = '';
            $orderSort = 'asc';
            if ($request->has('order')) {
                $indexOrder = $request->order[0]['column'];
                if ($request->columns[$indexOrder]['orderable'] == 'true') {
                    $orderBy = $request->columns[$indexOrder]['data'];
                    $orderSort = $request->order[0]['dir'];
                }
            }

            $filters = [
                'prodi' => $prodi,
                'angkatan' => $angkatan,
                'lokasi' => $lokasi
            ];

            $data = $this->mhsService->getPerPage($search, $limit, $offset, $orderBy, $orderSort, $filters);
            $permission = $this->permissionService->getPermission(auth()->user(), 'transkrip');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
            ]);
        }

        // Angkatan
        $angkatan = DB::select("SELECT distinct a.thn_angkatan
        FROM tb_mhs a 
        INNER JOIN tbr_lokasi b ON a.kode_lokasi = b.kode
        ORDER BY a.thn_angkatan desc");

        // Prodi
        $prodis = Prodi::gici()->with('jenjang')->where('id_jns_sms', 3)->where('soft_delete', 0)
            ->orderBy('id_jenj_didik')->get();

        // Lokasi
        $listLokasi = Lokasi::where('kode', '<>', 'z')->orderBy('kode')->get();
        
        return view('akademik.transkrip.index', [
            'angkatan' => $angkatan,
            'prodis' => $prodis,
            'list_lokasi' => $listLokasi
        ]);
    }

    public function setMengulang(Request $request, $id)
    {
        $kelas = $request->kelas;
        $status = $request->status;

        $result = $this->nilaiService->setMengulang($id, $kelas, $status);

        if ($result['status']) {
            return ResponseFormatter::success(null, $result['message']);
        } 

        return ResponseFormatter::error(null, $result['message']);
    }

    public function show($id)
    {
        $dataMhs = DB::select("SELECT * FROM v_mahasiswa WHERE id_pd = ?", [$id]);
        $mahasiswa = $dataMhs[0];
        $prodi = Prodi::where('id_sms', $mahasiswa->id_sms)->first();
        $items = $this->krsService->getKhsMhs($mahasiswa->id_pd);

        return view('akademik.transkrip.show', [
            'mahasiswa' => $mahasiswa,
            'prodi' => $prodi,
            'items' => $items
        ]);
    }

    public function print(Request $request, $id, $semester)
    {
        $mahasiswa = DB::select("SELECT * FROM v_mahasiswa WHERE id_pd = ? ", [$id]);
        $prodi = Prodi::where('id_sms', $mahasiswa[0]->id_sms)->first();
        $data = $this->krsService->getKhsMhsBySmt($id, $semester);

        $namaFile = 'KHS_'.$mahasiswa[0]->nim.'_'.$mahasiswa[0]->nm_mhs;
        $namaFile = Str::slug($namaFile, '_').'.pdf';

        $tanggalCetak = $request->tanggal_cetak ?? '';

        $waket1 = '';
        $ttd = '';
        $filterTanggal = date('Y-m-d');
        if ($tanggalCetak) {
            $filterTanggal = $tanggalCetak;
        }

        $dataPejabat = Pejabat::where('tipe', 'WAKET1')
            ->whereRaw('? between tanggal_mulai and tanggal_selesai', [$filterTanggal])
            ->first();

        if ($dataPejabat) {
            $waket1 = $dataPejabat->nama;
            $ttd = $dataPejabat->ttd_image ? asset($dataPejabat->ttd_image) : '';
        }

        $pdf = Pdf::loadView('print.khs', [
            'mahasiswa' => $mahasiswa[0],
            'data' => $data,
            'prodi' => $prodi,
            'tanggal_cetak' => $tanggalCetak,
            'waket1' => $waket1,
            'ttd' => $ttd,
        ]);

        return $pdf->stream($namaFile);
    }

    public function printIpk(Request $request, $id)
    {
        $mahasiswa = DB::select("SELECT * FROM v_mahasiswa WHERE id_pd = ? ", [$id]);
        $prodi = Prodi::where('id_sms', $mahasiswa[0]->id_sms)->first();
        $data = $this->krsService->getTranskripSementara($mahasiswa[0]->id_pd);

        $tanggalCetak = $request->tanggal_cetak ?? '';

        $waket1 = '';
        $ttd = '';
        $filterTanggal = date('Y-m-d');
        if ($tanggalCetak) {
            $filterTanggal = $tanggalCetak;
        }

        $dataPejabat = Pejabat::where('tipe', 'WAKET1')
            ->whereRaw('? between tanggal_mulai and tanggal_selesai', [$filterTanggal])
            ->first();

        if ($dataPejabat) {
            $waket1 = $dataPejabat->nama;
            $ttd = $dataPejabat->ttd_image ? asset($dataPejabat->ttd_image) : '';
        }

        $pdf = Pdf::loadView('print.ipk', [
            'mahasiswa' => $mahasiswa[0],
            'prodi' => $prodi,
            'data' => $data,
            'tanggal_cetak' => $tanggalCetak,
            'waket1' => $waket1,
            'ttd' => $ttd,
        ]);

        $namaFile = 'IPK_'.$mahasiswa[0]->nim.'_'.$mahasiswa[0]->nm_mhs;
        $namaFile = Str::slug($namaFile, '_').'.pdf';

        return $pdf->stream($namaFile);
    }
}
