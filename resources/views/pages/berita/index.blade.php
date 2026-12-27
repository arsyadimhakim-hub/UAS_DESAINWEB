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
            <x-section-title eyebrow="Semua Berita" title="Informasi Terbaru" subtitle="Baca cerita dan perkembangan terbaru dari kampus Sekolah Tinggi Bisnis." />
            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($news as $article)
                    <x-news-card
                        :title="$article['title']"
                        :excerpt="$article['excerpt']"
                        :image="$article['image']"
                        :date="$article['date']"
                        :category="$article['category']"
                        :href="route('berita.show', $article['slug'])"
                    />
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
