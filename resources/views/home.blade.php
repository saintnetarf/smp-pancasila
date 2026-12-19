<x-layouts.app :title="$title" :footer-links="$footerLinks">
    {{-- Hero Slider --}}
    <section class="relative bg-navy-dark text-white" x-data="heroSlider(@js($slides))" aria-label="Sorotan utama">
        <div class="relative min-h-[520px] lg:min-h-[620px]">
            @foreach ($slides as $i => $slide)
                <div x-show="current === {{ $i }}" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="absolute inset-0" @if($i !== 0) style="display:none" @endif>
                    <img src="{{ $slide['image'] }}" alt="{{ $slide['title'] }}" class="h-full w-full object-cover" @if($i === 0) fetchpriority="high" @else loading="lazy" @endif>
                    <div class="absolute inset-0 bg-gradient-to-r from-navy-dark/90 via-navy-dark/70 to-navy-dark/30"></div>
                    <div class="absolute inset-0">
                        <div class="container-page flex h-full items-center py-16">
                            <div class="max-w-2xl">
                                <p class="eyebrow text-gold-soft">{{ $slide['eyebrow'] }}</p>
                                <h1 class="mt-4 font-serif text-4xl font-bold leading-tight text-white sm:text-5xl lg:text-6xl">{{ $slide['title'] }}</h1>
                                <p class="mt-5 max-w-xl text-base leading-relaxed text-white/85 sm:text-lg">{{ $slide['description'] }}</p>
                                <div class="mt-8 flex flex-wrap gap-3">
                                    <a href="{{ $slide['primary']['url'] }}" class="btn-primary">{{ $slide['primary']['label'] }}</a>
                                    <a href="{{ $slide['secondary']['url'] }}" class="btn-outline">{{ $slide['secondary']['label'] }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="absolute inset-x-0 bottom-0 z-10">
                <div class="container-page flex items-center justify-between gap-4 pb-8">
                    <div class="flex items-center gap-2">
                        @foreach ($slides as $i => $slide)
                            <button type="button" @click="go({{ $i }})" class="h-2.5 rounded-full transition-all" :class="current === {{ $i }} ? 'w-8 bg-gold' : 'w-2.5 bg-white/50 hover:bg-white/80'" aria-label="Ke slide {{ $i + 1 }}"></button>
                        @endforeach
                    </div>
                    <div class="flex gap-2">
                        <button type="button" @click="prev()" class="grid h-10 w-10 place-items-center rounded-md border border-white/30 text-white hover:bg-white/10" aria-label="Slide sebelumnya">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/></svg>
                        </button>
                        <button type="button" @click="next()" class="grid h-10 w-10 place-items-center rounded-md border border-white/30 text-white hover:bg-white/10" aria-label="Slide berikutnya">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="h-1.5 bg-gradient-to-r from-gold via-gold-soft to-gold"></div>
    </section>

    {{-- Sambutan Kepala Sekolah --}}
    <section class="section-pad bg-white">
        <div class="container-page grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
            <div class="relative">
                <div class="absolute -left-3 -top-3 h-full w-full rounded-lg border-2 border-gold/40"></div>
                <img src="{{ $principal['photo'] }}" alt="{{ $principal['name'] }}" class="relative aspect-[4/5] w-full rounded-lg object-cover shadow-sm" loading="lazy">
                <div class="relative -mt-6 ml-6 mr-6 rounded-md bg-navy-dark px-6 py-4 text-white shadow-md sm:ml-10">
                    <p class="font-serif text-lg font-bold">{{ $principal['name'] }}</p>
                    <p class="mt-1 text-sm text-gold-soft">{{ $principal['title'] }}</p>
                </div>
            </div>
            <div>
                <x-section-heading eyebrow="Sambutan Kepala Sekolah" title="Mendidik dengan Hati, Membimbing dengan Keteladanan" />
                <div class="mt-6 space-y-4 text-base leading-relaxed text-muted">
                    <p class="border-l-4 border-gold pl-4 text-lg font-medium italic text-navy-dark">“{{ $principal['quote'] }}”</p>
                    <p>{{ $principal['message'] }}</p>
                </div>
                <a href="{{ route('profil') }}" class="mt-8 inline-flex items-center gap-2 text-sm font-semibold text-navy hover:text-gold">
                    Kenali profil sekolah
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>
    </section>

    {{-- Berita Terbaru --}}
    <section class="section-pad bg-surface-alt">
        <div class="container-page">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <x-section-heading eyebrow="Kabar Sekolah" title="Berita Terbaru" description="Informasi terbaru seputar kegiatan, prestasi, dan pengumuman SMP Pancasila." />
                <a href="{{ route('berita.index') }}" class="inline-flex shrink-0 items-center gap-2 rounded-md border border-line px-4 py-2.5 text-sm font-semibold text-navy hover:border-navy hover:bg-white">
                    Lihat semua
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-news-card :post="$post" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Pengumuman --}}
    <section class="section-pad bg-white">
        <div class="container-page grid gap-10 lg:grid-cols-[1fr_2fr] lg:gap-16">
            <x-section-heading eyebrow="Informasi" title="Pengumuman" description="Pengumuman resmi untuk siswa, orang tua, dan warga sekolah." />
            <div class="space-y-4">
                @foreach ($announcements as $item)
                    <div class="flex gap-4 rounded-lg border border-line/70 bg-surface p-5">
                        <div class="mt-0.5 grid h-10 w-10 shrink-0 place-items-center rounded-md bg-gold/15 text-gold">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.467a23.849 23.849 0 0 1 0 3.467m0-3.467a23.849 23.849 0 0 0 0 3.467"/></svg>
                        </div>
                        <div>
                            <p class="font-mono text-xs text-muted">{{ optional($item->published_at)->translatedFormat('d F Y') ?? $item->created_at->translatedFormat('d F Y') }}</p>
                            <h3 class="mt-1 font-semibold text-navy-dark">{{ $item->title }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-muted">{{ $item->excerpt }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Testimoni --}}
    <section class="section-pad bg-navy-dark text-white">
        <div class="container-page">
            <x-section-heading eyebrow="Suara Komunitas" title="Apa Kata Mereka" description="Kepercayaan orang tua, siswa, dan alumni menjadi semangat kami." align="center" :light="true" />
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @foreach ($testimonials as $item)
                    <figure class="flex h-full flex-col rounded-lg border border-white/10 bg-white/5 p-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gold" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983Zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983Z"/></svg>
                        <blockquote class="mt-4 flex-1 text-sm leading-relaxed text-white/85">“{{ $item->content }}”</blockquote>
                        <figcaption class="mt-6 flex items-center gap-3 border-t border-white/10 pt-4">
                            <span class="grid h-10 w-10 place-items-center rounded-full bg-gold text-sm font-bold text-navy-dark">{{ \Illuminate\Support\Str::of($item->name)->explode(' ')->take(2)->map(fn ($p) => \Illuminate\Support\Str::substr($p, 0, 1))->implode('') }}</span>
                            <span>
                                <span class="block text-sm font-semibold text-white">{{ $item->name }}</span>
                                <span class="block text-xs text-white/65">{{ $item->role }}</span>
                            </span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
