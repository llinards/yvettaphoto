<x-site.layout :title="$page?->menuLabel() ?? 'News'">
  <div class="page-width pt-8 lg:pt-14">
    <h1 class="page-title">{{ $page->title ?? 'News' }}</h1>

    @foreach ($years as $year => $posts)
      <section class="mt-14 grid grid-cols-1 gap-x-12 gap-y-8 lg:mt-24 lg:grid-cols-[8rem_minmax(0,1fr)]">
        <h2 class="text-3xl font-extralight tracking-widest text-slate lg:sticky lg:top-10 lg:self-start">{{ $year }}</h2>
        <div class="grid grid-cols-1 gap-y-10 lg:gap-y-14">
          @foreach ($posts as $post)
            <x-site.post-row :$post :$site/>
          @endforeach
        </div>
      </section>
    @endforeach
  </div>
</x-site.layout>
