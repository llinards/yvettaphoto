<!DOCTYPE html>
<html lang="lv">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>{{ $title ?? 'Admin' }} | {{ config('app.name') }}</title>
  @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="min-h-screen bg-white font-sans text-zinc-800 antialiased">
  <flux:sidebar sticky collapsible="mobile" class="border-r border-zinc-200 bg-zinc-50">
    <flux:sidebar.header>
      <a href="{{ route('admin.index') }}" wire:navigate class="px-2">
        <img src="/img/logo-black.png" width="1007" height="578" alt="Yvetta Photo" class="h-11 w-auto">
      </a>
      <flux:sidebar.collapse class="lg:hidden"/>
    </flux:sidebar.header>

    <flux:sidebar.nav>
      <flux:sidebar.item icon="photo" :href="route('admin.series.index')" :current="request()->routeIs('admin.series.*')" wire:navigate>Portfolio</flux:sidebar.item>
      <flux:sidebar.item icon="newspaper" :href="route('admin.posts.index')" :current="request()->routeIs('admin.posts.*')" wire:navigate>Ziņas</flux:sidebar.item>
      <flux:sidebar.item icon="document-text" :href="route('admin.pages.index')" :current="request()->routeIs('admin.pages.*')" wire:navigate>Lapas un izvēlne</flux:sidebar.item>
      <flux:sidebar.item icon="home" :href="route('admin.home')" :current="request()->routeIs('admin.home')" wire:navigate>Sākumlapa</flux:sidebar.item>
      <flux:sidebar.item icon="cog-6-tooth" :href="route('admin.settings')" :current="request()->routeIs('admin.settings')" wire:navigate>Iestatījumi</flux:sidebar.item>
    </flux:sidebar.nav>

    <flux:sidebar.spacer/>

    <flux:sidebar.nav>
      <flux:sidebar.item icon="arrow-top-right-on-square" :href="route('home')" target="_blank">Skatīt vietni</flux:sidebar.item>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <flux:sidebar.item as="button" type="submit" icon="arrow-right-start-on-rectangle">Iziet</flux:sidebar.item>
      </form>
    </flux:sidebar.nav>
  </flux:sidebar>

  <flux:header class="border-b border-zinc-200 lg:hidden">
    <flux:sidebar.toggle icon="bars-2" inset="left"/>
    <img src="/img/logo-black.png" width="1007" height="578" alt="" class="ml-2 h-9 w-auto">
  </flux:header>

  <flux:main>
    {{ $slot }}
  </flux:main>

  @persist('toast')
    <flux:toast position="bottom end"/>
  @endpersist

  @fluxScripts
</body>
</html>
