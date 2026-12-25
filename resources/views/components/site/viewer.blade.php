@props(['photos', 'title'])

<dialog data-viewer autofocus tabindex="-1" class="viewer bg-white text-ink" aria-label="{{ $title }}, photos full screen">
  <div data-strip class="viewer-strip" tabindex="-1">
    @foreach ($photos as $photo)
      <figure class="flex flex-col items-center justify-center px-0 pt-16 pb-[calc(4rem+env(safe-area-inset-bottom))] lg:px-24">
        <x-photo :photo="$photo" :alt="$photo->alt ?? $title.', photo '.$loop->iteration" sizes="100vw" loading="lazy" style="--native: {{ $photo->width }}"/>
        @if ($photo->title)
          <figcaption class="mt-3 line-clamp-2 h-10 max-w-[60ch] px-edge text-center text-sm text-balance text-slate">{{ $photo->title }}</figcaption>
        @endif
      </figure>
    @endforeach
  </div>
  <p data-counter aria-live="polite" class="absolute bottom-5 left-1/2 mb-[env(safe-area-inset-bottom)] -translate-x-1/2 text-sm tabular-nums"></p>
  <button type="button" data-close aria-label="Close" class="absolute top-3 right-3 p-3 lg:top-5 lg:right-5"><x-site.icon name="close"/></button>
  <button type="button" data-previous aria-label="Previous photo" class="absolute p-3 disabled:opacity-25 max-lg:bottom-1 max-lg:left-[calc(50%-6.5rem)] max-lg:mb-[env(safe-area-inset-bottom)] lg:top-1/2 lg:left-5 lg:-translate-y-1/2"><x-site.icon name="previous" class="lg:size-9"/></button>
  <button type="button" data-next aria-label="Next photo" class="absolute p-3 disabled:opacity-25 max-lg:right-[calc(50%-6.5rem)] max-lg:bottom-1 max-lg:mb-[env(safe-area-inset-bottom)] lg:top-1/2 lg:right-5 lg:-translate-y-1/2"><x-site.icon name="next" class="lg:size-9"/></button>
</dialog>
