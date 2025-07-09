<?php

namespace App\Notifications;

use App\Models\PasswordResetRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminPasswordResetRequest extends Notification implements ShouldQueue
{
    use Queueable;

    protected $resetRequest;

    /**
     * Create a new notification instance.
     */
    public function __construct(PasswordResetRequest $resetRequest)
    {
        $this->resetRequest = $resetRequest;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nouvelle demande de réinitialisation de mot de passe')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Une demande de réinitialisation de mot de passe a été effectuée.')
            ->line('Utilisateur : ' . $this->resetRequest->user->name)
            ->line('Email : ' . $this->resetRequest->email)
            ->line('Date de la demande : ' . $this->resetRequest->requested_at->format('d/m/Y H:i'))
            ->action('Gérer la demande', route('admin.password-requests.index'))
            ->line('Merci de traiter cette demande dans les plus brefs délais.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'id' => $this->resetRequest->id,
            'type' => 'password_reset_request',
            'message' => 'Nouvelle demande de réinitialisation de mot de passe de ' . $this->resetRequest->user->name,
            'user_id' => $this->resetRequest->user_id,
            'user_name' => $this->resetRequest->user->name,
            'user_email' => $this->resetRequest->email,
            'requested_at' => $this->resetRequest->requested_at->format('d/m/Y H:i'),
            'url' => route('admin.password-requests.index'),
        ];
    }
}
