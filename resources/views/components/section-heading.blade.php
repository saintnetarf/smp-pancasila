@props(['eyebrow' => null, 'title', 'description' => null, 'align' => 'left', 'light' => false])
@php $center = $align === 'center'; @endphp
<div class="{{ $center ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl' }}">
    @if($eyebrow)
        <p class="eyebrow {{ $light ? 'text-gold-soft' : 'text-gold' }}">{{ $eyebrow }}</p>
    @endif
    <h2 class="mt-3 font-serif text-3xl font-bold tracking-tight sm:text-4xl {{ $light ? 'text-white' : 'text-navy-dark' }}">{{ $title }}</h2>
    @if($description)
        <p class="mt-4 text-base leading-relaxed {{ $light ? 'text-white/80' : 'text-muted' }}">{{ $description }}</p>
    @endif
</div>
