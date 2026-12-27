@php use Illuminate\Support\Facades\Storage; @endphp
<x-layouts.app :title="$article->title" :description="$article->excerpt">
    <section class="bg-navy py-16 md:py-20">
        <div class="container-page">
            <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-2 font-label text-label-lg text-white/80 transition-colors duration-state-change hover:text-white">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Berita</span>
            </a>
            <div class="mt-6 flex flex-wrap items-center gap-3">
                <span class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 font-label text-label-sm text-white ring-1 ring-white/20">Berita</span>
                <p class="font-label text-label-md text-white/75">{{ $article->published_at?->translatedFormat('d F Y') ?? $article->created_at->translatedFormat('d F Y') }}</p>
            </div>
            <h1 class="mt-4 max-w-4xl font-display text-display-lg-mobile text-white md:text-display-lg">{{ $article->title }}</h1>
            <p class="mt-5 max-w-3xl font-body text-body-lg text-white/80">{{ $article->excerpt }}</p>
        </div>
    </section>

    <section class="bg-light-background py-section">
        <div class="container-page">
            <div class="grid grid-cols-1 gap-10 xl:grid-cols-12">
                <article class="xl:col-span-8">
                    <div class="overflow-hidden rounded-lg border border-light-outline-variant/60 bg-light-surface-container shadow-sm">
                        <img src="{{ $article->image ? Storage::disk(config('filesystems.default'))->url($article->image) : asset('images/news_expo.jpg') }}" alt="{{ $article->title }}" class="aspect-video w-full object-cover">
                    </div>
                    <div class="mt-8 rounded-md border border-light-outline-variant/60 bg-light-surface p-6 md:p-8">
                        <div class="flex flex-wrap items-center gap-4 border-b border-light-outline-variant/60 pb-5 text-light-on-surface-variant">
                            <span class="inline-flex items-center gap-2 font-body text-body-sm"><span class="material-symbols-outlined text-[18px] text-light-primary">person</span><span>STIBIS</span></span>
                            <span class="inline-flex items-center gap-2 font-body text-body-sm"><span class="material-symbols-outlined text-[18px] text-light-primary">calendar_today</span><span>{{ $article->published_at?->translatedFormat('d F Y') ?? $article->created_at->translatedFormat('d F Y') }}</span></span>
                        </div>
                        <div class="mt-6 space-y-5 font-body text-body-lg text-light-on-surface-variant">
                            @foreach (preg_split("/\n\s*\n/", trim($article->content)) as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>
                </article>
                <aside class="xl:col-span-4">
                    <div class="rounded-md border border-light-outline-variant/60 bg-light-surface p-6">
                        <h2 class="font-headline text-headline-sm text-light-on-surface">Berita Lainnya</h2>
                        <div class="mt-5 space-y-5">
                            @foreach ($related as $item)
                                <a href="{{ route('berita.show', $item->slug) }}" class="group flex gap-4">
                                    <div class="h-20 w-24 flex-none overflow-hidden rounded bg-light-surface-container">
                                        <img src="{{ $item->image ? Storage::disk(config('filesystems.default'))->url($item->image) : asset('images/news_seminar.jpg') }}" alt="{{ $item->title }}" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]" loading="lazy">
                                    </div>
                                    <div>
                                        <p class="font-label text-label-sm text-light-primary">{{ $item->published_at?->translatedFormat('d F Y') ?? $item->created_at->translatedFormat('d F Y') }}</p>
                                        <h3 class="mt-1 font-headline text-[15px] leading-6 text-light-on-surface transition-colors duration-state-change group-hover:text-light-primary">{{ $item->title }}</h3>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        <div class="mt-6 border-t border-light-outline-variant/60 pt-5">
                            <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-2 font-label text-label-lg text-light-primary transition-colors duration-state-change hover:text-navy/80">
                                <span>Lihat Semua Berita</span>
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.app>
