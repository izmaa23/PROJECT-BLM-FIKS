<?php

namespace App\Helpers;

use App\Models\Notification;

class NotificationHelper
{
    /**
     * Buat notifikasi baru.
     *
     * @param int    $userId   ID user penerima
     * @param string $title    Judul singkat
     * @param string $message  Pesan lengkap
     * @param string $type     info|success|warning|danger
     * @param string $link     URL tujuan (opsional)
     * @param string $icon     Nama ikon FontAwesome (opsional)
     */
    public static function send($userId, $title, $message, $type = 'info', $link = null, $icon = null)
    {
        return Notification::create([
            'user_id' => $userId,
            'title'   => $title,
            'message' => $message,
            'type'    => $type,
            'link'    => $link,
            'icon'    => $icon,
        ]);
    }

    /**
     * Kirim notifikasi ke banyak user sekaligus.
     */
    public static function sendMany(array $userIds, $title, $message, $type = 'info', $link = null, $icon = null)
    {
        $data = [];
        $now  = now();

        foreach ($userIds as $uid) {
            $data[] = [
                'user_id'    => $uid,
                'title'      => $title,
                'message'    => $message,
                'type'       => $type,
                'link'       => $link,
                'icon'       => $icon,
                'is_read'    => false,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        return Notification::insert($data);
    }

    /**
     * Kirim notifikasi ke semua user dengan role tertentu.
     */
    public static function sendToRole($role, $title, $message, $type = 'info', $link = null, $icon = null)
    {
        $userIds = \App\Models\User::where('role', $role)->pluck('id')->toArray();
        return self::sendMany($userIds, $title, $message, $type, $link, $icon);
    }
}