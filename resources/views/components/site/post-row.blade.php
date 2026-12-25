@props(['post', 'site', 'heading' => 'h3'])

@use(App\Support\Language)
@use(App\Support\RichText)

@php($photo = $post->photos->first())

{{-- The title's link covers the whole row. --}}
<article class="group relative grid grid-cols-[6.5rem_minmax(0,1fr)] gap-x-5 sm:grid-cols-[15rem_minmax(0,1fr)] sm:gap-x-8 lg:gap-x-12">
  {{-- Always the whole photo: it can be a poster with text up to its edges. --}}
  <div class="[--tallest:10rem] sm:[--tallest:15rem]">
    <x-photo :$photo sizes="(min-width: 640px) 240px, 104px" loading="lazy" alt="" class="h-auto" style="width: min(100%, {{ $photo?->ratio() }} * var(--tallest))"/>
  </div>
  <div class="max-w-[65ch]">
    <{{ $heading }} class="text-lg leading-snug font-light text-balance sm:text-xl lg:text-2xl"><a href="{{ route('news.show', $post) }}" wire:navigate.hover class="after:absolute after:inset-0" @if (Language::of($post->title) === 'lv') lang="lv" @endif>{{ $post->title }}</a></{{ $heading }}>
    <p class="mt-2 text-sm text-slate">{{ $post->published_at->format('j F Y') }}</p>
    <p class="mt-3 line-clamp-2 leading-relaxed max-sm:hidden" @if (Language::of($post->body) === 'lv') lang="lv" @endif>{{ RichText::excerpt($post->body) }}</p>
    <p class="mt-3" aria-hidden="true"><span class="quiet-link group-hover:decoration-current">{{ $site->text(App\Enums\SiteText::ReadMore) }}</span></p>
  </div>
</article>
