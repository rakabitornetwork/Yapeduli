<section id="berita" class="relative scroll-mt-16 bg-gradient-to-b from-earth-50 via-earth-100/50 to-earth-50 py-20 sm:py-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <x-public.section-heading eyebrow="Kabar Terbaru" title="Berita, Artikel & Laporan Kegiatan" align="left" class="max-w-3xl" />
            <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-2 self-start rounded-full border border-sun-500/60 bg-white px-6 py-3 text-sm font-bold text-forest-900 shadow-xs transition hover:bg-forest-800 hover:text-sun-300 md:self-auto">
                Lihat Semua <x-icon name="arrow-right" class="size-4" />
            </a>
        </div>
        <div data-reveal-group class="mt-10 grid gap-6 sm:mt-14 sm:gap-8 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts as $post)
                <x-public.post-card :post="$post" />
            @endforeach
        </div>
    </div>
</section>
