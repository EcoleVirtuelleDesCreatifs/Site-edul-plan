<?php

namespace App\Notifications;

class ReinitialisationMotDePasse extends NotificationEduplan
{
    protected bool $essentiel = true;

    public function __construct(public string $token) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $n)
    {
        $url = route('password.reset', ['token' => $this->token, 'email' => $n->getEmailForPasswordReset()]);

        return $this->courriel($n, 'Réinitialisation de votre mot de passe', [
            'intro' => ['Vous avez demandé à réinitialiser le mot de passe de votre compte EDUPLAN.'],
            'bouton' => ['Choisir un nouveau mot de passe', $url],
            'fin' => ['Ce lien est valable 60 minutes.', 'Si vous n’êtes pas à l’origine de cette demande, ignorez cet e-mail : votre mot de passe reste inchangé.'],
        ]);
    }
}
