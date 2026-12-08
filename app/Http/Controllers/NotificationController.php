<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/** Cloche de notifications : interrogée régulièrement par la page pour afficher les nouvelles alertes. */
class NotificationController extends Controller
{
    public function flux(Request $request)
    {
        $u = $request->user();
        $depuis = $request->query('depuis');
        $nouvelles = $u->unreadNotifications()
            ->when($depuis, fn ($q) => $q->where('created_at', '>', \Carbon\Carbon::createFromTimestamp((int) $depuis)))
            ->latest()->limit(5)->get()
            ->map(fn ($n) => ['id' => $n->id, 'titre' => $n->data['titre'] ?? '', 'texte' => $n->data['texte'] ?? '', 'icone' => $n->data['icone'] ?? 'bi-bell', 'lien' => route('notifications.ouvrir', $n->id)]);

        return response()->json([
            'non_lues' => $u->unreadNotifications()->count(),
            'nouvelles' => $nouvelles,
            'maintenant' => now()->timestamp,
        ]);
    }

    public function toutLire(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return $request->expectsJson() ? response()->json(['ok' => true]) : back();
    }

    public function ouvrir(Request $request, string $id)
    {
        $n = $request->user()->notifications()->findOrFail($id);
        $n->markAsRead();

        return redirect($n->data['lien'] ?? url('/'));
    }
}
