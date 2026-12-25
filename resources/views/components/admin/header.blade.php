@props(['title', 'back' => null, 'view' => null, 'savable' => false])

{{-- Stays at the top while scrolling, so saving is always within reach. --}}
<div class="sticky top-0 z-10 -mx-6 -mt-6 mb-8 flex flex-wrap items-center gap-x-4 gap-y-3 border-b border-zinc-200 bg-white px-6 py-4 lg:-mx-8 lg:-mt-8 lg:px-8"
     @if ($savable) wire:keydown.window.cmd.s.prevent="save" wire:keydown.window.ctrl.s.prevent="save" @endif>
  @if ($back)
    <flux:button :href="$back" wire:navigate variant="subtle" size="sm" icon="chevron-left" inset="left" aria-label="Atpakaļ"/>
  @endif
  <flux:heading level="1" size="xl" class="min-w-0 truncate max-sm:flex-1">{{ $title }}</flux:heading>
  {{-- On a phone the switches move below the title, so the title and "Saglabāt" share the first row. --}}
  <div @class(['ml-auto flex flex-wrap items-center gap-x-4 gap-y-2', 'max-sm:order-last max-sm:ml-0 max-sm:w-full' => $savable && $slot->isNotEmpty()])>
    @if ($savable)
      <flux:text wire:dirty class="text-amber-700">Nesaglabātas izmaiņas</flux:text>
    @endif
    {{ $slot }}
    @if ($view)
      <flux:button :href="$view" target="_blank" size="sm" icon="arrow-top-right-on-square">Skatīt</flux:button>
    @endif
  </div>
  @if ($savable)
    <flux:button wire:click="save" variant="primary" size="sm">Saglabāt</flux:button>
  @endif
</div>
