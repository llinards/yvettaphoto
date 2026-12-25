@props(['series'])

@if ($series->title_lv)<span class="block">{{ $series->title }}</span><span class="block" lang="lv">{{ $series->title_lv }}</span>@else{{ $series->title }}@endif
