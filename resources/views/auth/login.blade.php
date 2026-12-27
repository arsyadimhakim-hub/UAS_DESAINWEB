<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | STIBIS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-light-background text-light-on-background font-body antialiased">
    <div class="flex min-h-screen items-center justify-center px-6 py-12">
        <div class="w-full max-w-md rounded-md border border-light-outline-variant/60 bg-light-surface p-8 shadow-sm">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded bg-light-primary text-light-on-primary shadow-sm">
                    <span class="font-display text-title-lg leading-none">S</span>
                </div>
                <div class="leading-tight">
                    <p class="font-display text-[18px] font-bold tracking-[-0.2px] text-light-primary">STIBIS</p>
                    <p class="font-label text-[11px] font-semibold tracking-[0.3px] text-light-on-surface-variant">Portal Admin</p>
                </div>
            </a>

            <h1 class="mt-8 font-headline text-headline-md text-light-on-surface">Masuk ke Admin</h1>
            <p class="mt-2 font-body text-body-md text-light-on-surface-variant">Gunakan akun admin atau editor untuk mengelola konten portal.</p>

            <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label for="email" class="font-label text-label-md text-light-on-surface">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20">
                    @error('email')
                        <p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password" class="font-label text-label-md text-light-on-surface">Kata Sandi</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20">
                    @error('password')
                        <p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="inline-flex w-full items-center justify-center rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary shadow-sm transition-colors duration-state-change hover:bg-navy/90">
                    Masuk
                </button>
            </form>

            <p class="mt-6 text-center font-body text-body-sm text-light-on-surface-variant">
                <a href="{{ route('home') }}" class="text-light-primary hover:underline">Kembali ke beranda</a>
            </p>
        </div>
    </div>
</body>
</html>
