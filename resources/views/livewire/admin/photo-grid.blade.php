<div @if ($this->photos->contains(fn ($photo) => ! $photo->isReady())) wire:poll.2s @endif>
  <div wire:ignore x-data="photoUploads">
    <flux:file-upload multiple x-on:change="send($el)">
      <flux:file-upload.dropzone heading="Ievelc bildes šeit vai izvēlies tās" text="JPG, PNG, TIFF, HEIC, WebP vai AVIF, katra līdz 100 MB" with-progress inline/>
    </flux:file-upload>
    <div x-show="total" x-cloak role="status" class="mt-3 flex items-center gap-2 text-sm text-zinc-600">
      <flux:icon.loading variant="mini"/>
      <span x-text="`Augšupielādē un sagatavo ${current}. failu no ${total}…`"></span>
    </div>
    <template x-for="name in failed">
      <flux:callout variant="danger" icon="x-mark" class="mt-3">
        <flux:callout.heading x-text="`${name}: neizdevās augšupielādēt. Mēģini vēlreiz.`"></flux:callout.heading>
      </flux:callout>
    </template>
  </div>
  @foreach ($problems as $problem)
    <flux:callout variant="danger" icon="x-mark" :heading="$problem" class="mt-3"/>
  @endforeach

  @if ($this->photos->isNotEmpty())
    <ul wire:sort="sort" class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
      @foreach ($this->photos as $photo)
        <li wire:key="photo-{{ $photo->id }}" wire:sort:item="{{ $photo->id }}" class="relative">
          <button type="button" wire:click="open({{ $photo->id }})" class="flex aspect-square w-full items-center justify-center rounded-lg bg-zinc-100 p-2 hover:bg-zinc-200" aria-label="Atvērt {{ $loop->iteration }}. bildi">
            @if ($photo->isReady())
              <x-photo :photo="$photo" sizes="(min-width: 1280px) 220px, (min-width: 640px) 30vw, 45vw" loading="lazy" class="max-h-full w-auto max-w-full"/>
            @else
              <span class="flex flex-col items-center gap-2 text-sm text-zinc-500"><flux:icon.loading/>Tiek apstrādāta…</span>
            @endif
          </button>
          <x-admin.handle class="absolute top-1.5 left-1.5 bg-white/90 shadow-xs"/>
          @if (in_array($photo->id, $newPhotoIds, true))
            <flux:badge size="sm" color="green" variant="solid" icon="check" class="pointer-events-none absolute right-1.5 bottom-1.5">Jauna</flux:badge>
          @endif
        </li>
      @endforeach
    </ul>
  @endif

  <flux:modal name="photo" flyout class="w-full max-w-lg">
    @if ($photo = $this->openPhoto)
      <form wire:submit="save" class="space-y-6">
        <flux:heading size="lg">Bilde</flux:heading>
        @if ($photo->isReady())
          <x-photo :photo="$photo" sizes="480px" class="mx-auto h-auto max-h-[45vh] w-auto max-w-full bg-zinc-100"/>
        @endif
        <flux:text>
          {{ $photo->width }} × {{ $photo->height }} px, {{ Number::fileSize($photo->size, maxPrecision: 1) }}
          @if ($photo->camera)
            <br>{{ collect([$photo->camera['model'] ?? null, $photo->camera['lens'] ?? null, isset($photo->camera['aperture']) ? 'f/'.$photo->camera['aperture'] : null, isset($photo->camera['exposure']) ? $photo->camera['exposure'].' s' : null, isset($photo->camera['iso']) ? 'ISO '.$photo->camera['iso'] : null])->filter()->implode(', ') }}
          @endif
        </flux:text>
        <flux:input wire:model="title" label="Nosaukums"/>
        <flux:textarea wire:model="alt" rows="3" label="Attēla apraksts" description="Nav obligāts. Ko bildē redz, vienā teikumā angliski. To izmanto Google un cilvēki, kuri bildi neredz."/>
        <div class="flex justify-end gap-2">
          <flux:modal.close><flux:button variant="ghost">Atcelt</flux:button></flux:modal.close>
          <flux:button type="submit" variant="primary">Saglabāt</flux:button>
        </div>
      </form>

      <div class="mt-8 flex flex-wrap gap-2 border-t border-zinc-200 pt-6">
        @if ($owner instanceof App\Models\Series)
          <flux:button size="sm" icon="star" wire:click="useAsCover">Izmantot kā titulbildi</flux:button>
        @endif
        <flux:button size="sm" icon="arrow-down-tray" wire:click="download">Lejupielādēt oriģinālu</flux:button>
        <x-admin.delete name="delete-photo" button="Dzēst" heading="Dzēst šo bildi?" text="Tiks izdzēsts arī tās oriģināls. To nevar atsaukt."/>
      </div>
    @endif
  </flux:modal>
</div>
