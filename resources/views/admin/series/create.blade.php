<x-admin-app-layout>
  <x-slot name="header">
    <h2>Izveidot jaunu kategoriju</h2>
  </x-slot>
  <x-slot name="content">
    <div class="col-lg-6 offset-lg-3 col-12">
      <form action="{{route('admin.series.store')}}" enctype="multipart/form-data" method="post">
        @csrf
        <div class="form-group">
          <label for="title" class="col-form-label">Kategorijas nosaukums</label>
          <input type="text" class="form-control" value="{{ old('title') }}" name="title"
                 id="title" placeholder="Kategorijas nosaukums šeit">
        </div>
        <div class="form-group">
          <label for="description">Kategorijas apraksts</label>
          <x-description-text-area name="description">{{ old('description') }}</x-description-text-area>
        </div>
        <div class="form-group">
          <label for="photo" class="col-form-label">Kategorijas titulbilde</label>
          <x-file-upload name="photo"/>
          <small class="form-text text-muted">Līdz 100 MB. Oriģināls paliek neskarts, izmērus lapai izveido automātiski.</small>
        </div>
        <div class="d-flex justify-content-between">
          <a class="btn btn-secondary" href="{{route('admin.series.index')}}">Atpakaļ</a>
          <button type="submit" class="btn btn-success">Pievienot kategoriju</button>
        </div>
      </form>
    </div>
  </x-slot>
</x-admin-app-layout>
