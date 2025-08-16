<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Http\Requests\AktivitasMhs\StorePembimbingRequest;
use App\Http\Requests\AktivitasMhs\StorePengujiRequest;
use App\Http\Requests\AktivitasMhs\StorePesertaRequest;
use App\Http\Requests\AktivitasMhs\StoreRequest;
use App\Http\Requests\AktivitasMhs\UpdateRequest;
use App\Http\Resources\AktivitasMahasiswaResource;
use App\Models\AktivitasMahasiswa;
use App\Models\AktivitasMahasiswaPembimbing;
use App\Models\AktivitasMahasiswaPenguji;
use App\Models\AnggotaAktivitasMahasiswa;
use App\Models\Dosen;
use App\Models\HistoryPendidikan;
use App\Models\JenisAktivitasMahasiswa;
use App\Models\KategoriKegiatan;
use App\Models\Lokasi;
use App\Models\Mahasiswa;
use App\Models\Prodi2;
use App\Models\Semester;
use App\Services\AktivitasMahasiswaService;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class AktivitasMahasiswaController extends Controller
{
    public function __construct(private PermissionService $permissionService,
        private AktivitasMahasiswaService $aktMahasiswaService)
    {

    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;
            $semester = $request->semester;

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
                'prodi' => $request->prodi ?? '',
                'jenis' => $request->jenis ?? '',
                'semester' => $semester,
            ];

            $data = $this->aktMahasiswaService->getData($search, $limit, $offset, $orderBy, $orderSort, $filters);
            $permission = $this->permissionService->getPermission(auth()->user(), 'aktivitas_mhs');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission
            ]);
        }

        $jenis = JenisAktivitasMahasiswa::orderBy('id_jns_akt_mhs')->get();
        $semesters = Semester::orderBy('id_semester', 'desc')->get();
        $semesterAktif = Semester::aktif()->first();
        $prodis = Prodi2::all();

        $jenisGroup = JenisAktivitasMahasiswa::orderBy('id_jns_akt_mhs')->get()->groupBy('untuk_kampus_merdeka');

        return view('akademik.aktivitas_mhs.index', [
            'jenis' => $jenis,
            'jenisGroup' => $jenisGroup,
            'prodis' => $prodis,
            'semesterAktif' => $semesterAktif,
            'semesters' => $semesters,
        ]);
    }

    public function show($id)
    {
        $item = AktivitasMahasiswa::with(['prodi', 'jenis', 'semester', 'anggota'])->where('id_akt_mhs', $id)->first();

        $tglSkTugas = '';
        if ($item->tgl_sk_tugas) {
            $tglSkTugas = $item->tgl_sk_tugas->format('d-m-Y');
            if ($tglSkTugas == '01-01-1970') {
                $tglSkTugas = '';
            }
        }

        $listPembimbing = AktivitasMahasiswaPembimbing::with(['dosen', 'kategori'])->where('id_akt_mhs', $item->id_akt_mhs)->get();
        $listPenguji = AktivitasMahasiswaPenguji::with(['dosen', 'kategori'])
            ->where('soft_delete', 0)
            ->where('id_akt_mhs', $item->id_akt_mhs)->get();

        $currentUser = auth()->user();

        if ($currentUser->lokasi == 'Z') {
            $listLokasi = Lokasi::orderBy('kode')->get();
        } else {
            $listLokasi = Lokasi::where('kode', $currentUser->lokasi)->get();
        }

        // angkatan
        $angkatan = DB::select("SELECT distinct a.thn_angkatan
        FROM tb_mhs a
        INNER JOIN tbr_lokasi b ON a.kode_lokasi = b.kode
        ORDER BY a.thn_angkatan desc");

        $prodis = Prodi2::all();

        $jenis = JenisAktivitasMahasiswa::orderBy('id_jns_akt_mhs')->get();

        $kategori = KategoriKegiatan::whereIn('level_kat', [2,3])->where('kat_unsur', 'B')->get();

        return view('akademik.aktivitas_mhs.show', [
            'item' => $item,
            'tgl_sk_tugas' => $tglSkTugas,
            'list_pembimbing' => $listPembimbing,
            'list_penguji' => $listPenguji,
            'listLokasi' => $listLokasi,
            'angkatan' => $angkatan,
            'prodis' => $prodis,
            'jenis' => $jenis,
            'kategori' => $kategori
        ]);
    }

    public function store(StoreRequest $request)
    {
        try {
            $data = $request->getData();
            $semesterAktif = Semester::aktif()->first();
            $data['id_smt'] = $semesterAktif->id_semester;

            $result = $this->aktMahasiswaService->save($data);

            return ResponseFormatter::success($result, 'Data berhasil ditambahkan');
        } catch (\Throwable $th) {
            return ResponseFormatter::error(null, $th->getMessage());
        }
    }

    public function storePeserta(StorePesertaRequest $request, $id)
    {
        $data = $request->getData();

        $mahasiswa = Mahasiswa::where('id_pd', $request->id_pd)->first();
        if ($mahasiswa == null) {
            return ResponseFormatter::error(null, 'Mahasiswa tidak ditemukan');
        }

        $historyPendidikan = HistoryPendidikan::where('id_pd', $mahasiswa->id_pd)
            ->where('soft_delete', 0)->first();

        if ($historyPendidikan == null) {
            return ResponseFormatter::error(null, 'History Pendidikan tidak ditemukan');
        }

        $data['id_reg_pd'] = $historyPendidikan->id_reg_pd;
        $data['nm_pd'] = $mahasiswa->nm_mhs;
        $data['nipd'] = $mahasiswa->nim;

        $result = $this->aktMahasiswaService->insertPeserta($data);

        return ResponseFormatter::success($result, 'Data Peserta berhasil ditambahkan');
    }

    public function storePembimbing(StorePembimbingRequest $request, $id)
    {
        $data = $request->getData();

        $dosen = Dosen::where('id_sdm', $request->id_sdm)->first();
        if ($dosen == null) {
            return ResponseFormatter::error(null, 'Pembimbing tidak ditemukan');
        }

        $data['id_sdm'] = $dosen->id_sdm;

        $result = $this->aktMahasiswaService->insertPembimbing($data);

        return ResponseFormatter::success($result, 'Data Pembimbing berhasil ditambahkan');
    }

    public function storePenguji(StorePengujiRequest $request, $id)
    {
        $data = $request->getData();

        $dosen = Dosen::where('id_sdm', $request->id_sdm)->first();
        if ($dosen == null) {
            return ResponseFormatter::error(null, 'Penguji tidak ditemukan');
        }

        $data['id_sdm'] = $dosen->id_sdm;

        $result = $this->aktMahasiswaService->insertPenguji($data);

        return ResponseFormatter::success($result, 'Data Penguji berhasil ditambahkan');
    }

    public function update(UpdateRequest $request, $id)
    {
        try {
            $data = $request->getData();
            $result = $this->aktMahasiswaService->update($id, $data);

            return ResponseFormatter::success($result, 'Data berhasil diubah');
        } catch (\Throwable $th) {
            return ResponseFormatter::error(null, $th->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $result = $this->aktMahasiswaService->delete($id);

            if (!$result) {
                return ResponseFormatter::error(null, 'Data tidak bisa dihapus');
            }

            return ResponseFormatter::success($result, 'Data berhasil dihapus');
        } catch (\Throwable $th) {
            return ResponseFormatter::error(null, $th->getMessage());
        }
    }

    public function destroyPeserta($id)
    {
        $result = $this->aktMahasiswaService->deletePeserta($id);

        if (!$result) {
            return ResponseFormatter::error(null, 'Data peserta tidak bisa dihapus');
        }

        return ResponseFormatter::success($result, 'Data peserta berhasil dihapus');
    }

    public function destroyPembimbing($id)
    {
        $result = $this->aktMahasiswaService->deletePembimbing($id);

        if (!$result) {
            return ResponseFormatter::error(null, 'Data pembimbing tidak bisa dihapus');
        }

        return ResponseFormatter::success($result, 'Data pembimbing berhasil dihapus');
    }

    public function destroyPenguji($id)
    {
        $result = $this->aktMahasiswaService->deletePenguji($id);

        if (!$result) {
            return ResponseFormatter::error(null, 'Data penguji tidak bisa dihapus');
        }

        return ResponseFormatter::success($result, 'Data penguji berhasil dihapus');
    }

    public function downloadExcelTemplate(Request $request)
    {
        $prodis = Prodi2::all();
        $jenis = JenisAktivitasMahasiswa::orderBy('id_jns_akt_mhs')->get();

        $inputFileName = public_path('templateAktivitasMhs.xlsx');

        $spreadsheet = IOFactory::load($inputFileName);

        $sheet2 = $spreadsheet->getSheet(1);
        $sheet3 = $spreadsheet->getSheet(2);

        $rowNo = 2;
        foreach ($prodis as $row) {
            $sheet2->getCell('A'.$rowNo)->setValue($row->kode_prodi);
            $sheet2->getCell('B'.$rowNo)->setValue($row->jenjang .' '. $row->nm_lemb);
            $rowNo++;
        }

        $rowNo = 2;
        foreach ($jenis as $row) {
            $sheet3->getCell('A'.$rowNo)->setValue($row->id_jns_akt_mhs);
            $sheet3->getCell('B'.$rowNo)->setValue($row->nm_jns_akt_mhs);
            $rowNo++;
        }

        $filename = 'template_aktivitas_mhs_'.time().'.xlsx';

        $response = response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        });
        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment; filename="'.$filename.'"');
        $response->send();
    }

    public function uploadFromExcel(Request $request)
    {
        $this->validate($request, [
            'file' => 'required|mimes:xlsx'
        ], [
            'file.required' => 'Silahkan pilih file yang akan di upload.'
        ]);

        // TODO : cek jadwal input aktivitas mahasiswa

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time().'_aktivitas_mhs.'.$file->getClientOriginalExtension();
            $file->storeAs('public/aktivitas_mhs/', $filename);

            $result = $this->aktMahasiswaService->insertFromExcel($filename);

            if ($result['status']) {
                return ResponseFormatter::success(null, $result['message']);
            }

            return ResponseFormatter::error(null, $result['message']);
        } else {
            return ResponseFormatter::error(null, 'no file');
        }
    }
}
