<x-admin-app-layout>
  <x-slot name="header">
    <h2>Bildes kategorijā - <strong>{{$series->title}}</strong></h2>
  </x-slot>
  <x-slot name="content">
    <div class="col-12">
      <form action="{{route('admin.series.photos.store', $series)}}" enctype="multipart/form-data" method="post">
        @csrf
        <div class="form-group">
          <label for="photos" class="col-form-label">Pievieno jaunas bildes</label>
          <x-file-upload name="photos" multiple/>
          <small class="form-text text-muted">Līdz 100 MB. Oriģināls paliek neskarts, izmērus lapai izveido automātiski.</small>
        </div>
        <div class="d-flex justify-content-end">
          <button type="submit" class="btn btn-success">Pievienot</button>
        </div>
      </form>
    </div>
    <div class="col-12 mt-5">
      <div class="gallery-images">
        @foreach($series->photos as $photo)
          <div class="gallery-image">
            <form action="{{route('admin.photos.destroy', $photo)}}" method="POST"
                  class="d-flex justify-content-between align-items-center">
              @csrf
              @method('DELETE')
              <button type="button" data-toggle="modal" data-target="#update-image-info-{{$photo->id}}"
                      class="admin-action-icons p-0">
                <i class="fa-solid fa-circle-info"></i>
              </button>
              <button type="submit" class="admin-action-icons p-0">
                <i class="fa-solid fa-trash-can"></i>
              </button>
            </form>
            <x-photo :photo="$photo" sizes="350px" class="img-fluid w-100 mb-3" loading="lazy"/>
          </div>
          @include('admin.series.photo-details')
        @endforeach
      </div>
      <div class="d-flex">
        <a class="btn btn-secondary" href="{{route('admin.series.index')}}">Atpakaļ</a>
      </div>
    </div>
  </x-slot>
</x-admin-app-layout>
