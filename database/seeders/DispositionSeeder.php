<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Disposition;
use App\Models\Letter;
use App\Models\User;

class DispositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $letters = Letter::all();
        $users = User::all();
        
        // Create sample dispositions
        for ($i = 1; $i <= 15; $i++) {
            $letter = $letters->random();
            $fromUser = $users->random();
            $toUser = $users->where('id', '!=', $fromUser->id)->random();
            
            Disposition::create([
                'letter_id' => $letter->id,
                'from_user_id' => $fromUser->id,
                'to_user_id' => $toUser->id,
                'note' => 'Catatan disposisi ' . $i,
                'status' => ['pending', 'in_progress', 'completed', 'rejected'][rand(0, 3)],
                'priority' => ['low', 'medium', 'high', 'urgent'][rand(0, 3)],
                'due_date' => now()->addDays(rand(1, 30)),
                'completed_at' => rand(0, 1) ? now()->subDays(rand(1, 10)) : null
            ]);
        }
    }
}

