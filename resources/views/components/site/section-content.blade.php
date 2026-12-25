@props(['section'])

@if ($photo = $section->cover)
  <div><x-photo :$photo sizes="(min-width: 1024px) 38vw, 92vw" class="h-auto" style="width: min(100%, {{ $photo->ratio() }} * 84svh, {{ $photo->width }}px)"/></div>
@endif

@if ($section->body || $section->body_lv)
  <div @class(['grid gap-x-16 gap-y-10', 'xl:grid-cols-2' => $section->body && $section->body_lv])>
    @if ($section->body)
      <x-site.text :html="$section->body"/>
    @endif
    @if ($section->body_lv)
      <x-site.text :html="$section->body_lv"/>
    @endif
  </div>
@endif
