<?php

namespace App\Http\Controllers\Akademik;

use App\Exports\DataExport;
use App\Http\Controllers\Controller;
use App\Models\Prodi2;
use App\Models\Semester;
use App\Services\KrsService;
use App\Services\MahasiswaService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;

class ExportDataController extends Controller
{
    public function __construct(private MahasiswaService $mahasiswaService,
        private KrsService $krsService)
    {
        
    }

    public function mahasiswa(Request $request)
    {
        $currentUser = auth()->user();

        $prodis = $currentUser->prodis()->get();

        if (count($prodis) == 0) {
            $prodis = Prodi2::all();
        }

        $angkatan = DB::select("SELECT distinct a.thn_angkatan
            FROM tb_mhs a 
            INNER JOIN tbr_lokasi b ON a.kode_lokasi = b.kode
            ORDER BY a.thn_angkatan desc");

        return view('akademik.export_data.mhs.index', [
            'prodis' => $prodis,
            'angkatan' => $angkatan
        ]);
    }

    public function mahasiswaKrs(Request $request)
    {
        $currentUser = auth()->user();

        $prodis = $currentUser->prodis()->get();

        if (count($prodis) == 0) {
            $prodis = Prodi2::all();
        }

        $angkatan = DB::select("SELECT distinct a.thn_angkatan
            FROM tb_mhs a 
            INNER JOIN tbr_lokasi b ON a.kode_lokasi = b.kode
            ORDER BY a.thn_angkatan desc");

        $semesterAktif = Semester::aktif()->first();
        $semesters = Semester::where('tahun', '<=', date('Y'))->orderBy('tahun', 'desc')->get();

        return view('akademik.export_data.krs.index', [
            'prodis' => $prodis,
            'angkatan' => $angkatan,
            'semester_aktif' => $semesterAktif,
            'semesters' => $semesters,
        ]);
    }

    public function export(Request $request)
    {
        $angkatan = $request->angkatan;
        if ($angkatan == '') {
            return abort(404);
        }
        $prodi = $request->prodi;
        $sortBy = $request->sort_by;
        $sortOrder = $request->sort_order;

        $data = $this->mahasiswaService->exportData($angkatan, $prodi, $sortBy, $sortOrder);

        if ($prodi) {
            $dataProdi = Prodi2::where('kode_prodi', $prodi)->first();
            $prodi = $dataProdi->jenjang .' '. $dataProdi->nm_lemb;
        } else {
            $prodi = 'Semua Prodi';
        }

        if ($request->type == 'xls') {
            $nameFile = time().'_'.Str::random(10).'.xlsx';
            return Excel::download(new DataExport($data, 'akademik.export_data.mhs.export_excel', [
                'prodi' => $prodi,
                'angkatan' => $angkatan,
                'date' => Carbon::now()->translatedFormat('j F Y'),
            ]), $nameFile);
        } else {
            return view('akademik.export_data.mhs.export', [
                'items' => $data,
                'prodi' => $prodi,
                'angkatan' => $angkatan,
                'date' => Carbon::now()->translatedFormat('j F Y'),
            ]);
        }
    }

    public function exportKrs(Request $request)
    {
        $angkatan = $request->angkatan;
        $semester = $request->semester;
        $prodi = $request->prodi;
        $sortBy = $request->sort_by;
        $sortOrder = $request->sort_order;

        $data = $this->krsService->exportDataMhsKrs($semester, $angkatan, $prodi, $sortBy, $sortOrder);

        if ($prodi) {
            $dataProdi = Prodi2::where('kode_prodi', $prodi)->first();
            $prodi = $dataProdi->jenjang .' '. $dataProdi->nm_lemb;
        } else {
            $prodi = 'Semua Prodi';
        }

        $sem = Semester::where('id_semester', $semester)->first();

        if ($request->type == 'xls') {
            $nameFile = time().'_'.Str::random(10).'.xlsx';
            return Excel::download(new DataExport($data, 'akademik.export_data.krs.export_excel', [
                'prodi' => $prodi,
                'angkatan' => $angkatan,
                'date' => Carbon::now()->translatedFormat('j F Y'),
                'semester' => $sem->nm_smt,
            ]), $nameFile);
        } else {
            return view('akademik.export_data.krs.export', [
                'items' => $data,
                'prodi' => $prodi,
                'angkatan' => $angkatan,
                'date' => Carbon::now()->translatedFormat('j F Y'),
                'semester' => $sem->nm_smt,
            ]);
        }
    }
}
