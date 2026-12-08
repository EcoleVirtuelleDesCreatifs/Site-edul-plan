<?php

namespace App\Services;

use App\Models\Paiement;
use Barryvdh\DomPDF\Facade\Pdf;

/** Génération des reçus de paiement au format PDF. */
class RecuService
{
    public function pdf(Paiement $paiement): \Barryvdh\DomPDF\PDF
    {
        $paiement->loadMissing('user', 'plan.enfant.etablissement', 'plan.echeances', 'echeance');
        $logo = 'data:image/png;base64,'.base64_encode((string) @file_get_contents(public_path('assets/img/logo-eduplan.png')));

        return Pdf::loadView('pdf.recu', ['p' => $paiement, 'logo' => $logo])->setPaper('a5', 'portrait');
    }

    public function contenu(Paiement $paiement): string
    {
        return $this->pdf($paiement)->output();
    }

    public function nomFichier(Paiement $paiement): string
    {
        return 'Recu-EDUPLAN-'.$paiement->recu_numero.'.pdf';
    }
}
