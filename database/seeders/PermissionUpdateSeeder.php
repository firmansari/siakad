<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionUpdateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Permission::updateOrCreate(['name' => 'data.jadwal_kuliah.view']);
        Permission::updateOrCreate(['name' => 'data.jadwal_kuliah.create']);
        Permission::updateOrCreate(['name' => 'data.jadwal_kuliah.update']);
        Permission::updateOrCreate(['name' => 'data.jadwal_kuliah.delete']);

        Permission::updateOrCreate(['name' => 'data.kalender.view']);
        Permission::updateOrCreate(['name' => 'data.kalender.create']);
        Permission::updateOrCreate(['name' => 'data.kalender.update']);
        Permission::updateOrCreate(['name' => 'data.kalender.delete']);

        Permission::updateOrCreate(['name' => 'data.matkul_syarat.view']);
        Permission::updateOrCreate(['name' => 'data.matkul_syarat.create']);
        Permission::updateOrCreate(['name' => 'data.matkul_syarat.update']);
        Permission::updateOrCreate(['name' => 'data.matkul_syarat.delete']);

        Permission::updateOrCreate(['name' => 'data.transkrip.view']);
        Permission::updateOrCreate(['name' => 'data.transkrip.create']);
        Permission::updateOrCreate(['name' => 'data.transkrip.update']);
        Permission::updateOrCreate(['name' => 'data.transkrip.delete']);

        Permission::updateOrCreate(['name' => 'data.krsapprove.view']);        
        Permission::updateOrCreate(['name' => 'data.krsapprove.update']);

        Permission::updateOrCreate(['name' => 'data.setkrs.view']);        
        Permission::updateOrCreate(['name' => 'data.setkrs.update']);

        Permission::updateOrCreate(['name' => 'data.setTA.view']);        
        Permission::updateOrCreate(['name' => 'data.setTA.update']);    
        Permission::updateOrCreate(['name' => 'data.setTA.create']);    

        Permission::updateOrCreate(['name' => 'data.setpenilaian.view']);        
        Permission::updateOrCreate(['name' => 'data.setpenilaian.update']);        

        Permission::updateOrCreate(['name' => 'data.reg.view']);        
        Permission::updateOrCreate(['name' => 'data.reg.update']);  

        Permission::updateOrCreate(['name' => 'data.setaktmhs.view']);        
        Permission::updateOrCreate(['name' => 'data.setaktmhs.update']);      

        Permission::updateOrCreate(['name' => 'data.mhslulus.view']);
        
        Permission::updateOrCreate(['name' => 'data.aktivitasmhs.view']);
        Permission::updateOrCreate(['name' => 'data.aktivitasmhs.create']);
        Permission::updateOrCreate(['name' => 'data.aktivitasmhs.update']);
        Permission::updateOrCreate(['name' => 'data.aktivitasmhs.delete']);

        Permission::updateOrCreate(['name' => 'data.usermhs.block']);

        Permission::updateOrCreate(['name' => 'data.mhslulus.create']);
        Permission::updateOrCreate(['name' => 'data.mhslulus.update']);

        Permission::updateOrCreate(['name' => 'data.nilai.setMengulang']);

        $adminRole = Role::findByName('Administrator');
        if ($adminRole) {
            $permissions = Permission::all()->pluck('name')->toArray();
            $adminRole->syncPermissions($permissions);
        }
    }
}
