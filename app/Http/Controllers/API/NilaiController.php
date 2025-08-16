<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\InputNilaiResource;
use App\Models\InputNilai;
use App\Models\KelasKuliah;
use App\Models\Prodi;
use App\Models\Prodi2;
use App\Models\Semester;
use App\Models\User;
use App\Notifications\SubmitNilaiNotification;
use App\Services\KelasKuliahService;
use App\Services\MatkulService;
use App\Services\NilaiService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class NilaiController extends Controller
{
    public function __construct(private KelasKuliahService $kelasKuliahService,
        private MatkulService $matkulService,
        private NilaiService $nilaiService)
    {
        
    }

    public function index(Request $request, $id)
    {
        $user = User::find($request->user()->id);

        $data = DB::select("SELECT * FROM v_dosen_kelas WHERE id_kls = ?", [$id]);

        $smtAktif = Semester::aktif()->first();
        $tahunAktif = substr($smtAktif->id_semester, 0, 4);
        $bobot = DB::select("SELECT a.kode, b.unsur, a.bobot
            FROM tb_bobot_isi a
            INNER JOIN tb_bobot b ON a.kode = b.kode
            WHERE a.tahun = ? AND a.id_sms = ?", [$tahunAktif, $data[0]->id_sms]);

        $dataMhs = $this->kelasKuliahService->getMhsInKls($id);

        $defaultNilaiDetail = new Collection();
        foreach ($bobot as $item) {
            if ($item->bobot > 0) {
                $defaultNilaiDetail->push([
                    'bobot' => $item->bobot,
                    'komponen' => $item->kode,
                    'nilai' => '',
                    'nilai_abs' => '',
                ]);
            }
        }

        $mahasiswa = new Collection();
        foreach ($dataMhs['items'] as $row) {
            if (empty($row['nilai_detail'])) {
                $nilaiDetail = $defaultNilaiDetail;
            } else {
                $nilaiDetail = $row['nilai_detail'];
            }

            $mahasiswa->push([
                'id' => $row['id_reg_pd'],
                'nim' => $row['nim'],
                'nama' => Str::title($row['nm_mhs']),
                'jk' => $row['id_kelamin'],
                'prodi' => $row['prodi'],
                'thn_angkatan' => $row['thn_angkatan'],
                'nilai_angka' => $row['nilai_angka'] ?? '',
                'nilai_huruf' => $row['nilai_huruf'] ?? '',
                'nilai_indeks' => $row['nilai_indeks'] ?? '',
                'nilai_detail' => $nilaiDetail,
                'nilai_cp_1' => $row['nilai_cp_1'] ?? '',
                'nilai_cp_2' => $row['nilai_cp_2'] ?? '',
                'nilai_cp_3' => $row['nilai_cp_3'] ?? '',
                'nilai_cp_4' => $row['nilai_cp_4'] ?? '',
                'nilai_cp_rata' => $row['nilai_cp_rata'] ?? '',
                'nilai_cp_kriteria' => $row['nilai_cp_kriteria'] ?? '',
            ]);
        }

        $sorted = $mahasiswa->sortBy('nama');
        $mahasiswa = $sorted->values()->all();

        $dataInputNilai = InputNilai::where('id_kls', $id)
            ->where('user_id', $user->id)
            ->first();

        $infoSubmit = new Collection();

        if ($dataInputNilai != null) {
            $infoSubmit->push([
                'id' => $dataInputNilai->id,
                'status' => $dataInputNilai->status,
                'id_kls' => $dataInputNilai->id_kls,
                'submit_date' => $dataInputNilai->submit_date->translatedFormat('d M Y H:i')
            ]);
        }

        $prodi = Prodi2::where('kode_prodi', $data[0]->kode_prodi)->first();
        $namaProdi = '';
        if ($prodi) {
            $namaProdi = $prodi->jenjang .' '. $prodi->nm_lemb;
        }

        $result = [
            'kelas' => [
                'id' => $data[0]->id_kls,
                'sms' => $data[0]->id_sms,
                'nama_kelas' => $data[0]->nm_kls,
                'kode_mk' => $data[0]->kode_mk,
                'nama_mk' => $data[0]->nm_mk,
                'rencana' => (int)$data[0]->rencana,
                'sks' => (int)$data[0]->sks_mk,
                'mk' => $data[0]->id_mk,
                'nama_dosen' => Str::title($data[0]->nm_sdm),
                'semester' => $smtAktif->nm_smt,
                'prodi' => $namaProdi,
            ],
            'bobot' => $bobot,
            'mahasiswa' => $mahasiswa,
            'info_submit' => count($infoSubmit) > 0 ? $infoSubmit->first() : null,
        ];

        return ResponseFormatter::success($result, 'ok');
    }

    public function store(Request $request, $id, $id_mhs)
    {
        $validator = Validator::make($request->all(), [
            'id_reg_pd' => 'nullable',
            'id_smt' => 'nullable',
            'id_sms' => 'required',
            'id_mk' => 'required',
            'bobot' => 'required|array',
            'nilai' => 'required|array',
            'komponen' => 'required|array',
            'nilai_cp_1' => 'nullable',
            'nilai_cp_2' => 'nullable',
            'nilai_cp_3' => 'nullable',
            'nilai_cp_4' => 'nullable',
        ]);

        if ($validator->fails()) {
            $errorMsg = $validator->errors()->first();

            return ResponseFormatter::error(null, $errorMsg);
        }

        $data = $validator->validated();

        $semesterAktif = Semester::aktif()->first();
        
        $data['id_reg_pd'] = $id_mhs;
        $data['id_smt'] = $semesterAktif->id_semester;
        
        if (!$this->nilaiService->isJadwalInput()) {
            return ResponseFormatter::error(null, 'Jadwal Input Nilai belum dibuka.');
        }

        // update nilai
        $result = $this->nilaiService->insertOrUpdate($id, $data);
        if ($result['status']) {
            return ResponseFormatter::success(null, $result['message']);
        }
        return ResponseFormatter::error(null, $result['message']);
        
    }

    public function storeMass(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'id_sms' => 'required',
            'id_mk' => 'required',
            'mhs' => 'required|array'
        ]);

        if ($validator->fails()) {
            $errorMsg = $validator->errors()->first();

            return ResponseFormatter::error(null, $errorMsg);
        }

        $data = $validator->validated();

        $semesterAktif = Semester::aktif()->first();
        
        $data['id_smt'] = $semesterAktif->id_semester;
        
        if (!$this->nilaiService->isJadwalInput()) {
            return ResponseFormatter::error(null, 'Jadwal Input Nilai belum dibuka.');
        }

        // update nilai
        $result = $this->nilaiService->massUpdate2($id, $data['id_smt'], $data['id_sms'], $data['id_mk'], $data);
        if ($result['status']) {
            return ResponseFormatter::success(null, $result['message']);
        }

        return ResponseFormatter::error(null, $result['message']);
    }

    public function submitNilai(Request $request, $id)
    {
        $user = User::with(['dosen'])->find($request->user()->id);

        $dataInputNilai = InputNilai::where('id_kls', $id)->first();

        if ($dataInputNilai) {
            if ($dataInputNilai->status >= 5) {
                return ResponseFormatter::error(null, 'Data sudah disubmit');
            }

            $dataInputNilai->update([
                'submit_date' => now(),
                'status' => 5
            ]);
            
            // kirim notifikasi
            $dataKelas = KelasKuliah::with(['matkul'])->where('id_kls', $id)->where('soft_delete', 0)->first();
            $admins = User::permission('data.nilai.update')->where('is_active', 1)->where('user_type', 'admin')
                ->where(function($query) use($dataKelas) {
                    $query->where('lokasi', $dataKelas->kode_lokasi)
                        ->orWhere('lokasi', 'Z');
                })
                ->get();

            Notification::send($admins, new SubmitNilaiNotification($dataInputNilai, $dataKelas, $user->name));
        } else {
            $dataInputNilai = InputNilai::create([
                'id_kls' => $id,
                'user_id' => $user->id,
                'submit_date' => now(),
                'status' => 5,
            ]);

            // kirim notifikasi
            $dataKelas = KelasKuliah::with(['matkul'])->where('id_kls', $id)->where('soft_delete', 0)->first();
            $admins = User::permission('data.nilai.update')->where('is_active', 1)->where('user_type', 'admin')
            ->where(function($query) use($dataKelas) {
                $query->where('lokasi', $dataKelas->kode_lokasi)
                    ->orWhere('lokasi', 'Z');
            })
            ->get();

            Notification::send($admins, new SubmitNilaiNotification($dataInputNilai, $dataKelas, $user->name));
        }

        return ResponseFormatter::success($dataInputNilai, 'Terima kasih, data berhasil disubmit');
    }

    public function jadwal(Request $request)
    {
        $data = $this->nilaiService->jadwalInput();

        return ResponseFormatter::success([
            'tgl_mulai' => $data->tgl_mulai,
            'tgl_selesai' => $data->tgl_selesai,
            'is_active' => $this->nilaiService->isJadwalInput()
        ], 'ok');
    }

    public function downloadExcelNilai(Request $request, $id)
    {
        $user = $request->user();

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
        
        $protection = $spreadsheet->getActiveSheet()->getProtection();
        $protection->setPassword('G'.$user->username);
        $protection->setSheet(true);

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
        $response->headers->set('Access-Control-Allow-Origin', config('services.gicilecturer.app_url'));
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Credentials', 'true');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization');
        $response->headers->set('Access-Control-Expose-Headers', 'Content-Disposition');
        $response->headers->set('Content-Disposition', 'attachment; filename="'.$filename.'"');
        $response->send();
    }
}
