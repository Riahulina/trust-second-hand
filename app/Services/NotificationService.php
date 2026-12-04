<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\ActivityNotification;

class NotificationService
{
    /** Gagal mengirim notifikasi tidak boleh menggagalkan proses bisnis utamanya. */
    public static function notify(?User $user, string $event, string $title, string $message, array $data = []): void
    {
        if (! $user) {
            return;
        }

        try {
            $user->notify(new ActivityNotification($event, $title, $message, $data));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public static function notifyAdmins(string $event, string $title, string $message, array $data = []): void
    {
        User::where('role', User::ROLE_ADMIN)->where('is_active', true)->get()
            ->each(fn (User $admin) => self::notify($admin, $event, $title, $message, $data));
    }
}
