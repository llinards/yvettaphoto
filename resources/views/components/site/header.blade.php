@props(['site', 'menu', 'overPhoto' => false])

@php
  $isLight = $overPhoto && $site->cover_tone === App\Enums\CoverTone::Light;
  $isCurrent = fn ($page) => str_starts_with(url()->current().'/', $page->url().'/');
@endphp

<header @class(['page-width flex items-center justify-between gap-8 py-5 lg:py-7', 'absolute inset-x-0 top-0 z-10' => $overPhoto, 'text-white' => $isLight])>
  <a href="{{ route('home') }}" wire:navigate.hover class="shrink-0">
    <x-site.logo :$site alt="Yvetta Photo, home" @class(['h-12 lg:h-14', 'brightness-0 invert' => $isLight])/>
  </a>

  <nav aria-label="Main" class="max-lg:hidden">
    <ul class="flex gap-x-8 text-[0.9375rem] xl:gap-x-10">
      @foreach ($menu->where('type', '!=', App\Enums\PageType::Home) as $page)
        <li>
          <a href="{{ $page->url() }}" wire:navigate.hover @if ($isCurrent($page)) aria-current="page" @endif
             class="block py-2 underline decoration-transparent decoration-1 underline-offset-8 transition-colors hover:decoration-current aria-[current]:decoration-current">{{ $page->menuLabel() }}</a>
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
        @foreach ($menu as $page)
          <li><a href="{{ $page->url() }}" wire:navigate class="title block py-3 text-xl">{{ $page->menuLabel() }}</a></li>
        @endforeach
      </ul>
    </nav>
  </div>
</header>
