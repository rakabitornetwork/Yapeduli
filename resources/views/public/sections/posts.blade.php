<section id="berita" class="scroll-mt-16 bg-earth-100/60 py-16 sm:py-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div class="max-w-2xl">
                <p class="text-sm font-bold tracking-[0.2em] text-forest-600 uppercase">Kabar Terbaru</p>
                <h2 class="mt-3 font-display text-3xl font-semibold text-forest-950 sm:text-4xl">Berita, Artikel & Laporan Kegiatan</h2>
            </div>
            <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-2 self-start rounded-full border border-forest-700 px-5 py-2.5 text-sm font-bold text-forest-800 transition hover:bg-forest-700 hover:text-white md:self-auto">
                Lihat Semua <x-icon name="arrow-right" class="size-4" />
            </a>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts as $post)
                <x-public.post-card :post="$post" />
            @endforeach
        </div>
    </div>
</section>
