<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL; // Importez la façade URL

class EmailChangedVerification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct()
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Veuillez vérifier votre nouvelle adresse e-mail')
            ->line('Nous avons remarqué que votre adresse e-mail a été modifiée. Veuillez cliquer sur le bouton ci-dessous pour vérifier votre nouvelle adresse e-mail.')
            ->action('Se connecter', url('/login'))
            ->line('Si vous n\'avez pas effectué ce changement, veuillez ignorer cet e-mail.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
