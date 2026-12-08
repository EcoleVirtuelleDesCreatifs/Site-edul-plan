{{-- E-mail EDUPLAN (HTML compatible avec les messageries : tableaux et styles en ligne) --}}
<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>{{ $titre }}</title></head>
<body style="margin:0;padding:0;background:#FBF6EC;font-family:Nunito,'Segoe UI',Arial,sans-serif;color:#4A5468">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#FBF6EC;padding:24px 12px"><tr><td align="center">
  <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:18px;overflow:hidden">
    <tr><td style="background:#0B2E6B;padding:22px 28px"><img src="{{ asset('assets/img/logo-eduplan-blanc.png') }}" alt="EDUPLAN" height="36" style="display:block;height:36px;border:0"></td></tr>
    <tr><td style="height:6px;background:#4A9E2F;font-size:0;line-height:0">&nbsp;</td></tr>
    <tr><td style="padding:30px 28px 10px">
      <h1 style="margin:0 0 14px;font-size:22px;line-height:1.3;color:#0B2E6B;font-weight:900">{{ $titre }}</h1>
      @if ($prenom)<p style="margin:0 0 12px;font-size:16px">Bonjour {{ $prenom }},</p>@endif
      @foreach ($intro as $l)<p style="margin:0 0 12px;font-size:15px;line-height:1.6">{{ $l }}</p>@endforeach
      @isset($code)<p style="margin:18px 0;text-align:center"><span style="display:inline-block;background:#EDF5EA;color:#0B2E6B;font-size:32px;font-weight:900;letter-spacing:10px;padding:14px 22px;border-radius:14px">{{ $code }}</span></p>@endisset
      @if ($alerte)<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:14px 0"><tr><td style="background:#FFF6E5;border-left:4px solid #E39B26;border-radius:10px;padding:12px 16px;font-size:14px;line-height:1.55;color:#7A5A12">{{ $alerte }}</td></tr></table>@endif
      @if (count($lignes))
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:14px 0;background:#FBF6EC;border-radius:12px;padding:6px 16px">
          @foreach ($lignes as [$k, $v])<tr><td style="padding:8px 0;border-bottom:1px solid #EFE9DC;font-size:13px;color:#8A93A5">{{ $k }}</td><td align="right" style="padding:8px 0;border-bottom:1px solid #EFE9DC;font-size:14px;font-weight:800;color:#0B2E6B">{{ $v }}</td></tr>@endforeach
        </table>
      @endif
      @if (count($echeancier))
        <p style="margin:18px 0 8px;font-weight:800;color:#0B2E6B">Votre échéancier</p>
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #E6E1D5;border-radius:12px">
          @foreach ($echeancier as $i => [$date, $montant, $lib])<tr><td style="padding:9px 14px;{{ $i ? 'border-top:1px solid #E6E1D5;' : '' }}font-size:13px"><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:{{ $i ? '#C9CFDA' : '#4A9E2F' }};margin-right:8px"></span>{{ $lib }} · {{ $date }}</td><td align="right" style="padding:9px 14px;{{ $i ? 'border-top:1px solid #E6E1D5;' : '' }}font-weight:800;color:#0B2E6B">{{ $montant }}</td></tr>@endforeach
        </table>
      @endif
      @if ($bouton)<p style="margin:24px 0 8px;text-align:center"><a href="{{ $bouton[1] }}" style="display:inline-block;background:#4A9E2F;color:#ffffff;text-decoration:none;font-weight:800;font-size:15px;padding:13px 26px;border-radius:999px">{{ $bouton[0] }}</a></p>@endif
      @foreach ($fin as $l)<p style="margin:12px 0 0;font-size:14px;line-height:1.6">{{ $l }}</p>@endforeach
      <p style="margin:22px 0 0;font-size:14px">L’équipe EDUPLAN</p>
    </td></tr>
    <tr><td style="padding:20px 28px 26px;font-size:12px;color:#8A93A5;line-height:1.6;border-top:1px solid #F0ECE2">
      EDUPLAN · Payer l’école étape par étape<br>
      {{ config('eduplan.contact.telephone') }} · <a href="mailto:{{ config('eduplan.contact.email') }}" style="color:#0B2E6B">{{ config('eduplan.contact.email') }}</a> · {{ config('eduplan.contact.adresse') }}<br>
      @if ($bouton)<span style="font-size:11px">Si le bouton ne fonctionne pas : {{ $bouton[1] }}</span>@endif
    </td></tr>
  </table>
</td></tr></table>
</body></html>
