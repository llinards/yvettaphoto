<div>
  <x-admin.header :title="$post->title" :back="route('admin.posts.index')" :view="route('news.show', $post)" savable>
    <flux:switch wire:model="is_visible" label="Redzama vietnē" align="left"/>
  </x-admin.header>

  <div class="max-w-4xl space-y-10">
    <x-admin.group title="Ziņa">
      <div class="space-y-6">
        <flux:input wire:model="title" label="Virsraksts"/>
        <flux:date-picker wire:model="date" label="Datums" locale="lv" class="max-w-xs"/>
        <flux:editor wire:model="body" label="Teksts" toolbar="heading | bold italic underline | bullet ordered blockquote | link ~ undo redo"/>
      </div>
    </x-admin.group>

    <x-admin.group title="Bildes" text="Velc aiz roktura, lai mainītu secību. Spied uz bildes, lai pievienotu aprakstu, lejupielādētu vai dzēstu to.">
      <livewire:admin.photo-grid :owner="$post" :key="'photos-'.$post->id"/>
    </x-admin.group>

    <x-admin.group title="Meklētājiem">
      <x-admin.search-description :automatic="$post->automaticSearchDescription()"/>
    </x-admin.group>

    <div class="border-t border-zinc-200 pt-6">
      <x-admin.delete button="Dzēst ziņu" heading="Dzēst ziņu “{{ $post->title }}”?" text="Kopā ar to tiks izdzēstas visas tās bildes. To nevar atsaukt."/>
    </div>
  </div>
</div>
