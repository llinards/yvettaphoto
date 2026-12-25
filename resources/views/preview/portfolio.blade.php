<x-site.layout :title="$page->menuLabel()">
  <div class="page-width pt-8 lg:pt-14">
    <h1 class="page-title">{{ $page->title }}</h1>
    <div class="mt-10 grid gap-x-[7vw] gap-y-14 sm:grid-cols-2 sm:pb-24 lg:mt-16 lg:gap-y-20 lg:pb-36">
      @foreach ($allSeries as $series)
        <x-site.series-card :$series sizes="(min-width: 1440px) 600px, (min-width: 640px) 43vw, 92vw" class="w-full max-w-[600px] sm:even:translate-y-24 sm:even:justify-self-end lg:even:translate-y-36"/>
      @endforeach
    </div>
  </div>
</x-site.layout>
