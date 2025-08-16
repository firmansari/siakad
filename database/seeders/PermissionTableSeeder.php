<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        Permission::updateOrCreate(['name' => 'data.user.view', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.user.create', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.user.update', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.user.delete', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.user.reset', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.user.block', 'guard_name' => 'web']);
        
        Permission::updateOrCreate(['name' => 'data.grup.view', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.grup.create', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.grup.update', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.grup.delete', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.grup.permission', 'guard_name' => 'web']);
        
        Permission::updateOrCreate(['name' => 'data.usermhs.view', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.usermhs.update', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.usermhs.reset', 'guard_name' => 'web']);
        
        Permission::updateOrCreate(['name' => 'data.userdosen.view', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.userdosen.update', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.userdosen.reset', 'guard_name' => 'web']);
        
        Permission::updateOrCreate(['name' => 'data.matkul.view', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.matkul.create', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.matkul.update', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.matkul.delete', 'guard_name' => 'web']);
        
        Permission::updateOrCreate(['name' => 'data.kurikulum.view', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.kurikulum.create', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.kurikulum.update', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.kurikulum.delete', 'guard_name' => 'web']);
        
        Permission::updateOrCreate(['name' => 'data.kompnilai.view', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.kompnilai.create', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.kompnilai.update', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.kompnilai.delete', 'guard_name' => 'web']);
        
        Permission::updateOrCreate(['name' => 'data.skalanilai.view', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.skalanilai.create', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.skalanilai.update', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.skalanilai.delete', 'guard_name' => 'web']);
        
        Permission::updateOrCreate(['name' => 'data.mhs.view', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.mhs.create', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.mhs.update', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.mhs.delete', 'guard_name' => 'web']);
        
        Permission::updateOrCreate(['name' => 'data.dosen.view', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.dosen.create', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.dosen.update', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.dosen.delete', 'guard_name' => 'web']);
        
        Permission::updateOrCreate(['name' => 'data.dosenpa.view', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.dosenpa.create', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.dosenpa.update', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.dosenpa.delete', 'guard_name' => 'web']);
        
        Permission::updateOrCreate(['name' => 'data.kelaskuliah.view', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.kelaskuliah.create', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.kelaskuliah.update', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.kelaskuliah.delete', 'guard_name' => 'web']);
        
        Permission::updateOrCreate(['name' => 'data.nilai.view', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.nilai.create', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.nilai.update', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.nilai.delete', 'guard_name' => 'web']);
       
        Permission::updateOrCreate(['name' => 'data.prodi.view', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.prodi.create', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.prodi.update', 'guard_name' => 'web']);
        Permission::updateOrCreate(['name' => 'data.prodi.delete', 'guard_name' => 'web']);

        $adminRole = Role::updateOrCreate(['name' => 'Administrator']);
        
        $adminRole = Role::findByName('Administrator');
        if ($adminRole) {
            $permissions = Permission::all()->pluck('name')->toArray();
            $adminRole->syncPermissions($permissions);
        }
    }
}
