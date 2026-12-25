@use(App\Enums\CoverTone)
@use(App\Enums\SiteText)

<x-site.layout :$meta :over-photo="$cover !== null">
  {{-- The photo runs behind the phone's browser bar, the text stays above it. --}}
  @if ($cover)
    <section @class(['relative h-lvh min-h-[34rem]', 'text-white' => $site->cover_tone === CoverTone::Light])>
      <x-photo :photo="$cover" sizes="100vw" fetchpriority="high" class="absolute inset-0 size-full object-cover" style="object-position: {{ $cover->focus() }}"/>
      <div class="page-width absolute inset-x-0 bottom-[calc(100lvh-100svh)] pb-[calc(3rem+env(safe-area-inset-bottom))] lg:pb-14">
        <h1 class="page-title">{{ $site->name }}</h1>
        <p class="mt-3 max-w-[38ch] lg:text-lg">{{ $site->intro }}</p>
      </div>
    </section>
  @else
    <section class="page-width pt-8 lg:pt-14">
      <h1 class="page-title">{{ $site->name }}</h1>
      <p class="mt-3 max-w-[38ch] lg:text-lg">{{ $site->intro }}</p>
    </section>
  @endif

  @if ($newSeries->isNotEmpty())
    <section class="page-width mt-20 lg:mt-32">
      <div class="flex flex-wrap items-baseline justify-between gap-x-10 gap-y-3">
        <h2 class="title text-2xl lg:text-3xl lg:font-extralight">{{ $site->text(SiteText::NewSeries) }}</h2>
        <a href="{{ route('portfolio.index') }}" wire:navigate.hover class="quiet-link">{{ $site->text(SiteText::AllSeries) }}</a>
      </div>
      <div class="mt-10 grid gap-x-12 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($newSeries as $series)
          <x-site.series-card :$series heading="h3" sizes="(min-width: 1024px) 30vw, (min-width: 640px) 45vw, 92vw" @class(['sm:max-lg:hidden' => $loop->index === 2])/>
        @endforeach
      </div>
    </section>
  @endif

  @if ($post)
    <section class="page-width mt-20 lg:mt-32">
      <h2 class="title text-2xl lg:text-3xl lg:font-extralight">{{ $site->text(SiteText::LatestNews) }}</h2>
      <p class="mt-6 max-w-[60ch] text-lg leading-relaxed"><a class="quiet-link" href="{{ route('news.show', $post) }}" wire:navigate.hover @if (App\Support\Language::of($post->title) === 'lv') lang="lv" @endif>{{ $post->title }}</a></p>
      <p class="mt-2 text-sm text-slate">{{ $post->published_at->format('j F Y') }}</p>
    </section>
  @endif
</x-site.layout>
