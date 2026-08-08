<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name'=>'guru_demo',  'nama'=>'Guru Demo',  'email'=>'guru_demo@chemeddu.local',  'password'=>Hash::make('guru123'),  'role'=>'guru'],
            ['name'=>'murid_demo', 'nama'=>'Murid Demo', 'email'=>'murid_demo@chemeddu.local', 'password'=>Hash::make('murid123'), 'role'=>'murid'],
            ['name'=>'budi',       'nama'=>'Budi Santoso','email'=>'budi@chemeddu.local',       'password'=>Hash::make('budi1234'), 'role'=>'murid'],
            ['name'=>'sari',       'nama'=>'Sari Indah',  'email'=>'sari@chemeddu.local',       'password'=>Hash::make('sari1234'), 'role'=>'murid'],
        ];

        foreach ($users as $u) {
            User::firstOrCreate(['email' => $u['email']], $u);
        }
    }
}
