<div>
  <x-admin.header title="Lapas un izvēlne">
    <x-admin.new-item button="Jauna lapa" heading="Jauna lapa" text="Apmeklētāji to neredz, kamēr neieslēdz “Redzama vietnē”."/>
  </x-admin.header>

  <flux:text class="mb-4">Izvēlne vietnē ir tādā pašā secībā. Velc aiz roktura, lai to mainītu.</flux:text>

  <ul wire:sort="sort" class="divide-y divide-zinc-200 border-y border-zinc-200">
    @foreach ($pages as $page)
      <li wire:key="page-{{ $page->id }}" wire:sort:item="{{ $page->id }}" class="flex items-center gap-3 bg-white py-3 sm:gap-5">
        <x-admin.handle/>
        <a href="{{ route('admin.pages.edit', $page) }}" wire:navigate class="group min-w-0 flex-1">
          <span class="block font-medium text-zinc-900 group-hover:underline">{{ $page->menuLabel() }}</span>
          <span class="mt-0.5 block truncate text-sm text-zinc-500">{{ parse_url($page->url(), PHP_URL_PATH) ?? '/' }}</span>
        </a>
        @unless ($page->is_visible)
          <flux:badge size="sm" icon="eye-slash">Paslēpta</flux:badge>
        @endunless
        <div wire:sort:ignore>
          <flux:switch :checked="$page->is_in_menu" wire:click="toggleMenu({{ $page->id }})" label="Izvēlnē" align="left"/>
        </div>
      </li>
    @endforeach
  </ul>
</div>
