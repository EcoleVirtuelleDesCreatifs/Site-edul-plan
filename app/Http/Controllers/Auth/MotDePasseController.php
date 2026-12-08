<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as RegleMdp;

class MotDePasseController extends Controller
{
    public function demande()
    {
        return view('auth.mot-de-passe-oublie');
    }

    /** Accepte un e-mail ou un numéro de téléphone ; le lien part par e-mail. */
    public function envoyer(Request $request)
    {
        $request->validate(['identifiant' => ['required', 'string', 'max:150']]);
        $id = trim($request->input('identifiant'));
        $user = str_contains($id, '@') ? User::where('email', mb_strtolower($id))->first() : User::where('telephone', telephone_local($id))->first();

        if ($user) {
            Password::sendResetLink(['email' => $user->email]);
        }
        // même réponse dans tous les cas : on ne révèle pas si un compte existe
        $texte = 'Si un compte correspond, un lien de réinitialisation vient d’être envoyé à l’adresse e-mail associée.';

        return $request->expectsJson() ? response()->json(['ok' => true, 'message' => $texte]) : back()->with('succes', $texte);
    }

    public function formulaire(Request $request, string $token)
    {
        return view('auth.reinitialiser', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function enregistrer(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', RegleMdp::min(8)->mixedCase()->numbers()],
        ]);

        $staff = false;
        $statut = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'), function (User $user, string $password) use (&$staff) {
            $user->forceFill([
                'password' => $password,
                'remember_token' => Str::random(60),
                'statut' => $user->statut === 'invite' ? 'actif' : $user->statut,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();
            $staff = $user->estStaff();
            event(new PasswordReset($user));
        });

        if ($statut !== Password::PASSWORD_RESET) {
            return back()->withInput($request->only('email'))->withErrors(['email' => __($statut)]);
        }

        return redirect()->route($staff ? 'admin.login' : 'login')->with('succes', 'Mot de passe enregistré. Vous pouvez vous connecter.');
    }
}
