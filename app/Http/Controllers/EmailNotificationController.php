<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Services\EmailNotificationService;
use Illuminate\Support\Facades\Log;

class EmailNotificationController extends Controller
{
    protected $emailService;

    public function __construct()
    {
        $this->emailService = new EmailNotificationService();
    }

    /**
     * Kirim notifikasi email ke pengguna tunggal
     */
    public function sendNotification(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'nullable|in:system,letter,disposition'
        ]);

        $user = User::findOrFail($request->user_id);
        
        if (!$user->email) {
            return response()->json([
                'success' => false,
                'message' => 'Pengguna tidak memiliki alamat email yang terdaftar.'
            ]);
        }
        
        if (!$user->email_notifications) {
            return response()->json([
                'success' => false,
                'message' => 'Pengguna telah menonaktifkan notifikasi email.'
            ]);
        }

        $result = $this->emailService->sendToUser(
            $user,
            $request->subject,
            $request->message,
            $request->type ?? 'system'
        );

        if ($result) {
            Log::info('Email notification sent successfully', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'subject' => $request->subject
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notifikasi email berhasil dikirim ke ' . $user->email
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim notifikasi email.'
            ]);
        }
    }

    /**
     * Kirim notifikasi email ke semua pengguna yang aktif
     */
    public function sendBulkNotification(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'nullable|in:system,letter,disposition',
            'include_inactive' => 'boolean'
        ]);

        $query = User::where('email_notifications', true)
                     ->whereNotNull('email');

        if (!$request->has('include_inactive') || !$request->include_inactive) {
            $query->where('is_active', true);
        }

        $users = $query->get();

        if ($users->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada pengguna dengan notifikasi email aktif.'
            ]);
        }

        $results = $this->emailService->sendBulkNotification(
            $users->toArray(),
            $request->subject,
            $request->message,
            $request->type ?? 'system'
        );

        $sentCount = count(array_filter($results));
        $totalCount = count($users);

        Log::info('Bulk email notification sent', [
            'total_users' => $totalCount,
            'sent_count' => $sentCount,
            'subject' => $request->subject
        ]);

        return response()->json([
            'success' => true,
            'message' => "Notifikasi email berhasil dikirim ke {$sentCount} dari {$totalCount} pengguna."
        ]);
    }

    /**
     * Get email notification settings
     */
    public function getSettings()
    {
        $usersWithEmail = User::select('id', 'name', 'email', 'email_notifications', 'is_active')
                              ->whereNotNull('email')
                              ->get();

        $totalUsers = User::count();
        $usersWithEmailEnabled = $usersWithEmail->where('email_notifications', true)->count();
        $activeUsersWithEmail = $usersWithEmail->where('email_notifications', true)->where('is_active', true)->count();

        return response()->json([
            'total_users' => $totalUsers,
            'users_with_email' => $usersWithEmail->count(),
            'email_notifications_enabled' => $usersWithEmailEnabled,
            'active_email_notifications' => $activeUsersWithEmail,
            'users' => $usersWithEmail
        ]);
    }

    /**
     * Toggle email notifications for a user
     */
    public function toggleUserNotifications(Request $request, $userId)
    {
        $request->validate([
            'enabled' => 'required|boolean'
        ]);

        $user = User::findOrFail($userId);
        $user->email_notifications = $request->enabled;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => $request->enabled ? 'Notifikasi email diaktifkan' : 'Notifikasi email dinonaktifkan',
            'notifications_enabled' => $request->enabled
        ]);
    }
}
