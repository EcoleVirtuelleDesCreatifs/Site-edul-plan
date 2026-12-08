{{-- Mise en page des espaces connectés : espace parent et back-office --}}
@php
    $u = auth()->user();
    $admin = $u->estStaff();
@endphp
<!doctype html>
<html lang="fr">
<head>
@section('robots', 'noindex, nofollow')
@include('partials.head')
</head>
<body @include('partials.flash') data-notifs="{{ route('notifications.flux') }}" @if (session('ouvrir_recu') && ! $admin) data-ouvrir-recu="{{ route('espace.recus.show', session('ouvrir_recu')) }}" @endif>
<div class="app">
  <aside class="sidebar" id="sidebar" aria-label="Navigation de l’espace">
    <div class="marque d-flex justify-content-between align-items-center"><a href="{{ $admin ? route('admin.dashboard') : route('home') }}"><img src="{{ asset('assets/img/logo-eduplan-blanc.svg') }}" alt="EDUPLAN"></a><button class="btn text-white d-lg-none p-0" id="fermer-menu" aria-label="Fermer le menu"><i class="bi bi-x-lg fs-4"></i></button></div>
    <nav class="flex-grow-1 overflow-auto">
      @include($admin ? 'admin.partials.menu' : 'famille.partials.menu')
    </nav>
    <div class="bas">
      @if ($admin)
        <a class="nav-link" href="{{ route('home') }}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i>Voir le site</a>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="nav-link w-100 border-0 bg-transparent" type="submit"><i class="bi bi-box-arrow-right"></i>Déconnexion</button></form>
      @else
        <a class="nav-link" href="{{ route('demande.create') }}"><i class="bi bi-plus-circle"></i>Nouvelle demande</a>
        <a class="nav-link" href="{{ route('home') }}#contact"><i class="bi bi-headset"></i>Aide & contact</a>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-link w-100 border-0 bg-transparent" type="submit"><i class="bi bi-box-arrow-right"></i>Déconnexion</button></form>
      @endif
    </div>
  </aside>
  <div class="app-main">
    <header class="topbar">
      <button class="btn btn-ghost d-lg-none px-3" id="ouvrir-menu" aria-label="Ouvrir le menu"><i class="bi bi-list fs-5"></i></button>
      <div class="recherche flex-grow-1 d-none d-md-block">
        @if ($admin)
          <form action="{{ route('admin.demandes.index') }}" role="search"><div class="input-group"><span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span><input class="form-control border-start-0" name="q" value="{{ request('q') }}" placeholder="Rechercher une demande, un parent, une référence…" aria-label="Rechercher"></div></form>
        @else
          <span class="fw-bold text-gris small"><i class="bi bi-shield-lock me-1 text-vert"></i>Espace sécurisé · {{ date_fr(now()) }}</span>
        @endif
      </div>
      <div class="ms-auto d-flex align-items-center gap-3">
        <div class="dropdown">
          <button class="btn btn-ghost position-relative px-3" data-bs-toggle="dropdown" aria-label="Notifications" data-bs-auto-close="outside"><i class="bi bi-bell"></i><span id="notif-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger {{ ($notifsNonLues ?? 0) ? '' : 'd-none' }}" style="font-size:.65rem">{{ $notifsNonLues ?? 0 }}</span></button>
          <div class="dropdown-menu dropdown-menu-end p-2 shadow border-0" style="width:350px;border-radius:16px">
            <div class="d-flex justify-content-between align-items-center px-2 py-1"><span class="fw-black text-bleu">Notifications</span>@if($notifsNonLues ?? 0)<a href="#" class="small fw-bold" id="notif-tout-lire" data-url="{{ route('notifications.lues') }}">Tout marquer lu</a>@endif</div>
            @forelse (($notifsRecentes ?? []) as $n)
              <a class="dropdown-item notif-item rounded-3 py-2 d-flex gap-2 text-wrap {{ $n->read_at ? '' : 'non-lue' }}" href="{{ route('notifications.ouvrir', $n->id) }}">
                <i class="bi {{ $n->data['icone'] ?? 'bi-bell' }} text-vert mt-1"></i>
                <span class="flex-grow-1"><span class="fw-bold text-bleu d-block small">{{ $n->data['titre'] ?? '' }}</span><span class="small text-gris">{{ $n->data['texte'] ?? '' }} · {{ $n->created_at->locale('fr')->diffForHumans() }}</span></span>
                @unless($n->read_at)<span class="point"></span>@endunless
              </a>
            @empty
              <div class="text-center text-gris small py-4"><i class="bi bi-bell-slash d-block fs-3 mb-1"></i>Aucune notification</div>
            @endforelse
          </div>
        </div>
        <div class="dropdown"><button class="btn d-flex align-items-center gap-2 p-0 border-0" data-bs-toggle="dropdown"><span class="avatar {{ $admin ? 'bleu' : '' }}">{{ $u->initiales }}</span><span class="d-none d-sm-block text-start lh-sm"><span class="fw-black text-bleu d-block">{{ $u->nom_complet }}</span><span class="small text-gris fw-bold">{{ $u->role_libelle }}</span></span><i class="bi bi-chevron-down small text-gris"></i></button>
          <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius:14px">
            @if ($admin)
              @can('parametres.gerer')<li><a class="dropdown-item" href="{{ route('admin.parametres.edit') }}"><i class="bi bi-gear me-2"></i>Paramètres</a></li>@endcan
              <li><a class="dropdown-item" href="{{ route('admin.journal.index') }}"><i class="bi bi-clock-history me-2"></i>Journal</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</button></form></li>
            @else
              <li><a class="dropdown-item" href="{{ route('espace.profil') }}"><i class="bi bi-person me-2"></i>Mon profil</a></li>
              <li><a class="dropdown-item" href="{{ route('home') }}#faq"><i class="bi bi-question-circle me-2"></i>Aide</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</button></form></li>
            @endif
          </ul></div>
      </div>
    </header>
    <div class="app-content">
      <section class="vue active">
        @yield('content')
      </section>
    </div>
  </div>
</div>
@yield('modals')
<script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}" defer></script>
<script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}" defer></script>
@stack('scripts')
</body>
</html>
