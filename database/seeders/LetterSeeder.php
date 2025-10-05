<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Letter;
use App\Models\User;

class LetterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        
        // Create sample incoming letters
        for ($i = 1; $i <= 10; $i++) {
            Letter::create([
                'letter_number' => 'SM/2024/09/' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'letter_type' => 'incoming',
                'subject' => 'Surat Masuk ' . $i,
                'content' => 'Isi surat masuk ' . $i,
                'sender' => 'Pengirim ' . $i,
                'date_received' => now()->subDays(rand(1, 30)),
                'status' => ['draft', 'pending', 'approved', 'completed'][rand(0, 3)],
                'priority' => ['low', 'medium', 'high', 'urgent'][rand(0, 3)],
                'created_by' => $users->random()->id,
                'assigned_to' => $users->random()->id,
                'division' => $users->random()->division
            ]);
        }

        // Create sample outgoing letters
        for ($i = 1; $i <= 10; $i++) {
            Letter::create([
                'letter_number' => 'SK/2024/09/' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'letter_type' => 'outgoing',
                'subject' => 'Surat Keluar ' . $i,
                'content' => 'Isi surat keluar ' . $i,
                'recipient' => 'Penerima ' . $i,
                'date_sent' => now()->subDays(rand(1, 30)),
                'status' => ['draft', 'pending', 'approved', 'completed'][rand(0, 3)],
                'priority' => ['low', 'medium', 'high', 'urgent'][rand(0, 3)],
                'created_by' => $users->random()->id,
                'assigned_to' => $users->random()->id,
                'division' => $users->random()->division
            ]);
        }
    }
}

