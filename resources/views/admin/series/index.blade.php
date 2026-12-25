<x-admin-app-layout>
  <x-slot name="header">
    <h2>Kategorijas</h2>
    <a href="{{route('admin.series.create')}}" class="btn btn-success">Pievienot jaunu kategoriju</a>
  </x-slot>
  <x-slot name="content">
    @if($allSeries->isNotEmpty())
      @foreach($allSeries as $series)
        <div class="col-sm-6 col-md-4 col-lg-3 mt-5">
          <form action="{{route('admin.series.destroy', $series)}}" method="POST"
                class="d-flex justify-content-between align-items-center">
            @csrf
            @method('DELETE')
            <a href="{{route('admin.series.edit', $series)}}" class="admin-action-icons p-0">
              <i class="fa-solid fa-circle-info"></i>
            </a>
            <a href="{{route('admin.series.photos.index', $series)}}" class="admin-action-icons p-0">
              <i class="fa-solid fa-images"></i>
            </a>
            <button type="submit" onclick="return confirm('Vai tiešām vēlies dzēst kategoriju un bildes tajā?');"
                    class="admin-action-icons p-0">
              <i class="fa-solid fa-trash-can"></i>
            </button>
          </form>
          <x-photo :photo="$series->cover" sizes="255px" class="w-100 h-auto"/>
          <hr>
          <h5 class="text-center">{{ $series->title }}</h5>
        </div>
      @endforeach
    @else
      <div class="text-center w-100 mt-5">
        <p>Nav nevienas kategorijas! Pievieno, lai kaut ko redzētu šeit! :)</p>
      </div>
    @endif
  </x-slot>
</x-admin-app-layout>
