<x-site.layout :$meta>
  <div class="page-width pt-8 lg:pt-14">
    <h1 class="page-title">{{ $page->title }}</h1>
    <div class="group mt-8 grid gap-x-16 gap-y-10 lg:mt-14 lg:justify-start lg:grid-cols-[fit-content(40%)_auto_minmax(0,42rem)] xl:gap-x-24">
      <div class="grid content-start gap-y-10">
        <p>{!! App\Support\HiddenEmail::in('<a href="mailto:'.e($site->contact_email).'" class="quiet-link text-lg lg:text-xl">'.e($site->contact_email).'</a>') !!}</p>
        @foreach ($rows as $row)
          @foreach ($row as $section)
            <x-site.section-row :sections="collect([$section])"/>
          @endforeach
        @endforeach
      </div>
      <p data-or class="title text-lg text-slate group-has-data-sent:hidden lg:text-xl">{{ $site->text(App\Enums\SiteText::ContactOr) }}</p>
      <livewire:contact-form/>
    </div>
  </div>
</x-site.layout>
