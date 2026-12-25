@props(['series'])

@if ($series->title_lv)<span class="block">{{ $series->title }}</span><span class="block" lang="lv">{{ $series->title_lv }}</span>@elseif (App\Support\Language::of($series->title) === 'lv')<span lang="lv">{{ $series->title }}</span>@else{{ $series->title }}@endif
