@php use Illuminate\Support\Facades\Storage; @endphp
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
            <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                <x-section-title eyebrow="Pilihan Studi" title="Temukan Program yang Tepat" subtitle="Setiap program studi memadukan fondasi teori, praktik, dan pengalaman belajar yang relevan dengan industri." />
                <form method="GET" class="flex w-full max-w-md items-center gap-3">
                    <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari program studi..." class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                    <button type="submit" class="inline-flex items-center rounded bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary">Cari</button>
                </form>
            </div>
            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($programs as $program)
                    <article class="flex h-full flex-col rounded-md border border-light-outline-variant/60 bg-light-surface p-6 shadow-sm transition-all duration-state-change hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded bg-light-primary-container text-light-primary">
                                <span class="material-symbols-outlined text-[24px]">school</span>
                            </div>
                            <span class="inline-flex items-center rounded-full bg-light-secondary-container px-3 py-1 font-label text-label-sm text-light-on-secondary-container">{{ $program->accreditation }}</span>
                        </div>
                        <h2 class="mt-5 font-headline text-title-lg text-light-on-surface">{{ $program->name }}</h2>
                        <p class="mt-1 font-body text-body-sm text-light-outline">{{ $program->degree }}</p>
                        <p class="mt-3 flex-1 font-body text-body-md text-light-on-surface-variant">{{ $program->description }}</p>
                        @if ($program->image)
                            <img src="{{ Storage::disk(config('filesystems.default'))->url($program->image) }}" alt="{{ $program->name }}" class="mt-4 aspect-video w-full rounded object-cover">
                        @endif
                        <div class="mt-6 flex items-center gap-4 border-t border-light-outline-variant/60 pt-4 font-body text-body-sm text-light-outline">
                            <span class="inline-flex items-center gap-2"><span class="material-symbols-outlined text-[16px]">workspace_premium</span><span>{{ $program->degree }}</span></span>
                            <span class="inline-flex items-center gap-2"><span class="material-symbols-outlined text-[16px]">verified</span><span>{{ $program->accreditation }}</span></span>
                        </div>
                    </article>
                @empty
                    <div class="md:col-span-2 xl:col-span-3 rounded-md border border-light-outline-variant/60 bg-light-surface p-8 text-center font-body text-body-md text-light-on-surface-variant">Belum ada program studi.</div>
                @endforelse
            </div>
            <div class="mt-8">{{ $programs->links() }}</div>
        </div>
    </section>
</x-layouts.app>
