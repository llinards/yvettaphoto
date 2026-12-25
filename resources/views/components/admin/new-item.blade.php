@props(['button', 'heading', 'text', 'label' => 'Nosaukums'])

<div>
  <flux:modal.trigger name="create">
    <flux:button variant="primary" size="sm" icon="plus">{{ $button }}</flux:button>
  </flux:modal.trigger>

  <flux:modal name="create" class="w-full max-w-md">
    <form wire:submit="create" class="space-y-6">
      <div>
        <flux:heading size="lg">{{ $heading }}</flux:heading>
        <flux:text class="mt-2">{{ $text }}</flux:text>
      </div>
      <flux:input wire:model="title" :label="$label" autofocus/>
      <div class="flex justify-end gap-2">
        <flux:modal.close><flux:button variant="ghost">Atcelt</flux:button></flux:modal.close>
        <flux:button type="submit" variant="primary">Izveidot</flux:button>
      </div>
    </form>
  </flux:modal>
</div>
