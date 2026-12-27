<footer class="bg-navy text-white">
    <div class="container-page py-14">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-4">
            <div class="lg:col-span-1">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded bg-white/10 text-white ring-1 ring-white/20">
                        <span class="font-display text-title-lg leading-none">S</span>
                    </div>
                    <div class="leading-tight">
                        <p class="font-display text-[18px] font-bold tracking-[-0.2px] text-white">STIBIS</p>
                        <p class="font-label text-[11px] font-semibold tracking-[0.3px] text-white/70">Sekolah Tinggi Bisnis</p>
                    </div>
                </div>
                <p class="mt-5 font-body text-body-md text-white/80">
                    Sekolah Tinggi Bisnis yang berkomitmen mencetak pemimpin bisnis masa depan melalui pendidikan berkualitas dan ekosistem kewirausahaan.
                </p>
            </div>

            <div>
                <h2 class="font-headline text-title-md text-white">Navigasi</h2>
                <ul class="mt-4 space-y-3">
                    <li><a href="{{ route('home') }}" class="font-body text-body-md text-white/80 transition-colors duration-state-change hover:text-light-secondary">Beranda</a></li>
                    <li><a href="{{ route('profil') }}" class="font-body text-body-md text-white/80 transition-colors duration-state-change hover:text-light-secondary">Profil</a></li>
                    <li><a href="{{ route('program-studi') }}" class="font-body text-body-md text-white/80 transition-colors duration-state-change hover:text-light-secondary">Program Studi</a></li>
                    <li><a href="{{ route('fasilitas') }}" class="font-body text-body-md text-white/80 transition-colors duration-state-change hover:text-light-secondary">Fasilitas</a></li>
                    <li><a href="{{ route('berita.index') }}" class="font-body text-body-md text-white/80 transition-colors duration-state-change hover:text-light-secondary">Berita</a></li>
                    <li><a href="{{ route('pengumuman') }}" class="font-body text-body-md text-white/80 transition-colors duration-state-change hover:text-light-secondary">Pengumuman</a></li>
                    <li><a href="{{ route('inkubator') }}" class="font-body text-body-md text-white/80 transition-colors duration-state-change hover:text-light-secondary">Inkubator Bisnis</a></li>
                </ul>
            </div>

            <div>
                <h2 class="font-headline text-title-md text-white">Program Studi</h2>
                <ul class="mt-4 space-y-3">
                    <li><span class="font-body text-body-md text-white/80">S1 Manajemen Bisnis</span></li>
                    <li><span class="font-body text-body-md text-white/80">S1 Akuntansi</span></li>
                    <li><span class="font-body text-body-md text-white/80">S1 Kewirausahaan</span></li>
                </ul>
            </div>

            <div>
                <h2 class="font-headline text-title-md text-white">Kontak</h2>
                <ul class="mt-4 space-y-3">
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined mt-0.5 text-[18px] text-light-secondary">location_on</span>
                        <span class="font-body text-body-md text-white/80">Jl. Pendidikan Bisnis No. 1, Indonesia</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined mt-0.5 text-[18px] text-light-secondary">mail</span>
                        <span class="font-body text-body-md text-white/80">info@stibis.ac.id</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined mt-0.5 text-[18px] text-light-secondary">call</span>
                        <span class="font-body text-body-md text-white/80">(021) 555-0123</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="border-t border-white/15">
        <div class="container-page flex flex-col gap-3 py-5 md:flex-row md:items-center md:justify-between">
            <p class="font-body text-body-sm text-white/70">&copy; {{ date('Y') }} Sekolah Tinggi Bisnis (STIBIS). Seluruh hak cipta dilindungi.</p>
            <p class="font-body text-body-sm text-white/70">Portal Resmi Akademik &amp; Inkubator Bisnis</p>
        </div>
    </div>
</footer>
