<div>
  <x-admin.header title="Ziņas" :view="route('news.index')">
    <x-admin.new-item button="Jauna ziņa" heading="Jauna ziņa" text="Apmeklētāji to neredz, kamēr neieslēdz “Redzama vietnē”." label="Virsraksts"/>
  </x-admin.header>

  <ul class="divide-y divide-zinc-200 border-y border-zinc-200">
    @foreach ($posts as $post)
      <li wire:key="post-{{ $post->id }}" class="flex items-center gap-5 py-3">
        <a href="{{ route('admin.posts.edit', $post) }}" wire:navigate class="group flex min-w-0 flex-1 items-center gap-4 sm:gap-5">
          <span class="block size-16 shrink-0 overflow-hidden rounded-md bg-zinc-100">
            @if ($post->photos->first()?->isReady())
              <x-photo :photo="$post->photos->first()" sizes="64px" loading="lazy" class="size-full object-cover"/>
            @endif
          </span>
          <span class="min-w-0">
            <span class="block font-medium text-zinc-900 group-hover:underline">{{ $post->title }}</span>
            <span class="mt-1 block text-sm text-zinc-500">{{ $post->published_at->format('d.m.Y.') }}</span>
          </span>
        </a>
        @unless ($post->is_visible)
          <flux:badge size="sm" icon="eye-slash">Paslēpta</flux:badge>
        @endunless
      </li>
    @endforeach
  </ul>
</div>
