<x-site.layout :title="$page->menuLabel()">
  <article class="page-width pt-8 lg:pt-14">
    <h1 class="page-title">{{ $page->title }}</h1>
    <div class="mt-8 grid grid-cols-1 gap-y-14 lg:mt-14 lg:gap-y-20">
      @foreach ($rows as $row)
        <x-site.section-row :sections="$row"/>
      @endforeach
    </div>
  </article>
</x-site.layout>
