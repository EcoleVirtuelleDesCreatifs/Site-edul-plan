<?php

use App\Models\Parametre;
use Carbon\Carbon;
use Illuminate\Support\HtmlString;

if (! function_exists('fcfa')) {
    /** 300000 => « 300 000 F CFA » (espace fine insécable). */
    function fcfa(int|float|null $montant, bool $suffixe = true): string
    {
        $txt = number_format((float) round($montant ?? 0), 0, ',', "\u{202F}");

        return $suffixe ? $txt."\u{00A0}F\u{00A0}CFA" : $txt;
    }
}

if (! function_exists('parametre')) {
    function parametre(string $cle, mixed $defaut = null): mixed
    {
        return Parametre::lire($cle, $defaut);
    }
}

if (! function_exists('date_fr')) {
    /** Dates en français : court = 05/11/2026, long = 5 novembre 2026, mois = nov. 2026 */
    function date_fr(mixed $date, string $format = 'long'): string
    {
        if (! $date) {
            return '—';
        }
        $d = $date instanceof Carbon ? $date : Carbon::parse($date);
        $d = $d->copy()->locale('fr');

        return match ($format) {
            'court' => $d->format('d/m/Y'),
            'heure' => $d->format('d/m/Y H:i'),
            'mois' => $d->translatedFormat('M Y'),
            'jour' => $d->translatedFormat('j M'),
            default => $d->translatedFormat('j F Y'),
        };
    }
}

if (! function_exists('initiales')) {
    function initiales(?string $nom): string
    {
        $parts = array_values(array_filter(preg_split('/[\s\-’\']+/u', (string) $nom)));
        $ini = '';
        foreach (array_slice($parts, 0, 2) as $p) {
            $ini .= mb_strtoupper(mb_substr($p, 0, 1));
        }

        return $ini ?: '?';
    }
}

if (! function_exists('badge')) {
    /** Pastille de statut aux couleurs de la charte (reprend EP.badge de la maquette). */
    function badge(string $libelle): HtmlString
    {
        $classes = [
            'Validée' => '', 'Réussi' => '', 'À jour' => '', 'Validé' => '', 'Actif' => '', 'Partenaire' => '', 'Payée' => '', 'Soldé' => '', 'Traité' => '',
            'En étude' => 'bleu', 'En attente' => 'bleu', 'En discussion' => 'bleu', 'Prochaine' => 'bleu', 'Nouveau' => 'bleu', 'En vérification' => 'bleu',
            'Invité' => 'gris', 'Prospect' => 'gris', 'À venir' => 'gris', 'Annulée' => 'gris',
            'Incomplète' => 'orange', 'À renouveler' => 'orange', 'Suspendu' => 'orange',
            'Refusée' => 'rouge', 'Refusé' => 'rouge', 'Échoué' => 'rouge', 'En retard' => 'rouge',
        ];
        $c = $classes[$libelle] ?? 'gris';

        return new HtmlString('<span class="pill '.$c.'">'.e($libelle).'</span>');
    }
}

if (! function_exists('telephone_local')) {
    /** Normalise un numéro burkinabè : « +226 70 00 00 00 » => « 70000000 » (8 chiffres). */
    function telephone_local(?string $tel): string
    {
        $n = preg_replace('/\D/', '', (string) $tel);
        if (str_starts_with($n, '00226') && strlen($n) === 13) {
            $n = substr($n, 5);
        } elseif (str_starts_with($n, '226') && strlen($n) === 11) {
            $n = substr($n, 3);
        }

        return $n;
    }
}

if (! function_exists('telephone_affiche')) {
    function telephone_affiche(?string $tel): string
    {
        $n = telephone_local($tel);

        return $n ? '+226 '.trim(chunk_split($n, 2, ' ')) : '—';
    }
}

if (! function_exists('telephone_valide')) {
    /** Mobile burkinabè : 8 chiffres commençant par 0, 5, 6 ou 7. */
    function telephone_valide(?string $tel): bool
    {
        return (bool) preg_match('/^[0567][0-9]{7}$/', telephone_local($tel));
    }
}

if (! function_exists('montant_saisi')) {
    /** « 300 000 » => 300000 */
    function montant_saisi(mixed $valeur): int
    {
        return (int) preg_replace('/\D/', '', (string) $valeur);
    }
}
