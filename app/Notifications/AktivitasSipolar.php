<?php
namespace App\Notifications;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;
class AktivitasSipolar extends Notification {
    public function __construct(public string $judul, public string $pesan, public string $url) {}
    public function via(object $notifiable): array { return ['database']; }
    public function toDatabase(object $notifiable): array {
        return ['judul'=>$this->judul,'pesan'=>$this->pesan,'url'=>$this->url];
    }
}
