<?php

namespace App\Jobs;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProcessInsertUserMhs implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $id_pd;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($idPd)
    {
        $this->id_pd = $idPd;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            DB::beginTransaction();

            $mhs = Mahasiswa::where('id_pd', $this->id_pd)->first();

            $nim = Str::of($mhs->nim)->trim();
    
            $existUser = User::where('username', $mhs->nim)->first();

            if ($existUser) {
                Log::error("User Mhs sudah tersedia");
            } else {
                $email = $mhs->nim.'@stiegici.ac.id';
                if ($mhs->email) {
                    $email = $mhs->email;
                }

                $tgllahir = Carbon::parse($mhs->tgl_lahir)->format('Ymd');

                $password = bcrypt($tgllahir);

                $data = [
                    'name' => $mhs->nm_mhs,
                    'email' => $email,
                    'username' => $mhs->nim,
                    'password' => $password,
                    'dob' => $mhs->tgl_lahir,
                    'lokasi' => $mhs->kode_lokasi,
                    'user_type' => 'student'
                ];

                $newUser = User::create($data);

                $mhs->update(['user_id' => $newUser->id]);

                DB::commit();
                Log::info('Mahasiswa '. $mhs->nm_mhs.' berhasil di insert ke tabel user');
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error($th->getMessage());
        }
    }
}
