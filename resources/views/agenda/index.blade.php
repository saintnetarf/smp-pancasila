<x-layouts.app :title="$title" :footer-links="$footerLinks">
    <section class="bg-navy-dark py-14 text-white lg:py-20">
        <div class="container-page">
            <p class="eyebrow text-gold-soft">Kalender Sekolah</p>
            <h1 class="mt-4 max-w-3xl font-serif text-4xl font-bold text-white sm:text-5xl">Agenda Kegiatan</h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/80">Jadwal kegiatan SMP Pancasila untuk siswa, orang tua, dan warga sekolah.</p>
            <nav aria-label="Breadcrumb" class="mt-8 text-sm text-white/65">
                <a href="{{ route('home') }}" class="hover:text-gold-soft">Beranda</a><span class="mx-2">/</span><span class="text-white">Agenda</span>
            </nav>
        </div>
    </section>

    <section class="section-pad bg-surface">
        <div class="container-page">
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($events as $event)
                    <article class="rounded-lg border border-line/70 bg-white p-6 shadow-sm">
                        <div class="flex items-start gap-4">
                            <div class="rounded-md bg-navy-dark px-3 py-2 text-center text-white">
                                <p class="text-xs uppercase tracking-wide text-gold-soft">{{ $event->starts_at->translatedFormat('M') }}</p>
                                <p class="font-serif text-2xl font-bold">{{ $event->starts_at->format('d') }}</p>
                            </div>
                            <div class="min-w-0">
                                <p class="font-mono text-xs text-muted">{{ $event->starts_at->translatedFormat('d F Y, H:i') }} WIB</p>
                                <h2 class="mt-2 font-serif text-xl font-bold text-navy-dark"><a href="{{ route('agenda.show', $event->slug) }}" class="hover:text-navy">{{ $event->title }}</a></h2>
                            </div>
                        </div>
                        <p class="mt-4 text-sm leading-relaxed text-muted">{{ \Illuminate\Support\Str::limit($event->description, 120) }}</p>
                        <p class="mt-4 flex items-center gap-2 text-sm text-muted"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>{{ $event->location ?? 'SMP Pancasila' }}</p>
                        <a href="{{ route('agenda.show', $event->slug) }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-navy hover:text-gold">Lihat detail <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg></a>
                    </article>
                @empty
                    <div class="col-span-full rounded-lg border border-dashed border-line bg-white p-10 text-center text-muted">Belum ada agenda kegiatan.</div>
                @endforelse
            </div>
            <div class="mt-10">{{ $events->links() }}</div>
        </div>
    </section>
</x-layouts.app>
