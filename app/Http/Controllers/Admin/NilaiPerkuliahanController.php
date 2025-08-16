<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Nilai\MassUpdateRequest;
use App\Http\Requests\Nilai\UpdateRequest;
use App\Models\Bobot;
use App\Models\KelasKuliah;
use App\Models\Prodi;
use App\Models\Semester;
use App\Services\KelasKuliahService;
use App\Services\NilaiService;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NilaiPerkuliahanController extends Controller
{
    public function __construct(private KelasKuliahService $kelasKuliahService,
        private PermissionService $permissionService, private NilaiService $nilaiService)
    {
        $this->middleware('permission:data.nilai.view');
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;
            $prodi = $request->prodi;
            $semester = $request->semester;
            $lokasi = $request->lokasi;
            
            $user = auth()->user();
            if ($user->lokasi != 'Z') {
                $lokasi = $user->lokasi;
            }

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
                'semester' => $semester,
                'lokasi' => $lokasi
            ];

            $data = $this->kelasKuliahService->getPerPage($search, $limit, $offset, $orderBy, $orderSort, $filters);
            $permission = $this->permissionService->getPermission(auth()->user(), 'nilai');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission
            ]);
        }
        
        $prodis = Prodi::with('jenjang')->gici()->orderBy('smt_mulai')->get();

        $semesters = Semester::where('tahun', '<=', date('Y'))->orderBy('tahun', 'desc')->get();

        return view('admin.nilai_perkuliahan.index', [
            'semesters' => $semesters,
            'prodis' => $prodis
        ]);
    }

    public function dataNilai(Request $request, $id)
    {
        if ($request->ajax()) {
            $data = $this->kelasKuliahService->getMhsInKls($id);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);
        }
    }

    public function show($id)
    {
        $item = KelasKuliah::with(['matkul', 'semester'])->where('soft_delete', 0)->where('id_kls', $id)->first();
        $prodi = Prodi::with('jenjang')->where('id_sms', $item->id_sms)->first();
        $dataDosen = $this->kelasKuliahService->getDosenInKls($id);
        $smtAktif = Semester::aktif()->first();
        $tahunAktif = substr($smtAktif->id_semester, 0, 4);
        $bobot = DB::select("SELECT a.kode, b.unsur, a.bobot
            FROM tb_bobot_isi a
            INNER JOIN tb_bobot b ON a.kode = b.kode
            WHERE a.tahun = ? AND a.id_sms = ?", [$tahunAktif, $item->id_sms]);

        return view('admin.nilai_perkuliahan.show', [
            'item' => $item,
            'prodi' => $prodi,
            'dosens' => $dataDosen['items'],
            'bobot' => $bobot
        ]);
    }

    public function editAll($id)
    {
        $item = KelasKuliah::with(['matkul', 'semester'])->where('soft_delete', 0)->where('id_kls', $id)->first();
        $prodi = Prodi::with('jenjang')->where('id_sms', $item->id_sms)->first();
        $dataDosen = $this->kelasKuliahService->getDosenInKls($id);

        $smtAktif = Semester::aktif()->first();
        $tahunAktif = substr($smtAktif->id_semester, 0, 4);
        $bobot = DB::select("SELECT a.kode, b.unsur, a.bobot
            FROM tb_bobot_isi a
            INNER JOIN tb_bobot b ON a.kode = b.kode
            WHERE a.tahun = ? AND a.id_sms = ?", [$tahunAktif, $item->id_sms]);

        $dataMhs = $this->kelasKuliahService->getMhsInKls($id);

        return view('admin.nilai_perkuliahan.editall', [
            'item' => $item,
            'prodi' => $prodi,
            'dosens' => $dataDosen['items'],
            'bobot' => $bobot,
            'mhs' => $dataMhs['items']
        ]);
    }

    public function update(UpdateRequest $request, $id)
    {
        $data = $request->getData();

        if (!$this->nilaiService->isJadwalInput()) {
            return ResponseFormatter::error(null, 'Jadwal Input sudah ditutup.');
        }

        $result = $this->nilaiService->insertOrUpdate($id, $data);
        if ($result['status']) {
            return ResponseFormatter::success(null, $result['message']);
        }
        return ResponseFormatter::error(null, $result['message']);
    }

    public function massUpdate(MassUpdateRequest $request, $id)
    {
        $data = $request->getData();

        if (!$this->nilaiService->isJadwalInput()) {
            return ResponseFormatter::error(null, 'Jadwal Input sudah ditutup.');
        }
        
        $result = $this->nilaiService->massUpdate($id, $data);
        if ($result['status']) {
            return ResponseFormatter::success(null, $result['message']);
        }
        return ResponseFormatter::error(null, $result['message']);
    }
}
