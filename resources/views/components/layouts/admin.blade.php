@props(['title' => 'Dashboard Admin'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ trim($title . ' | Admin STIBIS') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-light-background text-light-on-background font-body antialiased" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    <div class="min-h-screen lg:flex">
        <div
            class="fixed inset-0 z-40 bg-navy/50 lg:hidden"
            x-show="sidebarOpen"
            x-transition.opacity
            @click="sidebarOpen = false"
            x-cloak
            aria-hidden="true"
        ></div>

        <aside
            class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-light-outline-variant/60 bg-light-surface transition-transform duration-200 lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="flex h-20 items-center justify-between gap-3 border-b border-light-outline-variant/60 px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded bg-light-primary text-light-on-primary shadow-sm">
                        <span class="font-display text-title-lg leading-none">S</span>
                    </div>
                    <div class="leading-tight">
                        <p class="font-display text-[18px] font-bold tracking-[-0.2px] text-light-primary">STIBIS</p>
                        <p class="font-label text-[11px] font-semibold tracking-[0.3px] text-light-on-surface-variant">Panel Admin</p>
                    </div>
                </div>
                <button
                    type="button"
                    class="inline-flex h-9 w-9 items-center justify-center rounded border border-light-outline-variant text-light-on-surface-variant lg:hidden"
                    @click="sidebarOpen = false"
                    aria-label="Tutup sidebar"
                >
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
            <nav class="flex-1 space-y-1 overflow-y-auto p-4">
                @php
                    $links = [
                        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'dashboard', 'show' => true],
                        ['label' => 'Berita', 'route' => 'admin.news.index', 'icon' => 'newspaper', 'show' => auth()->user()->can('viewAny', App\Models\News::class)],
                        ['label' => 'Pengumuman', 'route' => 'admin.announcements.index', 'icon' => 'campaign', 'show' => auth()->user()->can('viewAny', App\Models\Announcement::class)],
                        ['label' => 'Program Studi', 'route' => 'admin.programs.index', 'icon' => 'school', 'show' => auth()->user()->can('viewAny', App\Models\Program::class)],
                        ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'icon' => 'apartment', 'show' => auth()->user()->can('viewAny', App\Models\Facility::class)],
                        ['label' => 'Startup', 'route' => 'admin.startups.index', 'icon' => 'rocket_launch', 'show' => auth()->user()->can('viewAny', App\Models\Startup::class)],
                        ['label' => 'Pengguna', 'route' => 'admin.users.index', 'icon' => 'group', 'show' => auth()->user()->can('viewAny', App\Models\User::class)],
                    ];
                @endphp
                @foreach ($links as $link)
                    @if ($link['show'])
                        <a href="{{ route($link['route']) }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded px-3 py-2.5 font-label text-label-lg {{ request()->routeIs(str_replace('.index','.*',$link['route'])) || request()->routeIs($link['route']) ? 'bg-light-primary-container text-light-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-primary' }}">
                            <span class="material-symbols-outlined text-[20px]">{{ $link['icon'] }}</span>
                            <span>{{ $link['label'] }}</span>
                        </a>
                    @endif
                @endforeach
            </nav>
            <div class="border-t border-light-outline-variant/60 p-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3 rounded px-3 py-2.5 font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-primary">
                    <span class="material-symbols-outlined text-[20px]">public</span>
                    <span>Lihat Situs</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-1">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded px-3 py-2.5 font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-error">
                        <span class="material-symbols-outlined text-[20px]">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 lg:pl-72">
            <header class="border-b border-light-outline-variant/60 bg-light-surface">
                <div class="flex items-center justify-between gap-4 px-4 py-4 sm:px-6 sm:py-5">
                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            class="inline-flex h-10 w-10 items-center justify-center rounded border border-light-outline-variant bg-light-surface text-light-on-surface lg:hidden"
                            @click="sidebarOpen = true"
                            aria-label="Buka menu panel admin"
                        >
                            <span class="material-symbols-outlined text-[22px]">menu</span>
                        </button>
                        <div>
                            <p class="font-body text-body-sm text-light-on-surface-variant">Panel Admin STIBIS</p>
                            <h1 class="font-headline text-headline-sm text-light-on-surface">{{ $title }}</h1>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-label text-label-md text-light-on-surface">{{ auth()->user()->name }}</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant capitalize">{{ auth()->user()->role }}</p>
                    </div>
                </div>
            </header>

            <main class="p-4 sm:p-6">
                @if (session('status'))
                    <div class="mb-6 rounded border border-success/20 bg-success-container px-4 py-3 font-body text-body-md text-on-success-container">
                        {{ session('status') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
