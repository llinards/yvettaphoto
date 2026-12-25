<x-admin-app-layout>
  <x-slot name="header">
    <h2>Mainīt titulbildi</h2>
  </x-slot>
  <x-slot name="content">
    <div class="col-lg-6 offset-lg-3 col-12">
      <form action="{{route('admin.cover.update')}}" enctype="multipart/form-data" method="post">
        @csrf
        @method('PUT')
        <x-photo :photo="$cover" sizes="540px" class="img-fluid"/>
        <div class="form-group">
          <label for="photo" class="col-form-label">Titulbilde</label>
          <x-file-upload name="photo"/>
          <small class="form-text text-muted">Līdz 100 MB. Oriģināls paliek neskarts, izmērus lapai izveido automātiski.</small>
        </div>
        <div class="d-flex justify-content-between">
          <a class="btn btn-secondary" href="/admin">Atpakaļ</a>
          <button type="submit" class="btn btn-success">Mainīt</button>
        </div>
      </form>
    </div>
  </x-slot>
</x-admin-app-layout>
