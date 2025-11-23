<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Sekolah
        User::create([
            'nama' => 'Admin Sekolah',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);
        
        // Guru/Pembina Mading
        User::create([
            'nama' => 'Budi Santoso',
            'username' => 'guru1',
            'password' => Hash::make('guru123'),
            'role' => 'guru'
        ]);
        
        User::create([
            'nama' => 'Siti Nurhaliza',
            'username' => 'guru2',
            'password' => Hash::make('guru123'),
            'role' => 'guru'
        ]);
        
        // Siswa
        User::create([
            'nama' => 'Ahmad Rizki',
            'username' => 'siswa1',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa'
        ]);
        
        User::create([
            'nama' => 'Dewi Sartika',
            'username' => 'siswa2',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa'
        ]);
        
        User::create([
            'nama' => 'Randi Pratama',
            'username' => 'siswa3',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa'
        ]);
    }
}