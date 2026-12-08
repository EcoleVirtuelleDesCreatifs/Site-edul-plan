<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        $u = $request->user();
        if (! $u || ! $u->estStaff()) {
            return redirect()->route('admin.login');
        }
        if ($u->statut !== 'actif') {
            auth()->logout();

            return redirect()->route('admin.login')->withErrors(['email' => 'Accès désactivé.']);
        }
        // la double authentification doit avoir été validée pour cette session
        if (! $request->session()->get('admin_2fa_ok')) {
            // reconnexion par le cookie « rester connecté » : la double authentification a déjà été faite sur cet appareil
            if (auth()->viaRemember()) {
                $request->session()->put('admin_2fa_ok', true);
            } else {
                auth()->logout();

                return redirect()->route('admin.login');
            }
        }

        return $next($request);
    }
}
