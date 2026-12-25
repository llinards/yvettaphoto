@php($openerIsUpright = $opener && $opener->ratio() < 1.05)

<x-site.layout :title="$series->fullTitle()">
  <article class="page-width pt-8 max-md:px-0 lg:pt-14">
    <h1 class="page-title max-md:px-edge"><x-site.series-title :$series/></h1>

    <div @class(['mt-8 grid gap-x-16 gap-y-12 lg:mt-12', 'lg:grid-cols-2 lg:items-end' => $openerIsUpright && ! $series->description_lv])>
      @if ($opener)
        <button type="button" data-photo aria-label="View photo 1 full screen" class="block cursor-zoom-in" style="width: min(100%, {{ $opener->ratio() }} * 84svh, {{ $opener->width }}px)">
          <x-photo :photo="$opener" sizes="(min-width: 1440px) 1200px, 100vw" fetchpriority="high" class="h-auto w-full" style="view-transition-name: series-{{ $series->id }}"/>
        </button>
      @endif
      <div @class(['grid gap-x-16 gap-y-10 max-md:px-edge', 'lg:grid-cols-2' => $series->description_lv])>
        <div class="statement max-w-[65ch]">{!! $series->description !!}</div>
        @if ($series->description_lv)
          <div class="statement max-w-[65ch]" lang="lv">{!! $series->description_lv !!}</div>
        @endif
      </div>
    </div>

    <div class="mt-14 grid gap-3 md:gap-6 lg:mt-24">
      @php($number = 1)
      @foreach ($rows as $row)
        <div @class(['hang-row', 'md:my-10 lg:my-16' => $row->photos->count() === 1, 'justify-self-end' => $loop->even]) style="--ratio: {{ $row->ratio() }}; --native: {{ $row->nativeWidth() }}">
          @foreach ($row->photos as $photo)
            <button type="button" data-photo aria-label="View photo {{ ++$number }} full screen" class="block cursor-zoom-in" style="--photo-ratio: {{ $photo->ratio() }}">
              <x-photo :photo="$photo" :sizes="$row->sizesFor($photo)" loading="lazy" class="h-auto w-full"/>
            </button>
          @endforeach
        </div>
      @endforeach
    </div>
  </article>

  <nav aria-label="Next series" class="page-width mt-24 lg:mt-36">
    <a href="{{ route('preview.series', $next) }}" class="group grid items-center gap-x-16 gap-y-6 sm:grid-cols-2">
      <x-photo :photo="$next->cover" sizes="(min-width: 640px) 45vw, 92vw" loading="lazy" class="aspect-[3/2] w-full max-w-[600px] object-cover" style="object-position: {{ $next->cover?->focus() }}; view-transition-name: series-{{ $next->id }}"/>
      <span>
        <span class="text-slate">Next series</span>
        <span class="title mt-2 block text-2xl underline decoration-transparent decoration-1 underline-offset-8 transition-colors group-hover:decoration-current lg:text-3xl"><x-site.series-title :series="$next"/></span>
      </span>
    </a>
  </nav>

  <dialog data-viewer autofocus tabindex="-1" class="viewer bg-white text-ink" aria-label="{{ $series->fullTitle() }}, photos full screen">
    <div data-strip class="viewer-strip" tabindex="-1">
      @foreach ($photos as $photo)
        <figure class="flex flex-col items-center justify-center px-0 pt-16 pb-[calc(4rem+env(safe-area-inset-bottom))] lg:px-24">
          <x-photo :photo="$photo" sizes="100vw" loading="lazy" style="--native: {{ $photo->width }}"/>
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
</x-site.layout>
