@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'route' => 'profil', 'active' => request()->routeIs('profil')],
        ['label' => 'Program Studi', 'route' => 'program-studi', 'active' => request()->routeIs('program-studi')],
        ['label' => 'Fasilitas', 'route' => 'fasilitas', 'active' => request()->routeIs('fasilitas')],
        ['label' => 'Berita', 'route' => 'berita.index', 'active' => request()->routeIs('berita.*')],
        ['label' => 'Pengumuman', 'route' => 'pengumuman', 'active' => request()->routeIs('pengumuman')],
        ['label' => 'Inkubator', 'route' => 'inkubator', 'active' => request()->routeIs('inkubator*')],
    ];
@endphp

<header class="sticky top-0 z-50 border-b border-light-outline-variant/60 bg-light-surface/95 backdrop-blur" x-data="{ open: false }" @keydown.escape.window="open = false">
    <div class="container-page">
        <div class="flex h-20 items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="Beranda STIBIS">
                <div class="flex h-10 w-10 items-center justify-center rounded bg-light-primary text-light-on-primary shadow-sm">
                    <span class="font-display text-title-lg leading-none">S</span>
                </div>
                <div class="leading-tight">
                    <p class="font-display text-[18px] font-bold tracking-[-0.2px] text-light-primary">STIBIS</p>
                    <p class="font-label text-[11px] font-semibold tracking-[0.3px] text-light-on-surface-variant">Sekolah Tinggi Bisnis</p>
                </div>
            </a>

            <nav class="hidden items-center gap-6 lg:flex" aria-label="Navigasi utama">
                @foreach ($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        class="font-label text-label-lg transition-colors duration-state-change {{ $item['active'] ? 'text-light-primary' : 'text-light-on-surface-variant hover:text-light-primary' }}"
                        @if($item['active']) aria-current="page" @endif
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="hidden lg:flex">
                <a href="{{ route('profil') }}" class="inline-flex items-center justify-center rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary shadow-sm transition-colors duration-state-change hover:bg-navy/90">
                    Tentang STIBIS
                </a>
            </div>

            <button
                type="button"
                class="inline-flex h-10 w-10 items-center justify-center rounded border border-light-outline-variant bg-light-surface text-light-on-surface transition-colors duration-state-change hover:bg-light-surface-container-low lg:hidden"
                @click="open = !open"
                :aria-expanded="open.toString()"
                aria-controls="mobile-nav"
                aria-label="Buka menu navigasi"
            >
                <span class="material-symbols-outlined text-[22px]" x-show="!open">menu</span>
                <span class="material-symbols-outlined text-[22px]" x-show="open" x-cloak>close</span>
            </button>
        </div>
    </div>

    <nav
        id="mobile-nav"
        class="border-t border-light-outline-variant/60 bg-light-surface lg:hidden"
        x-show="open"
        x-transition:enter="transition ease-out duration-surface-enter"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-surface-exit"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        @click.outside="open = false"
        x-cloak
        aria-label="Navigasi seluler"
    >
        <div class="container-page flex flex-col gap-1 py-4">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    class="rounded px-3 py-2.5 font-label text-label-lg transition-colors duration-state-change {{ $item['active'] ? 'bg-light-primary-container text-light-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-primary' }}"
                    @if($item['active']) aria-current="page" @endif
                    @click="open = false"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="{{ route('profil') }}" class="mt-2 inline-flex items-center justify-center rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary shadow-sm" @click="open = false">
                Tentang STIBIS
            </a>
        </div>
    </nav>
</header>
