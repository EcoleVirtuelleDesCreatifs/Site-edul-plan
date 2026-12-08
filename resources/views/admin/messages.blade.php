@extends('layouts.app')
@section('title', 'Demandes de rappel')
@section('content')
<div class="panneau-titre mb-4"><h1 class="h3 mb-0">Demandes de rappel</h1>
  <form class="filtres"><select class="form-select form-select-sm" name="statut" data-auto-submit style="width:170px"><option value="">Tous</option>@foreach (\App\Support\Statut::MESSAGE as $k => $l)<option value="{{ $k }}" @selected(request('statut') === $k)>{{ $l }}</option>@endforeach</select></form></div>
<div class="panneau">
  @forelse ($messages as $m)
    <div class="d-flex flex-wrap gap-3 py-3 border-bottom align-items-start">
      <span class="avatar sm {{ $m->statut === 'nouveau' ? '' : 'bleu' }}">{{ initiales($m->nom) }}</span>
      <div class="flex-grow-1" style="min-width:220px"><div class="fw-bold text-bleu">{{ $m->nom }} <span class="small text-gris fw-semibold">· {{ $m->profil }}</span></div>
        <div class="small"><a href="tel:+225{{ $m->telephone }}">{{ telephone_affiche($m->telephone) }}</a>@if($m->email) · <a href="mailto:{{ $m->email }}">{{ $m->email }}</a>@endif · {{ $m->created_at->locale('fr')->diffForHumans() }}</div>
        @if ($m->message)<p class="mb-0 mt-1">{{ $m->message }}</p>@endif</div>
      <div class="d-flex gap-2 align-items-center">{{ badge($m->statut_libelle) }}<a class="btn btn-sm btn-ghost" href="https://wa.me/225{{ $m->telephone }}" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i></a>
        <form method="POST" action="{{ route('admin.messages.traiter', $m) }}">@csrf @method('PUT')<button class="btn btn-sm {{ $m->statut === 'nouveau' ? 'btn-success' : 'btn-ghost' }}">{{ $m->statut === 'nouveau' ? 'Marquer traité' : 'Rouvrir' }}</button></form></div>
    </div>
  @empty
    @include('partials.vide', ['icone' => 'bi-telephone-inbound', 'texte' => 'Aucune demande de rappel.'])
  @endforelse
  <div class="mt-3">{{ $messages->links() }}</div>
</div>
@endsection
