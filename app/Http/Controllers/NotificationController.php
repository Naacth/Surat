<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $notifications = $user->customNotifications()
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $unreadCount = $user->customNotifications()
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount
        ]);
    }

    public function page(Request $request)
    {
        $user = Auth::user();
        $notifications = $user->customNotifications()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $notification = Auth::user()->customNotifications()->findOrFail($id);
        $notification->markAsRead();

        return response()->json(['success' => true]);
    }

    public function markAllAsRead(Request $request)
    {
        Auth::user()->customNotifications()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        // If it's an AJAX request, return JSON
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        // For regular web requests, redirect back with success message
        return redirect()->back()->with('success', 'Semua notifikasi telah ditandai sebagai sudah dibaca');
    }

    public function destroy($id)
    {
        try {
            $notification = Auth::user()->customNotifications()->where('id', $id)->firstOrFail();
            $notification->delete();

            // If it's an AJAX request, return JSON
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['success' => true]);
            }

            // For regular web requests, redirect back with success message
            return redirect()->back()->with('success', 'Notifikasi berhasil dihapus');
        } catch (\Exception $e) {
            \Log::error('Delete notification error: ' . $e->getMessage());

            // If it's an AJAX request, return JSON error
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Gagal menghapus notifikasi'], 500);
            }

            // For regular web requests, redirect back with error message
            return redirect()->back()->with('error', 'Gagal menghapus notifikasi');
        }
    }

    public function destroyAll(Request $request)
    {
        try {
            $deletedCount = Auth::user()->customNotifications()->count();
            Auth::user()->customNotifications()->delete();

            // If it's an AJAX request, return JSON
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'deleted_count' => $deletedCount]);
            }

            // For regular web requests, redirect back with success message
            return redirect()->back()->with('success', 'Semua notifikasi telah dihapus');
        } catch (\Exception $e) {
            \Log::error('Delete all notifications error: ' . $e->getMessage());

            // If it's an AJAX request, return JSON error
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Gagal menghapus notifikasi'], 500);
            }

            // For regular web requests, redirect back with error message
            return redirect()->back()->with('error', 'Gagal menghapus notifikasi');
        }
    }
}