<x-layouts.public title="Halaman Tidak Ditemukan" :transparent-nav="true">
    <section class="relative isolate flex min-h-svh items-center overflow-hidden bg-forest-950 pt-24 pb-16 text-white">
        <img src="{{ asset('images/errors/hutan.jpg') }}" alt="" class="anim-zoom absolute inset-0 -z-20 size-full object-cover">
        <div class="absolute inset-0 -z-10 bg-gradient-to-b from-forest-950/80 via-forest-950/55 to-forest-950/90"></div>
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-forest-950/70 via-transparent to-transparent"></div>
        <div class="pointer-events-none absolute -top-32 -right-32 -z-10 size-[28rem] rounded-full bg-sun-400/15 blur-3xl" aria-hidden="true"></div>

        <div class="mx-auto w-full max-w-7xl px-4 text-center sm:px-6 lg:px-8 lg:text-left">
            <p style="--d: 150ms" class="anim-rise inline-flex items-center gap-2 rounded-full border border-sun-400/40 bg-white/10 px-4 py-1.5 text-xs font-bold tracking-[0.2em] text-sun-300 uppercase backdrop-blur">
                <x-icon name="map-pin" class="size-4" /> Kesasar di tengah hutan
            </p>
            <h1 style="--d: 300ms" class="anim-rise mt-6 bg-gradient-to-b from-sun-200 via-sun-300 to-sun-500 bg-clip-text font-display text-[7rem] leading-none font-semibold text-transparent drop-shadow-sm sm:text-[10rem] lg:text-[13rem]">404</h1>
            <h2 style="--d: 450ms" class="anim-rise mt-2 font-display text-3xl font-semibold text-balance sm:text-5xl">Jalur ini belum ditanami</h2>
            <p style="--d: 600ms" class="anim-rise mx-auto mt-5 max-w-xl text-base leading-relaxed text-forest-100 sm:text-lg lg:mx-0">
                Halaman yang Anda cari tidak ada atau sudah dipindahkan. Mari kembali ke jalur utama dan lanjutkan langkah kecil untuk bumi.
            </p>
            <div style="--d: 800ms" class="anim-rise mx-auto mt-9 flex max-w-sm flex-col gap-3 sm:max-w-none sm:flex-row sm:justify-center lg:justify-start">
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-sun-300 to-sun-500 px-7 py-3.5 text-sm font-bold text-forest-950 shadow-lg shadow-sun-500/25 transition hover:-translate-y-0.5">
                    <x-icon name="arrow-left" class="size-4" /> Kembali ke Beranda
                </a>
                <a href="{{ route('home') }}#program" class="inline-flex items-center justify-center gap-2 rounded-full border border-white/40 bg-white/5 px-7 py-3.5 text-sm font-bold text-white backdrop-blur transition hover:bg-white/15">
                    Lihat Program Kami <x-icon name="arrow-right" class="size-4" />
                </a>
            </div>
        </div>
    </section>
</x-layouts.public>
