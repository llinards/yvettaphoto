@php($openerIsUpright = $opener && $opener->ratio() < 1.05)

<x-site.layout :$meta>
  <article class="page-width pt-8 max-md:px-0 lg:pt-14">
    <h1 class="page-title max-md:px-edge"><x-site.series-title :$series/></h1>

    <div @class(['mt-8 grid gap-x-16 gap-y-12 lg:mt-12', 'lg:grid-cols-2 lg:items-end' => $openerIsUpright && ! $series->description_lv])>
      @if ($opener)
        <button type="button" data-photo aria-label="View photo 1 full screen" class="block cursor-zoom-in" style="width: min(100%, {{ $opener->ratio() }} * 84svh, {{ $opener->width }}px)">
          <x-photo :photo="$opener" :alt="$opener->alt ?? $series->title.', photo 1'" sizes="(min-width: 1440px) 1200px, 100vw" fetchpriority="high" class="h-auto w-full" wire:transition.navigate="series-{{ $series->id }}"/>
        </button>
      @endif
      <div @class(['grid gap-x-16 gap-y-10 max-md:px-edge', 'lg:grid-cols-2' => $series->description_lv])>
        <x-site.text :html="$series->description"/>
        @if ($series->description_lv)
          <x-site.text :html="$series->description_lv"/>
        @endif
      </div>
    </div>

    <div class="mt-14 grid gap-3 md:gap-6 lg:mt-24">
      @php($number = 1)
      @foreach ($rows as $row)
        <div @class(['hang-row', 'md:my-10 lg:my-16' => $row->photos->count() === 1, 'justify-self-end' => $loop->even]) style="--ratio: {{ $row->ratio() }}; --native: {{ $row->nativeWidth() }}">
          @foreach ($row->photos as $photo)
            <button type="button" data-photo aria-label="View photo {{ ++$number }} full screen" class="block cursor-zoom-in" style="--photo-ratio: {{ $photo->ratio() }}">
              <x-photo :photo="$photo" :alt="$photo->alt ?? $series->title.', photo '.$number" :sizes="$row->sizesFor($photo)" loading="lazy" class="h-auto w-full"/>
            </button>
          @endforeach
        </div>
      @endforeach
    </div>
  </article>

  @if ($next)
    <nav aria-label="{{ $site->text(App\Enums\SiteText::NextSeries) }}" class="page-width mt-24 lg:mt-36">
      <a href="{{ route('portfolio.show', $next) }}" wire:navigate.hover class="group grid items-center gap-x-16 gap-y-6 sm:grid-cols-2">
        <x-photo :photo="$next->cover" sizes="(min-width: 640px) 45vw, 92vw" loading="lazy" class="aspect-[3/2] w-full max-w-[600px] object-cover" style="object-position: {{ $next->cover?->focus() }}" wire:transition.navigate="series-{{ $next->id }}"/>
        <span>
          <span class="text-slate">{{ $site->text(App\Enums\SiteText::NextSeries) }}</span>
          <span class="title mt-2 block text-2xl underline decoration-transparent decoration-1 underline-offset-8 transition-colors group-hover:decoration-current lg:text-3xl"><x-site.series-title :series="$next"/></span>
        </span>
      </a>
    </nav>
  @endif

  <x-site.viewer :$photos :title="$series->fullTitle()"/>
</x-site.layout>
