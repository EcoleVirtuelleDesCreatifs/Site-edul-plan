@extends('layouts.app')
@section('title', 'Reçu '.$p->recu_numero)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2 no-print"><h1 class="h3 mb-0">Reçu {{ $p->recu_numero }}</h1>
  <div class="d-flex gap-2"><a class="btn btn-ghost" href="{{ route('espace.paiements') }}"><i class="bi bi-arrow-left me-1"></i>Paiements</a><a class="btn btn-outline-primary" href="{{ route('espace.recus.pdf', $p->recu_numero) }}" data-sans-transition><i class="bi bi-file-earmark-pdf me-1"></i>PDF</a><button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer me-1"></i>Imprimer</button></div></div>
<div class="recu-papier">@include('famille.partials.recu')</div>
@endsection
