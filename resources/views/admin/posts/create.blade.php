<x-admin-app-layout>
  <x-slot name="header">
    <h2>Izveidot jaunu aktualitāti</h2>
  </x-slot>
  <x-slot name="content">
    <div class="col-lg-6 offset-lg-3 col-12">
      <form action="{{route('admin.posts.store')}}" enctype="multipart/form-data" method="post">
        @csrf
        <div class="form-group">
          <label for="title" class="col-form-label">Virsraksts</label>
          <input type="text" class="form-control" value="{{ old('title') }}" name="title"
                 id="title" placeholder="Virsraksts">
        </div>
        <div class="form-group">
          <label for="body">Saturs</label>
          <x-description-text-area name="body">{{ old('body') }}</x-description-text-area>
        </div>
        <div class="form-group">
          <label for="photos" class="col-form-label">Bildes</label>
          <x-file-upload name="photos" multiple/>
          <small class="form-text text-muted">Līdz 100 MB. Oriģināls paliek neskarts, izmērus lapai izveido automātiski.</small>
        </div>
        <div class="d-flex justify-content-between">
          <a class="btn btn-secondary" href="{{route('admin.posts.index')}}">Atpakaļ</a>
          <button type="submit" class="btn btn-success">Pievienot aktualitāti</button>
        </div>
      </form>
    </div>
  </x-slot>
</x-admin-app-layout>

