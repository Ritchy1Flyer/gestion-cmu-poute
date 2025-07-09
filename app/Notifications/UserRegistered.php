<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\User;

class UserRegistered extends Notification implements ShouldQueue
{
    use Queueable;

    protected $user;
    protected $password;

    public function __construct(User $user, $password)
    {
        $this->user = $user;
        $this->password = $password;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Bienvenue - Vos identifiants de connexion')
            ->greeting('Bonjour ' . $this->user->name . ',')
            ->line('Votre compte a été créé avec succès.')
            ->line('Voici vos identifiants de connexion :')
            ->line('**Email :** ' . $this->user->email)
            ->line('**Mot de passe :** ' . $this->password)
            ->action('Se connecter', url('/login'))
            ->line('Nous vous recommandons de changer votre mot de passe lors de votre première connexion.')
            ->salutation('Cordialement, L\'équipe ' . config('app.name'));
    }
}
