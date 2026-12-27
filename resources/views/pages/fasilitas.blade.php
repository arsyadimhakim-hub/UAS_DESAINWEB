<x-layouts.app title="Fasilitas" description="Fasilitas kampus Sekolah Tinggi Bisnis (STIBIS) untuk mendukung pembelajaran dan kewirausahaan mahasiswa.">
    <section class="bg-navy py-16 md:py-20">
        <div class="container-page">
            <p class="font-label text-label-lg uppercase tracking-[0.14em] text-light-secondary">Lingkungan Kampus</p>
            <h1 class="mt-4 max-w-3xl font-display text-display-lg-mobile text-white md:text-display-lg">Fasilitas Kampus</h1>
            <p class="mt-5 max-w-2xl font-body text-body-lg text-white/80">Fasilitas STIBIS dirancang untuk mendukung proses belajar, kolaborasi, dan pengembangan ide bisnis mahasiswa.</p>
        </div>
    </section>

    <section class="bg-light-background py-section">
        <div class="container-page">
            <x-section-title eyebrow="Fasilitas Kami" title="Ruang untuk Belajar dan Berkarya" subtitle="Dari ruang kolaborasi hingga perpustakaan, setiap fasilitas hadir untuk menunjang pengalaman belajar yang produktif." />
            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($facilities as $facility)
                    <article class="group overflow-hidden rounded-md border border-light-outline-variant/60 bg-light-surface shadow-sm transition-all duration-state-change hover:-translate-y-0.5 hover:shadow-md">
                        <div class="aspect-[4/3] overflow-hidden bg-light-surface-container">
                            <img src="{{ $facility['image'] }}" alt="{{ $facility['name'] }}" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]" loading="lazy">
                        </div>
                        <div class="p-6">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded bg-light-primary-container text-light-primary">
                                    <span class="material-symbols-outlined text-[20px]">{{ $facility['icon'] }}</span>
                                </div>
                                <h2 class="font-headline text-title-lg text-light-on-surface">{{ $facility['name'] }}</h2>
                            </div>
                            <p class="mt-4 font-body text-body-md text-light-on-surface-variant">{{ $facility['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-light-surface py-section">
        <div class="container-page">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                <div class="rounded-md border border-light-outline-variant/60 bg-light-background p-6">
                    <p class="font-display text-headline-lg text-light-primary">Modern</p>
                    <p class="mt-2 font-body text-body-md text-light-on-surface-variant">Ruang belajar nyaman dengan dukungan fasilitas yang relevan untuk pembelajaran masa kini.</p>
                </div>
                <div class="rounded-md border border-light-outline-variant/60 bg-light-background p-6">
                    <p class="font-display text-headline-lg text-light-primary">Kolaboratif</p>
                    <p class="mt-2 font-body text-body-md text-light-on-surface-variant">Area diskusi dan kerja bersama untuk mendorong ide, tim, dan proyek mahasiswa.</p>
                </div>
                <div class="rounded-md border border-light-outline-variant/60 bg-light-background p-6">
                    <p class="font-display text-headline-lg text-light-primary">Mendukung Usaha</p>
                    <p class="mt-2 font-body text-body-md text-light-on-surface-variant">Lingkungan kampus yang terhubung dengan inkubator bisnis untuk menumbuhkan startup.</p>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
