<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Journal;
use App\Models\User;
use App\Notifications\CodeConnexion;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/** Connexion au back-office : e-mail + mot de passe, puis code de sécurité à 6 chiffres envoyé par e-mail. */
class AdminConnexionController extends Controller
{
    public function create()
    {
        return view('admin.auth.connexion');
    }

    public function store(Request $request, OtpService $otp)
    {
        $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        $email = mb_strtolower(trim($request->input('email')));
        $user = User::equipe()->where('email', $email)->first();

        if (! $user || ! Auth::validate(['email' => $email, 'password' => $request->input('password')])) {
            throw ValidationException::withMessages(['email' => 'Identifiants incorrects.']);
        }
        if ($user->statut !== 'actif') {
            throw ValidationException::withMessages(['email' => 'Ce compte n’est pas actif.']);
        }

        $request->session()->put('admin_2fa', ['id' => $user->id, 'souvenir' => $request->boolean('souvenir'), 'depuis' => now()->timestamp]);
        $this->envoyerCode($user, $otp);

        return redirect()->route('admin.2fa');
    }

    public function code(Request $request)
    {
        $attente = $request->session()->get('admin_2fa');
        if (! $attente) {
            return redirect()->route('admin.login');
        }

        return view('admin.auth.code', ['email' => User::find($attente['id'])?->email]);
    }

    public function verifier(Request $request, OtpService $otp)
    {
        $request->validate(['code' => ['required', 'digits:6']]);
        $attente = $request->session()->get('admin_2fa');
        $user = $attente ? User::find($attente['id']) : null;
        if (! $user || now()->timestamp - $attente['depuis'] > 900) {
            $request->session()->forget('admin_2fa');

            return redirect()->route('admin.login')->withErrors(['email' => 'Session expirée, reconnectez-vous.']);
        }
        if (! $otp->verifier($user->email, 'admin_2fa', $request->input('code'))) {
            throw ValidationException::withMessages(['code' => 'Code incorrect ou expiré.']);
        }

        Auth::login($user, $attente['souvenir']);
        $request->session()->regenerate();
        $request->session()->forget('admin_2fa');
        $request->session()->put('admin_2fa_ok', true);
        $user->forceFill(['last_login_at' => now()])->save();
        Journal::noter('connexion', $user->nom_complet.' s’est connecté·e au back-office', 'bi-box-arrow-in-right text-bleu');

        return redirect()->intended(route('admin.dashboard'));
    }

    public function renvoyer(Request $request, OtpService $otp)
    {
        $attente = $request->session()->get('admin_2fa');
        $user = $attente ? User::find($attente['id']) : null;
        if (! $user) {
            return redirect()->route('admin.login');
        }

        return $this->envoyerCode($user, $otp)
            ? back()->with('succes', 'Nouveau code envoyé.')
            : back()->with('erreur', 'Patientez quelques secondes avant de redemander un code.');
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('info', 'Vous êtes déconnecté·e.');
    }

    private function envoyerCode(User $user, OtpService $otp): bool
    {
        $code = $otp->generer($user->email, 'admin_2fa');
        if (! $code) {
            return false;
        }
        $user->notifyNow(new CodeConnexion($code));
        // en développement (e-mails écrits dans le journal), le code est affiché pour faciliter les tests
        if (config('app.debug') && config('mail.default') === 'log') {
            session()->flash('code_demo', $code);
        }

        return true;
    }
}
