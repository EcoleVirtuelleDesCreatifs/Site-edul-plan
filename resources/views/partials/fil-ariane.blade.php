{{-- $items = [[libellé, url|null], …] : affichage + données structurées BreadcrumbList --}}
<nav class="fil-ariane mb-3" aria-label="Fil d’Ariane">
  <a href="{{ route('home') }}">Accueil</a>
  @foreach ($items as [$lib, $url])
    <i class="bi bi-chevron-right small text-gris mx-1"></i>
    @if ($url)<a href="{{ $url }}">{{ $lib }}</a>@else<span class="text-bleu">{{ $lib }}</span>@endif
  @endforeach
</nav>
@push('jsonld')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => collect([['Accueil', route('home')]])->merge(collect($items)->map(fn ($i) => [$i[0], $i[1] ?? url()->current()]))
        ->values()->map(fn ($i, $k) => ['@type' => 'ListItem', 'position' => $k + 1, 'name' => $i[0], 'item' => $i[1]])->all(),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
</script>
@endpush
