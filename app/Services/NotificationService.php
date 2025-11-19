<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    public static function send($userId, $type, $title, $body, $data = [])
    {
        // Simpan ke database
        $notification = Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $body, // FIXED
            'data' => $data
        ]);

        // Kirim email jika diaktifkan
        $user = User::find($userId);
        if ($user && $user->email_notifications && $user->email) {
            try {
                $emailService = new \App\Services\EmailNotificationService();
                $emailService->sendToUser($user, $title, $body, $type, $data);
            } catch (\Throwable $e) {
                \Log::error("Email notification failed", [
                    "user_id" => $userId,
                    "error" => $e->getMessage()
                ]);
            }
        }

        return $notification;
    }

    public static function sendToMultiple($userIds, $type, $title, $body, $data = [])
    {
        $notifications = [];
        foreach ($userIds as $userId) {
            $notifications[] = self::send($userId, $type, $title, $body, $data);
        }
        return $notifications;
    }

    public static function sendDispositionNotification($disposition)
    {
        $title = 'Disposisi Baru';
        $body = "Anda menerima disposisi baru dari {$disposition->fromUser->name}";

        return self::send(
            $disposition->to_user_id,
            'disposition',
            $title,
            $body,
            [
                'disposition_id' => $disposition->id,
                'letter_id' => $disposition->letter_id,
                'from_user' => $disposition->fromUser->name
            ]
        );
    }

    public static function sendLetterNotification($letter, $action)
    {
        $title = 'Surat ' . ucfirst($action);
        $body = "Surat '{$letter->subject}' telah {$action}";

        // Skip jika assignment ke diri sendiri
        if ($letter->assigned_to == $letter->created_by) {
            return null;
        }

        // Cegah duplikasi notifikasi
        $exists = Notification::where('user_id', $letter->assigned_to)
            ->where('type', 'letter')
            ->whereJsonContains('data', [
                'letter_id' => $letter->id,
                'action' => $action
            ])
            ->exists();

        if ($exists) {
            return null;
        }

        // Kirim notifikasi
        $notification = self::send(
            $letter->assigned_to,
            'letter',
            $title,
            $body,
            [
                'letter_id' => $letter->id,
                'action' => $action
            ]
        );

        // Kirim email
        try {
            $user = User::find($letter->assigned_to);
            if ($user && $user->email_notifications && $user->email) {
                $emailService = new \App\Services\EmailNotificationService();
                $emailService->sendLetterNotification($letter, $action);
            }
        } catch (\Throwable $e) {
            \Log::error("Email notification failed", [
                "user_id" => $letter->assigned_to,
                "error" => $e->getMessage()
            ]);
        }

        return $notification;
    }

    public static function sendSystemNotification($userIds, $title, $body, $data = [])
    {
        return self::sendToMultiple($userIds, 'system', $title, $body, $data);
    }
}
