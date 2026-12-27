@php use Illuminate\Support\Facades\Storage; @endphp
<x-layouts.app title="Berita" description="Kumpulan berita dan kegiatan terbaru dari Sekolah Tinggi Bisnis (STIBIS).">
    <section class="bg-navy py-16 md:py-20">
        <div class="container-page">
            <p class="font-label text-label-lg uppercase tracking-[0.14em] text-light-secondary">Kabar Kampus</p>
            <h1 class="mt-4 max-w-3xl font-display text-display-lg-mobile text-white md:text-display-lg">Berita STIBIS</h1>
            <p class="mt-5 max-w-2xl font-body text-body-lg text-white/80">Ikuti kabar terbaru seputar kegiatan akademik, kemitraan, dan prestasi komunitas STIBIS.</p>
        </div>
    </section>

    <section class="bg-light-background py-section">
        <div class="container-page">
            <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                <x-section-title eyebrow="Semua Berita" title="Informasi Terbaru" subtitle="Baca cerita dan perkembangan terbaru dari kampus Sekolah Tinggi Bisnis." />
                <form method="GET" class="flex w-full max-w-md items-center gap-3">
                    <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari berita..." class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                    <button type="submit" class="inline-flex items-center rounded bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary">Cari</button>
                </form>
            </div>
            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($news as $article)
                    <x-news-card
                        :title="$article->title"
                        :excerpt="$article->excerpt"
                        :image="$article->image ? Storage::disk(config('filesystems.default'))->url($article->image) : asset('images/news_expo.jpg')"
                        :date="$article->published_at?->translatedFormat('d F Y') ?? $article->created_at->translatedFormat('d F Y')"
                        :category="'Berita'"
                        :href="route('berita.show', $article->slug)"
                    />
                @empty
                    <div class="md:col-span-2 xl:col-span-3 rounded-md border border-light-outline-variant/60 bg-light-surface p-8 text-center font-body text-body-md text-light-on-surface-variant">Belum ada berita.</div>
                @endforelse
            </div>
            <div class="mt-8">{{ $news->links() }}</div>
        </div>
    </section>
</x-layouts.app>
