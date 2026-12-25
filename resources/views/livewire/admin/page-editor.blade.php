<div>
  <x-admin.header :title="$page->menuLabel()" :back="route('admin.pages.index')" :view="$page->url()" savable>
    @if ($page->type === App\Enums\PageType::Content)
      <flux:switch wire:model="is_visible" label="Redzama vietnē" align="left"/>
    @endif
  </x-admin.header>

  <div class="max-w-6xl space-y-10">
    <x-admin.group title="Nosaukumi">
      <div class="grid max-w-4xl gap-x-8 gap-y-6 md:grid-cols-2">
        <flux:input wire:model="title" label="Virsraksts lapā"/>
        <flux:input wire:model="menu_title" label="Nosaukums izvēlnē" :placeholder="$title"/>
      </div>
    </x-admin.group>

    @if ($page->type->hasSections())
      <x-admin.group title="Saturs" text="Lapa sastāv no sadaļām. Velc aiz roktura, lai mainītu to secību. Ja uzreiz aiz attēla ir teksts, lielā ekrānā tie stāv blakus.">
        <div wire:sort="sort" class="space-y-5">
          @foreach ($sections as $section)
            <div wire:key="section-{{ $section->id }}" wire:sort:item="{{ $section->id }}" class="rounded-xl border border-zinc-200 bg-white p-4 sm:p-6">
              <div class="mb-5 flex flex-wrap items-center gap-3">
                <x-admin.handle class="-ml-2"/>
                <flux:heading>{{ $section->type->label() }}</flux:heading>
                <flux:spacer/>
                <flux:switch wire:model="texts.{{ $section->id }}.is_visible" label="Redzama" align="left"/>
                <x-admin.delete :name="'delete-section-'.$section->id" :action="'deleteSection('.$section->id.')'" button="Dzēst" heading="Dzēst šo sadaļu?" text="Tiks izdzēsts tās teksts un bilde. To nevar atsaukt."/>
              </div>

              <div class="space-y-6">
                @if ($section->type === App\Enums\SectionType::ReadMore)
                  <flux:text class="-mt-3">Apmeklētāji sākumā redz tikai pogu. Kad uz tās uzspiež, atveras teksts un bilde.</flux:text>
                  <flux:input wire:model="texts.{{ $section->id }}.label" label="Pogas teksts" class="max-w-xs"/>
                @endif
                @if ($section->type->hasPhoto())
                  <livewire:admin.single-photo :owner="$section" :can-be-removed="$section->type->hasText()" :key="'section-photo-'.$section->id"/>
                @endif
                @if ($section->type->hasText())
                  <div class="grid gap-x-8 gap-y-6 xl:grid-cols-2">
                    <flux:editor wire:model="texts.{{ $section->id }}.body" label="Teksts angliski" toolbar="heading | bold italic underline | bullet ordered blockquote | link ~ undo redo"/>
                    <flux:editor wire:model="texts.{{ $section->id }}.body_lv" label="Teksts latviski" toolbar="heading | bold italic underline | bullet ordered blockquote | link ~ undo redo"/>
                  </div>
                @endif
              </div>
            </div>
          @endforeach
        </div>

        <div class="mt-5 flex flex-wrap items-center gap-2">
          <flux:text class="mr-1">Pievienot:</flux:text>
          @foreach (App\Enums\SectionType::cases() as $type)
            <flux:button size="sm" :icon="$type->icon()" wire:click="addSection('{{ $type->value }}')">{{ $type->label() }}</flux:button>
          @endforeach
        </div>
      </x-admin.group>
    @endif

    @if ($siteTextFields)
      <x-admin.group :title="$page->type === App\Enums\PageType::Contact ? 'Saziņas forma' : 'Uzraksti'">
        <x-admin.site-texts :texts="$siteTextFields"/>
      </x-admin.group>
    @endif

    <x-admin.group title="Meklētājiem">
      <x-admin.search-description :automatic="$page->automaticSearchDescription()"/>
    </x-admin.group>

    @if ($page->type === App\Enums\PageType::Content)
      <div class="border-t border-zinc-200 pt-6">
        <x-admin.delete button="Dzēst lapu" heading="Dzēst lapu “{{ $page->title }}”?" text="Kopā ar to tiks izdzēsts viss tās saturs. To nevar atsaukt."/>
      </div>
    @endif
  </div>
</div>
