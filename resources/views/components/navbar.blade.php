@php
    $nav = [
        ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Profil', 'route' => 'profil'],
        ['label' => 'Jurusan', 'route' => 'jurusan'],
        ['label' => 'Fasilitas', 'route' => 'fasilitas'],
        ['label' => 'Berita', 'route' => 'berita.index'],
        ['label' => 'Agenda', 'route' => 'agenda.index'],
    ];
@endphp
<header class="sticky top-0 z-50 border-b border-line/60 bg-white/95 backdrop-blur" x-data="{ open: false }">
    <div class="container-page flex h-16 items-center justify-between gap-4 lg:h-20">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <span class="grid h-10 w-10 place-items-center rounded-md bg-navy-dark text-gold">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 3 1 9l11 6 9-4.91V17h2V9L12 3Zm0 13.09L4.26 12 12 7.91 19.74 12 12 16.09ZM5 13.18v2.91L12 20l7-3.91v-2.91l-7 3.82-7-3.82Z"/></svg>
            </span>
            <span class="leading-tight">
                <span class="block font-serif text-lg font-bold text-navy-dark">SMP Pancasila</span>
                <span class="block text-[11px] font-medium tracking-wide text-muted">Unggul, Berkarakter, Berprestasi</span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi utama">
            @foreach ($nav as $item)
                @php $active = request()->routeIs($item['route']) || ($item['route'] === 'berita.index' && request()->routeIs('berita.*')) || ($item['route'] === 'agenda.index' && request()->routeIs('agenda.*')); @endphp
                <a href="{{ route($item['route']) }}"
                   class="rounded-md px-3 py-2 text-sm font-semibold {{ $active ? 'bg-navy-dark/5 text-navy-dark' : 'text-muted hover:text-navy-dark hover:bg-surface-alt' }}"
                   @if($active) aria-current="page" @endif>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <button type="button" class="inline-flex items-center justify-center rounded-md p-2 text-navy-dark hover:bg-surface-alt md:hidden"
                @click="open = !open" :aria-expanded="open.toString()" aria-controls="menu-mobile" aria-label="Buka menu">
            <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            <svg x-show="open" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <div id="menu-mobile" class="border-t border-line/60 bg-white md:hidden" x-show="open" x-cloak x-transition @click.outside="open = false">
        <nav class="container-page flex flex-col py-3" aria-label="Navigasi mobile">
            @foreach ($nav as $item)
                @php $active = request()->routeIs($item['route']) || ($item['route'] === 'berita.index' && request()->routeIs('berita.*')) || ($item['route'] === 'agenda.index' && request()->routeIs('agenda.*')); @endphp
                <a href="{{ route($item['route']) }}"
                   class="rounded-md px-3 py-3 text-sm font-semibold {{ $active ? 'bg-navy-dark/5 text-navy-dark' : 'text-muted hover:text-navy-dark' }}"
                   @if($active) aria-current="page" @endif>{{ $item['label'] }}</a>
            @endforeach
        </nav>
    </div>
</header>
