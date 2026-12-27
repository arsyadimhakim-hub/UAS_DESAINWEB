<x-layouts.app title="Profil" description="Profil Sekolah Tinggi Bisnis (STIBIS), visi, misi, dan nilai yang menjadi landasan pendidikan.">
    <section class="bg-navy py-16 md:py-20">
        <div class="container-page">
            <p class="font-label text-label-lg uppercase tracking-[0.14em] text-light-secondary">Tentang Kampus</p>
            <h1 class="mt-4 max-w-3xl font-display text-display-lg-mobile text-white md:text-display-lg">Profil Sekolah Tinggi Bisnis STIBIS</h1>
            <p class="mt-5 max-w-2xl font-body text-body-lg text-white/80">Membangun ekosistem pendidikan bisnis yang relevan, kolaboratif, dan berorientasi pada masa depan.</p>
        </div>
    </section>

    <section class="bg-light-surface py-section">
        <div class="container-page">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-2 lg:gap-14">
                <div>
                    <x-section-title eyebrow="Siapa Kami" title="Kampus Bisnis untuk Generasi Berdampak" />
                    <div class="mt-6 space-y-4 font-body text-body-lg text-light-on-surface-variant">
                        <p>Sekolah Tinggi Bisnis (STIBIS) adalah institusi pendidikan tinggi yang berfokus pada pengembangan ilmu bisnis, manajemen, akuntansi, dan kewirausahaan. Kami menghadirkan pembelajaran yang memadukan konsep akademik dengan praktik nyata agar lulusan siap menghadapi dinamika dunia usaha.</p>
                        <p>Dengan dukungan dosen praktisi, jejaring industri, dan Inkubator Bisnis kampus, STIBIS membina mahasiswa untuk berpikir kritis, bertindak profesional, dan berani menciptakan peluang usaha.</p>
                    </div>
                </div>
                <div class="overflow-hidden rounded-lg border border-light-outline-variant/60 bg-light-surface-container shadow-sm">
                    <img src="{{ asset('images/campus_hero.jpg') }}" alt="Kampus Sekolah Tinggi Bisnis STIBIS" class="aspect-[4/3] w-full object-cover">
                </div>
            </div>
        </div>
    </section>

    <section class="bg-light-background py-section">
        <div class="container-page">
            <x-section-title align="center" eyebrow="Arah & Tujuan" title="Visi dan Misi" subtitle="Komitmen STIBIS dalam menyelenggarakan pendidikan bisnis yang unggul dan berdampak." />
            <div class="mt-10 grid grid-cols-1 gap-6 lg:grid-cols-2">
                <div class="rounded-md border border-light-outline-variant/60 bg-light-surface p-8 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded bg-light-primary-container text-light-primary">
                        <span class="material-symbols-outlined text-[24px]">visibility</span>
                    </div>
                    <h3 class="mt-5 font-headline text-headline-sm text-light-on-surface">Visi</h3>
                    <p class="mt-3 font-body text-body-lg text-light-on-surface-variant">Menjadi sekolah tinggi bisnis unggul yang menghasilkan pemimpin dan wirausaha berintegritas, inovatif, serta berdaya saing nasional.</p>
                </div>
                <div class="rounded-md border border-light-outline-variant/60 bg-light-surface p-8 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded bg-light-secondary-container text-light-on-secondary-container">
                        <span class="material-symbols-outlined text-[24px]">flag</span>
                    </div>
                    <h3 class="mt-5 font-headline text-headline-sm text-light-on-surface">Misi</h3>
                    <ul class="mt-3 space-y-3 font-body text-body-md text-light-on-surface-variant">
                        <li class="flex gap-3"><span class="material-symbols-outlined mt-0.5 text-[18px] text-light-primary">check_circle</span><span>Menyelenggarakan pendidikan bisnis yang berkualitas dan relevan dengan kebutuhan industri.</span></li>
                        <li class="flex gap-3"><span class="material-symbols-outlined mt-0.5 text-[18px] text-light-primary">check_circle</span><span>Mengembangkan riset dan pengabdian yang memberi manfaat bagi masyarakat dan dunia usaha.</span></li>
                        <li class="flex gap-3"><span class="material-symbols-outlined mt-0.5 text-[18px] text-light-primary">check_circle</span><span>Mengakselerasi lahirnya startup mahasiswa melalui pendampingan Inkubator Bisnis terstruktur.</span></li>
                        <li class="flex gap-3"><span class="material-symbols-outlined mt-0.5 text-[18px] text-light-primary">check_circle</span><span>Membangun kemitraan strategis dengan industri, pemerintah, dan komunitas bisnis.</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-light-surface py-section">
        <div class="container-page">
            <x-section-title align="center" eyebrow="Nilai Kami" title="Nilai yang Kami Junjung" subtitle="Prinsip yang membentuk budaya belajar dan karya di STIBIS." />
            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($values as $value)
                    <article class="rounded-md border border-light-outline-variant/60 bg-light-background p-6">
                        <div class="flex h-12 w-12 items-center justify-center rounded bg-light-primary-container text-light-primary">
                            <span class="material-symbols-outlined text-[24px]">{{ $value['icon'] }}</span>
                        </div>
                        <h3 class="mt-5 font-headline text-title-lg text-light-on-surface">{{ $value['title'] }}</h3>
                        <p class="mt-3 font-body text-body-md text-light-on-surface-variant">{{ $value['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
