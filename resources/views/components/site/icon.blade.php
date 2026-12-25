@props(['name'])

<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.25"
     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->class('size-7') }}>
  <path d="{{ match ($name) {
    'menu' => 'M3.75 9h16.5m-16.5 6.75h16.5',
    'close' => 'M6 18 18 6M6 6l12 12',
    'previous' => 'M15.75 19.5 8.25 12l7.5-7.5',
    'down' => 'm19.5 8.25-7.5 7.5-7.5-7.5',
    'next' => 'm8.25 4.5 7.5 7.5-7.5 7.5',
  } }}"/>
</svg>
