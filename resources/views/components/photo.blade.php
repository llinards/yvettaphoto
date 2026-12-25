@props(['photo', 'sizes' => '100vw', 'alt' => null])

@if ($photo?->isReady())
  <img src="{{ $photo->webUrl() }}" srcset="{{ $photo->srcset() }}" sizes="{{ $sizes }}"
       width="{{ $photo->width }}" height="{{ $photo->height }}" alt="{{ $alt ?? $photo->alt }}" {{ $attributes }}>
@elseif ($photo)
  <p class="p-4 text-center text-sm text-zinc-500">Bilde tiek apstrādāta…</p>
@endif
