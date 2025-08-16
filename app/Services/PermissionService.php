<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Permission;

class PermissionService {

    public function getPermission(User $user, $modul)
    {
        $permission = [];

        $myPermissions = $user->getPermissionsViaRoles()->pluck('name')->toArray();

        switch ($modul) {
            case 'user':
                $permission = [
                    'add' => in_array('data.user.create', $myPermissions) ? true : false,
                    'block' => in_array('data.user.block', $myPermissions) ? true : false,
                    'edit' => in_array('data.user.update', $myPermissions) ? true : false,
                    'remove' => in_array('data.user.delete', $myPermissions) ? true : false,
                    'reset' => in_array('data.user.reset', $myPermissions) ? true : false,
                ];

                break;
            case 'role':
                $permission = [
                    'add' => in_array('data.grup.create', $myPermissions) ? true : false,
                    'edit' => in_array('data.grup.update', $myPermissions) ? true : false,
                    'remove' => in_array('data.grup.delete', $myPermissions) ? true : false,
                    'permission' => in_array('data.grup.permission', $myPermissions) ? true : false,
                ];
                break;
            case 'matkul':
                $permission = [
                    'add' => in_array('data.matkul.create', $myPermissions) ? true : false,
                    'edit' => in_array('data.matkul.update', $myPermissions) ? true : false,
                    'remove' => in_array('data.matkul.delete', $myPermissions) ? true : false,
                ];
                break;
            case 'kurikulum':
                $permission = [
                    'add' => in_array('data.kurikulum.create', $myPermissions) ? true : false,
                    'edit' => in_array('data.kurikulum.update', $myPermissions) ? true : false,
                    'remove' => in_array('data.kurikulum.delete', $myPermissions) ? true : false,
                ];
                break;
            case 'komponen_nilai':
                $permission = [
                    'add' => in_array('data.kompnilai.create', $myPermissions) ? true : false,
                    'edit' => in_array('data.kompnilai.update', $myPermissions) ? true : false,
                    'remove' => in_array('data.kompnilai.delete', $myPermissions) ? true : false,
                ];
                break;
            case 'skala_nilai':
                $permission = [
                    'add' => in_array('data.skalanilai.create', $myPermissions) ? true : false,
                    'edit' => in_array('data.skalanilai.update', $myPermissions) ? true : false,
                    'remove' => in_array('data.skalanilai.delete', $myPermissions) ? true : false,
                ];
                break;
            case 'nilai':
                $permission = [
                    'add' => in_array('data.nilai.create', $myPermissions) ? true : false,
                    'edit' => in_array('data.nilai.update', $myPermissions) ? true : false,
                    'remove' => in_array('data.nilai.delete', $myPermissions) ? true : false,
                ];
                break;
            case 'jadwal_kuliah':
                $permission = [
                    'add' => in_array('data.jadwal_kuliah.create', $myPermissions) ? true : false,
                    'edit' => in_array('data.jadwal_kuliah.update', $myPermissions) ? true : false,
                    'remove' => in_array('data.jadwal_kuliah.delete', $myPermissions) ? true : false,
                ];
                break;
            case 'kalender':
                $permission = [
                    'add' => in_array('data.kalender.create', $myPermissions) ? true : false,
                    'edit' => in_array('data.kalender.update', $myPermissions) ? true : false,
                    'remove' => in_array('data.kalender.delete', $myPermissions) ? true : false,
                ];
                break;
            case 'matkul_syarat':
                $permission = [
                    'add' => in_array('data.matkul_syarat.create', $myPermissions) ? true : false,
                    'edit' => in_array('data.matkul_syarat.update', $myPermissions) ? true : false,
                    'remove' => in_array('data.matkul_syarat.delete', $myPermissions) ? true : false,
                ];
                break;
            case 'mhs':
                $permission = [
                    'add' => in_array('data.mhs.create', $myPermissions) ? true : false,
                    'edit' => in_array('data.mhs.update', $myPermissions) ? true : false,
                    'remove' => in_array('data.mhs.delete', $myPermissions) ? true : false,
                ];
                break;
            case 'prodi':
                $permission = [
                    'add' => in_array('data.prodi.create', $myPermissions) ? true : false,
                    'edit' => in_array('data.prodi.update', $myPermissions) ? true : false,
                    'remove' => in_array('data.prodi.delete', $myPermissions) ? true : false,
                ];
                break;
            case 'dosenpa':
                $permission = [
                    'add' => in_array('data.dosenpa.create', $myPermissions) ? true : false,
                    'edit' => in_array('data.dosenpa.update', $myPermissions) ? true : false,
                    'remove' => in_array('data.dosenpa.delete', $myPermissions) ? true : false,
                ];
                break;
            case 'kelas_kuliah':
                $permission = [
                    'add' => in_array('data.kelaskuliah.create', $myPermissions) ? true : false,
                    'edit' => in_array('data.kelaskuliah.update', $myPermissions) ? true : false,
                    'remove' => in_array('data.kelaskuliah.delete', $myPermissions) ? true : false,
                    'edit_nilai' => in_array('data.nilai.update', $myPermissions) ? true : false,
                ];
                break;
            case 'nilai':
                    $permission = [
                        'add' => in_array('data.nilai.create', $myPermissions) ? true : false,
                        'edit' => in_array('data.nilai.update', $myPermissions) ? true : false,
                        'remove' => in_array('data.nilai.delete', $myPermissions) ? true : false,
                    ];
                    break;
            case 'user_mhs':
                $permission = [
                    'add' => in_array('data.usermhs.create', $myPermissions) ? true : false,
                    'block' => in_array('data.usermhs.block', $myPermissions) ? true : false,
                    'edit' => in_array('data.usermhs.update', $myPermissions) ? true : false,
                    'reset' => in_array('data.usermhs.reset', $myPermissions) ? true : false,
                ];
                break;
            case 'aktivitas_mhs':
                $permission = [
                    'add' => in_array('data.aktivitasmhs.create', $myPermissions) ? true : false,
                    'edit' => in_array('data.aktivitasmhs.update', $myPermissions) ? true : false,
                    'remove' => in_array('data.aktivitasmhs.delete', $myPermissions) ? true : false,
                ];
                break;

            default:

                break;
        }

        return $permission;
    }

