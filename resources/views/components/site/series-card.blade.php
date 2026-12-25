@props(['series', 'sizes', 'heading' => 'h2'])

<a href="{{ route('portfolio.show', $series) }}" wire:navigate.hover {{ $attributes->class('group block') }}>
  <x-photo :photo="$series->cover" :sizes="$sizes" class="aspect-square w-full object-cover" style="object-position: {{ $series->cover?->focus() }}" wire:transition.navigate="series-{{ $series->id }}"/>
  <{{ $heading }} class="title mt-5 text-lg underline decoration-transparent decoration-1 underline-offset-8 transition-colors group-hover:decoration-current lg:text-xl"><x-site.series-title :$series/></{{ $heading }}>
</a>
