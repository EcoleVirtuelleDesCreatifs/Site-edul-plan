<?php

namespace App\Notifications\Admin;

use App\Models\MessageContact;
use App\Notifications\NotificationEduplan;

class NouveauMessageContact extends NotificationEduplan
{
    public function __construct(public MessageContact $message) {}

    public function via(object $notifiable): array
    {
        // l'adresse d'alerte (route anonyme) ne reçoit que l'e-mail
        return $notifiable instanceof \Illuminate\Notifications\AnonymousNotifiable ? ['mail'] : parent::via($notifiable);
    }

    public function toMail(object $n)
    {
        $m = $this->message;

        return $this->courriel($n, 'Nouvelle demande de rappel · '.$m->nom, [
            'intro' => ['Un visiteur souhaite être rappelé par un conseiller.'],
            'lignes' => [['Nom', $m->nom], ['Téléphone', telephone_affiche($m->telephone)], ['E-mail', $m->email ?: '—'], ['Profil', $m->profil ?: '—']],
            'alerte' => $m->message ?: null,
            'bouton' => ['Ouvrir les messages', route('admin.messages.index')],
        ]);
    }

    public function toArray(object $n): array
    {
        return ['titre' => 'Demande de rappel', 'texte' => $this->message->nom.' · '.$this->message->profil, 'icone' => 'bi-telephone-inbound', 'lien' => route('admin.messages.index')];
    }
}
