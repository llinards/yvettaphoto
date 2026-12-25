@props(['site', 'alt'])

@if ($site->logo)
  <img src="{{ $site->logo->webUrl() }}" width="{{ $site->logo->width }}" height="{{ $site->logo->height }}" alt="{{ $alt }}" {{ $attributes->class('w-auto bg-transparent') }}>
@else
  <img src="/img/logo-black.png" width="1007" height="578" alt="{{ $alt }}" {{ $attributes->class('w-auto bg-transparent') }}>
@endif
