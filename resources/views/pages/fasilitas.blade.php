@php use Illuminate\Support\Facades\Storage; use Illuminate\Support\Str; @endphp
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
            <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                <x-section-title eyebrow="Fasilitas Kami" title="Ruang untuk Belajar dan Berkarya" subtitle="Dari ruang kolaborasi hingga perpustakaan, setiap fasilitas hadir untuk menunjang pengalaman belajar yang produktif." />
                <form method="GET" class="flex w-full max-w-md items-center gap-3">
                    <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari fasilitas..." class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                    <button type="submit" class="inline-flex items-center rounded bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary">Cari</button>
                </form>
            </div>
            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($facilities as $facility)
                    <article class="group overflow-hidden rounded-md border border-light-outline-variant/60 bg-light-surface shadow-sm transition-all duration-state-change hover:-translate-y-0.5 hover:shadow-md">
                        <div class="aspect-[4/3] overflow-hidden bg-light-surface-container">
                            <img src="{{ $facility->image ? Storage::disk(config('filesystems.default'))->url($facility->image) : asset('images/facility_library.jpg') }}" alt="{{ $facility->name }}" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]" loading="lazy">
                        </div>
                        <div class="p-6">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded bg-light-primary-container text-light-primary">
                                    <span class="material-symbols-outlined text-[20px]">apartment</span>
                                </div>
                                <h2 class="font-headline text-title-lg text-light-on-surface">{{ $facility->name }}</h2>
                            </div>
                            <p class="mt-4 font-body text-body-md text-light-on-surface-variant">{{ $facility->description }}</p>
                        </div>
                    </article>
                @empty
                    <div class="md:col-span-2 xl:col-span-3 rounded-md border border-light-outline-variant/60 bg-light-surface p-8 text-center font-body text-body-md text-light-on-surface-variant">Belum ada fasilitas.</div>
                @endforelse
            </div>
            <div class="mt-8">{{ $facilities->links() }}</div>
        </div>
    </section>
</x-layouts.app>
