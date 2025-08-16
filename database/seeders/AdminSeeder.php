<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Role::updateOrCreate(['name' => 'Administrator']);

        $userExist = User::where('username', 'sysadmin')->first();

        if ($userExist == null) {
            $user = User::create([
                'name' => 'Administrator',
                'username' => 'sysadmin',
                'email' => 'sysadmin@stiegici.ac.id',
                'email_verified_at' => now(),
                'password' => bcrypt('pas@gici'),
                'is_active' => true,
                'user_type' => 'superadmin',
                'lokasi' => 'Z' // pusat
            ]);

            $user->assignRole('Administrator');
        }
    }
}
