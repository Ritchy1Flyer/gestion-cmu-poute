<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordResetProcessed extends Notification implements ShouldQueue
{
    use Queueable;

    protected $user;
    protected $newPassword;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $user, string $newPassword)
    {
        $this->user = $user;
        $this->newPassword = $newPassword;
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

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Votre mot de passe a été réinitialisé')
            ->greeting('Bonjour ' . $this->user->name . ',')
            ->line('Votre demande de réinitialisation de mot de passe a été traitée.')
            ->line('Voici votre nouveau mot de passe temporaire :')
            ->line('**' . $this->newPassword . '**')
            ->line('Pour des raisons de sécurité, nous vous recommandons de changer ce mot de passe dès votre prochaine connexion.')
            ->action('Se connecter', route('login'))
            ->line('Si vous n\'avez pas demandé cette réinitialisation, veuillez contacter immédiatement un administrateur.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'Votre mot de passe a été réinitialisé',
            'action' => route('login'),
        ];
    }
}
