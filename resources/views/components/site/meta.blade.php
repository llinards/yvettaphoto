@props(['meta', 'site'])

@php
  $title = request()->routeIs('home') ? "{$site->name} | {$meta->title}" : "{$meta->title} | {$site->name}";
  $image = $meta->image ?? $site->cover;
  $address = rtrim(config('app.url').'/'.request()->path(), '/'); // The same on every domain that shows the site.
@endphp

<title>{{ $title }}</title>
@if ($meta->description)
  <meta name="description" content="{{ $meta->description }}">
  <link rel="canonical" href="{{ $address }}">
  <meta property="og:site_name" content="{{ config('app.name') }}">
  <meta property="og:type" content="{{ $meta->type }}">
  <meta property="og:locale" content="{{ $meta->language === 'lv' ? 'lv_LV' : 'en_GB' }}">
  <meta property="og:url" content="{{ $address }}">
  <meta property="og:title" content="{{ $meta->title }}">
  <meta property="og:description" content="{{ $meta->description }}">
  @if ($image)
    <meta property="og:image" content="{{ $image->shareUrl() }}">
    <meta property="og:image:width" content="{{ $image->shareSize()[0] }}">
    <meta property="og:image:height" content="{{ $image->shareSize()[1] }}">
    @if ($image->alt)
      <meta property="og:image:alt" content="{{ $image->alt }}">
    @endif
  @endif
  <meta name="twitter:card" content="summary_large_image">
@else
  <meta name="robots" content="noindex">
@endif
