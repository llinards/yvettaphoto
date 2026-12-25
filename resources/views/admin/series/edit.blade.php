<x-admin-app-layout>
  <x-slot name="header">
    <h2>Rediģēt kategoriju: <strong>{{ $series->title }}</strong></h2>
  </x-slot>
  <x-slot name="content">
    <div class="col-lg-6 offset-lg-3 col-12">
      <form action="{{route('admin.series.update', $series)}}" enctype="multipart/form-data" method="post">
        @csrf
        @method('PATCH')
        <div class="form-group">
          <label for="title" class="col-form-label">Kategorijas nosaukums</label>
          <input type="text" class="form-control" value="{{ $series->title }}" name="title"
                 id="title" placeholder="Kategorijas nosaukums šeit">
        </div>
        <div class="form-group">
          <label for="description">Kategorijas apraksts</label>
          <x-description-text-area name="description">{{ $series->description }}</x-description-text-area>
        </div>
        <div class="row">
          <div class="form-group col-lg-6 col-12">
            <label for="">Kategorijas esošā titulbilde</label>
            <x-photo :photo="$series->cover" sizes="270px" class="w-50 h-auto"/>
          </div>
          <div class="form-group col-lg-6 col-12">
            <label for="photo" class="col-form-label">Kategorijas jaunā titulbilde</label>
            <x-file-upload name="photo"/>
          </div>
        </div>
        <div class="form-group">
          <small class="form-text text-muted">Līdz 100 MB. Oriģināls paliek neskarts, izmērus lapai izveido automātiski.</small>
        </div>
        <div class="d-flex justify-content-between flex-wrap">
          <a class="btn btn-secondary" href="{{route('admin.series.index')}}">Atpakaļ</a>
          <button type="submit" class="btn btn-success">Atjaunot kategoriju</button>
        </div>
      </form>
    </div>
  </x-slot>
</x-admin-app-layout>
