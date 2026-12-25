@props(['title'])

<!DOCTYPE html>
<html lang="lv">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>{{ $title }} | {{ config('app.name') }}</title>
  @vite('resources/css/admin.css')
</head>
<body class="flex min-h-svh items-center justify-center bg-white p-6 font-sans text-zinc-800 antialiased">
  <main class="w-full max-w-sm space-y-8">
    <a href="{{ route('home') }}" class="block w-fit"><img src="/img/logo-black.png" width="1007" height="578" alt="Yvetta Photo" class="h-16 w-auto"></a>
    <flux:heading level="1" size="xl">{{ $title }}</flux:heading>
    @if (session('status'))
      <flux:callout variant="success" :heading="session('status')"/>
    @endif
    {{ $slot }}
  </main>
  @fluxScripts
</body>
</html>
