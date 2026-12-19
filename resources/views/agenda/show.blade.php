<x-layouts.app :title="$title" :footer-links="$footerLinks">
    <section class="bg-navy-dark py-14 text-white lg:py-20">
        <div class="container-page max-w-4xl">
            <nav aria-label="Breadcrumb" class="text-sm text-white/65">
                <a href="{{ route('home') }}" class="hover:text-gold-soft">Beranda</a><span class="mx-2">/</span>
                <a href="{{ route('agenda.index') }}" class="hover:text-gold-soft">Agenda</a><span class="mx-2">/</span><span class="text-white">Detail</span>
            </nav>
            <p class="eyebrow mt-8 text-gold-soft">Agenda Kegiatan</p>
            <h1 class="mt-4 font-serif text-3xl font-bold text-white sm:text-5xl">{{ $event->title }}</h1>
        </div>
    </section>
    <section class="section-pad bg-white">
        <div class="container-page grid max-w-5xl gap-8 lg:grid-cols-[minmax(0,1fr)_320px]">
            <div class="text-base leading-8 text-muted">
                @foreach(preg_split("/\n\s*\n/", trim((string)$event->description)) as $p)
                    @if(trim($p) !== '')<p class="mb-4">{{ $p }}</p>@endif
                @endforeach
            </div>
            <aside class="space-y-4 rounded-lg border border-line/70 bg-surface p-6">
                <div><p class="text-xs font-bold uppercase tracking-wide text-muted">Mulai</p><p class="mt-1 font-semibold text-navy-dark">{{ $event->starts_at->translatedFormat('d F Y, H:i') }} WIB</p></div>
                @if($event->ends_at)<div><p class="text-xs font-bold uppercase tracking-wide text-muted">Selesai</p><p class="mt-1 font-semibold text-navy-dark">{{ $event->ends_at->translatedFormat('d F Y, H:i') }} WIB</p></div>@endif
                <div><p class="text-xs font-bold uppercase tracking-wide text-muted">Lokasi</p><p class="mt-1 font-semibold text-navy-dark">{{ $event->location ?? 'SMP Pancasila' }}</p></div>
                <a href="{{ route('agenda.index') }}" class="inline-flex items-center gap-2 pt-2 text-sm font-semibold text-navy hover:text-gold">Kembali ke agenda</a>
            </aside>
        </div>
    </section>
</x-layouts.app>
