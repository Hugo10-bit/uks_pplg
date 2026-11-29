<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrator UKS',
            'email' => 'admin@uks.sch.id',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Ns. Dewi Anggraini, S.Kep',
            'email' => 'petugas@uks.sch.id',
            'role' => 'petugas',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Ahmad Fauzi (PMR Wira)',
            'email' => 'fauzi@uks.sch.id',
            'role' => 'petugas',
            'password' => Hash::make('password'),
        ]);
    }
}
