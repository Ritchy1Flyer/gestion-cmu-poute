<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewPharmacyRequest extends Notification
{
    use Queueable;

    protected $pharmacyRequest;

    public function __construct($pharmacyRequest)
    {
        $this->pharmacyRequest = $pharmacyRequest;
    }

    public function via($notifiable)
    {
        return ['database']; // Vous pouvez aussi ajouter 'mail' si vous voulez envoyer un email
    }

    public function toArray($notifiable)
    {
        return [
            'request_id' => $this->pharmacyRequest->id,
            'request_number' => $this->pharmacyRequest->request_number,
            'message' => 'Une nouvelle demande de pharmacie a été créée et nécessite votre approbation.'
        ];
    }
}
