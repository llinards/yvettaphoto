<x-admin-app-layout>
  <x-slot name="header">
    <h2>Aktualitātes</h2>
    <a href="{{route('admin.posts.create')}}" class="btn btn-success">Pievienot jaunu aktualitāti</a>
  </x-slot>
  <x-slot name="content">
    @if($posts->isNotEmpty())
      @foreach($posts as $post)
        <div class="col-sm-6 col-md-4 col-lg-3 mt-5">
          <form action="{{route('admin.posts.destroy', $post)}}" method="POST"
                class="d-flex justify-content-between align-items-center">
            @csrf
            @method('DELETE')
            <a href="{{route('admin.posts.edit', $post)}}" class="admin-action-icons p-0">
              <i class="fa-solid fa-circle-info"></i>
            </a>
            <button type="submit" onclick="return confirm('Vai tiešām vēlies dzēst aktualitāti un bildes tajā?');"
                    class="admin-action-icons p-0">
              <i class="fa-solid fa-trash-can"></i>
            </button>
          </form>
          <hr>
          <h5 class="text-center">{{ $post->title }}</h5>
        </div>
      @endforeach
    @else
      <div class="text-center w-100 mt-5">
        <p>Nav nevienas aktualitātes! Pievieno, lai kaut ko redzētu šeit! :)</p>
      </div>
    @endif
  </x-slot>
</x-admin-app-layout>
