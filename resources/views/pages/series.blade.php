@extends('layouts.default', ['title' => $series->fullTitle()])
@section('content')
  @include('inc.navbar', ['index' => false, 'photos' => true])
  <section id="photos">
    <div class="container">
      <div class="heading d-flex align-items-center justify-content-between">
        <div class="underline"></div>
        <h1 class="text-uppercase text-center main-header">
          {{ $series->fullTitle() }}
        </h1>
        <div class="underline"></div>
      </div>
      @if(isset($series->description))
        <div class="row mx-auto">
          <div class="lead main-text">
            {!! $series->description !!}
            @if ($series->description_lv)
              <hr>
              <div lang="lv">{!! $series->description_lv !!}</div>
            @endif
          </div>
        </div>
      @endif
      <div class="row pt-3 grid mx-auto">
        <div class="grid-sizer"></div>
        @foreach($photos as $photo)
          <div class="grid-item">
            <a
              data-fslightbox="series"
              href="{{ $photo->webUrl() }}" data-type="image"
            >
              <x-photo :photo="$photo" sizes="(min-width: 992px) 340px, (min-width: 576px) 50vw, 100vw" class="img-fluid gallery-image"/>
            </a>
            @if(isset($photo->title))
              <div class="img-title mt-2">
                <h5 class="main-header text-center text-uppercase">{{ $photo->title }}</h5>
              </div>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  </section>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const grid = document.querySelector('.grid');

      if (!grid) {
        console.warn('Grid element not found');
        return;
      }

      const galleryImages = document.querySelectorAll('.gallery-image');
      let loadedCount = 0;

      galleryImages.forEach((image) => {
        image.addEventListener('load', () => {
          loadedCount++;
          if (loadedCount === galleryImages.length) {
            new Masonry(grid, {
              itemSelector: '.grid-item',
              columnWidth: '.grid-sizer',
              gutter: 35,
              percentPosition: true
            });
          }
        });

        if (image.complete) {
          image.dispatchEvent(new Event('load'));
        }
      });
    });
  </script>
@endsection
