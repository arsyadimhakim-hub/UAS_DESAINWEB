<x-layouts.admin title="Dashboard">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ([['label'=>'Berita','value'=>$stats['news'],'icon'=>'newspaper'],['label'=>'Pengumuman','value'=>$stats['announcements'],'icon'=>'campaign'],['label'=>'Program Studi','value'=>$stats['programs'],'icon'=>'school'],['label'=>'Fasilitas','value'=>$stats['facilities'],'icon'=>'apartment'],['label'=>'Startup Inkubator','value'=>$stats['startups'],'icon'=>'rocket_launch'],['label'=>'Pengguna','value'=>$stats['users'],'icon'=>'group']] as $card)
            <div class="rounded-md border border-light-outline-variant/60 bg-light-surface p-6 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $card['label'] }}</p>
                        <p class="mt-2 font-display text-headline-lg text-light-on-surface">{{ $card['value'] }}</p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded bg-light-primary-container text-light-primary">
                        <span class="material-symbols-outlined text-[24px]">{{ $card['icon'] }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 xl:grid-cols-2">
        <div class="overflow-hidden rounded-md border border-light-outline-variant/60 bg-light-surface shadow-sm">
            <div class="flex items-center justify-between border-b border-light-outline-variant/60 px-6 py-4">
                <h2 class="font-headline text-title-lg text-light-on-surface">Startup Inkubator Terbaru</h2>
                <a href="{{ route('admin.startups.index') }}" class="font-label text-label-md text-light-primary hover:underline">Kelola</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-light-outline-variant/60 text-left">
                    <thead class="bg-light-surface-container-low">
                        <tr>
                            <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Startup & Produk</th>
                            <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Kategori</th>
                            <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant/60">
                        @forelse ($recentStartups ?? [] as $startup)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-label text-label-md text-light-on-surface">{{ $startup->name }}</p>
                                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $startup->product_name }} &bull; {{ $startup->founder }}</p>
                                </td>
                                <td class="px-4 py-3 font-body text-body-sm text-light-on-surface-variant">{{ $startup->category }}</td>
                                <td class="px-4 py-3 font-body text-body-sm text-light-on-surface-variant">{{ $startup->status }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-4 py-6 text-center font-body text-body-md text-light-on-surface-variant">Belum ada startup.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="overflow-hidden rounded-md border border-light-outline-variant/60 bg-light-surface shadow-sm">
            <div class="flex items-center justify-between border-b border-light-outline-variant/60 px-6 py-4">
                <h2 class="font-headline text-title-lg text-light-on-surface">Berita Terbaru</h2>
                <a href="{{ route('admin.news.index') }}" class="font-label text-label-md text-light-primary hover:underline">Kelola</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-light-outline-variant/60 text-left">
                    <thead class="bg-light-surface-container-low">
                        <tr>
                            <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Judul</th>
                            <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant/60">
                        @forelse ($recentNews ?? [] as $article)
                            <tr>
                                <td class="px-4 py-3 font-body text-body-md text-light-on-surface">{{ \Illuminate\Support\Str::limit($article->title, 55) }}</td>
                                <td class="px-4 py-3 font-body text-body-sm text-light-on-surface-variant">{{ ($article->published_at ?? $article->created_at)->translatedFormat('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="px-4 py-6 text-center font-body text-body-md text-light-on-surface-variant">Belum ada berita.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>
