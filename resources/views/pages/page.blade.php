@extends('layouts.default', ['title' => $page->menuLabel()])
@section('content')
  @include('inc.navbar', ['index' => false])
  <section>
    <div class="container">
      <div class="heading d-flex align-items-center justify-content-between">
        <div class="underline"></div>
        <h1 class="text-uppercase text-center main-header">{{ $page->title }}</h1>
        <div class="underline"></div>
      </div>
      @include('inc.sections')
    </div>
  </section>
@stop
