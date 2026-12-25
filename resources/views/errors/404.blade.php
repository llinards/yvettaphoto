@use(App\Enums\SiteText)
@php($site = App\Models\Site::current())

<x-site.layout :meta="new App\Support\Seo\PageMeta($site->text(SiteText::NotFoundTitle))">
  <div class="page-width pt-8 lg:pt-14">
    <h1 class="page-title">{{ $site->text(SiteText::NotFoundTitle) }}</h1>
    <p class="mt-6 max-w-[60ch] text-lg leading-relaxed">{{ $site->text(SiteText::NotFoundText) }}</p>
    <p class="mt-8"><a href="{{ route('portfolio.index') }}" wire:navigate.hover class="quiet-link">Portfolio</a></p>
  </div>
</x-site.layout>
