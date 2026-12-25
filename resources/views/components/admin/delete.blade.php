@props(['button', 'heading', 'text', 'action' => 'delete', 'name' => 'delete'])

<div>
  <flux:modal.trigger :name="$name">
    <flux:button {{ $attributes->merge(['variant' => 'subtle', 'size' => 'sm', 'icon' => 'trash']) }}>{{ $button }}</flux:button>
  </flux:modal.trigger>

  <flux:modal :name="$name" class="w-full max-w-md">
    <div class="space-y-6">
      <div>
        <flux:heading size="lg">{{ $heading }}</flux:heading>
        <flux:text class="mt-2">{{ $text }}</flux:text>
      </div>
      <div class="flex justify-end gap-2">
        <flux:modal.close><flux:button variant="ghost">Atcelt</flux:button></flux:modal.close>
        <flux:button variant="danger" wire:click="{{ $action }}">Dzēst</flux:button>
      </div>
    </div>
  </flux:modal>
</div>
