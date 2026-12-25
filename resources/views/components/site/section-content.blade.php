@props(['section'])

@if ($photo = $section->cover)
  <div><x-photo :$photo sizes="(min-width: 1024px) 38vw, 92vw" class="h-auto" style="width: min(100%, {{ $photo->ratio() }} * 84svh, {{ $photo->width }}px)"/></div>
@endif

@if ($section->body || $section->body_lv)
  <div @class(['grid gap-x-16 gap-y-10', 'xl:grid-cols-2' => $section->body && $section->body_lv])>
    @if ($section->body)
      <div class="statement max-w-[65ch]">{!! $section->body !!}</div>
    @endif
    @if ($section->body_lv)
      <div class="statement max-w-[65ch]" lang="lv">{!! $section->body_lv !!}</div>
    @endif
  </div>
@endif
