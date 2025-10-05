<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Notification;
use App\Models\User;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        
        // Create sample notifications
        foreach ($users as $user) {
            // Create 3-5 notifications per user
            $notificationCount = rand(3, 5);
            
            for ($i = 0; $i < $notificationCount; $i++) {
                $types = ['disposition', 'letter', 'system'];
                $type = $types[array_rand($types)];
                
                $titles = [
                    'disposition' => ['Disposisi Baru', 'Status Disposisi Diperbarui', 'Disposisi Selesai'],
                    'letter' => ['Surat Baru', 'Surat Diperbarui', 'Surat Disetujui'],
                    'system' => ['Notifikasi Sistem', 'Pengingat', 'Update Sistem']
                ];
                
                $messages = [
                    'disposition' => [
                        'Anda menerima disposisi baru',
                        'Status disposisi telah diperbarui',
                        'Disposisi telah diselesaikan'
                    ],
                    'letter' => [
                        'Surat baru telah dibuat',
                        'Surat telah diperbarui',
                        'Surat telah disetujui'
                    ],
                    'system' => [
                        'Sistem telah diperbarui',
                        'Pengingat: Ada tugas yang perlu diselesaikan',
                        'Notifikasi sistem'
                    ]
                ];
                
                $title = $titles[$type][array_rand($titles[$type])];
                $message = $messages[$type][array_rand($messages[$type])];
                
                $isRead = rand(0, 1);
                
                Notification::create([
                    'user_id' => $user->id,
                    'type' => $type,
                    'title' => $title,
                    'message' => $message,
                    'data' => [
                        'action' => 'view',
                        'url' => '/dashboard'
                    ],
                    'read_at' => $isRead ? now()->subDays(rand(1, 7)) : null
                ]);
            }
        }
    }
}