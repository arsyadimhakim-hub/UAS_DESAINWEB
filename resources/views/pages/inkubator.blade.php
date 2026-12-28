@php use Illuminate\Support\Str; use Illuminate\Support\Facades\Storage; @endphp
<x-layouts.app title="Inkubator Bisnis" description="Direktori Inkubator Bisnis STIBIS - dukungan dan showcase startup mahasiswa.">
    <section class="bg-navy py-16 md:py-20">
        <div class="container-page">
            <p class="font-label text-label-lg uppercase tracking-[0.14em] text-light-secondary">Inkubator Bisnis</p>
            <h1 class="mt-4 max-w-3xl font-display text-display-lg-mobile text-white md:text-display-lg">Direktori Inkubator Bisnis STIBIS</h1>
            <p class="mt-5 max-w-2xl font-body text-body-lg text-white/80">Kenali startup mahasiswa binaan STIBIS dari berbagai kategori usaha, mulai dari ide hingga berkembang.</p>
        </div>
    </section>

    <section class="bg-light-background py-section">
        <div class="container-page">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <x-section-title eyebrow="Startup Mahasiswa" title="Startup Binaan STIBIS" subtitle="Produk dan usaha mahasiswa yang tumbuh melalui pendampingan Inkubator Bisnis STIBIS." />
            </div>

            <form method="GET" class="mt-8 grid grid-cols-1 gap-4 rounded-md border border-light-outline-variant/60 bg-light-surface p-4 shadow-sm md:grid-cols-4">
                <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari startup / produk / pendiri..." class="rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md md:col-span-2">
                <select name="category" class="rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" {{ ($category ?? '') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                <div class="flex gap-3">
                    <select name="status" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $st)
                            <option value="{{ $st }}" {{ ($status ?? '') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="inline-flex items-center rounded bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary">Filter</button>
                </div>
            </form>

            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($startups as $startup)
                    <article class="overflow-hidden rounded-md border border-light-outline-variant/60 bg-light-surface shadow-sm">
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
                            <h2 class="mt-4 font-headline text-title-lg text-light-on-surface">{{ $startup->name }}</h2>
                            <p class="mt-1 font-body text-body-sm text-light-outline">{{ $startup->product_name }} &bull; {{ $startup->founder }}</p>
                            <p class="mt-3 font-body text-body-md text-light-on-surface-variant">{{ Str::limit($startup->description, 120) }}</p>
                            <a href="{{ route('inkubator.show', $startup->slug) }}" class="mt-4 inline-flex items-center gap-2 font-label text-label-md text-light-primary hover:underline">Lihat Detail <span class="material-symbols-outlined text-[16px]">arrow_forward</span></a>
                        </div>
                    </article>
                @empty
                    <div class="rounded-md border border-light-outline-variant/60 bg-light-surface p-8 text-center md:col-span-2 xl:col-span-3">
                        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada startup yang ditampilkan.</p>
                    </div>
                @endforelse
            </div>
            <div class="mt-8">{{ $startups->links() }}</div>
        </div>
    </section>
</x-layouts.app>
