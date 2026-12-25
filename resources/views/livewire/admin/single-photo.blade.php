<div @if ($this->photo && ! $this->photo->isReady()) wire:poll.2s @endif
     x-on:dragover.prevent x-on:drop.prevent="$event.dataTransfer.files.length && $wire.$upload('upload', $event.dataTransfer.files[0])">
  <div @class(['flex flex-wrap items-start gap-x-8 gap-y-6', 'mb-4' => $this->photo || $collection === 'logo'])>
    @if ($photo = $this->photo)
      @if (! $photo->isReady())
        <div class="flex h-48 w-72 flex-col items-center justify-center gap-2 rounded-lg bg-zinc-100 text-sm text-zinc-500"><flux:icon.loading/>Tiek apstrādāta…</div>
      @elseif ($crops === [])
        <x-photo :photo="$photo" sizes="320px" class="h-auto max-h-64 w-auto max-w-full rounded-lg bg-zinc-100"/>
      @else
        <button type="button" class="relative block max-w-full cursor-crosshair" aria-label="Izvēlēties svarīgāko vietu bildē. Ar bultiņām to var pārvietot."
                x-on:click="const box = $el.getBoundingClientRect(); if ($event.detail) $wire.setFocus(Math.round(($event.clientX - box.left) / box.width * 100), Math.round(($event.clientY - box.top) / box.height * 100))"
                x-on:keydown.left.prevent="$wire.setFocus({{ $photo->focus_x - 5 }}, {{ $photo->focus_y }})"
                x-on:keydown.right.prevent="$wire.setFocus({{ $photo->focus_x + 5 }}, {{ $photo->focus_y }})"
                x-on:keydown.up.prevent="$wire.setFocus({{ $photo->focus_x }}, {{ $photo->focus_y - 5 }})"
                x-on:keydown.down.prevent="$wire.setFocus({{ $photo->focus_x }}, {{ $photo->focus_y + 5 }})">
          <x-photo :photo="$photo" sizes="480px" class="h-auto max-h-80 w-auto max-w-full rounded-lg"/>
          <span class="pointer-events-none absolute size-7 -translate-1/2 rounded-full border-2 border-white shadow-[0_0_0_2px_rgb(0_0_0/0.6)]" style="left: {{ $photo->focus_x }}%; top: {{ $photo->focus_y }}%"></span>
        </button>

        <div class="flex items-end gap-4">
          @foreach ($crops as $crop)
            <figure>
              <div @class(['relative overflow-hidden rounded-md bg-zinc-100', match ($crop) { 'phone' => 'aspect-[9/19] w-24', 'screen' => 'aspect-[16/9] w-56 sm:w-72', 'square' => 'aspect-square w-40' }])>
                <x-photo :photo="$photo" sizes="320px" alt="" class="size-full object-cover" style="object-position: {{ $photo->focus() }}"/>
                @if ($owner instanceof App\Models\Site)
                  <span class="absolute bottom-[8%] left-[6%] text-[0.625rem] font-light tracking-[0.16em] text-[#231f20] uppercase in-data-[tone=light]:text-white">{{ $owner->name }}</span>
                @endif
              </div>
              <figcaption class="mt-2 text-sm text-zinc-500">{{ match ($crop) { 'phone' => 'Telefonā', 'screen' => 'Datorā', 'square' => 'Portfolio' } }}</figcaption>
            </figure>
          @endforeach
        </div>
      @endif
    @elseif ($collection === 'logo')
      <img src="/img/logo-black.png" width="1007" height="578" alt="Pašreizējais logo" class="h-28 w-auto">
    @endif
  </div>

  <div class="flex flex-wrap items-center gap-2">
    <input type="file" wire:model="upload" x-ref="file" accept="{{ App\Support\Photos\PhotoUpload::accept() }}" class="hidden">
    <flux:button size="sm" icon="arrow-up-tray" x-on:click="$refs.file.click()">{{ $photo ? 'Nomainīt bildi' : 'Izvēlēties bildi' }}</flux:button>
    @if ($photo && $canBeRemoved)
      <flux:button size="sm" variant="subtle" icon="trash" wire:click="remove" wire:confirm="Noņemt šo bildi?">Noņemt</flux:button>
    @endif
    <x-admin.uploading target="upload"/>
  </div>
  <flux:error name="upload"/>

  @if ($photo && $collection === 'cover')
    <div class="mt-6 max-w-2xl">
      @if ($photo->source_id)
        <flux:heading>Attēla apraksts</flux:heading>
        <flux:text class="mt-1">{{ $photo->alt ?? 'Bildei vēl nav apraksta.' }}</flux:text>
        <flux:text class="mt-1">Titulbilde izmanto tās pašas bildes aprakstu no saraksta.</flux:text>
        <flux:button size="sm" icon="pencil-square" class="mt-3" wire:click="$dispatch('open-photo', { id: {{ $photo->source_id }} })">Labot aprakstu</flux:button>
      @else
        <flux:input wire:model.live.blur="alt" label="Attēla apraksts" placeholder="Nav obligāts. Ko bildē redz, vienā teikumā angliski"/>
      @endif
    </div>
  @endif
</div>
