<x-layouts.admin title="Dashboard">
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach ([['label'=>'Berita','value'=>$stats['news'],'icon'=>'newspaper'],['label'=>'Pengumuman','value'=>$stats['announcements'],'icon'=>'campaign'],['label'=>'Program Studi','value'=>$stats['programs'],'icon'=>'school'],['label'=>'Fasilitas','value'=>$stats['facilities'],'icon'=>'apartment'],['label'=>'Startup','value'=>$stats['startups'],'icon'=>'rocket_launch'],['label'=>'Pengguna','value'=>$stats['users'],'icon'=>'group']] as $card)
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
</x-layouts.admin>
