<x-layouts.app title="Program Studi" description="Daftar program studi Sekolah Tinggi Bisnis (STIBIS) untuk mempersiapkan pemimpin dan wirausaha masa depan.">
    <section class="bg-navy py-16 md:py-20">
        <div class="container-page">
            <p class="font-label text-label-lg uppercase tracking-[0.14em] text-light-secondary">Akademik</p>
            <h1 class="mt-4 max-w-3xl font-display text-display-lg-mobile text-white md:text-display-lg">Program Studi</h1>
            <p class="mt-5 max-w-2xl font-body text-body-lg text-white/80">Program studi STIBIS dirancang untuk membekali mahasiswa dengan kompetensi bisnis, kepemimpinan, dan jiwa kewirausahaan.</p>
        </div>
    </section>

    <section class="bg-light-background py-section">
        <div class="container-page">
            <x-section-title eyebrow="Pilihan Studi" title="Temukan Program yang Tepat" subtitle="Setiap program studi memadukan fondasi teori, praktik, dan pengalaman belajar yang relevan dengan industri." />
            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($programs as $program)
                    <article class="flex h-full flex-col rounded-md border border-light-outline-variant/60 bg-light-surface p-6 shadow-sm transition-all duration-state-change hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded bg-light-primary-container text-light-primary">
                                <span class="material-symbols-outlined text-[24px]">{{ $program['icon'] }}</span>
                            </div>
                            <span class="inline-flex items-center rounded-full bg-light-secondary-container px-3 py-1 font-label text-label-sm text-light-on-secondary-container">{{ $program['accreditation'] }}</span>
                        </div>
                        <h2 class="mt-5 font-headline text-title-lg text-light-on-surface">{{ $program['name'] }}</h2>
                        <p class="mt-3 flex-1 font-body text-body-md text-light-on-surface-variant">{{ $program['description'] }}</p>
                        <div class="mt-6 flex items-center gap-4 border-t border-light-outline-variant/60 pt-4 font-body text-body-sm text-light-outline">
                            <span class="inline-flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px]">schedule</span>
                                <span>{{ $program['duration'] }}</span>
                            </span>
                            <span class="inline-flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px]">workspace_premium</span>
                                <span>Gelar Sarjana</span>
                            </span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-light-surface py-section">
        <div class="container-page">
            <div class="rounded-lg border border-light-outline-variant/60 bg-light-primary-container/60 p-8 md:p-10">
                <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                    <div class="max-w-2xl">
                        <h2 class="font-headline text-headline-md text-light-on-surface">Butuh informasi lebih lanjut?</h2>
                        <p class="mt-3 font-body text-body-lg text-light-on-surface-variant">Tim STIBIS siap membantu Anda mengenal lebih dekat program studi dan peluang belajar di kampus.</p>
                    </div>
                    <a href="{{ route('profil') }}" class="inline-flex items-center justify-center self-start rounded bg-light-primary px-6 py-3 font-label text-label-lg text-light-on-primary shadow-sm transition-colors duration-state-change hover:bg-navy/90">
                        Kenali STIBIS
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
