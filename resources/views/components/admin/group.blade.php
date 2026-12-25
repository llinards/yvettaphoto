@props(['title', 'text' => null])

<section {{ $attributes->class('border-t border-zinc-200 pt-8 first-of-type:border-0 first-of-type:pt-0') }}>
  <flux:heading level="2" size="lg">{{ $title }}</flux:heading>
  @if ($text)
    <flux:text class="mt-1 max-w-prose">{{ $text }}</flux:text>
  @endif
  <div class="mt-5">{{ $slot }}</div>
</section>
