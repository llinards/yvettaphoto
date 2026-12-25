@props(['site', 'menu', 'overPhoto' => false])

@php
  $isLight = $overPhoto && $site->cover_tone === App\Enums\CoverTone::Light;
  $links = $menu->map(fn ($page) => [
    'label' => $page->menuLabel(),
    'isHome' => $page->type === App\Enums\PageType::Home,
    'url' => match ($page->type) {
      App\Enums\PageType::Home => route('preview.home'),
      App\Enums\PageType::Portfolio => route('preview.portfolio'),
      default => $page->url(),
    },
  ]);
@endphp

<header @class(['page-width flex items-center justify-between gap-8 py-5 lg:py-7', 'absolute inset-x-0 top-0 z-10' => $overPhoto, 'text-white' => $isLight])>
  <a href="{{ route('preview.home') }}" class="shrink-0">
    <x-site.logo :$site alt="Yvetta Photo, home" @class(['h-12 lg:h-14', 'brightness-0 invert' => $isLight])/>
  </a>

  <nav aria-label="Main" class="max-lg:hidden">
    <ul class="flex gap-x-8 text-[0.9375rem] xl:gap-x-10">
      @foreach ($links->where('isHome', false) as $link)
        <li>
          <a href="{{ $link['url'] }}" @if (str_starts_with(url()->current(), $link['url'])) aria-current="page" @endif
             class="block py-2 underline decoration-transparent decoration-1 underline-offset-8 transition-colors hover:decoration-current aria-[current]:decoration-current">{{ $link['label'] }}</a>
        </li>
      @endforeach
    </ul>
  </nav>

  <button type="button" popovertarget="menu" class="-mr-3 p-3 lg:hidden" aria-label="Open menu">
    <x-site.icon name="menu"/>
  </button>

  <div id="menu" popover class="m-0 h-dvh max-h-none w-screen max-w-none overflow-y-auto bg-white px-edge py-5 text-ink lg:hidden">
    <div class="flex items-center justify-between">
      <x-site.logo :$site alt="" class="h-12"/>
      <button type="button" popovertarget="menu" popovertargetaction="hide" class="-mr-3 p-3" aria-label="Close menu">
        <x-site.icon name="close"/>
      </button>
    </div>
    <nav aria-label="Main" class="mt-10">
      <ul>
        @foreach ($links as $link)
          <li><a href="{{ $link['url'] }}" class="title block py-3 text-xl">{{ $link['label'] }}</a></li>
        @endforeach
      </ul>
    </nav>
  </div>
</header>
