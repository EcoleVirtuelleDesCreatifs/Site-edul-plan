<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureParent
{
    public function handle(Request $request, Closure $next): Response
    {
        $u = $request->user();
        if (! $u || ! $u->estParent()) {
            return $u?->estStaff() ? redirect()->route('admin.dashboard') : redirect()->route('login');
        }
        if ($u->statut === 'suspendu') {
            auth()->logout();

            return redirect()->route('login')->withErrors(['identifiant' => 'Votre compte est suspendu. Contactez EDUPLAN.']);
        }

        return $next($request);
    }
}
