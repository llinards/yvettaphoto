<div>
  <x-admin.header title="Sākumlapa" :view="route('home')" savable/>

  <div class="max-w-6xl space-y-10">
    <x-admin.group title="Titulbilde" text="Tā aizpilda visu ekrānu. Spied uz bildes vietā, kurai vienmēr jābūt redzamai, arī telefonā.">
      <div x-bind:data-tone="$wire.cover_tone">
        <livewire:admin.single-photo :owner="$site" :crops="['screen', 'phone']" key="home-cover"/>
      </div>
    </x-admin.group>

    <x-admin.group title="Uz titulbildes">
      <div class="max-w-2xl space-y-6">
        <flux:radio.group wire:model="cover_tone" variant="segmented" label="Teksta un logo krāsa" class="max-w-xs">
          <flux:radio value="dark" label="Tumša"/>
          <flux:radio value="light" label="Gaiša"/>
        </flux:radio.group>
        <flux:input wire:model="name" label="Vārds"/>
        <flux:input wire:model="intro" label="Ievada teikums"/>
      </div>
    </x-admin.group>

    <x-admin.group title="Zem titulbildes" text="Tur redzamas trīs jaunākās sērijas un jaunākā ziņa.">
      <x-admin.site-texts :$texts/>
    </x-admin.group>

    <x-admin.group title="Meklētājiem">
      <div class="space-y-6">
        <x-admin.site-texts :texts="$searchTexts"/>
        <x-admin.search-description :automatic="$site->automaticSearchDescription()"/>
      </div>
    </x-admin.group>
  </div>
</div>
