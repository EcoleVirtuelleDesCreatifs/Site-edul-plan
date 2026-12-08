<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Enfant;
use App\Models\Etablissement;
use App\Models\Journal;
use App\Models\User;
use App\Notifications\BienvenueParent;
use App\Services\OtpService;
use App\Services\Sms\SmsSender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class InscriptionController extends Controller
{
    public function create()
    {
        return view('auth.inscription', ['etablissements' => Etablissement::orderBy('nom')->pluck('nom')]);
    }

    /** Étape « Coordonnées » : envoi du code de vérification par SMS. */
    public function envoyerCode(Request $request, OtpService $otp, SmsSender $sms)
    {
        $tel = telephone_local($request->input('telephone'));
        $request->merge(['telephone' => $tel]);
        $request->validate([
            'telephone' => ['required', 'regex:/^[0567][0-9]{7}$/', Rule::unique('users', 'telephone')],
        ], ['telephone.regex' => 'Numéro burkinabè à 8 chiffres (ex. 70 12 34 56).', 'telephone.unique' => 'Ce numéro est déjà associé à un compte. Connectez-vous.']);

        $code = $otp->generer($tel, 'telephone');
        if (! $code) {
            return response()->json(['ok' => false, 'message' => 'Patientez quelques secondes avant de demander un nouveau code.'], 429);
        }
        $sms->envoyer($tel, "EDUPLAN : votre code de verification est $code. Il expire dans 10 minutes. Ne le partagez pas.");

        $reponse = ['ok' => true, 'message' => 'Code envoyé par SMS au '.telephone_affiche($tel).'.'];
        // en développement (SMS écrits dans le journal), le code est renvoyé pour faciliter les tests
        if (config('app.debug') && config('services.sms.driver') === 'log') {
            $reponse['code_demo'] = $code;
        }

        return response()->json($reponse);
    }

    public function verifierCode(Request $request, OtpService $otp)
    {
        $tel = telephone_local($request->input('telephone'));
        $request->validate(['code' => ['required', 'digits:6']]);
        if (! $otp->verifier($tel, 'telephone', $request->input('code'))) {
            return response()->json(['ok' => false, 'message' => 'Code incorrect ou expiré.'], 422);
        }
        $request->session()->put('telephone_verifie', $tel);

        return response()->json(['ok' => true, 'message' => 'Numéro vérifié.']);
    }

    public function store(Request $request)
    {
        $request->merge(['telephone' => telephone_local($request->input('telephone')), 'email' => mb_strtolower(trim((string) $request->input('email')))]);

        $d = $request->validate([
            'civilite' => ['required', 'in:M.,Mme'],
            'nom' => ['required', 'string', 'max:80'],
            'prenoms' => ['required', 'string', 'max:120'],
            'date_naissance' => ['required', 'date', 'before_or_equal:'.now()->subYears(18)->toDateString()],
            'nationalite' => ['required', 'string', 'max:40'],
            'type_piece' => ['required', Rule::in(config('eduplan.pieces'))],
            'numero_piece' => ['required', 'string', 'min:6', 'max:40'],
            'expiration_piece' => ['required', 'date', 'after_or_equal:today'],
            'profession' => ['required', 'string', 'max:120'],
            'telephone' => ['required', 'regex:/^[0567][0-9]{7}$/', Rule::unique('users', 'telephone')],
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'commune' => ['required', 'string', 'max:60'],
            'adresse' => ['required', 'string', 'max:200'],
            'employeur' => ['nullable', 'string', 'max:150'],
            'revenus' => ['nullable', 'string', 'max:60'],
            'enfants' => ['required', 'array', 'min:1', 'max:10'],
            'enfants.*.nom' => ['required', 'string', 'max:80'],
            'enfants.*.prenoms' => ['required', 'string', 'max:120'],
            'enfants.*.date_naissance' => ['required', 'date', 'before:today'],
            'enfants.*.sexe' => ['required', 'in:Fille,Garçon'],
            'enfants.*.classe' => ['required', 'string', 'max:40'],
            'enfants.*.etablissement' => ['required', 'string', 'max:150'],
            'enfants.*.lien' => ['nullable', 'string', 'max:40'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
            'pin' => ['required', 'digits:4'],
            'code_parrain' => ['nullable', 'string', 'max:20'],
            'cgu' => ['accepted'],
            'rgpd' => ['accepted'],
        ], [
            'date_naissance.before_or_equal' => 'Vous devez avoir au moins 18 ans.',
            'expiration_piece.after_or_equal' => 'La pièce doit être en cours de validité.',
            'telephone.unique' => 'Ce numéro est déjà associé à un compte.',
            'telephone.regex' => 'Numéro burkinabè à 8 chiffres (ex. 70 12 34 56).',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
        ]);

        if ($request->session()->get('telephone_verifie') !== $d['telephone']) {
            return response()->json(['message' => 'Vérifiez votre numéro de téléphone.', 'errors' => ['telephone' => ['Vérifiez d’abord votre numéro (bouton « Vérifier »).']]], 422);
        }

        $user = DB::transaction(function () use ($d, $request) {
            $user = User::create([
                'role' => 'parent',
                'civilite' => $d['civilite'],
                'nom' => mb_strtoupper($d['nom']),
                'prenoms' => $d['prenoms'],
                'email' => $d['email'],
                'telephone' => $d['telephone'],
                'whatsapp' => $d['whatsapp'] ? telephone_local($d['whatsapp']) : null,
                'date_naissance' => $d['date_naissance'],
                'nationalite' => $d['nationalite'],
                'type_piece' => $d['type_piece'],
                'numero_piece' => mb_strtoupper($d['numero_piece']),
                'expiration_piece' => $d['expiration_piece'],
                'profession' => $d['profession'],
                'commune' => $d['commune'],
                'adresse' => $d['adresse'],
                'employeur' => $d['employeur'] ?? null,
                'revenus' => $d['revenus'] ?? null,
                'notif_sms' => $request->boolean('notif_sms'),
                'notif_whatsapp' => $request->boolean('notif_whatsapp'),
                'notif_email' => $request->boolean('notif_email'),
                'newsletter' => $request->boolean('newsletter'),
                'pin' => Hash::make($d['pin']),
                'code_parrain' => $d['code_parrain'] ? mb_strtoupper($d['code_parrain']) : null,
                'telephone_verified_at' => now(),
                'password' => $d['password'],
                'statut' => 'actif',
            ]);
            foreach (array_values($d['enfants']) as $i => $e) {
                $etab = Etablissement::trouver($e['etablissement']);
                $user->enfants()->create([
                    'nom' => mb_strtoupper($e['nom']),
                    'prenoms' => $e['prenoms'],
                    'date_naissance' => $e['date_naissance'],
                    'sexe' => $e['sexe'],
                    'classe' => $e['classe'],
                    'lien' => $e['lien'] ?? null,
                    'etablissement_id' => $etab?->id,
                    'etablissement_nom' => $etab?->nom ?? $e['etablissement'],
                    'couleur' => Enfant::couleurPour($i),
                ]);
            }

            return $user;
        });

        $request->session()->forget('telephone_verifie');
        Auth::login($user);
        $request->session()->regenerate();
        Journal::noter('compte.cree', 'Nouveau compte parent · '.$user->nom_complet, 'bi-person-plus text-vert', $user);
        $user->notify(new BienvenueParent);

        return response()->json(['ok' => true, 'prenom' => $user->prenom, 'redirection' => $request->session()->pull('url.intended', route('demande.create'))]);
    }
}
