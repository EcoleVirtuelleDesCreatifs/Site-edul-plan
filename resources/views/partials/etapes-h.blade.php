{{-- Ligne d'étapes horizontale : $n échéances, $payees réglées --}}
@php $enCours = $enCours ?? true; @endphp
<div class="etapes-h" aria-label="{{ $payees }} sur {{ $n }} réglées">@for ($i = 0; $i < $n; $i++)<span class="p {{ $i < $payees ? 'ok' : ($i === $payees && $enCours ? 'cours' : '') }}"></span>@if ($i < $n - 1)<span class="l {{ $i < $payees ? 'ok' : '' }}"></span>@endif @endfor</div>
