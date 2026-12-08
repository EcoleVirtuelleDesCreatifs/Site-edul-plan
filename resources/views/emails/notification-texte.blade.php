{!! $titre !!}

@if ($prenom)Bonjour {!! $prenom !!},
@endif

@foreach ($intro as $l){!! $l !!}

@endforeach
@isset($code)CODE : {!! $code !!}

@endisset
@if ($alerte){!! $alerte !!}

@endif
@foreach ($lignes as [$k, $v])- {!! $k !!} : {!! $v !!}
@endforeach
@foreach ($echeancier as [$date, $montant, $lib])- {!! $lib !!} · {!! $date !!} : {!! $montant !!}
@endforeach

@if ($bouton){!! $bouton[0] !!} : {!! $bouton[1] !!}
@endif
@foreach ($fin as $l){!! $l !!}
@endforeach

L’équipe EDUPLAN · {!! config('eduplan.contact.telephone') !!} · {!! config('eduplan.contact.email') !!}
