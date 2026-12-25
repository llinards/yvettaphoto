<div>
  <x-admin.header title="Portfolio" :view="route('portfolio.index')">
    <x-admin.new-item button="Jauna sērija" heading="Jauna sērija" text="Apmeklētāji to neredz, kamēr neieslēdz “Redzama vietnē”."/>
  </x-admin.header>

  <flux:text class="mb-4">Velc aiz roktura, lai mainītu secību. Tāda pati tā ir vietnē.</flux:text>

  <ul wire:sort="sort" class="divide-y divide-zinc-200 border-y border-zinc-200">
    @foreach ($allSeries as $series)
      <li wire:key="series-{{ $series->id }}" wire:sort:item="{{ $series->id }}" class="flex items-center gap-3 bg-white py-3 sm:gap-5">
        <x-admin.handle/>
        <a href="{{ route('admin.series.edit', $series) }}" wire:navigate class="group flex min-w-0 flex-1 items-center gap-4 sm:gap-5">
          <span class="block size-16 shrink-0 overflow-hidden rounded-md bg-zinc-100 sm:size-20">
            @if ($series->cover?->isReady())
              <x-photo :photo="$series->cover" sizes="80px" class="size-full object-cover" style="object-position: {{ $series->cover->focus() }}"/>
            @endif
          </span>
          <span class="min-w-0">
            <span class="block font-medium text-zinc-900 group-hover:underline">{{ $series->fullTitle() }}</span>
            <span class="mt-1 block text-sm text-zinc-500">{{ $series->photos_count }} {{ $series->photos_count % 10 === 1 && $series->photos_count % 100 !== 11 ? 'bilde' : 'bildes' }}</span>
          </span>
        </a>
        @unless ($series->is_visible)
          <flux:badge size="sm" icon="eye-slash">Paslēpta</flux:badge>
        @endunless
      </li>
    @endforeach
  </ul>
</div>
