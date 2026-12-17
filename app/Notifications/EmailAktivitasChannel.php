<?php

namespace App\Notifications;

use Illuminate\Notifications\ChannelManager;
use Illuminate\Notifications\Notification;

class EmailAktivitasChannel
{
    public function send(
        object $notifiable,
        Notification $notification
    ): void {
        if (
            blank($notifiable->email) ||
            ! $notifiable->hasVerifiedEmail()
        ) {
            return;
        }

        try {
            app(ChannelManager::class)
                ->channel('mail')
                ->send($notifiable, $notification);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}