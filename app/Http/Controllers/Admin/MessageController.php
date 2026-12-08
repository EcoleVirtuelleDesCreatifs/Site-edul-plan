<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MessageContact;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.messages', [
            'messages' => MessageContact::when($request->query('statut'), fn ($q, $s) => $q->where('statut', $s))->latest()->paginate(25)->withQueryString(),
        ]);
    }

    public function traiter(Request $request, MessageContact $message)
    {
        $message->update(['statut' => $message->statut === 'traite' ? 'nouveau' : 'traite', 'traite_par' => $request->user()->id]);

        return back()->with('succes', 'Message marqué « '.$message->statut_libelle.' ».');
    }
}
