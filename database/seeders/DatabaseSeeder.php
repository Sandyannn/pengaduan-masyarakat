<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name'      => 'Admin',
            'nik' => '123',
            'telp' => '123',
            'email'     => 'admin@gmail.com',
            'password'  => Hash::make('12345678'),
            'role'      => 'admin',
        ]);

        User::create([
            'name'      => 'Petugas 1',
            'nik' => '1234',
            'telp' => '123',
            'email'     => 'petugas@gmail.com',
            'password'  => Hash::make('12345678'),
            'role'      => 'petugas',
        ]);

        User::create([
            'name'      => 'Masyarakat',
            'nik' => '12345',
            'telp' => '123',
            'email'     => 'masyarakat@gmail.com',
            'password'  => Hash::make('12345678'),
            'role'      => 'masyarakat',
        ]);
    }
}
