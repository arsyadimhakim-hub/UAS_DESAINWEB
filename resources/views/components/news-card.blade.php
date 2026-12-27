@props([
    'title',
    'excerpt',
    'image',
    'date',
    'category' => null,
    'href',
])

<article {{ $attributes->merge(['class' => 'group flex h-full flex-col overflow-hidden rounded-md border border-light-outline-variant/60 bg-light-surface shadow-sm transition-all duration-state-change hover:-translate-y-0.5 hover:shadow-md']) }}>
    <a href="{{ $href }}" class="block aspect-video w-full overflow-hidden bg-light-surface-container" aria-label="Baca berita: {{ $title }}">
        <img src="{{ $image }}" alt="{{ $title }}" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]" loading="lazy">
    </a>
    <div class="flex flex-1 flex-col gap-3 p-6">
        <div class="flex flex-wrap items-center gap-3">
            @if($category)
                <span class="inline-flex items-center rounded-full bg-light-primary-container px-3 py-1 font-label text-label-sm text-light-on-primary-container">{{ $category }}</span>
            @endif
            <p class="font-label text-label-md text-light-primary">{{ $date }}</p>
        </div>
        <h3 class="font-headline text-title-lg text-light-on-surface">
            <a href="{{ $href }}" class="transition-colors duration-state-change hover:text-light-primary">{{ $title }}</a>
        </h3>
        <p class="font-body text-body-md text-light-on-surface-variant">{{ $excerpt }}</p>
        <div class="mt-auto pt-2">
            <a href="{{ $href }}" class="inline-flex items-center gap-2 font-label text-label-lg text-light-primary transition-colors duration-state-change hover:text-navy/80">
                <span>Baca Selengkapnya</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </div>
</article>
