@extends('layouts.app')
@section('title', 'Demandes de plan')
@section('content')
<div class="panneau-titre mb-4"><h1 class="h3 mb-0">Demandes de plan <span class="text-gris fs-6 fw-bold">· {{ $demandes->total() }}</span></h1>@include('admin.partials.filtres', ['statuts' => $statuts])</div>
<div class="panneau">@include('admin.partials.table-demandes', ['liste' => $demandes])<div class="mt-3">{{ $demandes->links() }}</div></div>
@endsection
