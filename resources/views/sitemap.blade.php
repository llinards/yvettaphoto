<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
  <url><loc>{{ route('home') }}</loc></url>
@foreach ($pages as $page)
  <url><loc>{{ $page->url() }}</loc></url>
@endforeach
@foreach ($allSeries as $series)
  <url>
    <loc>{{ route('portfolio.show', $series) }}</loc>
    <lastmod>{{ $series->updated_at->toAtomString() }}</lastmod>
@foreach ($series->photos as $photo)
    <image:image><image:loc>{{ $photo->webUrl() }}</image:loc></image:image>
@endforeach
  </url>
@endforeach
@foreach ($posts as $post)
  <url>
    <loc>{{ route('news.show', $post) }}</loc>
    <lastmod>{{ $post->updated_at->toAtomString() }}</lastmod>
@foreach ($post->photos as $photo)
    <image:image><image:loc>{{ $photo->webUrl() }}</image:loc></image:image>
@endforeach
  </url>
@endforeach
</urlset>
