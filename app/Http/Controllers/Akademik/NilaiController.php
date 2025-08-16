<?php

namespace App\Http\Controllers\Akademik;

use App\Exports\TemplateNilai;
use App\Http\Controllers\Controller;
use App\Http\Requests\Nilai\MassUpdateRequest;
use App\Http\Requests\Nilai\UpdateRequest;
use App\Models\KelasKuliah;
use App\Models\Prodi;
use App\Models\Semester;
use App\Models\Lokasi;
use App\Models\Prodi2;
use App\Services\KelasKuliahService;
use App\Services\NilaiService;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class NilaiController extends Controller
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
                'permission' => $permission,
            ]);
        }

        $prodis = Prodi::gici()->with('jenjang')->orderBy('smt_mulai')->get();
        $semesterAktif = Semester::aktif()->first();
        $semesters = Semester::where('tahun', '<=', date('Y'))->orderBy('tahun', 'desc')->get();
        $lokasi = Lokasi::where('kode', '<>', 'Z')->get();

        return view('akademik.nilai.index', [
            'prodis' => $prodis,
            'semesters' => $semesters,
            'lokasi' => $lokasi,
            'semesterAktif' => $semesterAktif
        ]);
    }

    public function dataNilai(Request $request, $id)
    {
        if ($request->ajax()) {
            $data = $this->kelasKuliahService->getMhsInKls($id);
            $permission = $this->permissionService->getPermission(auth()->user(), 'nilai');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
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

        return view('akademik.nilai.show', [
            'item' => $item,
            'prodi' => $prodi,
            'dosens' => $dataDosen['items'],
            'bobot' => $bobot
        ]);
    }

    public function history(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $semester = $request->semester;

            $semester = Semester::where('aktif', '1')->first();
            $user = Auth::user();

            if ($user->lokasi == 'Z') {
                $lokasi = '';
            } else {
                $lokasi = $user->lokasi;
            }

            $data = $this->nilaiService->getHistoryInputNilai($search, $semester->id_semester, $lokasi);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
            ]);
        }

        return view('akademik.nilai.history'); 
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

        return view('akademik.nilai.editall', [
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

        $prodi = Prodi2::where('id_sms', $data['id_sms'])->first();

        if ($prodi->kode_prodi == '61101') {
            if (!$this->nilaiService->isJadwalInputS2()) {
                return ResponseFormatter::error(null, 'Jadwal Input untuk Prodi S2 sudah ditutup.');
            }
        } else {
            if (!$this->nilaiService->isJadwalInput()) {
                return ResponseFormatter::error(null, 'Jadwal Input sudah ditutup.');
            }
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

        $prodi = Prodi2::where('id_sms', $data['id_sms'])->first();

        if ($prodi->kode_prodi == '61101') {
            if (!$this->nilaiService->isJadwalInputS2()) {
                return ResponseFormatter::error(null, 'Jadwal Input untuk Prodi S2 sudah ditutup.');
            }
        } else {
            if (!$this->nilaiService->isJadwalInput()) {
                return ResponseFormatter::error(null, 'Jadwal Input sudah ditutup.');
            }
        }

        $result = $this->nilaiService->massUpdate($id, $data);
        if ($result['status']) {
            return ResponseFormatter::success(null, $result['message']);
        }
        return ResponseFormatter::error(null, $result['message']);
    }

    public function updateFromExcel(Request $request, $id)
    {
        $this->validate($request, [
            'file' => 'required|mimes:xlsx',
            'id_sms' => 'required',
            'id_smt' => 'required',
            'id_mk' => 'required',
            'bobot' => 'required|array',
            'komponens' => 'required|array'
        ], ['file.required' => 'Silahkan upload file']);

        $prodi = Prodi2::where('id_sms', $request->id_sms)->first();

        if ($prodi->kode_prodi == '61101') {
            if (!$this->nilaiService->isJadwalInputS2()) {
                return ResponseFormatter::error(null, 'Jadwal Input untuk Prodi S2 sudah ditutup.');
            }
        } else {
            if (!$this->nilaiService->isJadwalInput()) {
                return ResponseFormatter::error(null, 'Jadwal Input sudah ditutup.');
            }
        }

        $idSms = $request->id_sms;
        $idSmt = $request->id_smt;
        $idMk = $request->id_mk;
        $bobot = $request->bobot;
        $komponens = $request->komponens;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time().'_nilai_excel_.'.$file->getClientOriginalExtension();
            $file->storeAs('public/nilai/', $filename);

            $result = $this->nilaiService->insertFromExcel($filename, $id, $idSms, $idSmt, $idMk, $bobot, $komponens);

            if ($result['status']) {
                return ResponseFormatter::success(null, $result['message']);
            }

            return ResponseFormatter::error(null, $result['message']);
        } else {
            return ResponseFormatter::error(null, 'no file');
        }
    }

    public function downloadExcel(Request $request, $id)
    {
        $item = KelasKuliah::with(['matkul', 'semester'])
            ->where('soft_delete', 0)
            ->where('id_kls', $id)->first();

        $prodi = Prodi::with('jenjang')
            ->where('id_sms', $item->id_sms)->first();

        $dataDosen = $this->kelasKuliahService->getDosenInKls($id);

        $smtAktif = Semester::aktif()->first();
        $tahunAktif = substr($smtAktif->id_semester, 0, 4);
        $bobot = DB::select("SELECT a.kode, b.unsur, a.bobot
            FROM tb_bobot_isi a
            INNER JOIN tb_bobot b ON a.kode = b.kode
            WHERE a.tahun = ? AND a.id_sms = ?", [$tahunAktif, $item->id_sms]);

        $dataMhs = $this->kelasKuliahService->getMhsInKls($id);

        $inputFileName = public_path('templateNilai.xlsx');

        $spreadsheet = IOFactory::load($inputFileName);
        $sheet = $spreadsheet->getActiveSheet();

        $namaProdi = $prodi->jenjang->nm_jenj_didik. ' '. $prodi->nm_lemb;
        $namaDosen = '';
        foreach ($dataDosen['items'] as $rowDosen) {
            $namaDosen .= $rowDosen['nm_sdm'] . ' ';
        }

        $sheet->getCell('E2')->setValue($namaProdi);
        $sheet->getCell('E3')->setValue($item->nm_kls);
        $sheet->getCell('A3')->setValue($item->id_kls);
        $sheet->getCell('E4')->setValue($item->semester->nm_smt);
        $sheet->getCell('E5')->setValue($item->matkul->nm_mk .' '. $item->matkul->kode_mk);
        $sheet->getCell('E6')->setValue($namaDosen);

        $no = 1;
        $rowNo = 11;
        foreach ($dataMhs['items'] as $rowMhs) {
            $sheet->getCell('A'.$rowNo)->setValue($rowMhs['id_reg_pd']);
            $sheet->getCell('B'.$rowNo)->setValue($no);
            $sheet->getCell('C'.$rowNo)->setValue($rowMhs['nim']);
            $sheet->getCell('E'.$rowNo)->setValue($rowMhs['nm_mhs']);

            $no++;
            $rowNo++;
        }
        

        $kelas = str_replace(" ", "_", $item->nm_kls);
        $matkul = str_replace(" ", "_", $item->matkul->kode_mk);
        $semester = str_replace(" ", "_", $item->semester->nm_smt);
        $semester = str_replace("/","_", $semester);
        $filename = 'template_penilaian_kelas_'.$kelas.'_'.$matkul.'_semester_'.$semester.'.xlsx';

        $response = response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        });
        $response->setStatusCode(200);
        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment; filename="'.$filename.'"');
        $response->send();
    }

    public function downloadExcelNilai(Request $request, $id)
    {
        $item = KelasKuliah::with(['matkul', 'semester'])
            ->where('soft_delete', 0)
            ->where('id_kls', $id)->first();

        $prodi = Prodi::with('jenjang')
            ->where('id_sms', $item->id_sms)->first();

        $dataDosen = $this->kelasKuliahService->getDosenInKls($id);

        $smtAktif = Semester::aktif()->first();
        $tahunAktif = substr($smtAktif->id_semester, 0, 4);

        $bobot = DB::select("SELECT a.kode, b.unsur, a.bobot
            FROM tb_bobot_isi a
            INNER JOIN tb_bobot b ON a.kode = b.kode
            WHERE a.tahun = ? AND a.id_sms = ?", [$tahunAktif, $item->id_sms]);

        $dataMhs = $this->kelasKuliahService->getMhsInKls($id);

        $inputFileName = public_path('templateNilai2.xlsx');
        $namaProdi = $prodi->jenjang->nm_jenj_didik. ' '. $prodi->nm_lemb;
        $namaDosen = '';
        foreach ($dataDosen['items'] as $rowDosen) {
            $namaDosen .= $rowDosen['nm_sdm'] . ' ';
        }

        $spreadsheet = IOFactory::load($inputFileName);
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->getCell('E2')->setValue($namaProdi);
        $sheet->getCell('E3')->setValue($item->nm_kls);
        $sheet->getCell('A3')->setValue($item->id_kls);
        $sheet->getCell('E4')->setValue($item->semester->nm_smt);
        $sheet->getCell('E5')->setValue($item->matkul->nm_mk .' '. $item->matkul->kode_mk);
        $sheet->getCell('E6')->setValue($namaDosen);

        $no = 1;
        $rowNo = 11;
        foreach ($dataMhs['items'] as $rowMhs) {
            $sheet->getCell('A'.$rowNo)->setValue($rowMhs['id_reg_pd']);
            $sheet->getCell('B'.$rowNo)->setValue($no);
            $sheet->getCell('C'.$rowNo)->setValue($rowMhs['nim']);
            $sheet->getCell('E'.$rowNo)->setValue($rowMhs['nm_mhs']);

            foreach ($rowMhs['nilai_detail'] as $key => $value) {
                if ($value->komponen == 'A') {
                    $sheet->getCell('F9')->setValue('(A) Absensi '.$value->bobot. '%');
                    $sheet->getCell('F'.$rowNo)->setValue($value->nilai);
                }
                if ($value->komponen == 'B') {
                    $sheet->getCell('G9')->setValue('(B) Tugas & Quis '.$value->bobot. '%');
                    $sheet->getCell('G'.$rowNo)->setValue($value->nilai);
                }
                if ($value->komponen == 'C') {
                    $sheet->getCell('H9')->setValue('(C) UTS '.$value->bobot. '%');
                    $sheet->getCell('H'.$rowNo)->setValue($value->nilai);
                }
                if ($value->komponen == 'D') {
                    $sheet->getCell('I9')->setValue('(D) UAS '.$value->bobot. '%');
                    $sheet->getCell('I'.$rowNo)->setValue($value->nilai);
                }
                if ($value->komponen == 'E') {
                    $sheet->getCell('J9')->setValue('(E) UPM '.$value->bobot. '%');
                    if ($value->bobot > 0) {
                        $sheet->getCell('J'.$rowNo)->setValue($value->nilai);
                    }
                }
            }

            $sheet->getCell('K'.$rowNo)->setValue($rowMhs['nilai_angka']);
            $sheet->getCell('L'.$rowNo)->setValue($rowMhs['nilai_huruf']);
            
            $sheet->getCell('M'.$rowNo)->setValue($rowMhs['nilai_cp_1'] ?? '');
            $sheet->getCell('N'.$rowNo)->setValue($rowMhs['nilai_cp_2'] ?? '');
            $sheet->getCell('O'.$rowNo)->setValue($rowMhs['nilai_cp_3'] ?? '');
            $sheet->getCell('P'.$rowNo)->setValue($rowMhs['nilai_cp_4'] ?? '');
            $sheet->getCell('Q'.$rowNo)->setValue($rowMhs['nilai_cp_rata']);
            $sheet->getCell('R'.$rowNo)->setValue($rowMhs['nilai_cp_kriteria']);

            // formating
            $styleArray = [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ]
                ]
            ];

            $sheet->getStyle('A'.$rowNo.':R'.$rowNo)->applyFromArray($styleArray);
            $sheet->getStyle('C'.$rowNo)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
            $sheet->getStyle('C'.$rowNo)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('F'.$rowNo)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('G'.$rowNo)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('H'.$rowNo)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('I'.$rowNo)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('J'.$rowNo)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('K'.$rowNo)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('L'.$rowNo)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $no++;
            $rowNo++;
        }

        $kelas = str_replace(" ", "_", $item->nm_kls);
        $matkul = str_replace(" ", "_", $item->matkul->kode_mk);
        $semester = str_replace(" ", "_", $item->semester->nm_smt);
        $semester = str_replace("/","_", $semester);
        $semester = str_replace("-","_", $semester);
        $time = time();
        $filename = 'hasil_penilaian_kelas_'.$kelas.'_'.$matkul.'_semester_'.$semester.'_'.$time.'.xlsx';

        $response = response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        });
        $response->setStatusCode(200);
        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment; filename="'.$filename.'"');
        $response->send();
    }


}
