@props(['series'])

{{-- Bilingual titles are stored as "English / Latviski". Each language gets its own line. --}}
@foreach (explode(' / ', $series->title, 2) as $part)<span class="block" @if ($loop->index === 1) lang="lv" @endif>{{ $part }}</span>@endforeach
