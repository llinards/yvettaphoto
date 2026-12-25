@props(['site', 'menu'])

@php($contact = $menu->firstWhere('type', App\Enums\PageType::Contact))

<footer class="mt-24 border-t border-mist py-10 text-sm text-slate lg:mt-36">
  <div class="page-width flex flex-col gap-8 lg:flex-row lg:justify-between lg:gap-20">
    <p class="max-w-[75ch] leading-relaxed whitespace-pre-line">{{ $site->footer }}</p>
    <ul class="flex shrink-0 flex-wrap gap-x-8 gap-y-3 text-ink">
      @foreach ($site->links ?? [] as $link)
        <li><a class="quiet-link" href="{{ $link['url'] }}" target="_blank" rel="noopener">{{ $link['label'] }}</a></li>
      @endforeach
      @if ($contact)
        <li><a class="quiet-link" href="{{ $contact->url() }}" wire:navigate.hover>{{ $contact->menuLabel() }}</a></li>
      @endif
    </ul>
  </div>
</footer>
