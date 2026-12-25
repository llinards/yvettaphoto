@props(['html'])

<div {{ $attributes->class('statement max-w-[65ch]') }}>{!! App\Support\RichText::forPage($html) !!}</div>
