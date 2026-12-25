@props(['overPhoto' => false])

@php
  $links = [
    'Portfolio' => route('preview.portfolio'),
    'News' => '/news',
    'Purchase' => '/purchase',
    'Bio' => '/bio',
    'Artist statement' => '/artist-statement',
    'CV' => '/cv',
    'Contact' => '/contact-me',
  ];
@endphp

<header @class(['page-width flex items-center justify-between gap-8 py-5 lg:py-7', 'absolute inset-x-0 top-0 z-10' => $overPhoto])>
  <a href="{{ route('preview.home') }}" class="shrink-0">
    <img src="/img/logo-black.png" width="1007" height="578" alt="Yvetta Photo, home" class="h-12 w-auto bg-transparent lg:h-14">
  </a>

  <nav aria-label="Main" class="max-lg:hidden">
    <ul class="flex gap-x-8 text-[0.9375rem] xl:gap-x-10">
      @foreach ($links as $label => $url)
        <li>
          <a href="{{ $url }}" @if (str_starts_with(url()->current(), url($url))) aria-current="page" @endif
             class="block py-2 underline decoration-transparent decoration-1 underline-offset-8 transition-colors hover:decoration-current aria-[current]:decoration-current">{{ $label }}</a>
        </li>
      @endforeach
    </ul>
  </nav>

  <button type="button" popovertarget="menu" class="-mr-3 p-3 lg:hidden" aria-label="Open menu">
    <x-site.icon name="menu"/>
  </button>

  <div id="menu" popover class="m-0 h-dvh max-h-none w-screen max-w-none overflow-y-auto bg-white px-edge py-5 text-ink lg:hidden">
    <div class="flex items-center justify-between">
      <img src="/img/logo-black.png" width="1007" height="578" alt="" class="h-12 w-auto bg-transparent">
      <button type="button" popovertarget="menu" popovertargetaction="hide" class="-mr-3 p-3" aria-label="Close menu">
        <x-site.icon name="close"/>
      </button>
    </div>
    <nav aria-label="Main" class="mt-10">
      <ul>
        @foreach (['Home' => route('preview.home'), ...$links] as $label => $url)
          <li><a href="{{ $url }}" class="title block py-3 text-xl">{{ $label }}</a></li>
        @endforeach
      </ul>
    </nav>
  </div>
</header>
