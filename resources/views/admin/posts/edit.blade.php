<x-admin-app-layout>
  <x-slot name="header">
    <h2>Rediģēt aktualitāti: <strong>{{ $post->title }}</strong></h2>
  </x-slot>
  <x-slot name="content">
    <div class="col-lg-6 offset-lg-3 col-12">
      <form action="{{route('admin.posts.update', $post)}}" enctype="multipart/form-data" id="update-news" method="post">
        @csrf
        @method('PATCH')
        <div class="form-group">
          <label for="title" class="col-form-label">Virsraksts</label>
          <input type="text" class="form-control" value="{{ $post->title }}" name="title"
                 id="title">
        </div>
        <div class="form-group">
          <label for="body">Saturs</label>
          <x-description-text-area name="body">{{ $post->body }}</x-description-text-area>
        </div>
        <div class="form-group">
          <label for="photos" class="col-form-label">Bildes</label>
          <x-file-upload name="photos" multiple/>
        </div>
        <div class="form-group">
          <small class="form-text text-muted">Līdz 100 MB. Oriģināls paliek neskarts, izmērus lapai izveido automātiski.</small>
        </div>
      </form>
      <div class="news-images">
        @foreach($post->photos as $photo)
          <div class="news-image">
            <form action="{{route('admin.photos.destroy', $photo)}}" method="POST"
                  class="d-flex justify-content-between align-items-center"
                  id="delete-news-image-{{$photo->id}}">
              @csrf
              @method('DELETE')
              <div class="form-group">
                <button type="submit" form="delete-news-image-{{$photo->id}}"
                        class="admin-action-icons p-0">
                  <i class="fa-solid fa-trash-can"></i>
                </button>
                <x-photo :photo="$photo" sizes="270px" class="img-fluid w-100 mb-3"/>
              </div>
            </form>
          </div>
        @endforeach
      </div>
      <div class="d-flex justify-content-between flex-wrap">
        <a class="btn btn-secondary" href="{{route('admin.posts.index')}}">Atpakaļ</a>
        <button type="submit" form="update-news" class="btn btn-success">Atjaunot aktualitāti</button>
      </div>
    </div>
  </x-slot>
</x-admin-app-layout>

