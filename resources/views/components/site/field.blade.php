@props(['name', 'label', 'type' => 'text', 'multiline' => false])

@php($box = 'mt-1 block w-full border-b border-ink/50 bg-transparent py-2 transition-colors focus:border-ink focus:outline-none focus:shadow-[0_1px_0_var(--color-ink)] aria-invalid:border-error')

<div>
  <label for="contact-{{ $name }}" class="text-sm text-slate">{{ $label }}</label>
  @if ($multiline)
    <textarea id="contact-{{ $name }}" wire:model="{{ $name }}" rows="4" required @error($name) aria-invalid="true" aria-describedby="contact-{{ $name }}-error" @enderror class="{{ $box }} field-sizing-content min-h-32 resize-none"></textarea>
  @else
    <input id="contact-{{ $name }}" type="{{ $type }}" wire:model="{{ $name }}" required @error($name) aria-invalid="true" aria-describedby="contact-{{ $name }}-error" @enderror {{ $attributes->class($box) }}>
  @endif
  @error($name)<p id="contact-{{ $name }}-error" class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
</div>
