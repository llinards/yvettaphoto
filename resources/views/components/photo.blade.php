@props(['photo', 'sizes' => '100vw'])

@if ($photo?->isReady())
  <img src="{{ $photo->webUrl() }}" srcset="{{ $photo->srcset() }}" sizes="{{ $sizes }}"
       width="{{ $photo->width }}" height="{{ $photo->height }}" alt="{{ $photo->alt }}" {{ $attributes }}>
@elseif ($photo)
  <p class="text-muted text-center p-4">Bilde tiek apstrādāta…</p>
@endif
