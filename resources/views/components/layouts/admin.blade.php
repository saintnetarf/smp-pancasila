<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' — Admin SMP Pancasila' : 'Admin SMP Pancasila' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800|source-serif-4:600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface-alt text-ink">
@php
    $nav = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
        ['label' => 'Hero Slider', 'route' => 'admin.hero-slides.index', 'active' => 'admin.hero-slides.*'],
        ['label' => 'Sambutan', 'route' => 'admin.pages.sambutan.edit', 'active' => 'admin.pages.sambutan.*'],
        ['label' => 'Visi Misi', 'route' => 'admin.pages.visi-misi.edit', 'active' => 'admin.pages.visi-misi.*'],
        ['label' => 'Berita/Pengumuman', 'route' => 'admin.posts.index', 'active' => 'admin.posts.*'],
        ['label' => 'Agenda', 'route' => 'admin.events.index', 'active' => 'admin.events.*'],
        ['label' => 'Jurusan', 'route' => 'admin.study-programs.index', 'active' => 'admin.study-programs.*'],
        ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'active' => 'admin.facilities.*'],
        ['label' => 'Testimoni', 'route' => 'admin.testimonials.index', 'active' => 'admin.testimonials.*'],
        ['label' => 'Tautan', 'route' => 'admin.site-links.index', 'active' => 'admin.site-links.*'],
        ['label' => 'Pengguna', 'route' => 'admin.users.index', 'active' => 'admin.users.*', 'admin' => true],
    ];
@endphp
<div class="min-h-screen lg:flex" x-data="{ open:false }">
    <aside class="border-b border-line/60 bg-navy-dark text-white lg:sticky lg:top-0 lg:flex lg:h-screen lg:w-72 lg:flex-col lg:border-b-0 lg:border-r lg:border-white/10">
        <div class="flex items-center justify-between px-5 py-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="grid h-9 w-9 place-items-center rounded-md bg-navy text-gold ring-1 ring-gold/40"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3 1 9l11 6 9-4.91V17h2V9L12 3Zm0 13.09L4.26 12 12 7.91 19.74 12 12 16.09ZM5 13.18v2.91L12 20l7-3.91v-2.91l-7 3.82-7-3.82Z"/></svg></span>
                <span><span class="block font-serif font-bold">SMP Pancasila</span><span class="block text-[11px] text-white/60">Panel Admin</span></span>
            </a>
            <button class="rounded-md p-2 hover:bg-white/10 lg:hidden" @click="open=!open" aria-label="Menu"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
        </div>
        <nav class="hidden px-3 pb-4 lg:block lg:flex-1 lg:overflow-y-auto" :class="open ? '!block' : ''">
            @foreach($nav as $item)
                @continue(($item['admin'] ?? false) && !auth()->user()->isAdmin())
                <a href="{{ route($item['route']) }}" class="mb-1 flex items-center rounded-md px-3 py-2.5 text-sm font-medium {{ request()->routeIs($item['active']) ? 'bg-gold text-navy-dark' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">{{ $item['label'] }}</a>
            @endforeach
        </nav>
        <div class="hidden border-t border-white/10 px-4 py-4 lg:block" :class="open ? '!block' : ''">
            <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
            <p class="text-xs text-white/60">{{ auth()->user()->role }}</p>
            <div class="mt-3 flex gap-3 text-xs">
                <a href="{{ route('home') }}" class="text-gold-soft hover:underline" target="_blank">Lihat situs</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-white/70 hover:text-white">Keluar</button></form>
            </div>
        </div>
    </aside>
    <div class="min-w-0 flex-1">
        <header class="border-b border-line/60 bg-white px-4 py-4 sm:px-6">
            <h1 class="font-serif text-2xl font-bold text-navy-dark">{{ $heading ?? $title ?? 'Dashboard' }}</h1>
        </header>
        <main class="p-4 sm:p-6">
            @if(session('status'))
                <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>
