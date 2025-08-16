<?php

namespace App\Http\Controllers;

use App\Http\Requests\Krs\StoreRequest;
use App\Models\Dosen;
use App\Models\HistoryPendidikan;
use App\Models\IsiKrs;
use App\Models\JadwalKrs;
use App\Models\KelasKuliah;
use App\Models\Kurikulum;
use App\Models\KurikulumMatkul;
use App\Models\Mahasiswa;
use App\Models\NilaiSemester;
use App\Models\Prodi;
use App\Models\Semester;
use Illuminate\Http\Request;
use App\Services\KrsService;
use App\Space\ResponseFormatter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\TryCatch;

class KrsController extends Controller
{
    public function __construct(private KrsService $krsService)
    {
    }

    public function index()
    {
        $user = auth()->user();

        $mhs = Mahasiswa::where('user_id', $user->id)->first();
        $mahasiswa = DB::select("SELECT * FROM v_mahasiswa WHERE id_pd = ? ", [
            $mhs->id_pd
        ]);

        $prodi = Prodi::where('id_sms', $mahasiswa[0]->id_sms)->first();
        $idSms = $mahasiswa[0]->id_sms;
        $historyPendidikan = HistoryPendidikan::where('id_pd', $mhs->id_pd)->first();
        $semesterAktif = Semester::aktif()->first();

        $now = date('Y-m-d');
        $jadwalKrs = JadwalKrs::where('tgl_mulai', '<=', $now)->where('tgl_selesai', '>=', $now)->orderBy('dchange', 'desc')->first();

        $statusIsiKrs = 0;
        $statusJadwalKrs = 0;
        // if ($jadwalKrs != null) {
        //     $isiKrs = IsiKrs::where('id_pd', $mhs->id_pd)->where('id_reg_pd', $historyPendidikan->id_reg_pd)
        //         ->where('id_smt', $semesterAktif->id_semester)->first();
    
        //     if ($isiKrs != null) {
        //         $statusIsiKrs = $isiKrs->status;
        //     }

        //     $statusJadwalKrs = 1;
        // }

        return view('mhs.krs.index', [
            'mahasiswa' => $mahasiswa[0],
            'prodi' => $prodi,
            'status_isi_krs' => $statusIsiKrs,
            'status_jadwal_krs' => $statusJadwalKrs
        ]);
    }

