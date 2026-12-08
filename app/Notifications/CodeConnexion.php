<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Code de double authentification du back-office (envoyé immédiatement, jamais mis en file d'attente). */
class CodeConnexion extends Notification
{
    use Queueable;

    public function __construct(public string $code) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $n): MailMessage
    {
        return (new MailMessage)->subject('Votre code de connexion · EDUPLAN')
            ->view(['emails.notification', 'emails.notification-texte'], [
                'prenom' => $n->prenom, 'titre' => 'Code de connexion au back-office',
                'intro' => ['Voici votre code de sécurité, valable 10 minutes :'],
                'code' => $this->code, 'lignes' => [], 'echeancier' => [], 'bouton' => null, 'alerte' => null,
                'fin' => ['Si vous n’êtes pas à l’origine de cette connexion, changez votre mot de passe et prévenez l’administrateur.'],
            ]);
    }
}
