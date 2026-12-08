<?php

namespace App\Notifications;

class InvitationEquipe extends NotificationEduplan
{
    protected bool $essentiel = true;

    public function __construct(public string $token, public string $invitePar) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $n)
    {
        return $this->courriel($n, 'Invitation au back-office EDUPLAN', [
            'intro' => [$this->invitePar.' vous invite à rejoindre l’équipe EDUPLAN avec le rôle « '.$n->role_libelle.' ».'],
            'bouton' => ['Activer mon accès', route('password.reset', ['token' => $this->token, 'email' => $n->email])],
            'fin' => ['Choisissez votre mot de passe, puis connectez-vous sur '.route('admin.login').'. Un code de sécurité vous sera envoyé par e-mail à chaque connexion.'],
        ]);
    }
}
