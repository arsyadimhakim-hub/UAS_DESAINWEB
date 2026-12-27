@props([
    'title' => 'Beranda',
    'description' => 'Portal resmi Sekolah Tinggi Bisnis (STIBIS) - pendidikan bisnis berkualitas dan inkubator kewirausahaan mahasiswa.',
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ trim($title . ' | STIBIS') }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-light-background text-light-on-background font-body antialiased">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:rounded focus:bg-light-surface focus:px-4 focus:py-2 focus:text-light-primary focus:shadow-md">Lewati ke konten utama</a>

    <x-navbar />

    <main id="konten-utama">
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
