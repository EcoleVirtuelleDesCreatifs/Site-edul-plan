{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($pages as [$url, $priorite, $frequence])
  <url><loc>{{ $url }}</loc><lastmod>{{ $maj }}</lastmod><changefreq>{{ $frequence }}</changefreq><priority>{{ $priorite }}</priority></url>
@endforeach
</urlset>
