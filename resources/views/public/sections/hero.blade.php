<section class="relative isolate flex min-h-[min(92svh,56rem)] items-center overflow-hidden bg-forest-950 pt-24 pb-20 text-white sm:pt-28">
    @if ($hero['image'])
        <img src="{{ $hero['image'] }}" alt="" class="anim-zoom absolute inset-0 -z-20 size-full object-cover">
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-forest-950/90 via-forest-950/70 to-forest-950/30"></div>
    @else
        <div class="absolute inset-0 -z-20 bg-gradient-to-br from-forest-800 via-forest-900 to-forest-950"></div>
        <div class="absolute -top-40 -right-40 -z-10 size-[36rem] rounded-full bg-forest-500/20 blur-3xl"></div>
        <div class="absolute -bottom-48 -left-32 -z-10 size-[30rem] rounded-full bg-sea-500/15 blur-3xl"></div>
        <svg class="absolute inset-x-0 -bottom-px -z-10 block h-12 w-full text-earth-50 sm:h-16 lg:h-24" viewBox="0 0 1440 120" fill="currentColor" preserveAspectRatio="none" aria-hidden="true"><path d="M0 64c120 26 240 40 360 32s240-40 360-48 240 8 360 24 240 24 360 8v40H0z" opacity=".08"/><path d="M0 96c160-24 320-32 480-16s320 40 480 40 320-24 480-40v40H0z"/></svg>
    @endif

    <div class="mx-auto grid w-full max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
        <div class="text-center lg:col-span-7 lg:text-left">
            @if (! $hero['image'] && $site['logo_url'])
                <div class="anim-pop relative mx-auto mb-7 w-fit lg:hidden" style="--d: 150ms">
                    <div class="absolute inset-2 rounded-full bg-forest-400/30 blur-xl"></div>
                    <img src="{{ $site['logo_url'] }}" alt="Logo {{ $site['name'] }}" width="160" height="160" class="relative size-32 rounded-full bg-white shadow-2xl ring-4 ring-sun-400/60 ring-offset-4 ring-offset-forest-900 sm:size-40">
                </div>
            @endif
            @if ($hero['badge'])
                <p style="--d: 250ms" class="anim-rise inline-flex items-center gap-2 rounded-full border border-sun-400/40 bg-white/10 px-4 py-1.5 text-xs font-semibold tracking-wide text-sun-300 backdrop-blur sm:text-sm">
                    <x-icon name="leaf" class="size-4" /> {{ $hero['badge'] }}
                </p>
            @endif
            <h1 style="--d: 400ms" class="anim-rise mt-5 font-display text-[2.15rem] leading-[1.12] font-semibold text-balance sm:mt-6 sm:text-5xl lg:text-6xl">{{ $hero['title'] }}</h1>
            @if ($hero['subtitle'])
                <p style="--d: 600ms" class="anim-rise mx-auto mt-5 max-w-2xl text-[15px] leading-relaxed text-forest-100 sm:mt-6 sm:text-lg lg:mx-0">{{ $hero['subtitle'] }}</p>
            @endif
            <div style="--d: 800ms" class="anim-rise mx-auto mt-8 flex max-w-sm flex-col gap-3 sm:mt-9 sm:max-w-none sm:flex-row sm:flex-wrap sm:justify-center lg:justify-start">
                @if ($hero['cta_text'] && $hero['cta_url'])
                    <a href="{{ $hero['cta_url'] }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-sun-300 to-sun-500 px-8 py-3.5 text-sm font-bold text-forest-950 shadow-lg shadow-sun-500/25 transition hover:-translate-y-0.5 hover:shadow-sun-500/40">
                        {{ $hero['cta_text'] }} <x-icon name="arrow-right" class="size-4" />
                    </a>
                @endif
                @if ($site['whatsapp_url'])
                    <a href="{{ $site['whatsapp_url'] }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 rounded-full border border-white/25 bg-white/5 px-7 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">
                        <x-icon name="whatsapp" class="size-4" /> Bergabung Bersama Kami
                    </a>
                @endif
            </div>
        </div>

        @if (! $hero['image'] && $site['logo_url'])
            <div class="anim-pop relative hidden justify-center lg:col-span-5 lg:flex" style="--d: 500ms">
                <div class="absolute inset-8 rounded-full bg-forest-400/20 blur-2xl"></div>
                <div class="anim-float relative rounded-full bg-white/5 p-6 ring-1 ring-sun-400/40 backdrop-blur">
                    <div class="absolute -inset-4 rounded-full border border-sun-400/20"></div>
                    <img src="{{ $site['logo_url'] }}" alt="Logo {{ $site['name'] }}" class="size-80 rounded-full bg-white shadow-2xl xl:size-96">
                </div>
            </div>
        @endif
    </div>
</section>
