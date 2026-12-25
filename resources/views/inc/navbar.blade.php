@foreach (['desktop', $index ? 'mobile' : 'navbar-not-index mobile'] as $kind)
  <nav class="navbar navbar-expand-lg {{ $kind }}">
    <div class="navbar-logo">
      <a href="/">
        <img class="img-fluid" src="{{ $site->logo?->webUrl() ?? '/img/logo-black.png' }}" alt="">
      </a>
    </div>
    @if ($kind !== 'desktop')
      <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#nav">
        <div class="bar1"></div>
        <div class="bar2"></div>
        <div class="bar3"></div>
      </button>
    @endif
    <div class="collapse navbar-collapse justify-content-center" id="nav">
      <ul class="navbar-nav">
        @foreach ($menu as $item)
          <li class="nav-item">
            <a @class(['nav-link text-uppercase anime-border-dark', 'text-dark' => $kind === 'desktop', 'current-link' => url()->current() === $item->url()])
               href="{{ $item->url() }}">{{ isset($photos) && $item->type === App\Enums\PageType::Portfolio ? 'back to portfolio' : $item->menuLabel() }}</a>
            @unless ($loop->last)<span @class(['menu-divider', 'text-dark' => $kind === 'desktop'])> |</span>@endunless
          </li>
        @endforeach
      </ul>
    </div>
  </nav>
@endforeach
