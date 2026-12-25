@props(['target'])

{{-- Covers the whole wait: sending the file and preparing the photo after that. --}}
<div wire:loading.flex wire:target="{{ $target }}" role="status" {{ $attributes->class('items-center gap-2 text-sm text-zinc-600') }}>
  <flux:icon.loading variant="mini"/>Augšupielādē un sagatavo…
</div>
