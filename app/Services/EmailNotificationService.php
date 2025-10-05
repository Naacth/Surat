<?php

namespace App\Services;

use App\Models\User;
use App\Models\Letter;
use App\Models\Disposition;
use App\Mail\NotificationMail;
use App\Models\Notification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailNotificationService
{
    /**
     * Kirim notifikasi email ke pengguna
     */
    public function sendToUser(User $user, string $title, string $message, string $type = 'system', array $data = []): bool
    {
        try {
            if (!$user->email) {
                Log::warning("Pengguna {$user->id} tidak memiliki alamat email");
                return false;
            }

            Mail::to($user->email)
                ->send(new NotificationMail($user, $title, $message, $type));

            Log::info('Email notification sent', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'type' => $type,
                'title' => $title
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Email notification failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Kirim notifikasi untuk disposisi baru
     */
    public function sendDispositionNotification(Disposition $disposition): void
    {
        $toUser = $disposition->toUser;
        
        if (!$toUser || !$toUser->email_notifications) {
            return;
        }

        $title = 'Disposisi Baru';
        $message = sprintf(
            "Anda menerima disposisi baru dari %s untuk surat '%s'.\n\nSilakan periksa sistem untuk detail lebih lanjut.",
            $disposition->fromUser->name,
            $disposition->letter->subject
        );

        $data = [
            'disposition_id' => $disposition->id,
            'letter_id' => $disposition->letter_id,
            'from_user' => $disposition->fromUser->name,
            'link' => url("/dispositions/{$disposition->id}")
        ];

        $this->sendToUser(
            $toUser,
            $title,
            $message,
            'disposition',
            $data
        );

        // Create notification record
        Notification::create([
            'user_id' => $toUser->id,
            'type' => 'disposition',
            'title' => $title,
            'message' => $message,
            'data' => $data
        ]);
    }

    /**
     * Kirim notifikasi untuk surat baru
     */
    public function sendLetterNotification(Letter $letter, string $action = 'created'): void
    {
        $title = 'Surat ' . ucfirst($action);
        $jenisSurat = $letter->letter_type === 'incoming' ? 'Surat Masuk' : 'Surat Keluar';
        
        // Kirim ke penerima surat
        if ($letter->assigned_to) {
            $assignee = User::find($letter->assigned_to);
            
            if ($assignee && $assignee->email_notifications && $assignee->email !== $letter->creator->email) {
                $message = sprintf(
                    "%s '%s' telah %s.\n\nDetail:\n• Dari: %s\n• Jenis: %s\n• Tanggal: %s\n\nSilakan periksa sistem untuk detail lebih lanjut.",
                    $jenisSurat,
                    $letter->subject,
                    $action,
                    $letter->creator->name,
                    $jenisSurat,
                    $letter->created_at->format('d M Y H:i')
                );

                $data = [
                    'letter_id' => $letter->id,
                    'action' => $action,
                    'link' => url("/letters/{$letter->id}")
                ];

                $this->sendToUser(
                    $assignee,
                    $title,
                    $message,
                    'letter',
                    $data
                );

                // Create notification record
                Notification::create([
                    'user_id' => $assignee->id,
                    'type' => 'letter',
                    'title' => $title,
                    'message' => $message,
                    'data' => $data
                ]);

                if ($letter->status === 'pending_review') {
                    $this->sendSystemNotification(
                        [$letter->assigned_to],
                        'Tindakan Diperlukan',
                        "{$jenisSurat} '{$letter->subject}' memerlukan review atau tindakan dari Anda.",
                        ['letter_id' => $letter->id, 'action' => 'review_required']
                    );
                }
            }
        }
    }

    /**
     * Kirim notifikasi sistem ke beberapa pengguna
     */
    public function sendSystemNotification(array $userIds, string $title, string $message, array $data = []): void
    {
        $users = User::whereIn('id', $userIds)
                    ->where('email_notifications', true)
                    ->get();

        foreach ($users as $user) {
            $this->sendToUser(
                $user,
                $title,
                $message,
                'system',
                $data
            );

            // Create notification record
            Notification::create([
                'user_id' => $user->id,
                'type' => 'system',
                'title' => $title,
                'message' => $message,
                'data' => $data
            ]);
        }
    }

    /**
     * Kirim notifikasi bulk ke beberapa pengguna
     */
    public function sendBulkNotification(array $users, string $title, string $message, string $type = 'system'): array
    {
        $results = [];
        
        foreach ($users as $user) {
            $results[$user->id] = $this->sendToUser(
                $user,
                $title,
                $message,
                $type
            );
        }
        
        return $results;
    }

    /**
     * Generate pesan berdasarkan jenis notifikasi
     */
    private function generateNotificationMessage(string $type, array $data): string
    {
        switch ($type) {
            case 'disposition':
                return sprintf(
                    "Anda menerima disposisi baru dari %s untuk surat terkait.",
                    $data['from_user'] ?? 'Sistem'
                );

            case 'letter':
                $jenisSurat = $data['letter_type'] === 'incoming' ? 'Surat Masuk' : 'Surat Keluar';
                return sprintf(
                    "%s baru telah dibuat dan terkait dengan Anda.",
                    $jenisSurat
                );

            default:
                return "Anda mendapat notifikasi baru dari sistem.";
        }
    }
}
