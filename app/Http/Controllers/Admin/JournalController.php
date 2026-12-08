<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Journal;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.journal', [
            'entrees' => Journal::with('user')
                ->when($request->query('q'), fn ($q, $t) => $q->where('description', 'like', '%'.$t.'%'))
                ->latest()->paginate(40)->withQueryString(),
        ]);
    }
}