    public function dataKrs(Request $request)
    {
        if ($request->ajax()) {
            $user = auth()->user();
            $mhs = Mahasiswa::where('user_id', $user->id)->first();
            $mahasiswa = DB::select("SELECT * FROM v_mahasiswa WHERE id_pd = ? ", [
                $mhs->id_pd
            ]);
            $idSms = $mahasiswa[0]->id_sms;
            $semesterAktif = Semester::aktif()->first();

            $dataKrs = $this->krsService->getKrs($mhs->id_pd, $semesterAktif->id_semester, $idSms, $user->lokasi);
            
            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => count($dataKrs),
                'recordsFiltered' => count($dataKrs),
                'data' => $dataKrs
            ]);
        }
    }

    public function dataMyKrs(Request $request)
    {
        if ($request->ajax()) {
            $user = auth()->user();
            $mhs = Mahasiswa::where('user_id', $user->id)->first();
            $mahasiswa = DB::select("SELECT * FROM v_mahasiswa WHERE id_pd = ? ", [
                $mhs->id_pd
            ]);
            $semesterAktif = Semester::aktif()->first();

            $dataKrs = $this->krsService->getMyKrs($mhs->id_pd, $semesterAktif->id_semester);
            
            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => count($dataKrs),
                'recordsFiltered' => count($dataKrs),
                'data' => $dataKrs
            ]);
        }
    }

    public function create()
    {
        $mhs = Mahasiswa::where('user_id', auth()->user()->id)->first();
        $mahasiswa = DB::select("SELECT * FROM v_mahasiswa WHERE id_pd = ? ", [
            $mhs->id_pd
        ]);

        $historyPendidikan = HistoryPendidikan::where('id_pd', $mhs->id_pd)->first();
        $listMatkul = new Collection();
        $kurikulum = Kurikulum::where('id_sms', $historyPendidikan->id_sms)
            ->whereRaw('cast(id_smt as unsigned) >= ?', [$historyPendidikan->mulai_smt])
            ->first();

        
        if ($kurikulum) {
            $kurikulumMatKul = KurikulumMatkul::with(['matkul'])
                ->where('id_kurikulum_sp', $kurikulum->id_kurikulum_sp)
                ->orderBy('smt')
                ->get();
                
            $dataKurMatkul = collect($kurikulumMatKul);
            for ($i=1; $i <= 8; $i++) { 
                $filterMatkul = $dataKurMatkul->where('smt', $i);
                
                $list2 = new Collection();
    
                foreach ($filterMatkul as $key => $value) {
                    $list2->push([
                        'kode_mk' => $value->matkul->kode_mk,
                        'nm_mk' => $value->matkul->nm_mk
                    ]);
                }
    
                $listMatkul->push([
                    'id' => $i,
                    'name' => 'Semester '.$i,
                    'items' => $list2
                ]);
            }
        }

        return view('mhs.krs.create', [
            'mahasiswa' => $mahasiswa[0],
            'kurikulum' => $kurikulum,
            'listMatkul' => $listMatkul
        ]);
    }

    public function store(StoreRequest $request)
    {
        $data = $request->getData();

        $user = auth()->user();
        $mhs = Mahasiswa::where('user_id', $user->id)->first();
        $historyPendidikan = HistoryPendidikan::where('soft_delete', 0)->where('id_pd', $mhs->id_pd)->first();
        $semesterAktif = Semester::aktif()->first();

        $idRegPd = $historyPendidikan->id_reg_pd;

        try {
            DB::beginTransaction();

            // cek status krs sudah diajukan apa belum
            $isiKrs = IsiKrs::where('id_reg_pd', $idRegPd)
                ->where('id_pd', $mhs->id_pd)
                ->where('id_smt', $semesterAktif->id_semester)
                ->first();

            // jika belum isi ambil krs
            if ($isiKrs == null) {
                $isiKrs = IsiKrs::create([
                    'id_pd' => $mhs->id_pd,
                    'id_reg_pd' => $idRegPd,
                    'id_smt' => $semesterAktif->id_semester,
                    'status' => 1
                ]);

                // insert ke nilai smst mhs
                foreach ($data['kls'] as $idKls) {
                    $insertRow = [
                        'id_kls' => $idKls,
                        'id_reg_pd' => $idRegPd,
                        'asal_data' => 9,
                        'soft_delete' => 9,
                        'last_update' => date('Y-m-d H:i:s')
                    ];
                    NilaiSemester::create($insertRow);
                }

                DB::commit();

                return ResponseFormatter::success(null, 'KRS berhasil diajukan.');
            } else {
                
                return ResponseFormatter::error(null, 'Anda sudah mengambil KRS');
            }
        } catch (\Throwable $th) {
            DB::rollBack();

            return ResponseFormatter::error(null, $th->getMessage());
        }
    }

    public function show()
    {
        $mhs = Mahasiswa::where('user_id', auth()->user()->id)->first();
        $mahasiswa = DB::select("SELECT * FROM v_mahasiswa WHERE id_pd = ? ", [
            $mhs->id_pd
        ]);

        $prodi = Prodi::where('id_sms', $mahasiswa[0]->id_sms)->first();

        $semester = Semester::aktif()->first();

        $data = $this->krsService->getKrsAktifMhs($mhs->id_pd, $semester->id_semester);
        
        $dospem = Dosen::where('id_sdm', $mahasiswa[0]->dos_pa)->first();
        $nm_dosen = '';
        if ($dospem) {
            $nm_dosen = $dospem->nm_sdm;
        }

        return view('mhs.krs.show', [
            'mahasiswa' => $mahasiswa[0],
            'prodi' => $prodi,
            'semester' => $semester,
            'data' => $data,
            'nm_dosen' => $nm_dosen,
        ]);
    }

    public function print()
    {
        $mhs = Mahasiswa::where('user_id', auth()->user()->id)->first();
        $mahasiswa = DB::select("SELECT * FROM v_mahasiswa WHERE id_pd = ? ", [
            $mhs->id_pd
        ]);

        $prodi = Prodi::where('id_sms', $mahasiswa[0]->id_sms)->first();

        $semester = Semester::aktif()->first();

        $data = $this->krsService->getKrsAktifMhs($mhs->id_pd, $semester->id_semester);
        
        $dospem = Dosen::where('id_sdm', $mahasiswa[0]->dos_pa)->first();
        $nm_dosen = '';
        if ($dospem) {
            $nm_dosen = $dospem->nm_sdm;
        }

        $pdf = Pdf::loadView('mhs.krs.print', [
            'mahasiswa' => $mahasiswa[0],
            'prodi' => $prodi,
            'semester' => $semester,
            'data' => $data,
            'nm_dosen' => $nm_dosen,
            'ttd' => ''
        ]);

        return $pdf->stream();
    }
}
