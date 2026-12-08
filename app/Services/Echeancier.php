<?php

namespace App\Services;

use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * Calcul d'un échéancier : le montant est réparti en n versements arrondis à 100 F,
 * le dernier versement absorbe l'écart (même règle que le simulateur de la maquette).
 */
class Echeancier
{
    /** @return array<int, array{numero:int, date:Carbon, montant:int}> */
    public static function calculer(int $montant, int $nombre, CarbonInterface $debut, int $pasMois = 1, int $frais = 0): array
    {
        $nombre = max(1, $nombre);
        $total = $montant + $frais;
        $base = (int) (floor($total / $nombre / 100) * 100);
        $lignes = [];
        for ($i = 0; $i < $nombre; $i++) {
            $lignes[] = [
                'numero' => $i + 1,
                'date' => Carbon::parse($debut)->addMonthsNoOverflow($i * $pasMois),
                'montant' => $i === $nombre - 1 ? $total - $base * ($nombre - 1) : $base,
            ];
        }

        return $lignes;
    }

    /** Frais de service selon le paramètre en pourcentage. */
    public static function fraisService(int $montant): int
    {
        $pct = (float) parametre('frais_service_pct', 0);

        return (int) round($montant * $pct / 100);
    }
}
