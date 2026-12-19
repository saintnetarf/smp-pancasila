@props(['links' => []])
<footer class="border-t-4 border-gold bg-navy-dark text-white">
    <div class="container-page grid gap-10 py-12 md:grid-cols-2 lg:grid-cols-4">
        <div class="space-y-4">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-md bg-navy text-gold ring-1 ring-gold/40">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 3 1 9l11 6 9-4.91V17h2V9L12 3Zm0 13.09L4.26 12 12 7.91 19.74 12 12 16.09ZM5 13.18v2.91L12 20l7-3.91v-2.91l-7 3.82-7-3.82Z"/></svg>
                </span>
                <span class="font-serif text-lg font-bold">SMP Pancasila</span>
            </div>
            <p class="text-sm leading-relaxed text-white/80">Jl. Merdeka No. 45, Gondokusuman, Kota Yogyakarta, DIY 55224</p>
            <p class="font-mono text-sm text-gold-soft">info@smppancasila.sch.id</p>
            <p class="text-sm text-white/80">(0274) 512-345</p>
        </div>

        <div>
            <h3 class="font-serif text-base font-semibold text-gold-soft">Navigasi Portal</h3>
            <ul class="mt-4 space-y-2 text-sm text-white/85">
                <li><a class="hover:text-gold-soft" href="{{ route('home') }}">Beranda</a></li>
                <li><a class="hover:text-gold-soft" href="{{ route('profil') }}">Profil Sekolah</a></li>
                <li><a class="hover:text-gold-soft" href="{{ route('jurusan') }}">Jurusan &amp; Peminatan</a></li>
                <li><a class="hover:text-gold-soft" href="{{ route('fasilitas') }}">Fasilitas</a></li>
                <li><a class="hover:text-gold-soft" href="{{ route('berita.index') }}">Berita</a></li>
                <li><a class="hover:text-gold-soft" href="{{ route('agenda.index') }}">Agenda Kegiatan</a></li>
            </ul>
        </div>

        <div>
            <h3 class="font-serif text-base font-semibold text-gold-soft">Sistem Informasi</h3>
            <ul class="mt-4 space-y-2 text-sm text-white/85">
                @forelse ($links as $link)
                    <li>
                        <a class="inline-flex items-center gap-2 hover:text-gold-soft" href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                            <span>{{ $link['label'] }}</span>
                        </a>
                    </li>
                @empty
                    <li class="text-white/60">Tautan belum tersedia.</li>
                @endforelse
            </ul>
        </div>

        <div>
            <h3 class="font-serif text-base font-semibold text-gold-soft">Jam Layanan</h3>
            <ul class="mt-4 space-y-2 text-sm text-white/85">
                <li>Senin – Kamis: 07.00 – 15.00 WIB</li>
                <li>Jumat: 07.00 – 11.30 WIB</li>
                <li>Sabtu: 07.30 – 12.30 WIB</li>
            </ul>
            <p class="mt-5 text-sm text-white/70">Melayani informasi akademik dan administrasi sekolah.</p>
        </div>
    </div>
    <div class="border-t border-white/15">
        <div class="container-page flex flex-col gap-2 py-4 text-xs text-white/70 sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ date('Y') }} SMP Pancasila. Hak Cipta Dilindungi.</p>
            <p class="font-mono">Portal Resmi Pendidikan Menengah Pertama</p>
        </div>
    </div>
</footer>
