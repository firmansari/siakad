<?php

namespace App\Http\Controllers;

use App\Models\HistoryPendidikan;
use App\Models\InfoMahasiswa;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\RegistrasiMatkul;
use App\Models\RegistrasiUlang;
use App\Models\Semester;
use App\Models\Setting;
use App\Services\KurikulumService;
use App\Services\MahasiswaService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RegisterUlangController extends Controller
{
    public function index(Request $request)
    {
        return view('register-krs');
    }

    public function success()
    {
        return view('register-krs-success');
    }

    public function cekPembayaran(Request $request)
    {
        $request->validate([
            'nim' => 'required',
            'category' => 'required',
        ], [
            'nim.required' => 'NIM tidak boleh kosong'
        ]);

        $semesterCode = '20251'; // TODO : buat dinamis

        $existRegistrasiUlang = RegistrasiUlang::where('nim', $request->nim)
            ->where('semester_code', $semesterCode)->exists();

        if ($existRegistrasiUlang) {
            return ResponseFormatter::error(null, 'NIM '.$request->nim.' sudah melakukan registrasi ulang.');
        }

        $dueDate = Setting::getSetting('due_date_her_regis');

        $response = Http::withHeaders([
            'Accept' => 'application/json'
        ])->post('https://ezypay.stiegici.ac.id/api/cek-piutang-mahasiswa', [
            'nim' => $request->nim,
            'category' => $request->category,
            'due_date' => $dueDate,
        ]);

        $data = $response->json();

        if ($data['meta']['status'] == 'success') {
            $mhs = Mahasiswa::where('nim', $request->nim)->first();

            if ($mhs->prodi->kode_prodi == '61201') {
                $kurikulumId = '172bc9ac-55b0-11ed-ac18-6cae8b567c14';
            } else {
                $kurikulumId = '2a4e68bf-55cd-11ed-ac18-6cae8b567c14';
            }

            $total = (int)$data['data']['total'];
            // $total = 0;

            if ($total == 0) {

                $dataKurikulum = $this->dataMatkuls($kurikulumId);
                $totalSemester = $this->totalSemester($mhs->id_pd);

                return ResponseFormatter::success([
                    'nim' => $mhs->nim,
                    'name' => $mhs->nm_mhs,
                    'gender' => $mhs->id_kelamin,
                    'place_dob' => $mhs->tmp_lahir,
                    'dob' => $mhs->tgl_lahir->format('Y-m-d'),
                    'phone' => $mhs->no_hp,
                    'email' => $mhs->email,
                    'address' => '',
                    'office_name' => '',
                    'office_address' => '',
                    'prodi_kode' => $mhs->prodi->kode_prodi,
                    'matkuls' => $dataKurikulum,
                    'semester' => $totalSemester + 1,
                ], 'ok');
            } else {
                return ResponseFormatter::error($data, "Hai ". $mhs->nm_mhs. ", untuk melengkapi proses registrasi Anda, mohon selesaikan pembayaran di bagian keuangan. Terima kasih.");
            }
        } else {
            return ResponseFormatter::error(null, $data['data']);
        }
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nim' => 'required',
            'name' => 'required',
            'gender' => 'required',
            'place_dob' => 'required',
            'dob' => 'required',
            'phone' => 'required',
            'phone2' => 'nullable',
            'email' => 'required',
            'address' => 'required',
            'office_name' => 'nullable',
            'office_address' => 'nullable',
            'prodi_code' => 'required',
            'waktu_kuliah' => 'required',
            'semester' => 'required',
            'matkuls' => 'required|array',
        ], [
            'nim.required' => 'NIM wajib diisi',
            'name.required' => 'Nama Lengkap wajib diisi',
            'gender.required' => 'Jenis Kelamin wajib diisi',
            'place_dob.required' => 'Tempat Lahir wajib diisi',
            'dob.required' => 'Tanggal Lahir wajib diisi',
            'phone.required' => 'No Telepon wajib diisi',
            'email.required' => 'Email wajib diisi',
            'address.required' => 'Alamat wajib diisi',
            'prodi_code.required' => 'Prodi wajib diisi',
            'waktu_kuliah.required' => 'Waktu Perkuliahan wajib diisi',
            'semester.required' => 'Semester wajib diisi',
            'matkuls.required' => 'Mata Kuliah wajib diisi'
        ]);

        try {
            DB::beginTransaction();

            $semesterCode = Setting::getSetting('periode_her_regis');

            $existRegistrasiUlang = RegistrasiUlang::where('nim', $data['nim'])
                ->where('semester_code', $semesterCode)->exists();

            if ($existRegistrasiUlang) {
                return ResponseFormatter::error(null, $data['name']. ' sudah melakukan registrasi ulang.');
            }

            $existInfoMhs = InfoMahasiswa::where('nim', $data['nim'])->exists();

            if (!$existInfoMhs) {
                InfoMahasiswa::create([
                    'nim' => $data['nim'],
                    'name' => $data['name'],
                    'gender' => $data['gender'],
                    'place_dob' => $data['place_dob'],
                    'dob' => $data['dob'],
                    'phone' => $data['phone'],
                    'phone2' => $data['phone2'],
                    'email' => $data['email'],
                    'address' => $data['address'],
                    'office_name' => $data['office_name'],
                    'office_address' => $data['office_address'],
                ]);
            }

            $registrasiUlang = RegistrasiUlang::create([
                'nim' => $data['nim'],
                'semester_code' => $semesterCode,
                'semester' => $data['semester'],
                'prodi_code' => $data['prodi_code'],
                'waktu_kuliah' => $data['waktu_kuliah']
            ]);

            foreach ($data['matkuls'] as $idMk) {
                $matkul = MataKuliah::where('id_mk', $idMk)->first();

                RegistrasiMatkul::create([
                    'registrasi_ulang_id' => $registrasiUlang->id,
                    'id_mk' => $idMk,
                    'kode_mk' => $matkul->kode_mk,
                    'nama_mk' => $matkul->nm_mk,
                    'semester' => $data['semester'],
                    'jumlah_sks' => $matkul->sks_mk,
                ]);
            }

            DB::commit();

            Log::channel('slack')->info('KRS '.$data['name']. ' berhasil ditambahkan');

            return ResponseFormatter::success(null, 'KRS berhasil ditambahkan');
        } catch (\Throwable $e) {
            DB::rollBack();

            $errorLog = collect([
                [
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'code' => $e->getCode(),
                ]
            ])->toArray();

            Log::channel('slack')->error($e->getMessage(), $errorLog);

            return ResponseFormatter::error(null, 'Gagal menyimpan KRS. Silahkan hubungi Administrator.');
        }
    }

    private function totalSemester($idPd)
    {
        $service = new MahasiswaService();
        $historyPendidikan = HistoryPendidikan::where('id_pd', $idPd)->first();
        $semester = Semester::aktif()->first();

        $result = $service->getAktivitasCount($historyPendidikan->id_reg_pd, $semester->id_semester);

        return $result;
    }

    private function dataMatkuls($kurikulumId)
    {
        $items = new Collection();
        $service = new KurikulumService();
        $datas = $service->getMataKuliah($kurikulumId, '',  120, 0);
        $dataItems = $datas['items'];

        foreach ($dataItems as $row) {

            $items->push([
                'id' => $row['id_mk'],
                'kode_mk' => $row['kode_mk'],
                'nama_mk' => $row['nm_mk'],
                'sks' => $row['sks_mk'],
                'semester' => $row['smt']
            ]);
        }

        return $items;
    }
}
