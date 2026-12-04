@props(['eyebrow', 'title', 'subtitle' => null, 'align' => 'center', 'dark' => false])

@php
    $centered = $align === 'center';
@endphp

<div data-reveal {{ $attributes->class(['max-w-2xl', 'mx-auto text-center' => $centered]) }}>
    <div @class(['flex items-center gap-4', 'justify-center' => $centered, 'text-sun-300' => $dark, 'text-sun-600' => ! $dark])>
        <span @class(['h-px w-10 bg-gradient-to-r sm:w-14', 'from-transparent to-sun-500' => $centered, 'from-sun-500 to-transparent' => ! $centered])></span>
        <p class="text-xs font-bold tracking-[0.3em] uppercase sm:text-sm">{{ $eyebrow }}</p>
        @if ($centered)
            <span class="h-px w-10 bg-gradient-to-l from-transparent to-sun-500 sm:w-14"></span>
        @endif
    </div>
    <h2 @class(['mt-4 font-display text-[1.75rem] leading-[1.15] font-semibold text-balance sm:text-4xl lg:text-[2.6rem]', 'text-white' => $dark, 'text-forest-950' => ! $dark])>{{ $title }}</h2>
    @if ($subtitle)
        <p @class(['mt-4 text-base leading-[1.8] sm:text-lg', 'text-forest-100' => $dark, 'text-earth-700' => ! $dark])>{{ $subtitle }}</p>
    @endif
</div>
