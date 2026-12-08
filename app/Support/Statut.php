<?php

namespace App\Support;

/** Libellés lisibles des statuts stockés en base. */
class Statut
{
    public const DEMANDE = [
        'en_etude' => 'En étude',
        'incomplete' => 'Incomplète',
        'validee' => 'Validée',
        'refusee' => 'Refusée',
        'annulee' => 'Annulée',
    ];

    public const DOCUMENT = [
        'en_attente' => 'En attente',
        'valide' => 'Validé',
        'refuse' => 'Refusé',
        'a_renouveler' => 'À renouveler',
    ];

    public const PAIEMENT = [
        'en_attente' => 'En attente',
        'reussi' => 'Réussi',
        'echoue' => 'Échoué',
    ];

    public const PLAN = [
        'actif' => 'Actif',
        'solde' => 'Soldé',
        'suspendu' => 'Suspendu',
    ];

    public const ETABLISSEMENT = [
        'partenaire' => 'Partenaire',
        'en_discussion' => 'En discussion',
        'prospect' => 'Prospect',
    ];

    public const UTILISATEUR = [
        'actif' => 'Actif',
        'invite' => 'Invité',
        'suspendu' => 'Suspendu',
    ];

    public const MESSAGE = [
        'nouveau' => 'Nouveau',
        'traite' => 'Traité',
    ];

    public static function libelle(array $table, ?string $code): string
    {
        return $table[$code] ?? (string) $code;
    }
}
