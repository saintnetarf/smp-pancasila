<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title . ' — SMP Pancasila' : 'SMP Pancasila' }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'Portal resmi SMP Pancasila — pusat informasi sekolah.' }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800|source-serif-4:600,700,800|jetbrains-mono:400" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-[100] focus:rounded focus:bg-gold focus:px-4 focus:py-2 focus:text-navy-dark">Lewati ke konten</a>
    <x-navbar />
    <main id="konten" class="flex-1">
        {{ $slot }}
    </main>
    <x-footer :links="$footerLinks ?? []" />
</body>
</html>
