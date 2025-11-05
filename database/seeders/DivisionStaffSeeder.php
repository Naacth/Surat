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

        $namePatterns = [
            'Personalia/HR' => ['HR', 'Personalia', 'Rekrutmen', 'Training', 'Payroll'],
            'Keuangan/Akuntansi' => ['Keuangan', 'Akuntansi', 'Billing', 'Treasury', 'Budget'],
            'Perpajakan' => ['Pajak', 'Tax', 'Compliance', 'Planning', 'Reporting'],
            'Operasional' => ['Operasional', 'Produksi', 'Quality', 'Maintenance', 'Warehouse'],
            'Pengadaan' => ['Pengadaan', 'Procurement', 'Purchasing', 'Vendor', 'Inventory'],
            'IT/Media Kreatif' => ['IT', 'Developer', 'Designer', 'Media', 'Digital']
        ];

        $emailCounter = 1;

        foreach ($divisions as $division) {
            for ($i = 1; $i <= 5; $i++) {
                $namePattern = $namePatterns[$division][$i - 1];
                $name = "Staff {$namePattern} {$i}";
                $email = strtolower(str_replace(['/', ' '], ['', ''], $division)) . "{$i}@demo.com";
                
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

