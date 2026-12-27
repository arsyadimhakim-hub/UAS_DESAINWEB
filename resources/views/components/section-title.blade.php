@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'align' => 'left',
    'dark' => false,
])

@php
    $alignment = $align === 'center' ? 'text-center items-center' : 'text-left items-start';
    $titleColor = $dark ? 'text-white' : 'text-light-on-surface';
    $subtitleColor = $dark ? 'text-white/80' : 'text-light-on-surface-variant';
    $eyebrowColor = $dark ? 'text-light-secondary' : 'text-light-primary';
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col gap-3 ' . $alignment]) }}>
    @if($eyebrow)
        <p class="font-label text-label-lg uppercase tracking-[0.12em] {{ $eyebrowColor }}">{{ $eyebrow }}</p>
    @endif
    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg {{ $titleColor }}">{{ $title }}</h2>
    @if($subtitle)
        <p class="max-w-2xl font-body text-body-lg {{ $subtitleColor }}">{{ $subtitle }}</p>
    @endif
    @if(trim($slot))
        <div class="mt-2">{{ $slot }}</div>
    @endif
</div>
