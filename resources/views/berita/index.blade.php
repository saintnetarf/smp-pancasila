<x-layouts.app :title="$title" :footer-links="$footerLinks">
    <section class="bg-navy-dark py-14 text-white lg:py-20">
        <div class="container-page">
            <p class="eyebrow text-gold-soft">Kabar Sekolah</p>
            <h1 class="mt-4 max-w-3xl font-serif text-4xl font-bold text-white sm:text-5xl">Berita &amp; Informasi</h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/80">Ikuti kabar terbaru kegiatan, prestasi, dan pengumuman dari SMP Pancasila.</p>
            <nav aria-label="Breadcrumb" class="mt-8 text-sm text-white/65">
                <a href="{{ route('home') }}" class="hover:text-gold-soft">Beranda</a><span class="mx-2">/</span><span class="text-white">Berita</span>
            </nav>
        </div>
    </section>

    <section class="section-pad bg-surface">
        <div class="container-page">
            <div class="flex flex-col gap-6 rounded-lg border border-line/70 bg-white p-5 shadow-sm sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="font-serif text-2xl font-bold text-navy-dark">Daftar Berita</h2>
                    <p class="mt-2 text-sm text-muted">Cari berita berdasarkan judul atau topik.</p>
                </div>
                <form action="{{ route('berita.index') }}" method="GET" class="flex w-full gap-2 sm:max-w-md">
                    <label for="q" class="sr-only">Cari berita</label>
                    <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Cari berita..." class="w-full rounded-md border border-line bg-surface px-4 py-2.5 text-sm text-ink placeholder:text-muted/70 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/10">
                    <button type="submit" class="rounded-md bg-navy-dark px-4 py-2.5 text-sm font-semibold text-white hover:bg-navy">Cari</button>
                </form>
            </div>

            @if($q !== '')
                <p class="mt-6 text-sm text-muted">Menampilkan hasil untuk <span class="font-semibold text-navy-dark">"{{ $q }}"</span> ({{ $posts->total() }} berita).</p>
            @endif

            <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($posts as $post)
                    <x-news-card :post="$post" />
                @empty
                    <div class="col-span-full rounded-lg border border-dashed border-line bg-white p-10 text-center">
                        <p class="font-serif text-xl font-bold text-navy-dark">Berita tidak ditemukan</p>
                        <p class="mt-2 text-sm text-muted">Coba kata kunci lain atau lihat semua berita.</p>
                        <a href="{{ route('berita.index') }}" class="mt-5 inline-flex text-sm font-semibold text-navy hover:text-gold">Reset pencarian</a>
                    </div>
                @endforelse
            </div>
            <div class="mt-10">{{ $posts->links() }}</div>
        </div>
    </section>
</x-layouts.app>
