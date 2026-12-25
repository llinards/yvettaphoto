@extends('layouts.default', ['title' => 'Portfolio'])
@section('content')
  @include('inc.navbar', ['index' => false])
  <section id="portfolio" class="gallery-block grid-gallery">
    <div class="container">
      <div class="heading d-flex align-items-center justify-content-between">
        <div class="underline"></div>
        <h1 class="text-uppercase main-header">{{ $page->title ?? 'Portfolio' }}</h1>
        <div class="underline"></div>
      </div>
      <div class="row">
        @forelse ($allSeries as $series)
          <div class="category">
            <a href="{{ route('portfolio.show', $series) }}">
              <div class="category-image">
                <x-photo :photo="$series->cover" sizes="(min-width: 768px) 356px, 100vw" class="w-100 h-100"/>
              </div>
              <div class="category-title-overlay d-flex justify-content-center align-items-center">
                <h4 class="text-uppercase text-center text-white m-0 p-0">{{ $series->fullTitle() }}</h4>
              </div>
            </a>
          </div>
        @empty
          <div class="mx-auto">
            <p class="text-center">At the moment portfolio section is empty.</p>
          </div>
        @endforelse
      </div>
    </div>
  </section>
@endsection
