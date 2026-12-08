<?php

namespace App\Notifications;

use App\Models\Demande;

class DemandeRefusee extends NotificationEduplan
{
    protected bool $essentiel = true;
    protected bool $avecSms = true;

    public function __construct(public Demande $demande) {}

    public function toMail(object $n)
    {
        return $this->courriel($n, 'Réponse à votre demande '.$this->demande->reference, [
            'intro' => ['Après étude, nous ne pouvons pas donner une suite favorable à votre demande pour le moment.'],
            'alerte' => $this->demande->message_famille ? 'Motif : '.$this->demande->message_famille : null,
            'fin' => ['Votre situation peut évoluer : n’hésitez pas à nous contacter au '.config('eduplan.contact.telephone').' pour en parler avec un conseiller.'],
            'bouton' => ['Parler à un conseiller', route('home').'#contact'],
        ]);
    }

    public function toSms(object $n): string
    {
        return 'EDUPLAN : votre demande '.$this->demande->reference.' n a pas pu etre acceptee. Details dans votre espace ou au '.config('eduplan.contact.telephone').'.';
    }

    public function toArray(object $n): array
    {
        return ['titre' => 'Demande refusée', 'texte' => $this->demande->reference, 'icone' => 'bi-x-circle', 'lien' => route('espace.demandes.show', $this->demande)];
    }
}
