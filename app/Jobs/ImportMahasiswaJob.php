<?php

namespace App\Jobs;

use App\Imports\MahasiswaImport;
use App\Models\Mahasiswa;
use App\Models\User;
use App\Models\Validators\MahasiswaValidator;
use App\Space\ResponseFormatter;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class ImportMahasiswaJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $filename;
    protected $user;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($filename, User $user)
    {
        $this->filename = $filename;
        $this->user = $user;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $files = (new MahasiswaImport)->toArray(storage_path('app/public/uploads/'.$this->filename));

        try {
            DB::beginTransaction();

            $err = '';
            foreach ($files[0] as $row) {
                if ($row[0]) {
                    $nim = $row[1];
                    $nisn = $row[2];
                    $nik = $row[3];
                    $nmMhs = $row[4];
                    $tmpLahir = $row[5];
                    $tglLahir = $row[6];
                    $idKelamin = $row[7];
                    $noHp = $row[8];
                    $email = $row[9];
                    $telpRumah = $row[10];
                    $anakKe = $row[11];
                    $anakDari = $row[12];
                    $idAgama = $row[13];
                    $kewarganegaraan = $row[14];
                    $jln = $row[15];
                    $rt = $row[16];
                    $rw = $row[17];
                    $nmDsn = $row[18];
                    $dsKel = $row[19];
                    $idWil = $row[20];
                    $alamatKota = $row[21];
                    $kodePos = $row[23];
                    $idSttTmpTinggal = $row[24];
                    $idSttNikah = $row[25];
                    $nmIbuKandung = $row[26];
                    $biayaMasukKuliah = $row[27];

                    $dataInput = [
                        'nim' => $nim,
                        'nisn' => $nisn,
                        'nik' => $nik,
                        'nm_mhs' => $nmMhs,
                        'tmp_lahir' => $tmpLahir,
                        'tgl_lahir' => $tglLahir,
                        'id_kelamin' => $idKelamin,
                        'no_hp' => $noHp,
                        'email' => $email,
                        'telepon_rumah' => $telpRumah,
                        'anak_ke' => $anakKe,
                        'anak_dari' => $anakDari,
                        'id_agama' => $idAgama,
                        'kwn' => $kewarganegaraan,
                        'jln' => $jln,
                        'rt' => $rt,
                        'rw' => $rw,
                        'nm_dsn' => $nmDsn,
                        'ds_kel' => $dsKel,
                        'kelurahan' => $dsKel,
                        'id_wil' => $idWil,
                        'id_wilayah' => $idWil,
                        'alamat_kota' => $alamatKota,
                        'kode_pos' => $kodePos,
                        'id_stt_tmp_tinggal' => $idSttTmpTinggal,
                        'id_stt_nikah' => $idSttNikah,
                        'nm_ibu_kandung' => $nmIbuKandung,
                        'biaya_masuk_kuliah' => $biayaMasukKuliah,
                        'kode_lokasi' => $this->user->lokasi 
                    ];

                    Log::info($dataInput);

                    $attributes = (new MahasiswaValidator())->validate(
                        $mhs = new Mahasiswa(),
                        $dataInput
                    );

                    Log::info($attributes);

                    $attributes['id_pd'] = Str::uuid()->toString();
                    $mhs->fill($attributes)->save();

                    // $data = $validator->validated();

                    // $data['id_pd'] = Str::uuid()->toString();

                    // $newMhs = Mahasiswa::create($data);

                }
            }

            if ($err == '') {
                DB::commit();
            }

        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error($th->getMessage());
        }

    }
}
