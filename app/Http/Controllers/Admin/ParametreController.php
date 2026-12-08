<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Journal;
use App\Models\Parametre;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ParametreController extends Controller
{
    public function edit()
    {
        return view('admin.parametres', ['p' => Parametre::tous(), 'moyens' => config('eduplan.moyens')]);
    }

    public function update(Request $request)
    {
        $request->merge(['montant_min' => montant_saisi($request->input('montant_min'))]);
        $d = $request->validate([
            'versements_min' => ['required', 'integer', 'between:1,24'],
            'versements_max' => ['required', 'integer', 'between:1,24', 'gte:versements_min'],
            'frais_service_pct' => ['required', 'numeric', 'between:0,30'],
            'montant_min' => ['required', 'integer', 'min:0'],
            'rappel_jours_avant' => ['required', 'integer', 'between:0,30'],
            'relance_jours_apres' => ['required', 'integer', 'between:0,30'],
            'appel_jours_apres' => ['required', 'integer', 'between:0,60'],
            'modele_rappel' => ['required', 'string', 'max:320'],
            'moyens_actifs' => ['array'],
            'moyens_actifs.*' => [Rule::in(array_keys(config('eduplan.moyens')))],
        ]);
        $d['validation_auto_partenaires'] = $request->boolean('validation_auto_partenaires');
        $d['canal_sms'] = $request->boolean('canal_sms');
        $d['canal_whatsapp'] = $request->boolean('canal_whatsapp');
        $d['canal_email'] = $request->boolean('canal_email');
        $d['moyens_actifs'] = array_values($d['moyens_actifs'] ?? []);
        $d['frais_service_pct'] = (float) $d['frais_service_pct'];

        Parametre::ecrire($d);
        Journal::noter('parametres', $request->user()->nom_complet.' a modifié les paramètres', 'bi-sliders text-bleu');

        return back()->with('succes', 'Paramètres enregistrés.');
    }
}
