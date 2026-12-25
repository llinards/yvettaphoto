@use(App\Enums\SiteText)

<div>
  @if ($isSent)
    <p role="status" data-sent class="text-lg leading-relaxed lg:text-xl">{{ $site->text(SiteText::ContactThanks) }}</p>
  @else
    <form wire:submit="send" novalidate class="grid gap-8">
      <x-honeypot livewire-model="trap"/>
      <x-site.field name="name" :label="$site->text(SiteText::ContactName)" autocomplete="name"/>
      <x-site.field name="email" type="email" :label="$site->text(SiteText::ContactEmail)" autocomplete="email"/>
      <x-site.field name="message" multiline :label="$site->text(SiteText::ContactMessage)"/>
      <div>
        <button type="submit" class="min-w-40 bg-accent px-10 py-3.5 text-white transition-opacity hover:opacity-80 data-loading:pointer-events-none data-loading:opacity-50">{{ $site->text(SiteText::ContactSend) }}</button>
        @error('form')<p role="alert" class="mt-4 text-error">{{ $message }}</p>@enderror
      </div>
    </form>
  @endif
</div>