    public function getPermssionByGroup()
    {
        $groupPermissions = new Collection();

        $listPermission = Permission::where('name', 'like', '%data.prodi.%')->get();
        $groupPermissions->push([
            'name' => 'Program Studi',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.matkul.%')->get();
        $groupPermissions->push([
            'name' => 'Mata Kuliah',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.kurikulum.%')->get();
        $groupPermissions->push([
            'name' => 'Kurikulum',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.kompnilai.%')->get();
        $groupPermissions->push([
            'name' => 'Komponen Nilai',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.skalanilai.%')->get();
        $groupPermissions->push([
            'name' => 'Skala Nilai',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.mhs.%')->get();
        $groupPermissions->push([
            'name' => 'Mahasiswa',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.reg.%')->get();
        $groupPermissions->push([
            'name' => 'Registrasi Akademik',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.dosen.%')->get();
        $groupPermissions->push([
            'name' => 'Dosen',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.dosenpa.%')->get();
        $groupPermissions->push([
            'name' => 'Penugasan Dosen',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.kelaskuliah.%')->get();
        $groupPermissions->push([
            'name' => 'Kelas Perkuliahan',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.nilai.%')->get();
        $groupPermissions->push([
            'name' => 'Nilai Perkuliahan',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.transkrip.%')->get();
        $groupPermissions->push([
            'name' => 'Transkrip Nilai',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.setTA.%')->get();
        $groupPermissions->push([
            'name' => 'Set Tahun Akademik',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.jabatan.%')->get();
        $groupPermissions->push([
            'name' => 'Jabatan',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.ruangan.%')->get();
        $groupPermissions->push([
            'name' => 'Ruangan',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.grup.%')->get();
        $groupPermissions->push([
            'name' => 'Grup Pengguna',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.user.%')->get();
        $groupPermissions->push([
            'name' => 'User Admin',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.usermhs.%')->get();
        $groupPermissions->push([
            'name' => 'User Mahasiswa',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.userdosen.%')->get();
        $groupPermissions->push([
            'name' => 'User Dosen',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.feeder.%')->get();
        $groupPermissions->push([
            'name' => 'Feeder Import',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.setkrs.%')->get();
        $groupPermissions->push([
            'name' => 'Set Jadwal KRS',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.setpenilaian.%')->get();
        $groupPermissions->push([
            'name' => 'Set Jadwal Penilaian',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.setaktmhs.%')->get();
        $groupPermissions->push([
            'name' => 'Set Jadwal Aktivitas Mahasiswa',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.kalender.%')->get();
        $groupPermissions->push([
            'name' => 'Kalender Akademik',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.jadwal_kuliah.%')->get();
        $groupPermissions->push([
            'name' => 'Jadwal Kuliah',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.mkb.%')->get();
        $groupPermissions->push([
            'name' => 'Mata Kuliah Bersyarat',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.absensi.%')->get();
        $groupPermissions->push([
            'name' => 'Absensi',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.mhslulus.%')->get();
        $groupPermissions->push([
            'name' => 'Mahasiswa Lulus / Dropout',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.aktkulmhs.%')->get();
        $groupPermissions->push([
            'name' => 'Aktivitas Kuliah Mahasiswa',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.aktivitasmhs.%')->get();
        $groupPermissions->push([
            'name' => 'Aktivitas Mahasiswa',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.locmhs.%')->get();
        $groupPermissions->push([
            'name' => 'Update Lokasi Mahasiswa',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.hpsmhs.%')->get();
        $groupPermissions->push([
            'name' => 'Hapus Mahasiswa',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.report.%')->get();
        $groupPermissions->push([
            'name' => 'Laporan Akademik',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.matkul_syarat.%')->get();
        $groupPermissions->push([
            'name' => 'Mata Kuliah Bersyarat',
            'items' => $listPermission
        ]);

        $listPermission = Permission::where('name', 'like', '%data.krsapprove.%')->get();
        $groupPermissions->push([
            'name' => 'Approve KRS',
            'items' => $listPermission
        ]);

        return $groupPermissions->sortBy('name')->all();
    }
}
