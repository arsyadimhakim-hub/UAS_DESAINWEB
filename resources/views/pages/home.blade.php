@php use Illuminate\Support\Str; use Illuminate\Support\Facades\Storage; @endphp
<x-layouts.app title="Beranda" description="Portal resmi Sekolah Tinggi Bisnis (STIBIS). Pendidikan bisnis berkualitas, fasilitas modern, dan inkubator bisnis mahasiswa.">
    <section class="relative overflow-hidden bg-navy text-white" x-data="{
            active: 0,
            slides: {{ Js::from($heroSlides) }},
            timer: null,
            start() { this.timer = setInterval(() => this.next(), 5500); },
            stop() { if (this.timer) { clearInterval(this.timer); this.timer = null; } },
            go(index) { this.active = index; this.stop(); this.start(); },
            next() { this.active = (this.active + 1) % this.slides.length; },
            prev() { this.active = (this.active - 1 + this.slides.length) % this.slides.length; }
        }" x-init="start()" @mouseenter="stop()" @mouseleave="start()" aria-label="Sorotan utama">
        <div class="relative min-h-[560px] md:min-h-[640px]">
            <template x-for="(slide, index) in slides" :key="index">
                <div class="absolute inset-0" x-show="active === index" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
                    <img :src="slide.image" :alt="slide.title" class="h-full w-full object-cover" :loading="index === 0 ? 'eager' : 'lazy'">
                    <div class="absolute inset-0 bg-gradient-to-r from-navy/90 via-navy/75 to-navy/35"></div>
                    <div class="absolute inset-0 bg-navy/20"></div>
                </div>
            </template>
            <div class="container-page relative z-10 flex min-h-[560px] items-center py-16 md:min-h-[640px]">
                <div class="max-w-3xl">
                    <p class="font-label text-label-lg uppercase tracking-[0.14em] text-light-secondary" x-text="slides[active].eyebrow"></p>
                    <h1 class="mt-4 font-display text-display-lg-mobile text-white md:text-display-lg" x-text="slides[active].title"></h1>
                    <p class="mt-5 max-w-2xl font-body text-body-lg text-white/85 md:text-[18px] md:leading-[30px]" x-text="slides[active].description"></p>
                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        <a :href="slides[active].primary_url" class="inline-flex items-center justify-center rounded bg-light-secondary px-6 py-3 font-label text-label-lg text-light-on-secondary shadow-sm transition-colors duration-state-change hover:bg-gold/90" x-text="slides[active].primary_label"></a>
                        <a :href="slides[active].secondary_url" class="inline-flex items-center justify-center rounded border border-white/35 bg-white/5 px-6 py-3 font-label text-label-lg text-white transition-colors duration-state-change hover:bg-white/10" x-text="slides[active].secondary_label"></a>
                    </div>
                    <div class="mt-10 flex items-center gap-4">
                        <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded border border-white/30 bg-white/5 text-white transition-colors duration-state-change hover:bg-white/10" @click="prev(); stop(); start();" aria-label="Slide sebelumnya"><span class="material-symbols-outlined text-[20px]">arrow_back</span></button>
                        <div class="flex items-center gap-2" aria-label="Indikator slide">
                            <template x-for="(slide, index) in slides" :key="'dot-' + index">
                                <button type="button" class="h-2.5 rounded-full transition-all duration-state-change" :class="active === index ? 'w-8 bg-light-secondary' : 'w-2.5 bg-white/45 hover:bg-white/70'" @click="go(index)" :aria-label="'Ke slide ' + (index + 1)" :aria-pressed="active === index"></button>
                            </template>
                        </div>
                        <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded border border-white/30 bg-white/5 text-white transition-colors duration-state-change hover:bg-white/10" @click="next(); stop(); start();" aria-label="Slide berikutnya"><span class="material-symbols-outlined text-[20px]">arrow_forward</span></button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="sambutan" class="bg-light-surface py-section">
        <div class="container-page">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-2 lg:gap-14">
                <div class="relative">
                    <div class="overflow-hidden rounded-lg border border-light-outline-variant/60 bg-light-surface-container shadow-sm">
                        <img src="{{ asset('images/ketua_portrait.jpg') }}" alt="Ketua Sekolah Tinggi Bisnis STIBIS" class="aspect-[4/5] w-full object-cover">
                    </div>
                    <div class="absolute -bottom-5 -right-2 rounded-md bg-light-primary px-5 py-4 text-light-on-primary shadow-md md:-right-5">
                        <p class="font-display text-title-lg">Dr. Ahmad Santoso, M.M.</p>
                        <p class="mt-1 font-body text-body-sm text-white/80">Ketua STIBIS</p>
                    </div>
                </div>
                <div>
                    <x-section-title eyebrow="Sambutan Ketua" title="Menyambut Generasi Pemimpin Bisnis" subtitle="Selamat datang di portal resmi Sekolah Tinggi Bisnis (STIBIS)." />
                    <div class="mt-6 space-y-4 font-body text-body-lg text-light-on-surface-variant">
                        <p>Kami berkomitmen memadukan ketajaman teori ekonomi dengan praktik bisnis nyata melalui kurikulum kolaboratif dan ekosistem Inkubator Bisnis kampus. STIBIS hadir sebagai rumah bagi mahasiswa yang ingin tumbuh menjadi profesional sekaligus wirausaha yang berintegritas.</p>
                        <p>Melalui dukungan dosen praktisi, jejaring industri, dan fasilitas pembelajaran modern, kami mendorong setiap mahasiswa untuk berani berinovasi, membangun solusi, dan memberi dampak bagi masyarakat.</p>
                    </div>
                    <div class="mt-8">
                        <a href="{{ route('profil') }}" class="inline-flex items-center gap-2 rounded border border-light-outline-variant bg-light-surface px-5 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-state-change hover:bg-light-primary-container">
                            <span>Selengkapnya tentang STIBIS</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-light-background py-section">
        <div class="container-page">
            <x-section-title align="center" eyebrow="Arah & Tujuan" title="Visi dan Misi STIBIS" subtitle="Landasan kami dalam mencetak lulusan yang kompeten, berkarakter, dan berjiwa wirausaha." />
            <div class="mt-10 grid grid-cols-1 gap-6 lg:grid-cols-2">
                <div class="rounded-md border border-light-outline-variant/60 bg-light-surface p-8 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded bg-light-primary-container text-light-primary"><span class="material-symbols-outlined text-[24px]">visibility</span></div>
                    <h3 class="mt-5 font-headline text-headline-sm text-light-on-surface">Visi</h3>
                    <p class="mt-3 font-body text-body-lg text-light-on-surface-variant">Menjadi sekolah tinggi bisnis unggul yang menghasilkan pemimpin dan wirausaha berintegritas, inovatif, serta berdaya saing nasional.</p>
                </div>
                <div class="rounded-md border border-light-outline-variant/60 bg-light-surface p-8 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded bg-light-secondary-container text-light-on-secondary-container"><span class="material-symbols-outlined text-[24px]">flag</span></div>
                    <h3 class="mt-5 font-headline text-headline-sm text-light-on-surface">Misi</h3>
                    <ul class="mt-3 space-y-3 font-body text-body-md text-light-on-surface-variant">
                        <li class="flex gap-3"><span class="material-symbols-outlined mt-0.5 text-[18px] text-light-primary">check_circle</span><span>Menyelenggarakan pendidikan bisnis yang berkualitas dan relevan dengan kebutuhan industri.</span></li>
                        <li class="flex gap-3"><span class="material-symbols-outlined mt-0.5 text-[18px] text-light-primary">check_circle</span><span>Mengembangkan riset dan pengabdian yang memberi manfaat bagi masyarakat dan dunia usaha.</span></li>
                        <li class="flex gap-3"><span class="material-symbols-outlined mt-0.5 text-[18px] text-light-primary">check_circle</span><span>Mengakselerasi lahirnya startup mahasiswa melalui pendampingan Inkubator Bisnis terstruktur.</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-light-surface py-section">
        <div class="container-page">
            <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                <x-section-title eyebrow="Akademik" title="Program Studi Unggulan" subtitle="Pilihan program studi yang dirancang untuk menjawab kebutuhan dunia bisnis." />
                <a href="{{ route('program-studi') }}" class="inline-flex items-center gap-2 self-start font-label text-label-lg text-light-primary transition-colors duration-state-change hover:text-navy/80"><span>Lihat Semua Program</span><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span></a>
            </div>
            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($programs as $program)
                    <article class="flex h-full flex-col rounded-md border border-light-outline-variant/60 bg-light-surface p-6 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded bg-light-primary-container text-light-primary"><span class="material-symbols-outlined text-[24px]">school</span></div>
                            <span class="inline-flex items-center rounded-full bg-light-secondary-container px-3 py-1 font-label text-label-sm text-light-on-secondary-container">{{ $program->accreditation }}</span>
                        </div>
                        <h3 class="mt-5 font-headline text-title-lg text-light-on-surface">{{ $program->name }}</h3>
                        <p class="mt-1 font-body text-body-sm text-light-outline">{{ $program->degree }}</p>
                        <p class="mt-3 flex-1 font-body text-body-md text-light-on-surface-variant">{{ $program->description }}</p>
                        <div class="mt-6 flex items-center justify-between border-t border-light-outline-variant/60 pt-4">
                            <span class="font-body text-body-sm text-light-outline">Akreditasi {{ $program->accreditation }}</span>
                            <a href="{{ route('program-studi') }}" class="inline-flex items-center gap-1 font-label text-label-md text-light-primary transition-colors duration-state-change hover:text-navy/80"><span>Pelajari</span><span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span></a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-light-background py-section">
        <div class="container-page">
            <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                <x-section-title eyebrow="Lingkungan Belajar" title="Fasilitas Kampus" subtitle="Fasilitas penunjang pembelajaran dan pengembangan kewirausahaan mahasiswa." />
                <a href="{{ route('fasilitas') }}" class="inline-flex items-center gap-2 self-start font-label text-label-lg text-light-primary transition-colors duration-state-change hover:text-navy/80"><span>Lihat Semua Fasilitas</span><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span></a>
            </div>
            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($facilities as $facility)
                    <article class="group overflow-hidden rounded-md border border-light-outline-variant/60 bg-light-surface shadow-sm">
                        <div class="aspect-[4/3] overflow-hidden bg-light-surface-container">
                            <img src="{{ $facility->image ? Storage::disk(config('filesystems.default'))->url($facility->image) : asset('images/facility_library.jpg') }}" alt="{{ $facility->name }}" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]" loading="lazy">
                        </div>
                        <div class="p-6">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-[20px] text-light-primary">apartment</span>
                                <h3 class="font-headline text-title-lg text-light-on-surface">{{ $facility->name }}</h3>
                            </div>
                            <p class="mt-3 font-body text-body-md text-light-on-surface-variant">{{ Str::limit($facility->description, 110) }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-light-surface py-section">
        <div class="container-page">
            <div class="grid grid-cols-1 gap-10 xl:grid-cols-12">
                <div class="xl:col-span-8">
                    <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                        <x-section-title eyebrow="Kabar Kampus" title="Berita Terbaru" subtitle="Informasi terbaru seputar kegiatan akademik, kemitraan, dan prestasi STIBIS." />
                        <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-2 self-start font-label text-label-lg text-light-primary transition-colors duration-state-change hover:text-navy/80"><span>Lihat Semua Berita</span><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span></a>
                    </div>
                    <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($news as $article)
                            <x-news-card
                                :title="$article->title"
                                :excerpt="$article->excerpt"
                                :image="$article->image ? Storage::disk(config('filesystems.default'))->url($article->image) : asset('images/news_expo.jpg')"
                                :date="$article->published_at?->translatedFormat('d F Y') ?? $article->created_at->translatedFormat('d F Y')"
                                :category="'Berita'"
                                :href="route('berita.show', $article->slug)"
                            />
                        @endforeach
                    </div>
                </div>
                <div class="xl:col-span-4">
                    <x-section-title eyebrow="Informasi" title="Pengumuman" subtitle="Pengumuman penting bagi mahasiswa dan calon mahasiswa." />
                    <div class="mt-8 space-y-4">
                        @foreach ($announcements as $announcement)
                            <article class="rounded-md border border-light-outline-variant/60 bg-light-background p-5">
                                <p class="font-label text-label-md text-light-primary">{{ $announcement->published_at?->translatedFormat('d F Y') ?? $announcement->created_at->translatedFormat('d F Y') }}</p>
                                <h3 class="mt-2 font-headline text-title-md text-light-on-surface">{{ $announcement->title }}</h3>
                                <p class="mt-2 font-body text-body-md text-light-on-surface-variant">{{ Str::limit(strip_tags($announcement->content), 100) }}</p>
                            </article>
                        @endforeach
                        <a href="{{ route('pengumuman') }}" class="inline-flex items-center gap-2 pt-2 font-label text-label-lg text-light-primary transition-colors duration-state-change hover:text-navy/80"><span>Lihat Semua Pengumuman</span><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="inkubator" class="bg-light-background py-section">
        <div class="container-page">
            <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                <x-section-title eyebrow="Kewirausahaan" title="Inkubator Bisnis STIBIS" subtitle="Mendampingi ide mahasiswa menjadi bisnis nyata melalui bimbingan, jejaring, dan ekosistem inovasi." />
                <a href="{{ route('inkubator') }}" class="inline-flex items-center gap-2 self-start font-label text-label-lg text-light-primary transition-colors duration-state-change hover:text-navy/80"><span>Lihat Direktori Inkubator</span><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span></a>
            </div>
            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($startups as $startup)
                    <article class="overflow-hidden rounded-md border border-light-outline-variant/60 bg-light-surface shadow-sm transition-all duration-state-change hover:-translate-y-0.5 hover:shadow-md">
                        <div class="aspect-video overflow-hidden bg-light-surface-container">
                            <img src="{{ $startup->image ? Storage::disk(config('filesystems.default'))->url($startup->image) : asset('images/startup_batik.jpg') }}" alt="{{ $startup->name }}" class="h-full w-full object-cover" loading="lazy">
                        </div>
                        <div class="p-6">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center rounded-full bg-light-secondary-container px-3 py-1 font-label text-label-sm text-light-on-secondary-container">{{ $startup->category }}</span>
                                <span class="inline-flex items-center rounded-full {{ $startup->status === 'Berkembang' ? 'bg-success-container text-on-success-container' : ($startup->status === 'Berjalan' ? 'bg-warning-container text-on-warning-container' : 'bg-light-primary-container text-light-on-primary-container') }} px-3 py-1 font-label text-label-sm">{{ $startup->status }}</span>
                                @if ($startup->is_featured)
                                    <span class="inline-flex items-center rounded-full bg-navy px-3 py-1 font-label text-label-sm text-light-secondary">Unggulan</span>
                                @endif
                            </div>
                            <h3 class="mt-4 font-headline text-title-lg text-light-on-surface">{{ $startup->name }}</h3>
                            <p class="mt-1 font-body text-body-sm text-light-outline">{{ $startup->product_name }} &bull; {{ $startup->founder }}</p>
                            <p class="mt-3 font-body text-body-md text-light-on-surface-variant">{{ Str::limit($startup->description, 110) }}</p>
                            <a href="{{ route('inkubator.show', $startup->slug) }}" class="mt-4 inline-flex items-center gap-2 font-label text-label-md text-light-primary hover:underline">Lihat Detail <span class="material-symbols-outlined text-[16px]">arrow_forward</span></a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-navy py-section">
        <div class="container-page">
            <div class="flex flex-col items-start justify-between gap-8 rounded-lg border border-white/10 bg-white/5 p-8 md:flex-row md:items-center md:p-10">
                <div class="max-w-2xl">
                    <p class="font-label text-label-lg uppercase tracking-[0.14em] text-light-secondary">Bergabung Bersama STIBIS</p>
                    <h2 class="mt-3 font-headline text-headline-lg-mobile text-white md:text-headline-lg">Siap Menjadi Bagian dari Generasi Bisnis Berikutnya?</h2>
                    <p class="mt-4 font-body text-body-lg text-white/80">Temukan program studi yang tepat dan kembangkan potensi kewirausahaanmu bersama ekosistem STIBIS.</p>
                </div>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('program-studi') }}" class="inline-flex items-center justify-center rounded bg-light-secondary px-6 py-3 font-label text-label-lg text-light-on-secondary shadow-sm transition-colors duration-state-change hover:bg-gold/90">Lihat Program Studi</a>
                    <a href="{{ route('berita.index') }}" class="inline-flex items-center justify-center rounded border border-white/30 bg-transparent px-6 py-3 font-label text-label-lg text-white transition-colors duration-state-change hover:bg-white/10">Baca Berita Kampus</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
