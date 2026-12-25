<div class="modal fade" id="update-image-info-{{$photo->id}}">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-bottom-0">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <div class="container">
        <div class="row flex-column m-2">
          <div>
            <h5 class="font-weight-bold">Kamera:</h5>
            <p class="mb-2">{{ $photo->camera['make'] ?? 'N/A' }}</p>
            <p>{{ $photo->camera['model'] ?? 'N/A' }}</p>
          </div>
          <div>
            <h5 class="font-weight-bold">Kameras iestatījumi:</h5>
            <p class="mb-2">ISO: {{ $photo->camera['iso'] ?? 'N/A' }}</p>
            <p class="mb-2">ƒ: {{ $photo->camera['aperture'] ?? 'N/A' }}</p>
            <p class="mb-0">Exposure time: {{ $photo->camera['exposure'] ?? 'N/A' }}</p>
          </div>
          <hr class="w-100">
          <form action="{{route('admin.photos.update', $photo)}}" class="mb-2"
                enctype="multipart/form-data" method="post">
            @csrf
            @method('PATCH')
            <div class="row">
              <div class="col-6 form-group">
                <label for="title-{{ $photo->id }}" class="font-weight-bold">Bildes nosaukums</label>
                <input type="text" class="form-control" value="{{ $photo->title }}" name="title" id="title-{{ $photo->id }}">
              </div>
              <div class="col-6 form-group">
                <label for="alt-{{ $photo->id }}" class="font-weight-bold">Bildes "alt" vērtība:</label>
                <input type="text" class="form-control" value="{{ $photo->alt }}"
                       name="alt" id="alt-{{ $photo->id }}">
              </div>
            </div>
            <div class="d-flex justify-content-between">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Aizvērt</button>
              <button type="submit" class="btn btn-success">Saglabāt</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

