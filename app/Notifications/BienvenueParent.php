<?php

namespace App\Notifications;

class BienvenueParent extends NotificationEduplan
{
    protected bool $essentiel = true;

    public function toMail(object $n)
    {
        return $this->courriel($n, 'Bienvenue sur EDUPLAN', [
            'intro' => [
                'Votre compte parent est créé. Vous pouvez dès maintenant faire votre première demande de plan de paiement.',
                'Depuis votre espace, vous suivrez les échéances de tous vos enfants, paierez par mobile money et retrouverez vos reçus.',
            ],
            'lignes' => [['Identifiant', $n->email], ['Téléphone vérifié', telephone_affiche($n->telephone)], ['Enfants enregistrés', (string) $n->enfants()->count()]],
            'bouton' => ['Faire ma première demande', route('demande.create')],
            'fin' => ['Gardez votre code PIN secret : il vous sera demandé pour confirmer chaque paiement.'],
        ]);
    }

    public function toArray(object $n): array
    {
        return ['titre' => 'Bienvenue sur EDUPLAN', 'texte' => 'Votre compte est prêt. Faites votre première demande.', 'icone' => 'bi-stars', 'lien' => route('demande.create')];
    }
}
