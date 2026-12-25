@extends('layouts.default')
@section('content')
  @include('inc.navbar', ['index' => true])
  <section id="home" @if ($cover) style="background-image: url('{{ $cover->webUrl() }}')" @endif></section>
@stop
