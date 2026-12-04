<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

/** Satu kelas notifikasi umum; isi dan jenisnya ditentukan saat dibuat. Disimpan di tabel notifications. */
class ActivityNotification extends Notification
{
    public function __construct(
        public string $event,
        public string $title,
        public string $message,
        public array $data = []
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'event' => $this->event,
            'title' => $this->title,
            'message' => $this->message,
            'data' => $this->data,
        ];
    }
}
