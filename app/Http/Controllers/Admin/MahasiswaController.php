<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\UpdateBiodataRequest;
use App\Http\Requests\Mahasiswa\UpdateOrangTuaRequest;
use App\Http\Requests\Mahasiswa\UpdateSekolahRequest;
use App\Http\Requests\UpdateHistoryPendidikanRequest;
use App\Models\Agama;
use App\Models\BiayaStudi;
use App\Models\HistoryPendidikan;
use App\Models\JalurMasuk;
use App\Models\JenisKeluar;
use App\Models\JenisPendaftaran;
use App\Models\JenisPrestasi;
use App\Models\JenjangSlta;
use App\Models\Lokasi;
use App\Models\Mahasiswa;
use App\Models\Pembiayaan;
use App\Models\Pendidikan;
use App\Models\Prodi;
use App\Models\SatuanPendidikan;
use App\Models\Semester;
use App\Models\StatusNikah;
use App\Models\TempatTinggal;
use App\Models\TingkatPrestasi;
use App\Models\Transportasi;
use App\Models\Wilayah;
use App\Services\KrsService;
use App\Services\MahasiswaService;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    public function __construct(private MahasiswaService $mahasiswaService,
        private PermissionService $permissionService, private KrsService $krsService)
    {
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

            $filters = [
                'lokasi' => $lokasi,
                'prodi' => $prodi,
                'angkatan' => $angkatan,
                'jk' => $jk,
                'agama' => $agama,
                'status' => $status
            ];

            $data = $this->mahasiswaService->getPerPage($search, $limit, $offset, $orderBy, $orderSort, $filters);
            $permission = $this->permissionService->getPermission(auth()->user(), 'mahasiswa');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
            ]);
        }

        $listLokasi = Lokasi::where('kode', '<>', 'z')->orderBy('kode')->get();

        $prodis = Prodi::with('jenjang')->gici()->where('id_jns_sms', 3)->where('soft_delete', 0)
            ->orderBy('id_jenj_didik')->get();

        // angkatan
        $angkatan = DB::select("SELECT distinct a.thn_angkatan
        FROM tb_mhs a 
        INNER JOIN tbr_lokasi b ON a.kode_lokasi = b.kode
        ORDER BY a.thn_angkatan desc");

        // status mahasiswa
        $listStatus = JenisKeluar::where('a_pd', 1)->orderBy('id_jns_keluar')->get();

        // agama
        $listAgama = Agama::orderBy('urutan')->get();

        return view('admin.mahasiswa.index', [
            'list_lokasi' => $listLokasi,
            'prodis' => $prodis,
            'angkatan' => $angkatan,
            'list_status' => $listStatus,
            'list_agama' => $listAgama
        ]);
    }

    public function dataActive(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;
            $prodi = $request->prodi;
            $angkatan = $request->angkatan;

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
            ];

            $data = $this->mahasiswaService->getMhsActive($search, $limit, $offset, $orderBy, $orderSort, $filters);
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

            $data = $this->mahasiswaService->getHistoryPendidikan($nim);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);
        }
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

    public function dataNilai(Request $request, $id)
    {
        if ($request->ajax()) {
            $id_smt = $request->semester;

            $historyPendidikan = HistoryPendidikan::where('id_pd', $id)->where('soft_delete', 0)->first();

            $datas = $this->krsService->getKrsByMhs($historyPendidikan->id_reg_pd, $id_smt);

            $items = new Collection();
            $totalSks = 0;
            $totalIndex = 0;
            $totalIps = 0;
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
            $historyPendidikan = HistoryPendidikan::where('id_pd', $id)->first();
            $semesterAktif = Semester::aktif()->first();

            $datas = $this->mahasiswaService->getAktivitas($historyPendidikan->id_reg_pd, $semesterAktif->id_semester);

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
                    'ips' => number_format((int)$row->ips, 2),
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

            $data = $this->mahasiswaService->getPrestasi($id, $search, $limit, $offset, $orderBy, $orderSort);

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
            
            $semesterAktif = Semester::aktif()->first();
            $historyPendidikan = HistoryPendidikan::where('id_pd', $id)->where('soft_delete', 0)->first();

            $datas = $this->krsService->getKrsByMhs($historyPendidikan->id_reg_pd, $semesterAktif->id_semester);

            $items = new Collection();
            $totalSks = 0;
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

            $datas = $this->krsService->getKrsHistory($historyPendidikan->id_reg_pd);

            return response()->json($datas);
        }
    }

    public function show($id)
    {
        $mahasiswa = Mahasiswa::with(['nikah', 'agama'])->where('nim', $id)->first();

        if ($mahasiswa == null) {
            return abort(404);
        }
        $currentUser = auth()->user();

        if ($currentUser->lokasi == 'Z') {
            $dataLokasi = Lokasi::orderBy('id')->get();
        } else {
            $dataLokasi = Lokasi::where('kode', $currentUser->lokasi)->get();
        }

        $dataStatusNikah = StatusNikah::orderBy('urutan')->get();
        $dataAgama = Agama::orderBy('urutan')->get();
        $dataBiayaStudi = BiayaStudi::orderBy('urutan')->get();
        $dataWilKab = Wilayah::with('kecamatans')->whereLevel(2)->get();
        $dataTempatTinggal = TempatTinggal::orderBy('urutan')->get();
        $dataTransportasi = Transportasi::orderBy('urutan')->get();

        $dataJenisPendaftaran = JenisPendaftaran::where('u_daftar_sekolah', 1)
            ->whereRaw('expired_date is null')
            ->get();
        
        $dataJalurMasuk = JalurMasuk::whereRaw('expired_date is null')->get();
        $dataPembiayaan = Pembiayaan::orderBy('id_pembiayaan')->get();
        $dataProdi = Prodi::gici()->with('jenjang')->get();
        $semesterAktif = Semester::aktif()->first();
        $dataSemester = Semester::orderBy('id_semester', 'desc')->get();
        $dataJenisPrestasi = JenisPrestasi::orderBy('id_jns_prestasi')->get();
        $dataTingkatPrestasi = TingkatPrestasi::orderBy('id_tkt_prestasi')->get();
        $dataPendidikan = Pendidikan::orderBy('urutan')->get();
        $dataSlta = JenjangSlta::orderBy('urutan')->get();

        return view('admin.mahasiswa.show', [
            'mahasiswa' => $mahasiswa,
            'dataStatusNikah' => $dataStatusNikah,
            'dataAgama' => $dataAgama,
            'dataLokasi' => $dataLokasi,
            'dataBiayaStudi' => $dataBiayaStudi,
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
            'dataPendidikan' => $dataPendidikan,
            'dataSlta' => $dataSlta,
        ]);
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

    public function cetakKrs(Request $request, $id)
    {
        $semesterAktif = Semester::aktif()->first();
        $historyPendidikan = HistoryPendidikan::where('id_pd', $id)->where('soft_delete', 0)->first();

        $items = $this->krsService->getKrsByMhs($historyPendidikan->id_reg_pd, $semesterAktif->id_semester);

        $detail = DB::select("SELECT * FROM v_mahasiswa WHERE id_pd = ? ", [
            $id
        ]);

        $pdf = Pdf::loadview('akademik.mahasiswa.cetakkrs', [
            'items' => $items,
            'detail' => $detail[0],
            'semesterAktif' => $semesterAktif
        ]);

        return $pdf->stream();
    }

    public function cetakNilai(Request $request, $id)
    {
        $semesterAktif = Semester::aktif()->first();
        $historyPendidikan = HistoryPendidikan::where('id_pd', $id)->where('soft_delete', 0)->first();

        $items = $this->krsService->getKrsByMhs($historyPendidikan->id_reg_pd, $semesterAktif->id_semester);

        $detail = DB::select("SELECT * FROM v_mahasiswa WHERE id_pd = ? ", [
            $id
        ]);

        $pdf = Pdf::loadview('akademik.mahasiswa.cetaknilai', [
            'items' => $items,
            'detail' => $detail[0]
        ]);

        return $pdf->stream();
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
}
