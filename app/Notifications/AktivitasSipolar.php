<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class AktivitasSipolar extends Notification
{
    public function __construct(
        public string $judul,
        public string $pesan,
        public string $url
    ) {}

    public function via(object $notifiable): array
    {
        $channels = ['database'];

        if (
            filled($notifiable->email) &&
            $notifiable->hasVerifiedEmail()
        ) {
            $channels[] = EmailAktivitasChannel::class;
        }

        return $channels;
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'judul' => $this->judul,
            'pesan' => $this->pesan,
            'url' => $this->url,
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('SIPOLAR - ' . $this->judul)
            ->greeting('Halo!')
            ->line($this->judul)
            ->line('Terdapat aktivitas baru yang berkaitan dengan akun SIPOLAR Anda.')
            ->line('Silakan masuk ke SIPOLAR untuk melihat informasi selengkapnya.')
            ->action('Buka SIPOLAR', route('notifikasi.index'))
            ->line('Email ini dikirim secara otomatis oleh sistem SIPOLAR.')
            ->salutation('Salam, SIPOLAR');
    }
}