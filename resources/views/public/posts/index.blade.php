<x-layouts.public title="Berita & Artikel" description="Berita, artikel, dan laporan kegiatan {{ $site['name'] }}.">
    <section class="bg-forest-900 pt-32 pb-14 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="text-sm font-bold tracking-[0.2em] text-sun-300 uppercase">Publikasi</p>
            <h1 class="mt-3 font-display text-4xl font-semibold sm:text-5xl">Berita, Artikel & Laporan Kegiatan</h1>
            @if ($activeTag)
                <p class="mt-4 text-forest-200">Menampilkan tag: <span class="font-semibold text-white">#{{ $activeTag }}</span> · <a href="{{ route('posts.index') }}" class="underline">reset</a></p>
            @endif
        </div>
    </section>

    <section class="bg-earth-50 py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if ($categories->isNotEmpty())
                <div class="mb-10 flex flex-wrap gap-2">
                    <a href="{{ route('posts.index') }}" @class(['rounded-full px-4 py-2 text-sm font-semibold', 'bg-forest-700 text-white' => ! $activeCategory, 'bg-white text-forest-800 ring-1 ring-earth-200 hover:bg-earth-100' => $activeCategory])>Semua</a>
                    @foreach ($categories as $category)
                        <a href="{{ route('posts.index', ['kategori' => $category->slug]) }}" @class(['rounded-full px-4 py-2 text-sm font-semibold', 'bg-forest-700 text-white' => $activeCategory?->is($category), 'bg-white text-forest-800 ring-1 ring-earth-200 hover:bg-earth-100' => ! $activeCategory?->is($category)])>{{ $category->name }}</a>
                    @endforeach
                </div>
            @endif

            @if ($posts->isEmpty())
                <div class="rounded-3xl bg-white px-6 py-16 text-center ring-1 ring-earth-200/60">
                    <span class="mx-auto grid size-14 place-items-center rounded-full bg-forest-50 text-forest-600"><x-icon name="newspaper" class="size-7" /></span>
                    <p class="mt-4 font-semibold text-forest-900">Belum ada publikasi untuk ditampilkan.</p>
                    <a href="{{ route('home') }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-bold text-forest-700"><x-icon name="arrow-left" class="size-4" /> Kembali ke beranda</a>
                </div>
            @else
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        <x-public.post-card :post="$post" />
                    @endforeach
                </div>
                <div class="mt-12">{{ $posts->links() }}</div>
            @endif
        </div>
    </section>
</x-layouts.public>
