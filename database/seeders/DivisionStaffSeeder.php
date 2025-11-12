<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DivisionStaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $divisions = [
            'Personalia/HR',
            'Keuangan/Akuntansi',
            'Perpajakan',
            'Operasional',
            'Pengadaan',
            'IT/Media Kreatif'
        ];

        $positions = [
            'Personalia/HR' => ['Staff HR', 'Staff Personalia', 'Staff Rekrutmen', 'Staff Training', 'Staff Payroll'],
            'Keuangan/Akuntansi' => ['Staff Keuangan', 'Staff Akuntansi', 'Staff Billing', 'Staff Treasury', 'Staff Budget'],
            'Perpajakan' => ['Staff Pajak', 'Staff Perpajakan', 'Staff Tax Compliance', 'Staff Tax Planning', 'Staff Tax Reporting'],
            'Operasional' => ['Staff Operasional', 'Staff Produksi', 'Staff Quality Control', 'Staff Maintenance', 'Staff Warehouse'],
            'Pengadaan' => ['Staff Pengadaan', 'Staff Procurement', 'Staff Purchasing', 'Staff Vendor', 'Staff Inventory'],
            'IT/Media Kreatif' => ['Staff IT', 'Staff Developer', 'Staff Designer', 'Staff Media', 'Staff Digital']
        ];

        $names = [
            'Personalia/HR' => [
                'Ahmad Rizki',
                'Siti Nurhaliza',
                'Budi Santoso',
                'Dewi Lestari',
                'Eko Prasetyo'
            ],
            'Keuangan/Akuntansi' => [
                'Fajar Wijaya',
                'Gita Permata',
                'Hadi Kurniawan',
                'Indah Sari',
                'Joko Widodo'
            ],
            'Perpajakan' => [
                'Kartika Dewi',
                'Lukman Hakim',
                'Maya Sari',
                'Nur Hidayat',
                'Oktavia Putri'
            ],
            'Operasional' => [
                'Pandu Wijaya',
                'Qori Sandria',
                'Rizki Pratama',
                'Sari Indah',
                'Teguh Santoso'
            ],
            'Pengadaan' => [
                'Udin Sedunia',
                'Vina Panduwinata',
                'Wahyu Kurniawan',
                'Xena Putri',
                'Yoga Pratama'
            ],
            'IT/Media Kreatif' => [
                'Zaki Kurniawan',
                'Ade Irma',
                'Bayu Anggara',
                'Citra Dewi',
                'Dedi Kurnia'
            ]
        ];

        $emailCounter = 1;

        foreach ($divisions as $division) {
            for ($i = 1; $i <= 5; $i++) {
                $name = $names[$division][$i - 1];
                $email = strtolower(str_replace(['/', ' '], ['', ''], $division)) . "staff{$i}@demo.com";
                
                // Check if user already exists
                $existingUser = User::where('email', $email)->first();
                if ($existingUser) {
                    continue;
                }

                User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => Hash::make('demo123'),
                    'role' => 'staff',
                    'division' => $division,
                    'position' => $positions[$division][$i - 1],
                    'phone' => '+6281234567' . str_pad($emailCounter++, 3, '0', STR_PAD_LEFT),
                    'is_active' => true,
                    'email_notifications' => true
                ]);
            }
        }

        $this->command->info('Berhasil membuat 5 staff untuk setiap divisi!');
    }
}

