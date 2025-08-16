<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Models\HistoryPendidikan;
use App\Models\Mahasiswa;
use App\Models\Pejabat;
use App\Models\Prodi;
use App\Models\Semester;
use App\Services\KrsService;
use App\Services\MahasiswaService;
use App\Space\ResponseFormatter;
use Barryvdh\DomPDF\Facade\Pdf;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class IntegrasiDocController extends Controller
{
    public function __construct(private KrsService $krsService, private MahasiswaService $mhsService)
    {
        
    }

    public function krs(Request $request, $id)
    {
        $periode = $request->periode ?? '';
        $mhs = Mahasiswa::where('id_pd', $id)->first();

        $semester = Semester::where('id_semester', $periode)->first();

        // $namaSemester = $this->getSemesterByMhs($semester->id_semester, $mhs->nim);

        // dd($namaSemester);

        return view('integrasi.krs', [
            'mhs' => $mhs,
            'semester' => $semester
        ]);
    }

    public function generateFileKrs(Request $request, $id)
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

        $namaSemester = $this->getSemesterByMhs($semesterAktif->id_semester, $detail[0]->nim);

        $pdf = Pdf::loadview('print.krs', [
            'items' => $items,
            'mahasiswa' => $detail[0],
            'semesterAktif' => $semesterAktif,
            'tanggal_cetak' => $tanggalCetak,
            'kaprodi' => $kaprodi,
            'ttd' => $ttd
        ]);

        $filePath = 'public/krs/krs_'.$detail[0]->nim.'_'.$semesterAktif->id_semester.'.pdf';

        Storage::put($filePath, $pdf->output());

        // sync ke gici doc
        $client = new Client([
            'connect_timeout' => 15,
            'timeout' => 30
        ]);
        $url = config('services.gicidoc.app_url').'/document/update-krs';

        $bearerToken = config('services.gicidoc.secret');

        $additionalFields = [
            [
                'name' => 'nim',
                'contents' => $detail[0]->nim,
            ],
            [
                'name' => 'lokasi',
                'contents' => $detail[0]->kode_lokasi,
            ],
            [
                'name' => 'semester',
                'contents' => $namaSemester,
            ],
        ];

        $pdfContent = $pdf->output();

        $fileField = [
            'name' => 'file',
            'contents' => $pdfContent,
            'filename' => 'krs.pdf',
        ];

        $multipartData = array_merge($additionalFields, [$fileField]);

        $response = $client->post($url, [
            'headers' => [
                'Authorization' => 'Bearer '.$bearerToken,
                'Accept' => 'application/json',
            ],
            'multipart' => $multipartData,
        ]);

        $responseBody = json_decode($response->getBody(), true);

        if ($response->getStatusCode() == 200) {
            $fileUrl = url(Storage::url($filePath));

            return ResponseFormatter::success([
                'url' => $fileUrl
            ], 'ok');
        } else {
            return ResponseFormatter::error(null, $responseBody['meta']['message']);
        }
    }

    public function getSemesterByMhs($idSemester, $nim)
    {
        $historyPendidikan = HistoryPendidikan::where('nipd', $nim)->where('soft_delete', 0)->first();

        $aktivitas = $this->mhsService->getAktivitas2($historyPendidikan->id_reg_pd);
        $no = 1;
        foreach ($aktivitas as $key => $row) {
            if ($row->id_smt == $idSemester){
                break;
            }
            $no++;
        }

        return "Semester $no";
    }

    public function checkData(Request $request, $id)
    {
        $historyPendidikan = HistoryPendidikan::where('id_pd', $id)->where('soft_delete', 0)->first();

        $url = config('services.gicidoc.app_url').'/document/check-data';

        $bearerToken = config('services.gicidoc.secret');

        $periode = $request->periode ?? '';
        $semesterAktif = Semester::aktif()->first();
        if ($periode != '') {
            $semesterAktif = Semester::where('id_semester', $periode)->first();
        }

        $namaSemester = $this->getSemesterByMhs($semesterAktif->id_semester, $historyPendidikan->nipd);

        $response = Http::withToken($bearerToken)
            ->connectTimeout(15)
            ->timeout(30)
            ->get($url, [
                'type' => $request->type,
                'nim' => $historyPendidikan->nipd,
                'semester' => $namaSemester
            ]);

        $body = json_decode($response->body());

        if ($response->successful()) {
            return ResponseFormatter::success([
                'is_valid' => $body->data->is_valid
            ]);
        } else {
            $msg = $body->meta->message;

            return ResponseFormatter::error(null, $msg);
        }
    }

    public function khs(Request $request, $id)
    {
        $periode = $request->periode ?? '';
        $mhs = Mahasiswa::where('id_pd', $id)->first();

        $semester = Semester::where('id_semester', $periode)->first();

        return view('integrasi.khs', [
            'mhs' => $mhs,
            'semester' => $semester
        ]);
    }

    public function generateFileKhs(Request $request, $id)
    {
        $periode = $request->periode ?? '';
        $semester = Semester::aktif()->first();
        if ($periode != '') {
            $semester = Semester::where('id_semester', $periode)->first();
        }

        $mahasiswa = DB::select("SELECT * FROM v_mahasiswa WHERE id_pd = ? ", [$id]);
        $prodi = Prodi::where('id_sms', $mahasiswa[0]->id_sms)->first();

        $data = $this->krsService->getKhsMhsBySmt($id, $semester->id_semester);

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

        $filePath = 'public/khs/khs_'.$mahasiswa[0]->nim.'_'.$semester->id_semester.'.pdf';

        $namaSemester = $this->getSemesterByMhs($semester->id_semester, $mahasiswa[0]->nim);

        $pdfContent = $pdf->output();

        Storage::put($filePath, $pdfContent);

        $client = new Client([
            'connect_timeout' => 15,
            'timeout' => 30
        ]);
        $url = config('services.gicidoc.app_url').'/document/update-khs';

        $bearerToken = config('services.gicidoc.secret');

        $additionalFields = [
            [
                'name' => 'nim',
                'contents' => $mahasiswa[0]->nim,
            ],
            [
                'name' => 'lokasi',
                'contents' => $mahasiswa[0]->kode_lokasi,
            ],
            [
                'name' => 'semester',
                'contents' => $namaSemester,
            ],
        ];

        $fileField = [
            'name' => 'file',
            'contents' => $pdfContent,
            'filename' => 'khs.pdf',
        ];

        $multipartData = array_merge($additionalFields, [$fileField]);

        $response = $client->post($url, [
            'headers' => [
                'Authorization' => 'Bearer '.$bearerToken,
                'Accept' => 'application/json',
            ],
            'multipart' => $multipartData,
        ]);

        $responseBody = json_decode($response->getBody(), true);

        if ($response->getStatusCode() == 200) {
            $fileUrl = url(Storage::url($filePath));

            return ResponseFormatter::success([
                'url' => $fileUrl
            ], 'ok');
        } else {
            return ResponseFormatter::error(null, $responseBody['meta']['message']);
        }
    }

    public function transkrip(Request $request, $id)
    {
        $mhs = Mahasiswa::where('id_pd', $id)->first();

        return view('integrasi.transkrip', [
            'mhs' => $mhs,
        ]);
    }

    public function generateFileTranskrip(Request $request, $id)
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

        $filePath = 'public/transkrip/ipk_'.$mahasiswa[0]->nim.'_.pdf';

        $pdfContent = $pdf->output();

        Storage::put($filePath, $pdfContent);

        $client = new Client();
        $url = config('services.gicidoc.app_url').'/document/update-transkrip';

        $bearerToken = config('services.gicidoc.secret');

        $additionalFields = [
            [
                'name' => 'nim',
                'contents' => $mahasiswa[0]->nim,
            ],
            [
                'name' => 'lokasi',
                'contents' => $mahasiswa[0]->kode_lokasi,
            ],
        ];

        $fileField = [
            'name' => 'file',
            'contents' => $pdfContent,
            'filename' => 'transkrip.pdf',
        ];

        $multipartData = array_merge($additionalFields, [$fileField]);

        $response = $client->post($url, [
            'headers' => [
                'Authorization' => 'Bearer '.$bearerToken,
                'Accept' => 'application/json',
            ],
            'multipart' => $multipartData,
        ]);

        $responseBody = json_decode($response->getBody(), true);

        if ($response->getStatusCode() == 200) {
            $fileUrl = url(Storage::url($filePath));

            return ResponseFormatter::success([
                'url' => $fileUrl
            ], 'ok');
        } else {
            return ResponseFormatter::error(null, $responseBody['meta']['message']);
        }
    }
}
