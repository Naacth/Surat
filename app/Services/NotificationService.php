<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    public static function send($userId, $type, $title, $message, $data = [])
    {
        $notification = Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data
        ]);

        // Send Email notification if enabled
        $user = User::find($userId);
        if ($user && $user->email_notifications && $user->email) {
            $emailService = new \App\Services\EmailNotificationService();
            $emailService->sendToUser($user, $title, $message, $type, $data);
        }

        // WhatsApp notifications removed

        // Trigger real-time notification if needed
        // You can add WebSocket or Pusher integration here

        return $notification;
    }

    public static function sendToMultiple($userIds, $type, $title, $message, $data = [])
    {
        $notifications = [];
        foreach ($userIds as $userId) {
            $notifications[] = self::send($userId, $type, $title, $message, $data);
        }
        return $notifications;
    }

    public static function sendDispositionNotification($disposition)
    {
        $title = 'Disposisi Baru';
        $message = "Anda menerima disposisi baru dari {$disposition->fromUser->name}";
        
        return self::send(
            $disposition->to_user_id,
            'disposition',
            $title,
            $message,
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
        $message = "Surat '{$letter->subject}' telah {$action}";
        
        // Notify assigned user if different from creator
        if ($letter->assigned_to && $letter->assigned_to !== $letter->created_by) {
            $notification = self::send(
                $letter->assigned_to,
                'letter',
                $title,
                $message,
                [
                    'letter_id' => $letter->id,
                    'action' => $action
                ]
            );
            
            // Also send Email notification
            $user = \App\Models\User::find($letter->assigned_to);
            if ($user && $user->email_notifications && $user->email) {
                $emailService = new \App\Services\EmailNotificationService();
                $emailService->sendLetterNotification($letter, $action);
            }
            
            return $notification;
        }

        return null;
    }

    public static function sendSystemNotification($userIds, $title, $message, $data = [])
    {
        return self::sendToMultiple($userIds, 'system', $title, $message, $data);
    }
}

