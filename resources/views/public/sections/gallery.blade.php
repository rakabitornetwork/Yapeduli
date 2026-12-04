@php
    $galleryData = $galleryItems->map(fn ($item) => [
        'src' => $item->image_url,
        'title' => $item->title,
        'caption' => $item->caption,
        'category' => $item->category,
    ])->values();
@endphp

<section id="galeri" class="relative scroll-mt-16 bg-gradient-to-b from-white to-earth-50/60 py-20 sm:py-32"
         x-data="{
            items: @js($galleryData),
            filter: 'all',
            current: null,
            get visible() { return this.items.map((item, index) => ({ ...item, index })).filter(item => this.filter === 'all' || item.category === this.filter); },
            open(index) { this.current = index; document.body.classList.add('overflow-hidden'); },
            close() { this.current = null; document.body.classList.remove('overflow-hidden'); },
            step(direction) {
                const list = this.visible.map(item => item.index);
                const position = list.indexOf(this.current);
                this.current = list[(position + direction + list.length) % list.length];
            },
         }"
         @keydown.escape.window="close()"
         @keydown.arrow-right.window="current !== null && step(1)"
         @keydown.arrow-left.window="current !== null && step(-1)">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-public.section-heading eyebrow="Galeri" title="Dokumentasi Kegiatan" />

        @if ($galleryCategories->count() > 1)
            <div class="mt-8 flex flex-wrap justify-center gap-2 sm:mt-10">
                <button type="button" @click="filter = 'all'" class="rounded-full px-4 py-2 text-sm font-semibold transition" :class="filter === 'all' ? 'bg-forest-800 text-sun-300 shadow-md' : 'bg-white text-forest-800 ring-1 ring-earth-200 hover:ring-sun-400/60'">Semua</button>
                @foreach ($galleryCategories as $category)
                    <button type="button" @click="filter = @js($category)" class="rounded-full px-4 py-2 text-sm font-semibold transition" :class="filter === @js($category) ? 'bg-forest-800 text-sun-300 shadow-md' : 'bg-white text-forest-800 ring-1 ring-earth-200 hover:ring-sun-400/60'">{{ $category }}</button>
                @endforeach
            </div>
        @endif

        <div class="mt-10 grid grid-cols-2 gap-3 sm:mt-12 sm:gap-5 md:grid-cols-3 lg:grid-cols-4">
            <template x-for="item in visible" :key="item.index">
                <button type="button" @click="open(item.index)" class="group relative aspect-square overflow-hidden rounded-2xl bg-earth-100 ring-1 ring-earth-200/70 transition duration-300 hover:shadow-[0_25px_40px_-20px_rgba(26,56,36,0.5)] hover:ring-sun-400/60 focus:ring-4 focus:ring-sun-400/40 focus:outline-none sm:rounded-3xl">
                    <img :src="item.src" :alt="item.title || 'Dokumentasi kegiatan'" class="size-full object-cover transition duration-700 group-hover:scale-110" loading="lazy">
                    <span class="absolute inset-0 flex items-end bg-gradient-to-t from-forest-950/85 via-forest-950/10 to-transparent p-4 text-left opacity-0 transition duration-300 group-hover:opacity-100 sm:p-5">
                        <span class="font-display text-base font-semibold text-white" x-text="item.title || item.category || ''"></span>
                    </span>
                </button>
            </template>
        </div>
        <noscript>
            <div class="mt-10 grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach ($galleryItems as $item)
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="aspect-square w-full rounded-2xl object-cover">
                @endforeach
            </div>
        </noscript>
    </div>

    <div x-cloak x-show="current !== null" x-transition.opacity class="fixed inset-0 z-[60] flex flex-col bg-forest-950/95 backdrop-blur" role="dialog" aria-modal="true" @click.self="close()">
        <div class="flex justify-end p-4">
            <button type="button" @click="close()" class="rounded-full p-2 text-white hover:bg-white/10" aria-label="Tutup"><x-icon name="close" class="size-7" /></button>
        </div>
        <div class="relative flex flex-1 items-center justify-center px-4 pb-4 sm:px-16" @click.self="close()">
            <button type="button" @click="step(-1)" class="absolute left-2 rounded-full bg-white/10 p-3 text-white hover:bg-white/20 sm:left-6" aria-label="Sebelumnya"><x-icon name="chevron-left" class="size-6" /></button>
            <template x-if="current !== null">
                <figure class="flex max-h-full flex-col items-center">
                    <img :src="items[current].src" :alt="items[current].title || ''" class="max-h-[75vh] max-w-full rounded-xl object-contain shadow-2xl">
                    <figcaption class="mt-4 max-w-2xl text-center text-white">
                        <p class="font-semibold" x-text="items[current].title"></p>
                        <p class="mt-1 text-sm text-forest-200" x-text="items[current].caption"></p>
                    </figcaption>
                </figure>
            </template>
            <button type="button" @click="step(1)" class="absolute right-2 rounded-full bg-white/10 p-3 text-white hover:bg-white/20 sm:right-6" aria-label="Berikutnya"><x-icon name="chevron-right" class="size-6" /></button>
        </div>
    </div>
</section>
