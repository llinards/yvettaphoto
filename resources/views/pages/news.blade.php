@extends('layouts.default', ['title' => 'News'])
@section('content')
  @include('inc.navbar', ['index' => false])
  <section>
    <div class="container">
      <div class="heading d-flex align-items-center justify-content-between">
        <div class="underline"></div>
        <h1 class="text-uppercase text-center main-header">{{ $page->title ?? 'News' }}</h1>
        <div class="underline"></div>
      </div>
      @foreach($posts as $post)
        <div class="row">
          <div class="col-lg col-sm-12 d-flex flex-column justify-content-center news-item-content">
            <h4 class="main-header mb-3">{{ $post->title }}</h4>
            {!! $post->body !!}
            <p class="small main-text">{{ $post->published_at->format('d/m/Y') }}</p>
          </div>
          <div class="col-lg col-sm-12 d-flex flex-column align-items-lg-end align-items-center justify-content-center">
            <div class="row justify-content-lg-end justify-content-center">
              @foreach($post->photos as $photo)
                <div class="col-sm-6 col-12 d-flex justify-content-center">
                  <x-photo :photo="$photo" sizes="(min-width: 992px) 270px, (min-width: 576px) 50vw, 100vw" class="img-fluid my-2" loading="lazy"/>
                </div>
              @endforeach
            </div>
          </div>
        </div>
        <hr>
      @endforeach
    </div>
  </section>
@stop
