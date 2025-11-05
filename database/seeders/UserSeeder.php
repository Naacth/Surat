<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin Users
        User::create([
            'name' => 'Admin 1',
            'email' => 'admin@demo.com',
            'password' => Hash::make('demo123'),
            'role' => 'admin',
            'is_superadmin' => true, // Super Admin
            'division' => 'IT',
            'position' => 'System Administrator',
            'phone' => '+6281234567890',
            'is_active' => true
        ]);

        User::create([
            'name' => 'Admin 2',
            'email' => 'admin2@demo.com',
            'password' => Hash::make('demo123'),
            'role' => 'admin',
            'is_superadmin' => false, // Admin Biasa
            'division' => 'IT',
            'position' => 'System Administrator',
            'phone' => '+6281234567891',
            'is_active' => true
        ]);

        // Pimpinan Users
        User::create([
            'name' => 'Direktur Utama',
            'email' => 'direktur@demo.com',
            'password' => Hash::make('demo123'),
            'role' => 'pimpinan',
            'division' => 'Direksi',
            'position' => 'Direktur',
            'phone' => '+6281234567892',
            'is_active' => true
        ]);

        User::create([
            'name' => 'Komisaris Utama',
            'email' => 'komisaris@demo.com',
            'password' => Hash::make('demo123'),
            'role' => 'pimpinan',
            'division' => 'Komisaris',
            'position' => 'Komisaris',
            'phone' => '+6281234567893',
            'is_active' => true
        ]);

        User::create([
            'name' => 'Penanggung Jawab',
            'email' => 'pimpinan@demo.com',
            'password' => Hash::make('demo123'),
            'role' => 'pimpinan',
            'division' => 'Operasional',
            'position' => 'Penanggung Jawab',
            'phone' => '+6281234567894',
            'is_active' => true
        ]);

        // Staff Users - 6 staff sesuai divisi
        User::create([
            'name' => 'Staff Personalia',
            'email' => 'personalia@demo.com',
            'password' => Hash::make('demo123'),
            'role' => 'staff',
            'division' => 'Personalia/HR',
            'position' => 'Staff HR',
            'phone' => '+6281234567895',
            'is_active' => true
        ]);

        User::create([
            'name' => 'Staff Keuangan',
            'email' => 'keuangan@demo.com',
            'password' => Hash::make('demo123'),
            'role' => 'staff',
            'division' => 'Keuangan/Akuntansi',
            'position' => 'Staff Keuangan',
            'phone' => '+6281234567896',
            'is_active' => true
        ]);

        User::create([
            'name' => 'Staff Perpajakan',
            'email' => 'pajak@demo.com',
            'password' => Hash::make('demo123'),
            'role' => 'staff',
            'division' => 'Perpajakan',
            'position' => 'Staff Pajak',
            'phone' => '+6281234567897',
            'is_active' => true
        ]);

        User::create([
            'name' => 'Staff Operasional',
            'email' => 'operasional@demo.com',
            'password' => Hash::make('demo123'),
            'role' => 'staff',
            'division' => 'Operasional',
            'position' => 'Staff Operasional',
            'phone' => '+6281234567898',
            'is_active' => true
        ]);

        User::create([
            'name' => 'Staff Pengadaan',
            'email' => 'pengadaan@demo.com',
            'password' => Hash::make('demo123'),
            'role' => 'staff',
            'division' => 'Pengadaan',
            'position' => 'Staff Pengadaan',
            'phone' => '+6281234567899',
            'is_active' => true
        ]);

        User::create([
            'name' => 'Staff IT',
            'email' => 'it@demo.com',
            'password' => Hash::make('demo123'),
            'role' => 'staff',
            'division' => 'IT/Media Kreatif',
            'position' => 'Staff IT',
            'phone' => '+6281234567800',
            'is_active' => true
        ]);
    }
}

