<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            DivisionStaffSeeder::class,
            LetterSeeder::class,
            DispositionSeeder::class,
            StaffLettersSeeder::class, // Seeder untuk surat dan disposisi per staff
            NotificationSeeder::class,
        ]);
    }
}
