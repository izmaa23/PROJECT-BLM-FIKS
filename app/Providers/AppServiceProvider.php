<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Notification;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Share $userAvatarUrl + jumlah notifikasi unread ke semua view
        View::composer('*', function ($view) {
            // Avatar
            $photoUrl = session('user_photo')
                ? asset('storage/' . session('user_photo'))
                : 'https://ui-avatars.com/api/?name=' . urlencode(session('user_name', 'Guest')) . '&background=random';

            // Notif unread count (kalau user login)
            $unreadCount = 0;
            if (session('user_id')) {
                $unreadCount = Notification::where('user_id', session('user_id'))
                    ->where('is_read', false)
                    ->count();
            }

            $view->with('userAvatarUrl', $photoUrl);
            $view->with('unreadNotifCount', $unreadCount);
        });
    }
}