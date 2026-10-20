<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // ==========================================
    // Halaman daftar semua notifikasi
    // ==========================================
    public function index()
    {
        $userId = session('user_id');
        $notifications = Notification::where('user_id', $userId)
            ->latestFirst()
            ->get();

        return view('notifications.index', compact('notifications'));
    }

    // ==========================================
    // Ambil 10 notifikasi terbaru (untuk dropdown - AJAX)
    // ==========================================
    public function dropdown()
    {
        $userId = session('user_id');

        $notifications = Notification::where('user_id', $userId)
            ->latestFirst()
            ->take(10)
            ->get();

        $unreadCount = Notification::where('user_id', $userId)
            ->unread()
            ->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count'  => $unreadCount,
        ]);
    }

    // ==========================================
    // Tandai satu notifikasi sudah dibaca
    // ==========================================
    public function markRead($id)
    {
        $userId = session('user_id');
        $notif  = Notification::where('user_id', $userId)->findOrFail($id);

        $notif->update(['is_read' => true]);

        // Kalau ada link, arahkan ke link
        if ($notif->link) {
            return redirect($notif->link);
        }

        return back();
    }

    // ==========================================
    // Tandai semua sudah dibaca
    // ==========================================
    public function markAllRead()
    {
        $userId = session('user_id');

        Notification::where('user_id', $userId)
            ->unread()
            ->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi telah dibaca.');
    }
}