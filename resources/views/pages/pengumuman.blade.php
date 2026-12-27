@php use Illuminate\Support\Str; @endphp
<x-layouts.app title="Pengumuman" description="Pengumuman resmi Sekolah Tinggi Bisnis (STIBIS).">
    <section class="bg-navy py-16 md:py-20">
        <div class="container-page">
            <p class="font-label text-label-lg uppercase tracking-[0.14em] text-light-secondary">Informasi Kampus</p>
            <h1 class="mt-4 max-w-3xl font-display text-display-lg-mobile text-white md:text-display-lg">Pengumuman</h1>
            <p class="mt-5 max-w-2xl font-body text-body-lg text-white/80">Informasi dan pengumuman resmi untuk mahasiswa dan civitas akademika STIBIS.</p>
        </div>
    </section>
    <section class="bg-light-background py-section">
        <div class="container-page">
            <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                <x-section-title eyebrow="Pengumuman" title="Pengumuman Terbaru" subtitle="Pantau informasi penting dari kampus." />
                <form method="GET" class="flex w-full max-w-md items-center gap-3">
                    <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari pengumuman..." class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                    <button type="submit" class="inline-flex items-center rounded bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary">Cari</button>
                </form>
            </div>
            <div class="mt-10 space-y-4">
                @forelse ($announcements as $announcement)
                    <article class="rounded-md border border-light-outline-variant/60 bg-light-surface p-6 shadow-sm">
                        <p class="font-label text-label-md text-light-primary">{{ $announcement->published_at?->translatedFormat('d F Y') ?? $announcement->created_at->translatedFormat('d F Y') }}</p>
                        <h2 class="mt-2 font-headline text-title-lg text-light-on-surface">{{ $announcement->title }}</h2>
                        <p class="mt-3 font-body text-body-md text-light-on-surface-variant">{{ Str::limit(strip_tags($announcement->content), 220) }}</p>
                    </article>
                @empty
                    <div class="rounded-md border border-light-outline-variant/60 bg-light-surface p-8 text-center font-body text-body-md text-light-on-surface-variant">Belum ada pengumuman.</div>
                @endforelse
            </div>
            <div class="mt-8">{{ $announcements->links() }}</div>
        </div>
    </section>
</x-layouts.app>
