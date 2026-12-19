@props(['post'])
<article class="group flex h-full flex-col overflow-hidden rounded-lg border border-line/70 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
    <a href="{{ route('berita.show', $post->slug) }}" class="relative block aspect-[16/10] overflow-hidden bg-surface-alt">
        <img src="{{ \App\Support\Media::url($post->image) ?: 'https://images.unsplash.com/photo-1523050854058-8df90110c9a1?auto=format&fit=crop&w=1200&q=80' }}" alt="{{ $post->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.02]" loading="lazy">
        <span class="absolute left-4 top-4 rounded bg-navy-dark/90 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-gold-soft">{{ $post->type === 'pengumuman' ? 'Pengumuman' : 'Berita' }}</span>
    </a>
    <div class="flex flex-1 flex-col p-5">
        <p class="font-mono text-xs text-muted">{{ optional($post->published_at)->translatedFormat('d F Y') ?? $post->created_at->translatedFormat('d F Y') }} · {{ $post->user->name ?? 'SMP Pancasila' }}</p>
        <h3 class="mt-3 font-serif text-xl font-bold leading-snug text-navy-dark">
            <a href="{{ route('berita.show', $post->slug) }}" class="hover:text-navy">{{ $post->title }}</a>
        </h3>
        <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-muted">{{ $post->excerpt }}</p>
        <a href="{{ route('berita.show', $post->slug) }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-navy hover:text-gold">
            Baca selengkapnya
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
        </a>
    </div>
</article>
