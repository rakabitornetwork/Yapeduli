<x-layouts.public :title="$post->title" :description="$post->summary" :image="$post->cover_image_url">
    <article>
        <header class="bg-forest-900 pt-32 pb-16 text-white sm:pb-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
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
                    <p class="mt-5 max-w-3xl text-lg leading-relaxed text-forest-100">{{ $post->excerpt }}</p>
                @endif
            </div>
        </header>

        <div class="bg-earth-50 py-16 sm:py-20">
            <div class="mx-auto grid max-w-6xl gap-10 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
                <div class="lg:col-span-2">
                    @if ($post->cover_image_url)
                        <img src="{{ $post->cover_image_url }}" alt="{{ $post->title }}" class="mb-8 aspect-video w-full rounded-3xl object-cover shadow-sm">
                    @endif

                    @if ($post->content)
                        <div class="prose-content rounded-3xl bg-white p-8 text-lg shadow-xs ring-1 ring-earth-200/60 sm:p-10">{!! $post->content !!}</div>
                    @endif

                    <div class="mt-8 flex flex-col gap-6 rounded-3xl bg-white p-6 shadow-xs ring-1 ring-earth-200/60 sm:flex-row sm:items-center sm:justify-between">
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

                <aside class="space-y-6">
                    @if ($site['whatsapp_url'] || $site['email'])
                        <div class="rounded-3xl bg-forest-900 p-6 text-white">
                            <p class="font-bold">Ingin terlibat bersama kami?</p>
                            <p class="mt-2 text-sm text-forest-200">Jadilah relawan, mitra, atau donatur bersama kami.</p>
                            <a href="{{ $site['whatsapp_url'] ?? 'mailto:'.$site['email'] }}" @if ($site['whatsapp_url']) target="_blank" rel="noopener" @endif class="mt-5 inline-flex items-center gap-2 rounded-full bg-sun-400 px-5 py-2.5 text-sm font-bold text-forest-950 hover:bg-sun-300">
                                <x-icon :name="$site['whatsapp_url'] ? 'whatsapp' : 'mail'" class="size-4" /> Hubungi Kami
                            </a>
                        </div>
                    @endif
                    @if ($relatedPosts->isNotEmpty())
                        <div class="rounded-3xl bg-white p-6 shadow-xs ring-1 ring-earth-200/60">
                            <p class="font-bold text-forest-900">Baca Juga</p>
                            <ul class="mt-4 space-y-1">
                                @foreach ($relatedPosts as $related)
                                    <li>
                                        <a href="{{ route('posts.show', $related) }}" class="-mx-2 flex items-center gap-3 rounded-xl px-2 py-2 hover:bg-earth-50">
                                            <span class="grid size-12 shrink-0 place-items-center overflow-hidden rounded-lg bg-forest-50 text-forest-700">
                                                @if ($related->cover_image_url)
                                                    <img src="{{ $related->cover_image_url }}" alt="" class="size-full object-cover" loading="lazy">
                                                @else
                                                    <x-icon name="newspaper" class="size-5" />
                                                @endif
                                            </span>
                                            <span class="text-sm font-semibold text-forest-900">{{ $related->title }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                            <a href="{{ route('posts.index') }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-bold text-forest-800 hover:text-forest-950">Semua Berita <x-icon name="arrow-right" class="size-4" /></a>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </article>

</x-layouts.public>
