@props(['meta', 'overPhoto' => false])

<!DOCTYPE html>
<html lang="en" wire:transition.navigate>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <x-site.meta :$meta :$site/>
  <link rel="icon" href="/favicon.ico" sizes="48x48">
  <link rel="icon" href="/favicon.svg" type="image/svg+xml">
  <link rel="apple-touch-icon" href="/apple-touch-icon.png">
  @fonts
  <style>:root { --accent: {{ $site->accent_color }} }</style>
  @vite(['resources/css/site.css', 'resources/js/site.js'])
  @livewireStyles
  <x-site.analytics/>
</head>
<body class="flex min-h-svh flex-col bg-white font-sans text-base font-normal">
  <x-site.header :$site :$menu :$overPhoto/>
  <main class="flex-1">{{ $slot }}</main>
  <x-site.footer :$site :$menu/>
  @if ($meta->schema)
    <script type="application/ld+json">{!! $meta->schemaJson() !!}</script>
  @endif
  @livewireScripts
</body>
</html>
