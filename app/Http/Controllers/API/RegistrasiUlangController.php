<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;

class RegistrasiUlangController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $data = $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'gender' => 'required',
            'place_dob' => 'required',
            'dob' => 'required',
            'phone' => 'required',
            'phone2' => 'nullable',
            'email' => 'required',
            'address' => 'required',
            'office_name' => 'nullable',
            'office_address' => 'nullable',
            'semester' => 'required|integer',
            'prodi_code' => 'required',
            'waktu_kuliah' => 'required',
            'matkuls' => 'required|array',
            'matkuls.*.id_mk' => 'required',
            'matkuls.*.jumlah_sks' => 'required',
        ], [
            'nim.required' => 'NIM wajib diisi',
            'nama.required' => 'Nama wajib diisi',
            'gender.required' => 'Jenis Kelamin wajib diisi',
            'place_dob.required' => 'Tempat lahir wajib diisi',
            'dob.required' => 'Tanggal lahir wajib diisi',
            'phone.required' => 'Nomor telepon wajib diisi',
            'email.required' => 'Email wajib diisi',
            'address.required' => 'Alamat wajib diisi',
            'semester.required' => 'Semester wajib diisi',
            'prodi_code.required' => 'Prodi wajib diisi',
            'waktu_kuliah.required' => 'Waktu Kuliah wajib diisi',
            'matkuls.required' => 'Mata Kuliah harus dipilih',
        ]);

        // cek mahasiswa
        $nim = trim($request->nim);

        $mahasiswa = Mahasiswa::where('nim', $nim)->whereNull('id_stt_aktif')->first();

        if (!$mahasiswa) {
            return ResponseFormatter::error(null, 'Mahasiswa tidak tersedia, silahkan hubungi bagian Akademik');
        }

        dd($data);
    }
}
