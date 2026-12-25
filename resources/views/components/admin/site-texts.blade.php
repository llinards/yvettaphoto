@props(['texts'])

<div {{ $attributes->class('grid max-w-4xl gap-x-8 gap-y-6 md:grid-cols-2') }}>
  @foreach ($texts as $text)
    <flux:input wire:model="siteTexts.{{ $text->value }}" :label="$text->label()" :placeholder="$text->default()"/>
  @endforeach
</div>
