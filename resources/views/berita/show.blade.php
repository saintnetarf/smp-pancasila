<x-layouts.app :title="$title" :footer-links="$footerLinks">
    <article>
        <header class="bg-navy-dark py-14 text-white lg:py-20">
            <div class="container-page max-w-4xl">
                <nav aria-label="Breadcrumb" class="text-sm text-white/65">
                    <a href="{{ route('home') }}" class="hover:text-gold-soft">Beranda</a>
                    <span class="mx-2">/</span>
                    <a href="{{ route('berita.index') }}" class="hover:text-gold-soft">Berita</a>
                    <span class="mx-2">/</span>
                    <span class="text-white">Detail</span>
                </nav>
                <p class="mt-8 inline-flex rounded bg-gold/20 px-3 py-1 text-xs font-bold uppercase tracking-wide text-gold-soft">Berita</p>
                <h1 class="mt-4 font-serif text-3xl font-bold leading-tight text-white sm:text-4xl lg:text-5xl">{{ $post->title }}</h1>
                <div class="mt-6 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-white/75">
                    <span>{{ $post->user->name ?? 'SMP Pancasila' }}</span>
                    <span class="h-1 w-1 rounded-full bg-gold"></span>
                    <time>{{ optional($post->published_at)->translatedFormat('d F Y') ?? $post->created_at->translatedFormat('d F Y') }}</time>
                </div>
            </div>
        </header>

        <div class="bg-white py-10 lg:py-14">
            <div class="container-page grid max-w-6xl gap-10 lg:grid-cols-[minmax(0,1fr)_320px]">
                <div>
                    <img src="{{ \App\Support\Media::url($post->image) ?: 'https://images.unsplash.com/photo-1523050854058-8df90110c9a1?auto=format&fit=crop&w=1200&q=80' }}" alt="{{ $post->title }}" class="aspect-[16/9] w-full rounded-lg object-cover">
                    <div class="mt-8 space-y-5 text-base leading-8 text-muted">
                        @foreach (preg_split("/\n\s*\n/", trim((string) $post->body)) as $paragraph)
                            @if(trim($paragraph) !== '')
                                <p>{{ $paragraph }}</p>
                            @endif
                        @endforeach
                    </div>
                    <div class="mt-10 border-t border-line pt-6">
                        <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-navy hover:text-gold">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
                            Kembali ke daftar berita
                        </a>
                    </div>
                </div>

                <aside class="space-y-6">
                    <div class="rounded-lg border border-line/70 bg-surface p-6">
                        <h2 class="font-serif text-xl font-bold text-navy-dark">Berita Lainnya</h2>
                        <div class="mt-5 space-y-5">
                            @foreach ($related as $item)
                                <a href="{{ route('berita.show', $item->slug) }}" class="group block">
                                    <p class="font-mono text-[11px] text-muted">{{ optional($item->published_at)->translatedFormat('d F Y') ?? $item->created_at->translatedFormat('d F Y') }}</p>
                                    <p class="mt-1 text-sm font-semibold leading-snug text-navy-dark group-hover:text-navy">{{ $item->title }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    <div class="rounded-lg bg-navy-dark p-6 text-white">
                        <p class="eyebrow text-gold-soft">Informasi Sekolah</p>
                        <p class="mt-3 font-serif text-xl font-bold text-white">Butuh informasi lebih lanjut?</p>
                        <p class="mt-2 text-sm leading-relaxed text-white/75">Hubungi kami atau kunjungi halaman profil SMP Pancasila.</p>
                        <a href="{{ route('profil') }}" class="btn-primary mt-5 w-full justify-center">Profil Sekolah</a>
                    </div>
                </aside>
            </div>
        </div>
    </article>
</x-layouts.app>
