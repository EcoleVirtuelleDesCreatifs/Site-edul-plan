<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ConnexionController extends Controller
{
    public function create()
    {
        return view('auth.connexion');
    }

    public function store(Request $request)
    {
        $request->validate([
            'mode' => ['required', 'in:telephone,email'],
            'identifiant' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string'],
        ], [], ['identifiant' => $request->input('mode') === 'email' ? 'adresse e-mail' : 'numéro de téléphone']);

        $champ = $request->input('mode');
        $valeur = $champ === 'telephone' ? telephone_local($request->input('identifiant')) : mb_strtolower(trim($request->input('identifiant')));

        $user = User::where($champ, $valeur)->first();
        if ($user?->estStaff()) {
            throw ValidationException::withMessages(['identifiant' => 'Les membres de l’équipe se connectent depuis l’espace Administration.']);
        }

        if (! Auth::attempt([$champ => $valeur, 'password' => $request->input('password'), 'role' => 'parent'], $request->boolean('souvenir'))) {
            throw ValidationException::withMessages(['identifiant' => 'Identifiant ou mot de passe incorrect.']);
        }

        $request->session()->regenerate();
        Auth::user()->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended(route('espace.dashboard'))->with('succes', 'Bon retour, '.Auth::user()->prenom.' !');
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('info', 'Vous êtes déconnecté. À bientôt !');
    }
}
