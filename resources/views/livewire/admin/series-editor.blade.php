<div>
  <x-admin.header :title="$series->title" :back="route('admin.series.index')" :view="route('portfolio.show', $series)" savable>
    <flux:switch wire:model="is_visible" label="Redzama vietnē" align="left"/>
  </x-admin.header>

  <div class="max-w-6xl space-y-10">
    <x-admin.group title="Bildes" text="Velc aiz roktura, lai mainītu secību. Spied uz bildes, lai pievienotu aprakstu, lejupielādētu vai dzēstu to.">
      <livewire:admin.photo-grid :owner="$series" :key="'photos-'.$series->id"/>
    </x-admin.group>

    <x-admin.group title="Titulbilde" text="To rāda portfolio lapā kvadrātā. Spied uz bildes vietā, kurai vienmēr jābūt redzamai.">
      <livewire:admin.single-photo :owner="$series" :crops="['square']" :key="'cover-'.$series->id"/>
    </x-admin.group>

    <x-admin.group title="Nosaukums un teksts" text="Latviešu lauki nav obligāti. Ja tie ir aizpildīti, vietnē abas valodas rāda blakus.">
      <div class="grid gap-x-8 gap-y-6 xl:grid-cols-2">
        <flux:input wire:model="title" label="Nosaukums angliski"/>
        <flux:input wire:model="title_lv" label="Nosaukums latviski"/>
        <flux:editor wire:model="description" label="Teksts angliski" toolbar="heading | bold italic underline | bullet ordered blockquote | link ~ undo redo"/>
        <flux:editor wire:model="description_lv" label="Teksts latviski" toolbar="heading | bold italic underline | bullet ordered blockquote | link ~ undo redo"/>
      </div>
      <flux:text class="mt-6">Adrese: {{ route('portfolio.show', $series) }}. Tā nemainās arī tad, ja maini nosaukumu.</flux:text>
    </x-admin.group>

    <x-admin.group title="Meklētājiem">
      <x-admin.search-description :automatic="$series->automaticSearchDescription()"/>
    </x-admin.group>

    <div class="border-t border-zinc-200 pt-6">
      <x-admin.delete button="Dzēst sēriju" heading="Dzēst sēriju “{{ $series->title }}”?" text="Kopā ar to tiks izdzēstas visas tās bildes. To nevar atsaukt."/>
    </div>
  </div>
</div>
