<?php

namespace App\Http\Controllers;

use App\Models\MessageContact;
use App\Models\Paiement;
use App\Models\User;
use App\Notifications\Admin\NouveauMessageContact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class PageController extends Controller
{
    /** Questions fréquentes : affichées sur l'accueil et publiées en données structurées (FAQPage). */
    public static function faq(): array
    {
        $min = parametre('versements_min', 2);
        $max = parametre('versements_max', 10);

        return [
            ['Combien de versements puis-je choisir ?', "De $min à $max versements selon le montant et le calendrier de l’établissement."],
            ['Comment payer chaque étape ?', 'Envoyez le montant de l’échéance par Orange Money au '.config('eduplan.moyens.orange_money.numero').' ou par Moov Money au '.config('eduplan.moyens.moov_money.numero').', puis déclarez la référence de la transaction dans votre espace parent. Votre reçu vous est envoyé dès la vérification.'],
            ['Que se passe-t-il si je ne peux pas payer à temps ?', 'Contactez-nous avant l’échéance : nous cherchons ensemble une solution (report, nouveau calendrier).'],
            ['Mon établissement doit-il être partenaire ?', 'Les demandes sont plus rapides avec un établissement partenaire. Sinon, EDUPLAN contacte l’établissement pour vous.'],
            ['Quels documents dois-je fournir ?', 'Une pièce d’identité, un justificatif de domicile, un justificatif de revenus et le certificat d’inscription ou la facture de scolarité.'],
        ];
    }

    public function accueil()
    {
        return view('public.accueil', ['faq' => self::faq()]);
    }

    public function aPropos()
    {
        return view('public.a-propos');
    }

    public function processus()
    {
        return view('public.processus');
    }

    public function eligibilite()
    {
        return view('public.eligibilite');
    }

    public function legal(string $page)
    {
        abort_unless(in_array($page, ['mentions', 'confidentialite', 'cgu'], true), 404);

        return view('legal.'.$page);
    }

    public function contact(Request $request)
    {
        // champ piège anti-robots
        if ($request->filled('site_web')) {
            return $request->expectsJson() ? response()->json(['ok' => true]) : back();
        }
        $d = $request->validate([
            'nom' => ['required', 'string', 'max:120'],
            'telephone' => ['required', 'string', 'regex:/^(\+?226)?[0-9 ]{8,12}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'profil' => ['nullable', 'string', 'max:40'],
            'message' => ['nullable', 'string', 'max:2000'],
        ], [], ['telephone' => 'téléphone']);
        $d['telephone'] = telephone_local($d['telephone']);

        $msg = MessageContact::create($d);
        $equipe = User::equipe()->where('statut', 'actif')->get()->filter->peut('messages.voir');
        Notification::send($equipe, new NouveauMessageContact($msg));
        if (config('eduplan.contact.alertes')) {
            Notification::route('mail', config('eduplan.contact.alertes'))->notify(new NouveauMessageContact($msg));
        }

        $texte = 'Merci ! Un conseiller vous rappelle sous 24 h ouvrées.';

        return $request->expectsJson() ? response()->json(['ok' => true, 'message' => $texte]) : back()->with('succes', $texte);
    }

    public function sitemap()
    {
        $maj = now()->startOfMonth()->toAtomString();
        $pages = [
            [route('home'), '1.0', 'weekly'],
            [route('a-propos'), '0.8', 'monthly'],
            [route('processus'), '0.8', 'monthly'],
            [route('eligibilite'), '0.9', 'monthly'],
            [route('demande.create'), '0.9', 'monthly'],
            [route('register'), '0.7', 'yearly'],
            [route('login'), '0.4', 'yearly'],
            [route('legal.mentions'), '0.2', 'yearly'],
            [route('legal.confidentialite'), '0.2', 'yearly'],
            [route('legal.cgu'), '0.2', 'yearly'],
        ];

        return response()->view('seo.sitemap', compact('pages', 'maj'))->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots()
    {
        $lignes = app()->environment('production')
            ? ['User-agent: *', 'Allow: /', 'Disallow: /espace', 'Disallow: /admin', 'Disallow: /notifications', 'Disallow: /paiement', 'Disallow: /recu', '', 'Sitemap: '.route('sitemap')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lignes)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function verifierRecu(Request $request, string $numero)
    {
        $p = Paiement::with('user', 'plan.enfant')->where('recu_numero', $numero)->where('statut', 'reussi')->first();
        $valide = $p && hash_equals($p->empreinte(), (string) $request->query('c'));

        return view('public.verification-recu', ['p' => $valide ? $p : null, 'numero' => $numero]);
    }
}
