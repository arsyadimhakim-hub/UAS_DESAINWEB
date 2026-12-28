@php use Illuminate\Support\Facades\Storage; use Illuminate\Support\Str; @endphp
<x-layouts.app :title="$startup->name" :description="Str::limit($startup->description, 150)">
    <section class="bg-navy py-16 md:py-20">
        <div class="container-page">
            <a href="{{ route('inkubator') }}" class="inline-flex items-center gap-2 font-label text-label-lg text-white/80 transition-colors duration-state-change hover:text-white">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Inkubator</span>
            </a>
            <div class="mt-6 flex flex-wrap items-center gap-3">
                <span class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 font-label text-label-sm text-white ring-1 ring-white/20">{{ $startup->category }}</span>
                <span class="inline-flex items-center rounded-full bg-light-secondary/20 px-3 py-1 font-label text-label-sm text-light-secondary ring-1 ring-light-secondary/30">{{ $startup->status }}</span>
            </div>
            <h1 class="mt-4 max-w-4xl font-display text-display-lg-mobile text-white md:text-display-lg">{{ $startup->name }}</h1>
            <p class="mt-5 max-w-3xl font-body text-body-lg text-white/80">{{ $startup->product_name }} oleh {{ $startup->founder }}</p>
        </div>
    </section>

    <section class="bg-light-background py-section">
        <div class="container-page">
            <div class="grid grid-cols-1 gap-10 xl:grid-cols-12">
                <article class="xl:col-span-8">
                    <div class="overflow-hidden rounded-lg border border-light-outline-variant/60 bg-light-surface-container shadow-sm">
                        <img src="{{ $startup->image ? Storage::disk(config('filesystems.default'))->url($startup->image) : asset('images/startup_edutech.jpg') }}" alt="{{ $startup->name }}" class="aspect-video w-full object-cover">
                    </div>
                    <div class="mt-8 rounded-md border border-light-outline-variant/60 bg-light-surface p-6 md:p-8">
                        <h2 class="font-headline text-headline-sm text-light-on-surface">Tentang Startup</h2>
                        <p class="mt-4 font-body text-body-lg text-light-on-surface-variant">{{ $startup->description }}</p>
                        <dl class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="rounded bg-light-background p-4"><dt class="font-label text-label-md text-light-on-surface-variant">Pendiri</dt><dd class="mt-1 font-body text-body-md text-light-on-surface">{{ $startup->founder }}</dd></div>
                            <div class="rounded bg-light-background p-4"><dt class="font-label text-label-md text-light-on-surface-variant">Produk</dt><dd class="mt-1 font-body text-body-md text-light-on-surface">{{ $startup->product_name }}</dd></div>
                            <div class="rounded bg-light-background p-4"><dt class="font-label text-label-md text-light-on-surface-variant">Kategori</dt><dd class="mt-1 font-body text-body-md text-light-on-surface">{{ $startup->category }}</dd></div>
                            <div class="rounded bg-light-background p-4"><dt class="font-label text-label-md text-light-on-surface-variant">Status</dt><dd class="mt-1 font-body text-body-md text-light-on-surface">{{ $startup->status }}</dd></div>
                        </dl>
                        @if ($startup->website)
                            <a href="{{ $startup->website }}" target="_blank" rel="noopener noreferrer" class="mt-6 inline-flex items-center gap-2 rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary">Kunjungi Website <span class="material-symbols-outlined text-[18px]">open_in_new</span></a>
                        @endif
                    </div>
                </article>
                <aside class="xl:col-span-4">
                    <div class="rounded-md border border-light-outline-variant/60 bg-light-surface p-6">
                        <h2 class="font-headline text-headline-sm text-light-on-surface">Startup Terkait</h2>
                        <div class="mt-5 space-y-5">
                            @forelse ($related as $item)
                                <a href="{{ route('inkubator.show', $item->slug) }}" class="group block rounded border border-light-outline-variant/60 p-4 hover:bg-light-surface-container-low">
                                    <p class="font-label text-label-sm text-light-primary">{{ $item->category }} &bull; {{ $item->status }}</p>
                                    <h3 class="mt-1 font-headline text-title-md text-light-on-surface group-hover:text-light-primary">{{ $item->name }}</h3>
                                    <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">{{ Str::limit($item->description, 70) }}</p>
                                </a>
                            @empty
                                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada startup terkait.</p>
                            @endforelse
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.app>
