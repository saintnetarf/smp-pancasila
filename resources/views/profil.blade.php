<x-layouts.app :title="$title" :footer-links="$footerLinks">
    <section class="bg-navy-dark py-14 text-white lg:py-20">
        <div class="container-page">
            <p class="eyebrow text-gold-soft">Profil Sekolah</p>
            <h1 class="mt-4 max-w-3xl font-serif text-4xl font-bold text-white sm:text-5xl">Mengenal SMP Pancasila</h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/80">Sekolah menengah pertama yang berkomitmen pada pendidikan berkualitas, berkarakter, dan berwawasan kebangsaan.</p>
        </div>
        <div class="container-page mt-8">
            <nav aria-label="Breadcrumb" class="text-sm text-white/65">
                <a href="{{ route('home') }}" class="hover:text-gold-soft">Beranda</a>
                <span class="mx-2">/</span>
                <span class="text-white">Profil</span>
            </nav>
        </div>
    </section>

    <section class="section-pad bg-white">
        <div class="container-page grid gap-10 lg:grid-cols-2 lg:gap-16">
            <div>
                <x-section-heading eyebrow="Tentang Kami" title="Sekolah yang Tumbuh Bersama Nilai Pancasila" />
                <p class="mt-6 text-base leading-relaxed text-muted">{{ $profile['about'] }}</p>
                <dl class="mt-8 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-lg border border-line/70 bg-surface p-4">
                        <dt class="text-xs font-bold uppercase tracking-wide text-muted">NPSN</dt>
                        <dd class="mt-2 font-serif text-xl font-bold text-navy-dark">{{ $profile['npsn'] }}</dd>
                    </div>
                    <div class="rounded-lg border border-line/70 bg-surface p-4">
                        <dt class="text-xs font-bold uppercase tracking-wide text-muted">Akreditasi</dt>
                        <dd class="mt-2 font-serif text-xl font-bold text-navy-dark">{{ $profile['accreditation'] }}</dd>
                    </div>
                    <div class="rounded-lg border border-line/70 bg-surface p-4">
                        <dt class="text-xs font-bold uppercase tracking-wide text-muted">Status</dt>
                        <dd class="mt-2 font-serif text-xl font-bold text-navy-dark">Swasta</dd>
                    </div>
                </dl>
            </div>
            <div class="rounded-lg border border-line/70 bg-surface-alt p-6 lg:p-8">
                <div class="flex items-start gap-4">
                    <img src="{{ $principal['photo'] }}" alt="{{ $principal['name'] }}" class="h-20 w-20 rounded-lg object-cover" loading="lazy">
                    <div>
                        <p class="eyebrow">Kepala Sekolah</p>
                        <p class="mt-2 font-serif text-xl font-bold text-navy-dark">{{ $principal['name'] }}</p>
                        <p class="text-sm text-muted">{{ $principal['title'] }}</p>
                    </div>
                </div>
                <p class="mt-6 border-l-4 border-gold pl-4 text-sm leading-relaxed text-muted italic">“{{ $principal['quote'] }}”</p>
            </div>
        </div>
    </section>

    <section class="section-pad bg-surface-alt">
        <div class="container-page grid gap-8 lg:grid-cols-2">
            <div class="rounded-lg border border-line/70 bg-white p-8">
                <p class="eyebrow">Arah Sekolah</p>
                <h2 class="mt-3 font-serif text-3xl font-bold text-navy-dark">Visi</h2>
                <p class="mt-5 text-base leading-relaxed text-muted">{{ $profile['vision'] }}</p>
            </div>
            <div class="rounded-lg border border-line/70 bg-white p-8">
                <p class="eyebrow">Langkah Nyata</p>
                <h2 class="mt-3 font-serif text-3xl font-bold text-navy-dark">Misi</h2>
                <ul class="mt-5 space-y-4">
                    @foreach ($profile['missions'] as $mission)
                        <li class="flex gap-3 text-sm leading-relaxed text-muted">
                            <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-gold/15 text-gold">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                            </span>
                            <span>{{ $mission }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>
</x-layouts.app>
