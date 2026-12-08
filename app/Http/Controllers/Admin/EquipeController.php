<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Journal;
use App\Models\User;
use App\Notifications\InvitationEquipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EquipeController extends Controller
{
    public function index()
    {
        return view('admin.equipe.index', [
            'membres' => User::equipe()->orderByRaw("statut = 'actif' desc")->orderBy('nom')->get(),
            'roles' => config('eduplan.roles'),
            'permissions' => config('eduplan.permissions'),
        ]);
    }

    public function store(Request $request)
    {
        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);
        $d = $request->validateWithBag('invitation', [
            'prenoms' => ['required', 'string', 'max:120'],
            'nom' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'role' => ['required', Rule::in(User::ROLES_EQUIPE)],
        ]);
        $user = User::create(array_merge($d, ['nom' => mb_strtoupper($d['nom']), 'statut' => 'invite', 'password' => Str::random(40)]));
        $user->notify(new InvitationEquipe(Password::createToken($user), $request->user()->nom_complet));
        Journal::noter('equipe.invitation', $request->user()->nom_complet.' a invité '.$user->nom_complet.' ('.$user->role_libelle.')', 'bi-person-plus text-bleu', $user);

        return back()->with('succes', 'Invitation envoyée à '.$user->email.'.');
    }

    public function update(Request $request, User $user)
    {
        abort_unless($user->estStaff(), 404);
        $d = $request->validate(['role' => ['required', Rule::in(User::ROLES_EQUIPE)], 'statut' => ['required', 'in:actif,invite,suspendu']]);
        if ($user->is($request->user()) && ($d['role'] !== 'admin' || $d['statut'] !== 'actif')) {
            return back()->with('erreur', 'Vous ne pouvez pas retirer vos propres droits d’administration.');
        }
        if ($d['statut'] === 'invite' && $user->statut !== 'invite') {
            $d['statut'] = $user->statut;
        }
        $user->update($d);
        Journal::noter('equipe.modif', $request->user()->nom_complet.' a modifié les droits de '.$user->nom_complet, 'bi-person-gear text-bleu', $user);

        return back()->with('succes', 'Membre mis à jour.');
    }
}
