<x-site.layout :title="$post->title">
  <article class="page-width pt-8 lg:pt-14">
    <div class="grid grid-cols-1 gap-x-16 gap-y-10 lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">
      <div class="max-w-[65ch] lg:sticky lg:top-10 lg:self-start">
        <p><a href="{{ route('news.index') }}" wire:navigate.hover class="quiet-link">{{ $page?->menuLabel() ?? 'News' }}</a></p>
        <h1 class="mt-6 text-3xl leading-tight font-extralight text-balance lg:text-4xl xl:text-5xl xl:leading-tight">{{ $post->title }}</h1>
        <p class="mt-4 text-sm text-slate">{{ $post->published_at->format('j F Y') }}</p>
        <div class="statement mt-8">{!! $post->body !!}</div>
      </div>
      @if ($photos->isNotEmpty())
        <div class="grid grid-cols-1 content-start gap-3 md:gap-6">
          @foreach ($photos as $photo)
            <button type="button" data-photo aria-label="View photo {{ $loop->iteration }} full screen" class="block cursor-zoom-in" style="width: min(100%, {{ $photo->ratio() }} * 84svh, {{ $photo->width }}px)">
              <x-photo :$photo sizes="(min-width: 1024px) 50vw, 92vw" :loading="$loop->first ? 'eager' : 'lazy'" class="h-auto w-full"/>
            </button>
          @endforeach
        </div>
      @endif
    </div>
  </article>

  @if ($more->isNotEmpty())
    <section class="page-width mt-24 lg:mt-36">
      <h2 class="title text-2xl lg:text-3xl lg:font-extralight">{{ $site->text(App\Enums\SiteText::MoreNews) }}</h2>
      <div class="mt-10 grid grid-cols-1 gap-x-16 gap-y-10 xl:grid-cols-2">
        @foreach ($more as $other)
          <x-site.post-row :post="$other" :$site/>
        @endforeach
      </div>
    </section>
  @endif

  <x-site.viewer :$photos :title="$post->title"/>
</x-site.layout>
