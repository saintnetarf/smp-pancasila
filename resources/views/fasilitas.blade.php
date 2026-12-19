<x-layouts.app :title="$title" :footer-links="$footerLinks">
    <section class="bg-navy-dark py-14 text-white lg:py-20">
        <div class="container-page">
            <p class="eyebrow text-gold-soft">Sarana &amp; Prasarana</p>
            <h1 class="mt-4 max-w-3xl font-serif text-4xl font-bold text-white sm:text-5xl">Fasilitas Sekolah</h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/80">Lingkungan belajar yang nyaman dan lengkap untuk mendukung kegiatan akademik maupun pengembangan diri.</p>
            <nav aria-label="Breadcrumb" class="mt-8 text-sm text-white/65">
                <a href="{{ route('home') }}" class="hover:text-gold-soft">Beranda</a><span class="mx-2">/</span><span class="text-white">Fasilitas</span>
            </nav>
        </div>
    </section>

    <section class="section-pad bg-surface">
        <div class="container-page">
            <x-section-heading eyebrow="Lingkungan Belajar" title="Fasilitas untuk Mendukung Prestasi" description="Setiap fasilitas dirawat untuk memberikan pengalaman belajar yang aman, nyaman, dan bermakna." />
            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($facilities as $facility)
                    <article class="overflow-hidden rounded-lg border border-line/70 bg-white shadow-sm">
                        <img src="{{ \App\Support\Media::url($facility->image) ?: 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=80' }}" alt="{{ $facility->name }}" class="h-56 w-full object-cover" loading="lazy">
                        <div class="p-6">
                            <h2 class="font-serif text-xl font-bold text-navy-dark">{{ $facility->name }}</h2>
                            <p class="mt-3 text-sm leading-relaxed text-muted">{{ $facility->description }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
