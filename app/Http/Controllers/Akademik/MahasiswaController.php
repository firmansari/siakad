<?php

namespace App\Http\Controllers\Akademik;

use App\Exports\MahasiswaExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\StoreBiodataRequest;
use App\Http\Requests\Mahasiswa\StoreFromPmbRequest;
use App\Http\Requests\Mahasiswa\StoreImportPmb;
use App\Http\Requests\Mahasiswa\StoreKrsRequest;
use App\Http\Requests\Mahasiswa\UpdateBiodataRequest;
use App\Http\Requests\Mahasiswa\UpdateOrangTuaRequest;
use App\Http\Requests\Mahasiswa\UpdateSekolahRequest;
use App\Http\Requests\StoreHistoryPendidikanRequest;
use App\Http\Requests\StorePrestasiRequest;
use App\Http\Requests\UpdateHistoryPendidikanRequest;
use App\Models\Agama;
use App\Models\BiayaStudi;
use App\Models\HistoryPendidikan;
use App\Models\JalurMasuk;
use App\Models\JenisKeluar;
use App\Models\JenisPendaftaran;
use App\Models\JenisPrestasi;
use App\Models\JenjangSlta;
use App\Models\Kaprodi;
use App\Models\Lokasi;
use App\Models\Mahasiswa;
use App\Models\NilaiSemester;
use App\Models\Pejabat;
use App\Models\Pembiayaan;
use App\Models\Pendidikan;
use App\Models\PmbImportLog;
use App\Models\Prestasi;
use App\Models\Prodi;
use App\Models\Prodi2;
use App\Models\SatuanPendidikan;
use App\Models\Semester;
use App\Models\StatusNikah;
use App\Models\TempatTinggal;
use App\Models\TingkatPrestasi;
use App\Models\Transportasi;
use App\Models\Wilayah;
use App\Services\KrsService;
use App\Services\PermissionService;
use App\Services\MahasiswaService;
use App\Services\MatkulService;
use App\Services\PmbService;
use App\Space\ResponseFormatter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class MahasiswaController extends Controller
{
    public function __construct(private PermissionService $permissionService,
        private MahasiswaService $mhsService, private KrsService $krsService,
        private PmbService $pmbService, private MatkulService $matkulService)
    {
        $this->middleware('permission:data.mhs.view');
    }

    public function index()
    {
        $currentUser = auth()->user();

        if ($currentUser->lokasi == 'Z') {
            $listLokasi = Lokasi::where('kode', '<>', 'z')->orderBy('kode')->get();
        } else {
            $listLokasi = Lokasi::where('kode', $currentUser->lokasi)->orderBy('kode')->get();
        }

        // prodi
        $prodis = $currentUser->prodis()->get();
        
        if (count($prodis) == 0) {
            $prodis = Prodi2::all();
        }

        // angkatan
        $angkatan = DB::select("SELECT distinct a.thn_angkatan
        FROM tb_mhs a 
        INNER JOIN tbr_lokasi b ON a.kode_lokasi = b.kode
        ORDER BY a.thn_angkatan desc");

        // status mahasiswa
        $listStatus = JenisKeluar::where('a_pd', 1)->orderBy('id_jns_keluar')->get();

        // agama
        $listAgama = Agama::orderBy('urutan')->get();

        return view('akademik.mahasiswa.index', [
            'list_lokasi' => $listLokasi,
            'prodis' => $prodis,
            'angkatan' => $angkatan,
            'list_status' => $listStatus,
            'list_agama' => $listAgama
        ]);
    }

    public function data(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;
            $lokasi = $request->lokasi;
            $prodi = $request->prodi;
            $angkatan = $request->angkatan;
            $jk = $request->jk;
            $agama = $request->agama;
            $status = $request->status;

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
                'jk' => $jk,
                'agama' => $agama,
                'status' => $status
            ];

            $data = $this->mhsService->getPerPage($search, $limit, $offset, $orderBy, $orderSort, $filter);
            $permission = $this->permissionService->getPermission(auth()->user(), 'mhs');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
            ]);
        }
    }

    public function dataActive(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;
            $prodi = $request->prodi;
            $angkatan = $request->angkatan;
            $lokasi = $request->lokasi;

            $indexOrder = $request->order[0]['column'];
            $orderBy = '';
            $orderSort = 'asc';
            if ($request->columns[$indexOrder]['orderable'] == 'true') {
                $orderBy = $request->columns[$indexOrder]['data'];
                $orderSort = $request->order[0]['dir'];
            }

            $filters = [
                'prodi' => $prodi,
                'angkatan' => $angkatan,
                'lokasi' => $lokasi
            ];

            $data = $this->mhsService->getMhsActive($search, $limit, $offset, $orderBy, $orderSort, $filters);
            $permission = $this->permissionService->getPermission(auth()->user(), 'mhs');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
            ]);
        }
    }

    public function dataPendidikan(Request $request)
    {
        if ($request->ajax()) {
            $nim = $request->nim;

            $data = $this->mhsService->getHistoryPendidikan($nim);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);
        }
    }

    public function dataKrs(Request $request, $id)
    {
        if ($request->ajax()) {
            $items = new Collection();
            $totalSks = 0;

            $semesterAktif = Semester::aktif()->first();

            $historyPendidikan = HistoryPendidikan::where('id_pd', $id)->where('soft_delete', 0)->first();

            if ($historyPendidikan) {
                $datas = $this->krsService->getKrsByMhs($historyPendidikan->id_reg_pd, $semesterAktif->id_semester);

                foreach($datas as $row) {
                    $items->push([
                        'id_kls' => $row->id_kls,
                        'id_reg_pd' => $row->id_reg_pd,
                        'kode_mk' => $row->kode_mk,
                        'nm_mk' => $row->nm_mk,
                        'nm_kls' => $row->nm_kls,
                        'sks_mk' => (integer)$row->sks_mk
                    ]);
    
                    $totalSks += (integer)$row->sks_mk;
                }
            }

            $recordsTotal = count($items);
            $recordsFiltered = count($items);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => $items,
                'totalSks' => $totalSks
            ]);
        }
    }

    public function dataKrsHistory(Request $request, $id)
    {
        if ($request->ajax()) {
            $historyPendidikan = HistoryPendidikan::where('id_pd', $id)->where('soft_delete', 0)->first();

            if ($historyPendidikan) {
                $datas = $this->krsService->getKrsHistory($historyPendidikan->id_reg_pd);
            } else {
                $datas = [];
            }

            return response()->json($datas);
        }
    }

    public function dataKelas(Request $request, $id)
    {
        if ($request->ajax()) {
            $idSms = $request->id_sms ?? '';
            $search = $request->search ?? '';
            $filterLokasi = $request->lokasi ?? '';

            $currentUser = auth()->user();

            $datas = new Collection();
            $semesterAktif = Semester::aktif()->first();
            $mhs = Mahasiswa::where('id_pd', $id)->first();

            if ($idSms == '') {
                $historyPendidikan = HistoryPendidikan::where('id_pd', $id)->where('soft_delete', 0)->first();
                if ($historyPendidikan) {
                    $idSms = $historyPendidikan->id_sms;
                }
            }
            
            $lokasi = $mhs->kode_lokasi;
            if ($currentUser->lokasi == 'Z') {
                $lokasi = $filterLokasi;
            }
            
            if ($idSms != '') {
                $datas = $this->krsService->getKrs($id, $semesterAktif->id_semester, $idSms, $lokasi, $search);
            }

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => count($datas),
                'recordsFiltered' => count($datas),
                'data' => $datas
            ]);
        }
    }

    public function dataNilai(Request $request, $id)
    {
        if ($request->ajax()) {
            $items = new Collection();
            $totalSks = 0;
            $totalIndex = 0;
            $totalIps = 0;

            $id_smt = $request->semester;

            $historyPendidikan = HistoryPendidikan::where('id_pd', $id)->where('soft_delete', 0)->first();

            if ($historyPendidikan) {
                $datas = $this->krsService->getKrsByMhs($historyPendidikan->id_reg_pd, $id_smt);

                foreach($datas as $row) {
                    $n_indeks = (integer)$row->sks_mk * $row->nilai_indeks;
    
                    $items->push([
                        'kode_mk' => $row->kode_mk,
                        'nm_mk' => $row->nm_mk,
                        'sks_mk' => (integer)$row->sks_mk,
                        'nilai_angka' => $row->nilai_angka,
                        'nilai_huruf' => $row->nilai_huruf,
                        'nilai_indeks' => $row->nilai_indeks,
                        'n_indeks' => $n_indeks
                    ]);
    
                    $totalSks += (integer)$row->sks_mk;
                    $totalIndex += $n_indeks;
                }
            }
            
            if ($totalIndex > 0) {
                $totalIps = round($totalIndex/$totalSks, 2);
            }

            $recordsTotal = count($items);
            $recordsFiltered = count($items);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => $items,
                'totalSks' => $totalSks,
                'totalIps' => number_format($totalIps, 2),
            ]);
        }
    }

    public function dataAktivitas(Request $request, $id)
    {
        if ($request->ajax()) {
            $historyPendidikan = HistoryPendidikan::where('id_pd', $id)
                ->where('soft_delete', 0)->first();
                
            $semesterAktif = Semester::aktif()->first();

            if ($historyPendidikan) {
                $datas = $this->mhsService->getAktivitas($historyPendidikan->id_reg_pd, $semesterAktif->id_semester);
            } else {
                $datas = [];
            }

            $recordsTotal = count($datas);
            $recordsFiltered = count($datas);

            $items = new Collection();
            $totalSks = 0;
            $totalIndex = 0;
            $ipk = 0;
            foreach($datas as $row) {
                $totalSks += (int)$row->sks_smt;
                $totalIndex += (int)$row->nilai_indeks;
                $ipk = round($totalIndex / $totalSks, 2);
                $items->push([
                    'id_smt' => $row->id_smt,
                    'nm_smt' => $row->nm_smt,
                    'ips' => number_format((float)$row->ips, 2),
                    'ipk' => number_format($ipk, 2),
                    'nilai_indeks' => (int)$row->nilai_indeks,
                    'sks_smt' => (int)$row->sks_smt,
                    'total_sks' => $totalSks,
                ]);
            }

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => $items,
            ]);
        }
    }

    public function dataPrestasi(Request $request, $id)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;

            $orderBy = '';
            $orderSort = 'asc';

            if ($request->order) {
                $indexOrder = $request->order[0]['column'];
                if ($request->columns[$indexOrder]['orderable'] == 'true') {
                    $orderBy = $request->columns[$indexOrder]['data'];
                    $orderSort = $request->order[0]['dir'];
                }
            }

            $data = $this->mhsService->getPrestasi($id, $search, $limit, $offset, $orderBy, $orderSort);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);
        }
    }

    public function dataMatkul(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $datas = $this->matkulService->getMatkul($search);

            return response()->json($datas);
        }
    }

    public function cetakKrs(Request $request, $id)
    {
        $periode = $request->periode ?? '';
        $semesterAktif = Semester::aktif()->first();
        if ($periode != '') {
            $semesterAktif = Semester::where('id_semester', $periode)->first();
        }
        $historyPendidikan = HistoryPendidikan::where('id_pd', $id)->where('soft_delete', 0)->first();

        $items = $this->krsService->getKrsByMhs($historyPendidikan->id_reg_pd, $semesterAktif->id_semester);

        $detail = DB::select("SELECT * FROM v_mahasiswa WHERE id_pd = ? ", [
            $id
        ]);

        $tanggalCetak = $request->tanggal_cetak ?? '';

        $kaprodi = '';
        $ttd = '';
        $filterTanggal = date('Y-m-d');
        if ($tanggalCetak) {
            $filterTanggal = $tanggalCetak;
        }

        $dataPejabat = Pejabat::where('tipe', 'KAPRODI')
            ->where('kd_prodi', $detail[0]->kd_prodi)
            ->whereRaw('? between tanggal_mulai and tanggal_selesai', [$filterTanggal])
            ->first();

        if ($dataPejabat) {
            $kaprodi = $dataPejabat->nama;
            $ttd = $dataPejabat->ttd_image ? asset($dataPejabat->ttd_image) : '';
        }

        $pdf = Pdf::loadview('print.krs', [
            'items' => $items,
            'mahasiswa' => $detail[0],
            'semesterAktif' => $semesterAktif,
            'tanggal_cetak' => $tanggalCetak,
            'kaprodi' => $kaprodi,
            'ttd' => $ttd
        ]);

        return $pdf->stream();
    }

    public function cetakNilai(Request $request, $id)
    {
        $semester = $request->semester;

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

    public function dataSatuanPendidikan(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search ?? '';

            $datas = SatuanPendidikan::query();
            if ($search) {
                $datas = $datas->where('nm_lemb', 'like', '%'.$search.'%')
                    ->orWhere('npsn', 'like', '%'.$search.'%');
            }

            $datas = $datas->select(['id_sp', 'nm_lemb', 'npsn', 'jln'])->limit(10)->get();

            $items = new Collection();
            foreach($datas as $row) {
                $items->push([
                    'id_sp' => $row->id_sp,
                    'nm_lemb' => $row->nm_lemb,
                    'npsn' => $row->npsn,
                    'jln' => $row->jln ?? ''
                ]);
            }

            return response()->json($items);
        }
    }

    public function dataProdi(Request $request)
    {
        if ($request->ajax()) {
            $id_sp = $request->id_sp ?? '';

            $datas = Prodi::query()->with('jenjang');
            $datas = $datas->where('id_sp', $id_sp);
            $datas = $datas->get();

            $items = new Collection();
            foreach ($datas as $row) {
                $items->push([
                    'id_sms' => $row->id_sms,
                    'nm_lemb' => $row->jenjang->nm_jenj_didik .' '. $row->nm_lemb
                ]);
            }

            return response()->json($items);
        }
    }

    public function create()
    {
        $currentUser = auth()->user();

        if ($currentUser->lokasi == 'Z') {
            $dataLokasi = Lokasi::orderBy('id')->get();
        } else {
            $dataLokasi = Lokasi::where('kode', $currentUser->lokasi)->get();
        }

        $dataAgama = Agama::orderBy('urutan')->get();
        $dataStatusNikah = StatusNikah::orderBy('urutan')->get();
        $dataBiayaStudi = BiayaStudi::orderBy('urutan')->get();
        $dataWilKab = Wilayah::with('kecamatans')->whereLevel(2)->get();
        $dataTempatTinggal = TempatTinggal::orderBy('urutan')->get();
        $dataTransportasi = Transportasi::orderBy('urutan')->get();

        return view('akademik.mahasiswa.create', [
            'dataLokasi' => $dataLokasi,
            'dataAgama' => $dataAgama,
            'dataStatusNikah' => $dataStatusNikah,
            'dataBiayaStudi' => $dataBiayaStudi,
            'dataWilKab' => $dataWilKab,
            'dataTempatTinggal' => $dataTempatTinggal,
            'dataTransportasi' => $dataTransportasi,
        ]);
    }

    public function store(StoreBiodataRequest $request)
    {
        $data = $request->getBiodataPayload();

        $existMahasiswa = Mahasiswa::where('nim', $request->nim)->first();

        if ($existMahasiswa) {
            return ResponseFormatter::error(null, 'NIM sudah ada silahkan gunakan nim lain.');
        }

        $data['pass'] = '';
        $data['pass2'] = '';
        $data['id_grup_keuangan'] = 0;

        $mahasiswa = Mahasiswa::create($data);

        return ResponseFormatter::success($mahasiswa, 'Data Mahasiswa berhasil dibuat');
    }

    public function show($id)
    {
        $mahasiswa = Mahasiswa::with(['nikah', 'agama', 'status'])->where('nim', $id)->first();

        if ($mahasiswa == null) {
            return abort(404);
        }
        
        $historyPendidikan = HistoryPendidikan::where('id_pd', $mahasiswa->id_pd)
            ->where('soft_delete', 0)
            ->first();

        
        $currentUser = auth()->user();

        $dataStatusNikah = StatusNikah::orderBy('urutan')->get();
        $dataAgama = Agama::orderBy('urutan')->get();
        $dataBiayaStudi = BiayaStudi::orderBy('urutan')->get();
        $dataSlta = JenjangSlta::orderBy('urutan')->get();
        $dataPendidikan = Pendidikan::orderBy('urutan')->get();

        if ($currentUser->lokasi == 'Z') {
            $dataLokasi = Lokasi::orderBy('id')->get();
        } else {
            $dataLokasi = Lokasi::where('kode', $currentUser->lokasi)->get();
        }

        $dataWilKab = Wilayah::with('kecamatans')->whereLevel(2)->get();
        $dataTempatTinggal = TempatTinggal::orderBy('urutan')->get();
        $dataTransportasi = Transportasi::orderBy('urutan')->get();

        $dataJenisPendaftaran = JenisPendaftaran::where('u_daftar_sekolah', 1)
            ->whereRaw('expired_date is null')
            ->orderBy('id_jns_daftar')
            ->get();
        
        $dataJalurMasuk = JalurMasuk::whereRaw('expired_date is null')->get();
        $dataPembiayaan = Pembiayaan::orderBy('id_pembiayaan')->get();
        $dataProdi = Prodi::gici()->with('jenjang')->get();
        $semesterAktif = Semester::aktif()->first();
        $dataSemester = Semester::orderBy('id_semester', 'desc')->get();
        $dataJenisPrestasi = JenisPrestasi::orderBy('id_jns_prestasi')->get();
        $dataTingkatPrestasi = TingkatPrestasi::orderBy('id_tkt_prestasi')->get();

        return view('akademik.mahasiswa.show', [
            'mahasiswa' => $mahasiswa,
            'dataStatusNikah' => $dataStatusNikah,
            'dataAgama' => $dataAgama,
            'dataBiayaStudi' => $dataBiayaStudi,
            'dataSlta' => $dataSlta,
            'dataPendidikan' => $dataPendidikan,
            'dataLokasi' => $dataLokasi,
            'dataWilKab' => $dataWilKab,
            'dataTempatTinggal' => $dataTempatTinggal,
            'dataTransportasi' => $dataTransportasi,
            'dataJenisPendaftaran' => $dataJenisPendaftaran,
            'dataJalurMasuk' => $dataJalurMasuk,
            'dataPembiayaan' => $dataPembiayaan,
            'dataProdi' => $dataProdi,
            'dataSemester' => $dataSemester,
            'semesterAktif' => $semesterAktif,
            'dataJenisPrestasi' => $dataJenisPrestasi,
            'dataTingkatPrestasi' => $dataTingkatPrestasi,
            'historyPendidikan' => $historyPendidikan
        ]);
    }

    public function updateSekolah(UpdateSekolahRequest $request, $id)
    {
        $data = $request->getData();

        $mahasiswa = Mahasiswa::where('nim', $id)->first();

        if ($mahasiswa == null) {
            return ResponseFormatter::error(null, 'Mahasiswa tidak tersedia');
        }

        $mahasiswa->update($data);

        return ResponseFormatter::success($data, 'Data sekolah berhasil diupdate');
    }

    public function updateOrangTua(UpdateOrangTuaRequest $request, $id)
    {
        $data = $request->getOrangTuaPayload();

        $mahasiswa = Mahasiswa::where('nim', $id)->first();

        if ($mahasiswa == null) {
            return ResponseFormatter::error(null, 'Mahasiswa tidak tersedia');
        }

        $mahasiswa->update($data);

        return ResponseFormatter::success($data, 'Data Orang Tua berhasil diupdate');
    }

    public function updateBio(UpdateBiodataRequest $request, $id)
    {
        $data = $request->getBiodataPayload();

        $mahasiswa = Mahasiswa::where('nim', $id)->first();

        if ($mahasiswa == null) {
            return ResponseFormatter::error(null, 'Mahasiswa tidak tersedia');
        }

        $mahasiswa->update($data);

        $data['updated_at'] = $mahasiswa->updated_at->translatedFormat('Y-m-d H:i:s');

        return ResponseFormatter::success($data, 'Data Identitas Diri berhasil diupdate');
    }

    public function storeHistoryPendidikan(StoreHistoryPendidikanRequest $request, $id)
    {
        $data = $request->getData();

        try {
            DB::beginTransaction();

            $mahasiswa = Mahasiswa::where('id_pd', $id)->first();

            $historyPendidikan = HistoryPendidikan::create([
                'id_pd' => $mahasiswa->id_pd,
                'id_sp' => $data['id_sp'],
                'id_sms' => $data['id_sms'],
                'nipd' => $mahasiswa->nim,
                'tgl_masuk_sp' => $data['tgl_masuk_sp'],
                'mulai_smt' => $data['mulai_smt'],
                'id_jns_daftar' => $data['id_jns_daftar'],
                'id_jalur_masuk' => $data['id_jalur_masuk'],
                'sks_diakui' => $data['sks_diakui'],
                'id_pt_asal' => $data['id_pt_asal'],
                'id_prodi_asal' => $data['id_prodi_asal'],
                'nm_pt_asal' => $data['nm_pt_asal'],
                'nm_prodi_asal' => $data['nm_prodi_asal'],
                'id_pembiayaan' => $data['id_pembiayaan'],
                'last_update' => now(),
            ]);

            $mahasiswa->update([
                'kd_prodi' => $data['kd_prodi'],
                'thn_masuk' => $data['thn_masuk'],
                'thn_angkatan' => $data['thn_angkatan'],
                'smt_masuk' => $data['mulai_smt'],
                'tgl_masuk' => $data['tgl_masuk_sp']
            ]);

            DB::commit();

            return ResponseFormatter::success($historyPendidikan, 'Data Berhasil ditambahkan');
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseFormatter::error(null, $th->getMessage());
        }
    }

    public function updateHistoryPendidikan(UpdateHistoryPendidikanRequest $request, $id)
    {
        $data = $request->getData();

        $historyPendidikan = HistoryPendidikan::where('id_reg_pd', $id)->first();

        if ($historyPendidikan == null) {
            return ResponseFormatter::error(null, 'Data tidak tersedia');
        }

        try {
            DB::beginTransaction();

            $historyPendidikan->update([
                'id_sms' => $data['id_sms'],
                'tgl_masuk_sp' => $data['tgl_masuk_sp'],
                'id_jns_daftar' => $data['id_jns_daftar'],
                'id_jalur_masuk' => $data['id_jalur_masuk'],
                'sks_diakui' => $data['sks_diakui'],
                'id_pt_asal' => $data['id_pt_asal'],
                'id_prodi_asal' => $data['id_prodi_asal'],
                'nm_pt_asal' => $data['nm_pt_asal'],
                'nm_prodi_asal' => $data['nm_prodi_asal'],
                'id_pembiayaan' => $data['id_pembiayaan']
            ]);

            $historyPendidikan->mahasiswa->update([
                'kd_prodi' => $data['kd_prodi'],
                'thn_masuk' => $data['thn_masuk'],
                'thn_angkatan' => $data['thn_angkatan'],
                'smt_masuk' => $data['mulai_smt'],
                'tgl_masuk' => $data['tgl_masuk_sp']
            ]);

            DB::commit();

            return ResponseFormatter::success($historyPendidikan, 'Data berhasil diubah');
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseFormatter::error(null, $th->getMessage());
        }
    }

    public function deleteHistoryPendidikan($id)
    {
        try {
            DB::beginTransaction();

            $historyPendidikan = HistoryPendidikan::where('id_reg_pd', $id)->first();

            $countData = DB::select("SELECT COUNT(*) as total FROM nilai_smt_mhs 
                WHERE soft_delete=0 AND id_reg_pd = ?", [
                $id
            ]);

            if ($countData[0]->total > 0) {
                return ResponseFormatter::error(null, 'Data tidak bisa dihapus, kelas kuliah masih ada.');
            }

            $historyPendidikan->update(['soft_delete' => 1]);

            DB::commit();

            return ResponseFormatter::success($historyPendidikan, 'Data berhasil dihapus');

        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseFormatter::error(null, $th->getMessage());
        }
    }

    public function storePrestasi(StorePrestasiRequest $request, $id)
    {
        $data = $request->getData();

        $mahasiswa = Mahasiswa::where('id_pd', $id)->first();

        if ($mahasiswa == null) {
            return ResponseFormatter::error(null, 'Mahasiswa tidak tersedia');
        }

        $data['id_pd'] = $mahasiswa->id_pd;

        $prestasi = Prestasi::create($data);

        // TODO : upload file

        return ResponseFormatter::success($prestasi, 'Data Prestasi berhasil ditambahkan');
    }

    public function deletePrestasi($id)
    {
        $prestasi = Prestasi::where('id_prestasi', $id)->first();

        $prestasi->delete();

        return ResponseFormatter::success(null, 'Data Prestasi berhasil dihapus');
    }

    public function storeKrs(StoreKrsRequest $request, $id)
    {
        try {
            $data = $request->getData();

            if (!$this->krsService->isJadwalInput()) {
                return ResponseFormatter::error(null, 'Jadwal Input KRS sudah ditutup.');
            }

            DB::beginTransaction();

            $historyPendidikan = HistoryPendidikan::where('id_pd', $id)
                ->where('soft_delete', 0)->first();

            $idRegPd = $historyPendidikan->id_reg_pd;

            $kelas = explode(",", $data['kelas']);
            foreach ($kelas as $idKls) {
                $dataKrs = NilaiSemester::where('id_kls', $idKls)
                    ->where('id_reg_pd', $idRegPd)
                    ->where('soft_delete', 0)->first();
        
                if ($dataKrs == null) {
                    $insertData = [
                        'id_reg_pd' => $idRegPd,
                        'id_kls' => $idKls,
                        'asal_data' => 9,
                        'soft_delete' => 0,
                        'last_update' => date('Y-m-d H:i:s')
                    ];
                    NilaiSemester::create($insertData);
                }
            }

            DB::commit();

            return ResponseFormatter::success(null, 'Menambahkan KRS selesai.');
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
            // return ResponseFormatter::error(null, 'Terjadi error silahkan hubungi Administrator');
        }
    }

    public function deleteKrs(Request $request, $id)
    {
        try {
            $idKls = $request->id_kls;

            if (!$this->krsService->isJadwalInput()) {
                return ResponseFormatter::error(null, 'Jadwal Input KRS sudah ditutup.');
            }
            
            NilaiSemester::where('id_kls', $idKls)
                ->where('id_reg_pd', $id)
                ->update([
                    'soft_delete' => 1,
                    'last_update' => date('Y-m-d H:i:s'),
                    'id_updater' => auth()->user()->username,
                ]);

            return ResponseFormatter::success(null, 'Data KRS mahasiswa berhasil di hapus');
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function importExcel()
    {
        return view('akademik.mahasiswa.importexcel');
    }

    public function storeImportExcel(Request $request)
    {
        $this->validate($request, [
            'file' => 'required|mimes:xlsx'
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time().'_mhs_excel.'.$file->getClientOriginalExtension();
            $file->storeAs('public/uploads/', $filename);

            // ImportMahasiswaJob::dispatch($filename, auth()->user());
            $result = $this->mhsService->insertFromExcel($filename);

            if ($result['status']) {
                return ResponseFormatter::success(null, $result['message']);
            }

            return ResponseFormatter::error(null, $result['message']);
        } else {
            return ResponseFormatter::error(null, 'no file');
        }
    }

    public function importPmb()
    {
        return view('akademik.mahasiswa.importPmb');
    }

    public function dataPMB(Request $request)
    {
        if ($request->ajax()) {
            $user = Auth::user();

            $lokasi = $user->lokasi;

            $datas = $this->pmbService->getData($lokasi);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => count($datas),
                'recordsFiltered' => count($datas),
                'data' => $datas,
            ]);
        }
    }

    public function storeImportPmb(StoreFromPmbRequest $request)
    {
        $data = $request->getData();

        try {
            DB::beginTransaction();

            $user = Auth::user();
            $lokasi = $user->lokasi;
            $dataImport = $this->pmbService->getData($lokasi);

            $dataImportCollection = collect($dataImport);

            $totalSukses = 0;
            $err = '';

            foreach ($data['nim'] as $index => $nim) {
                $mhsImport = $dataImportCollection->where('nim', $nim)->first();

                $wilayah = Wilayah::where('id_wil', $mhsImport['kec_id'])->first();

                if ($wilayah == null) {
                    $err = 'Kecamatan Id tidak tersedia';
                    break;
                }

                $dataInput = [
                    'nm_mhs' => $mhsImport['nama'],
                    'nim' => $mhsImport['nim'],
                    'nisn' => $mhsImport['nisn'],
                    'nisn' => $mhsImport['nisn'],
                    'nik' => $mhsImport['no_ktp'],
                    'tmp_lahir' => $mhsImport['tempat_lahir'],
                    'tgl_lahir' => $mhsImport['tanggal_lahir'],
                    'id_kelamin' => $mhsImport['jk'],
                    'no_hp' => $mhsImport['no_hp'],
                    'email' => $mhsImport['email'],
                    'telepon_rumah' => '',
                    'anak_ke' => $mhsImport['anak_ke'],
                    'anak_dari' => $mhsImport['jml_sodara'],
                    'id_agama' => $mhsImport['agama_id'],
                    'kwn' => $mhsImport['kewarganegaraan'],
                    'jln' => $mhsImport['jalan'],
                    'rt' => $mhsImport['rt'],
                    'rw' => $mhsImport['rw'],
                    'nm_dsn' => $mhsImport['dusun'],
                    'kelurahan' => $mhsImport['dusun'],
                    'ds_kel' => $mhsImport['dusun'],
                    'id_wil' => $wilayah->id_wil,
                    'id_wilayah' => $wilayah->id_wil,
                    'alamat_kota' => '',
                    'kode_pos' => $mhsImport['kodepos'],
                    'id_stt_tmp_tinggal' => $mhsImport['status_tempat_tinggal'],
                    'id_stt_nikah' => $mhsImport['status_nikah'],
                    'nm_ibu_kandung' => $mhsImport['nama_ibu_kandung'],
                    'nm_ayah' => $mhsImport['nama_ayah'],
                    'id_biaya_studi' => $mhsImport['id_biaya_studi'],
                    'biaya_masuk_kuliah' => $mhsImport['biaya_kuliah_masuk'],
                    'kd_prodi' => $mhsImport['prodi_kode'],
                    'thn_masuk' => $data['thn_masuk'],
                    'thn_angkatan' => $data['thn_angkatan'],
                    'tgl_masuk' => $data['tgl_masuk_sp'],
                    'id_stt_aktif' => 'A',
                    'kode_lokasi' => $mhsImport['cabang'],
                    'no_formulir' => $mhsImport['no_formulir'],
                    'id_negara' => 'ID',
                ];
                Log::info($dataInput);
                $rules = (new StoreBiodataRequest())->rules();

                $validator = Validator::make($dataInput, $rules);
                if ($validator->fails()) {
                    $err = $validator->errors()->first();
                }

                if ($err == '') {
                    $idPd = Str::uuid()->toString();

                    $dataInput['id_pd'] = $idPd;
                    $mhs = Mahasiswa::create($dataInput);

                    $sms = Prodi::Gici()->where('kode_prodi', $mhsImport['prodi_kode'])->first();

                    $dataInsertHistoryPendidikan = [
                        'id_pd' => $mhs->id_pd,
                        'id_sp' => $data['id_sp'],
                        'id_sms' => $sms->id_sms,
                        'mulai_smt' => $data['mulai_smt'],
                        'nipd' => $mhsImport['nim'],
                        'tgl_masuk_sp' => $data['tgl_masuk_sp'],
                        'id_jns_daftar' => $mhsImport['id_jns_daftar'],
                        'id_jalur_masuk' => 6, // $mhsImport['id_jalur_masuk'],
                        'last_update' => date('Y-m-d H:i:s'),
                        'asal_data_ijazah' => 0,
                        'a_pernah_paud' => 0,
                        'a_pernah_tk' => 0,
                        'soft_delete' => 0
                    ];
                    Log::info($dataInsertHistoryPendidikan);
                    HistoryPendidikan::create($dataInsertHistoryPendidikan);

                    $existLog = PmbImportLog::where('no_formulir', $mhsImport['no_formulir'])->exists();
                    if (!$existLog) {
                        PmbImportLog::create([
                            'no_formulir' => $mhsImport['no_formulir'],
                            'nim' => $mhsImport['nim'],
                            'description' => '',
                            'user_id' => $user->id
                        ]);
                    }

                    $totalSukses++;
                }
            }

            if ($err == '') {
                DB::commit();
                return ResponseFormatter::success(null, 'Data berhasil diimport');
            } else {
                DB::rollBack();
                return ResponseFormatter::error(null, $err);
            }

        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error($th->getMessage());
            return ResponseFormatter::error(null, $th->getMessage());
        }
    }

    public function downloadExcel(Request $request, $title)
    {
        $search = $request->search;
        $offset = $request->start;
        $limit = $request->length;
        $lokasi = $request->lokasi;
        $prodi = $request->prodi;
        $angkatan = $request->angkatan;
        $jk = $request->jk;
        $agama = $request->agama;
        $status = $request->status;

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
            'jk' => $jk,
            'agama' => $agama,
            'status' => $status
        ];

        $data = $this->mhsService->getPerPage($search, $limit, $offset, $orderBy, $orderSort, $filter);

        $columns = json_decode($request->columns_str);
        $items = $this->dataPrint($data['items'], $columns);

        return Excel::download(new MahasiswaExport($columns, $items, $request->title), $title);
    }

    private function dataPrint($data, $columns)
    {
        $items = new Collection();
        foreach ($data as $index => $row) {
            $itemRow = [
                'no' => $index + 1
            ];
            foreach ($columns as $kol) {
                $kolom_nm = $kol->field;
                $data = array_merge($itemRow, [
                    "$kolom_nm" => $row[$kol->field]
                ]);
                $itemRow = $data;
            }

            $items->push($itemRow);
        }

        return $items;
    }
}
