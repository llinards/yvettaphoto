<x-site.layout over-photo>
  {{-- The photo runs behind the phone's browser bar, the text stays above it. --}}
  <section @class(['relative h-lvh min-h-[34rem]', 'text-white' => $site->cover_tone === App\Enums\CoverTone::Light])>
    <x-photo :photo="$cover" sizes="100vw" fetchpriority="high" class="absolute inset-0 size-full object-cover" style="object-position: {{ $cover?->focus() }}"/>
    <div class="page-width absolute inset-x-0 bottom-[calc(100lvh-100svh)] pb-[calc(3rem+env(safe-area-inset-bottom))] lg:pb-14">
      <h1 class="page-title">{{ $site->name }}</h1>
      <p class="mt-3 max-w-[38ch] lg:text-lg">{{ $site->intro }}</p>
    </div>
  </section>

  <section class="page-width mt-20 lg:mt-32">
    <div class="flex flex-wrap items-baseline justify-between gap-x-10 gap-y-3">
      <h2 class="title text-2xl lg:text-3xl lg:font-extralight">New series</h2>
      <a href="{{ route('preview.portfolio') }}" class="quiet-link">See all {{ $seriesCount }} series</a>
    </div>
    <div class="mt-10 grid gap-x-12 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
      @foreach ($allSeries as $series)
        <x-site.series-card :$series heading="h3" sizes="(min-width: 1024px) 30vw, (min-width: 640px) 45vw, 92vw" @class(['sm:max-lg:hidden' => $loop->last])/>
      @endforeach
    </div>
  </section>

  @if ($post)
    <section class="page-width mt-20 lg:mt-32">
      <h2 class="title text-2xl lg:text-3xl lg:font-extralight">Latest news</h2>
      <p class="mt-6 max-w-[60ch] text-lg leading-relaxed"><a class="quiet-link" href="/news">{{ $post->title }}</a></p>
      <p class="mt-2 text-sm text-slate">{{ $post->published_at->format('j F Y') }}</p>
    </section>
  @endif
</x-site.layout>
