<x-layouts.public :title="$post->title" :description="$post->summary" :image="$post->cover_image_url">
    <article>
        <header @class(['bg-forest-900 pt-32 text-white', 'pb-14' => ! $post->cover_image_url, 'pb-28 sm:pb-36' => $post->cover_image_url])>
            <div class="mx-auto max-w-4xl px-6 sm:px-8">
                <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-forest-200 hover:text-white"><x-icon name="arrow-left" class="size-4" /> Semua Berita</a>
                <div class="mt-6 flex flex-wrap items-center gap-3 text-sm">
                    @if ($post->category)
                        <a href="{{ route('posts.index', ['kategori' => $post->category->slug]) }}" class="rounded-full bg-sun-400 px-3 py-1 font-bold text-forest-950">{{ $post->category->name }}</a>
                    @endif
                    @if ($post->published_at)
                        <span class="flex items-center gap-1.5 text-forest-200"><x-icon name="calendar" class="size-4" /> {{ $post->published_at->translatedFormat('l, d F Y') }}</span>
                    @endif
                </div>
                <h1 class="mt-5 font-display text-3xl leading-tight font-semibold sm:text-5xl">{{ $post->title }}</h1>
                @if ($post->excerpt)
                    <p class="mt-5 text-lg leading-relaxed text-forest-100">{{ $post->excerpt }}</p>
                @endif
            </div>
        </header>

        <div class="flow-root bg-earth-50 pb-20">
            <div class="mx-auto max-w-4xl px-6 sm:px-8">
                @if ($post->cover_image_url)
                    <img src="{{ $post->cover_image_url }}" alt="{{ $post->title }}" class="relative z-10 -mt-20 aspect-video w-full rounded-3xl object-cover shadow-2xl shadow-forest-950/30 ring-1 ring-black/5 sm:-mt-28">
                @endif

                @if ($post->content)
                    <div class="prose-content pt-10 text-[17px] sm:pt-14 sm:text-lg">{!! $post->content !!}</div>
                @endif

                <div class="mt-12 flex flex-col gap-6 border-t border-earth-200 pt-8 sm:flex-row sm:items-center sm:justify-between">
                    @if ($post->tags)
                        <div class="flex flex-wrap gap-2">
                            @foreach ($post->tags as $tag)
                                <a href="{{ route('posts.index', ['tag' => $tag]) }}" class="inline-flex items-center gap-1 rounded-full bg-white px-3 py-1 text-sm font-semibold text-forest-700 ring-1 ring-earth-200 hover:bg-forest-50"><x-icon name="tag" class="size-3.5" /> {{ $tag }}</a>
                            @endforeach
                        </div>
                    @endif
                    <div class="flex items-center gap-2 text-sm font-semibold text-earth-700">
                        Bagikan:
                        <a href="https://wa.me/?text={{ rawurlencode($post->title.' '.url()->current()) }}" target="_blank" rel="noopener" class="grid size-9 place-items-center rounded-full bg-white text-[#25D366] ring-1 ring-earth-200 hover:bg-forest-50" aria-label="Bagikan ke WhatsApp"><x-icon name="whatsapp" class="size-4" /></a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode(url()->current()) }}" target="_blank" rel="noopener" class="grid size-9 place-items-center rounded-full bg-white ring-1 ring-earth-200 hover:bg-forest-50" aria-label="Bagikan ke Facebook"><x-icon name="facebook" class="size-4" /></a>
                        <a href="https://x.com/intent/post?text={{ rawurlencode($post->title) }}&url={{ rawurlencode(url()->current()) }}" target="_blank" rel="noopener" class="grid size-9 place-items-center rounded-full bg-white ring-1 ring-earth-200 hover:bg-forest-50" aria-label="Bagikan ke X"><x-icon name="x" class="size-4" /></a>
                    </div>
                </div>
            </div>
        </div>
    </article>

    @if ($relatedPosts->isNotEmpty())
        <section class="bg-white py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="font-display text-2xl font-semibold text-forest-950">Baca Juga</h2>
                <div class="mt-8 grid gap-6 md:grid-cols-3">
                    @foreach ($relatedPosts as $related)
                        <x-public.post-card :post="$related" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.public>
