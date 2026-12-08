<?php

namespace App\Http\Controllers\Famille;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        return view('famille.profil', ['u' => $request->user()]);
    }

    public function update(Request $request)
    {
        $u = $request->user();
        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);
        $d = $request->validate([
            'prenoms' => ['required', 'string', 'max:120'],
            'nom' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($u->id)],
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'commune' => ['required', 'string', 'max:60'],
            'adresse' => ['required', 'string', 'max:200'],
            'profession' => ['required', 'string', 'max:120'],
            'employeur' => ['nullable', 'string', 'max:150'],
        ]);
        $d['nom'] = mb_strtoupper($d['nom']);
        $d['whatsapp'] = $d['whatsapp'] ? telephone_local($d['whatsapp']) : null;
        $u->update($d);

        return back()->with('succes', 'Profil mis à jour.');
    }

    public function motDePasse(Request $request)
    {
        $request->validateWithBag('mdp', [
            'actuel' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ], [], ['actuel' => 'mot de passe actuel']);
        $request->user()->update(['password' => $request->input('password')]);

        return back()->with('succes', 'Mot de passe modifié.');
    }

    public function pin(Request $request)
    {
        $request->validateWithBag('pin', [
            'actuel' => ['required', 'current_password'],
            'pin' => ['required', 'digits:4', 'confirmed'],
        ], [], ['actuel' => 'mot de passe', 'pin' => 'code PIN']);
        $request->user()->update(['pin' => Hash::make($request->input('pin'))]);

        return back()->with('succes', 'Code PIN modifié.');
    }

    public function notifications(Request $request)
    {
        $request->user()->update([
            'notif_rappel' => $request->boolean('notif_rappel'),
            'notif_sms' => $request->boolean('notif_sms'),
            'notif_email' => $request->boolean('notif_email'),
            'notif_whatsapp' => $request->boolean('notif_whatsapp'),
            'newsletter' => $request->boolean('newsletter'),
        ]);

        return $request->expectsJson() ? response()->json(['ok' => true, 'message' => 'Préférences enregistrées.']) : back()->with('succes', 'Préférences enregistrées.');
    }
}
