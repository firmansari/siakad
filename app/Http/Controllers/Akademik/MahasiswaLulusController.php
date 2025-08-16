<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Http\Requests\MahasiswaLulus\StoreRequest;
use App\Http\Requests\MahasiswaLulus\UpdateRequest;
use App\Models\HistoryPendidikan;
use App\Models\JenisKeluar;
use App\Models\Lokasi;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\Semester;
use App\Services\MahasiswaService;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class MahasiswaLulusController extends Controller
{
    public function __construct(private PermissionService $permissionService,
        private MahasiswaService $mhsService)
    {
        $this->middleware('permission:data.mhslulus.view');
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;
            $lokasi = $request->lokasi;
            $prodi = $request->prodi;
            $angkatan = $request->angkatan;
            $status = $request->status ?? 1;

            $indexOrder = $request->order[0]['column'];
            $orderBy = '';
            $orderSort = 'asc';
            if ($request->columns[$indexOrder]['orderable'] == 'true') {
                $orderBy = $request->columns[$indexOrder]['data'];
                $orderSort = $request->order[0]['dir'];
            }

            $filter = [
                'lokasi' => $lokasi,
                'prodi' => $prodi,
                'angkatan' => $angkatan,
                'status' => $status
            ];

            $data = $this->mhsService->getMahasiswaLulus($search, $limit, $offset, $orderBy, $orderSort, $filter);
            $permission = $this->permissionService->getPermission(auth()->user(), 'mhs');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
            ]);
        }

        $currentUser = auth()->user();

        // lokasi
        if ($currentUser->lokasi == 'Z') {
            $listLokasi = Lokasi::where('kode', '<>', 'z')->orderBy('kode')->get();
        } else {
            $listLokasi = Lokasi::where('kode', $currentUser->lokasi)->orderBy('kode')->get();
        }

        // prodi
        $prodis = Prodi::gici()->with('jenjang')->where('id_jns_sms', 3)->where('soft_delete', 0)
            ->orderBy('id_jenj_didik')->get();

        // angkatan
        $angkatan = DB::select("SELECT distinct a.thn_angkatan
        FROM tb_mhs a 
        INNER JOIN tbr_lokasi b ON a.kode_lokasi = b.kode
        ORDER BY a.thn_angkatan desc");

        // periode semester
        $semesters = Semester::orderBy('id_semester', 'desc')->get();

        // status
        $listStatus = JenisKeluar::where('a_pd', 1)->orderBy('id_jns_keluar')->get();

        return view('akademik.mahasiswa_lulus.index', [
            'list_lokasi' => $listLokasi,
            'prodis' => $prodis,
            'angkatan' => $angkatan,
            'list_status' => $listStatus,
            'semesters' => $semesters,
        ]);
    }

    public function downloadExcel(Request $request)
    {
        // status
        $listStatus = JenisKeluar::where('a_pd', 1)->orderBy('id_jns_keluar')->get();

        // periode semester
        $semesters = Semester::orderBy('id_semester', 'desc')->get();

        $inputFileName = public_path('template_mhs_lulus.xlsx');

        $spreadsheet = IOFactory::load($inputFileName);
        $sheet = $spreadsheet->getSheet(1);

        $startRow = 2;
        foreach ($listStatus as $key => $row) {
            $sheet->getCell('A'.$startRow)->setValue($row->id_jns_keluar);
            $sheet->getCell('B'.$startRow)->setValue($row->ket_keluar);

            $startRow++;
        }

        $sheetPeriode = $spreadsheet->getSheet(2);
        $startRow = 2;
        foreach ($semesters as $key => $row) {
            $sheetPeriode->getCell('A'.$startRow)->setValue($row->id_semester);
            $sheetPeriode->getCell('B'.$startRow)->setValue($row->nm_smt);

            $startRow++;
        }

        $now = date('Ymdhhmmss');
        $filename = "template_mahasiswa_lulus_$now.xlsx";

        $response = response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        });
        $response->setStatusCode(200);
        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment; filename="'.$filename.'"');
        $response->send();
    }

    public function updateFromExcel(Request $request)
    {
        $this->validate($request, [
            'file' => 'required|mimes:xlsx'
        ], ['file.required' => 'Silahkan upload file']);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time().'_mhs_lulus_'.$file->getClientOriginalExtension();
            $file->storeAs('public/mhs_lulus/', $filename);

            $result = $this->mhsService->insertMhsLulusFromExcel($filename);
            if ($result['status']) {
                return ResponseFormatter::success(null, $result['message']);
            }

            return ResponseFormatter::error(null, $result['message']);
        } else {
            return ResponseFormatter::error(null, 'no file');
        }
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

    public function store(StoreRequest $request)
    {
        $data = $request->getData();

        try {
            DB::beginTransaction();

            $historyPendidikan = HistoryPendidikan::where('nipd', $request->nim)
                ->where('soft_delete', 0)->first();

            $ipk = str_replace(',','.', $data['ipk']);

            $historyPendidikan->update([
                'id_jns_keluar' => $data['id_jns_keluar'],
                'tgl_keluar' => $data['tgl_keluar'],
                'periode_keluar' => $data['periode_keluar'],
                'ket' => $data['ket'],
                'sk_yudisium' => $data['sk_yudisium'],
                'tgl_sk_yudisium' => $data['tgl_sk_yudisium'],
                'ipk' => $ipk,
                'no_seri_ijazah' => $data['no_seri_ijazah'],
            ]);

            $mahasiswa = Mahasiswa::where('nim', $request->nim)->first();
            $mahasiswa->update([
                'id_stt_aktif' => $data['id_jns_keluar'],
            ]);

            DB::commit();

            return ResponseFormatter::success(null, 'Data berhasil di ditambahkan');
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseFormatter::error(null, $th->getMessage());
        }
    }

    public function update(UpdateRequest $request, $id)
    {
        $data = $request->getData();

        try {
           $historyPendidikan = HistoryPendidikan::where('id_reg_pd', $id)->first();

           $ipk = str_replace(',','.', $data['ipk']);

           $historyPendidikan->update([
                'id_jns_keluar' => $data['id_jns_keluar'],
                'tgl_keluar' => $data['tgl_keluar'],
                'periode_keluar' => $data['periode_keluar'],
                'ket' => $data['ket'],
                'sk_yudisium' => $data['sk_yudisium'],
                'tgl_sk_yudisium' => $data['tgl_sk_yudisium'],
                'ipk' => $ipk,
                'no_seri_ijazah' => $data['no_seri_ijazah'],
            ]);

            $mahasiswa = Mahasiswa::where('nim', $historyPendidikan->nipd)->first();
            $mahasiswa->update([
                'id_stt_aktif' => $data['id_jns_keluar'],
            ]);

            DB::commit();

            return ResponseFormatter::success(null, 'Data berhasil di update');
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseFormatter::error(null, $th->getMessage());
        }
    }
}
