@props(['title' => null, 'overPhoto' => false])

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>{{ $title ? "{$title} | " : '' }}{{ config('app.name') }}</title>
  @fonts
  @vite(['resources/css/site.css', 'resources/js/site.js'])
</head>
<body class="flex min-h-svh flex-col bg-white font-sans text-base font-normal">
  <x-site.header :over-photo="$overPhoto"/>
  <main class="flex-1">{{ $slot }}</main>
  <x-site.footer/>
</body>
</html>
