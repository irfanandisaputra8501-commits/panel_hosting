<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VerificationCodeNotification extends Notification
{
    use Queueable;

    protected $code;

    public function __construct($code)
    {
        $this->code = $code;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('🔐 Kode Keamanan Anda: ' . $this->code)
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Pendaftaran Anda di ' . config('app.name') . ' hampir selesai.')
            ->line('Gunakan kode verifikasi berikut untuk mengonfirmasi akun Anda:')
            ->action($this->code, '#') // This makes it look like a button/prominent
            ->line('Salin kode tersebut dan masukkan pada halaman aktivasi aplikasi.')
            ->line('Demi keamanan, jangan bagikan kode ini kepada siapapun.')
            ->line('Terima kasih telah mempercayai layanan kami!')
            ->salutation('Hormat kami, Tim ' . config('app.name'));
    }
}
