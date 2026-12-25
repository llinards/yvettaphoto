<div>
  <x-admin.header title="Iestatījumi" savable/>

  <div class="max-w-4xl space-y-10">
    <x-admin.group title="Logo" text="Vislabāk PNG ar caurspīdīgu fonu.">
      <livewire:admin.single-photo :owner="$site" collection="logo" can-be-removed key="logo"/>
    </x-admin.group>

    <x-admin.group title="Akcenta krāsa" text="Saitēm un pogām. Uz balta fona labi salasāmas ir tumšas krāsas.">
      <flux:color-picker wire:model="accent_color" class="max-w-xs"/>
    </x-admin.group>

    <x-admin.group title="Saziņa" text="Uz šo adresi pienāk ziņas no saziņas formas.">
      <flux:input wire:model="contact_email" type="email" label="E-pasts" class="max-w-md"/>
    </x-admin.group>

    <x-admin.group title="Sociālie tīkli">
      <div class="space-y-3">
        @foreach ($links as $index => $link)
          <div wire:key="link-{{ $index }}" class="flex items-start gap-2">
            <div class="grid flex-1 gap-2 sm:grid-cols-[12rem_1fr]">
              <flux:field><flux:input wire:model="links.{{ $index }}.label" placeholder="Instagram" aria-label="Nosaukums"/><flux:error name="links.{{ $index }}.label"/></flux:field>
              <flux:field><flux:input wire:model="links.{{ $index }}.url" placeholder="https://" aria-label="Adrese"/><flux:error name="links.{{ $index }}.url"/></flux:field>
            </div>
            <flux:button variant="subtle" icon="trash" wire:click="removeLink({{ $index }})" aria-label="Noņemt saiti"/>
          </div>
        @endforeach
        <flux:button size="sm" icon="plus" wire:click="addLink">Pievienot saiti</flux:button>
      </div>
    </x-admin.group>

    <x-admin.group title="Kājene">
      <flux:textarea wire:model="footer" rows="5" label="Autortiesību teksts"/>
    </x-admin.group>

    <x-admin.group title="Neatrasta lapa" text="To redz, ja adrese ir kļūdaina vai lapa ir izdzēsta.">
      <x-admin.site-texts :$texts/>
    </x-admin.group>

    <x-admin.group title="Meklētājiem">
      <x-admin.search-description/>
    </x-admin.group>
  </div>
</div>
