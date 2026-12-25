@use(App\Enums\SectionType)
@props(['sections'])

@if ($sections->count() === 2)
  <div class="grid gap-x-16 gap-y-10 lg:grid-cols-[minmax(0,2fr)_minmax(0,3fr)]">
    @foreach ($sections as $section)
      <x-site.section-content :$section/>
    @endforeach
  </div>
@elseif ($sections->first()->type === SectionType::ReadMore)
  <details class="group">
    <summary class="flex w-fit cursor-pointer list-none items-center gap-2 border border-ink/40 py-3 pr-5 pl-7 transition-colors hover:border-ink [&::-webkit-details-marker]:hidden">
      {{ $sections->first()->label }}
      <x-site.icon name="down" class="size-5 transition-transform group-open:rotate-180"/>
    </summary>
    <div class="mt-10 grid gap-x-16 gap-y-10 lg:grid-cols-[minmax(0,2fr)_minmax(0,3fr)]">
      <x-site.section-content :section="$sections->first()"/>
    </div>
  </details>
@else
  <x-site.section-content :section="$sections->first()"/>
@endif
