@extends('layouts.app')
@section('title', 'Paiements & reçus')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2"><h1 class="h3 mb-0">Paiements & reçus</h1>
  <form class="filtres"><select class="form-select form-select-sm" name="statut" data-auto-submit style="width:190px"><option value="">Tous les paiements</option>@foreach (\App\Support\Statut::PAIEMENT as $k => $l)<option value="{{ $k }}" @selected(request('statut') === $k)>{{ $l }}</option>@endforeach</select></form></div>
<div class="panneau">@include('famille.partials.table-paiements', ['liste' => $paiements, 'avecStatut' => true])
  <div class="mt-3">{{ $paiements->links() }}</div></div>
@endsection
@section('modals')@include('famille.partials.modal-paiement')@endsection
@push('scripts')<script src="{{ asset('assets/js/paiement.js') }}?v={{ filemtime(public_path('assets/js/paiement.js')) }}" defer></script>@endpush
