@props(['post'])

<article class="group flex flex-col overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-earth-200/60 transition hover:-translate-y-1 hover:shadow-xl hover:shadow-forest-900/5">
    <a href="{{ route('posts.show', $post) }}" class="relative block aspect-[16/10] overflow-hidden bg-forest-100">
        @if ($post->cover_image_url)
            <img src="{{ $post->cover_image_url }}" alt="{{ $post->title }}" class="size-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
        @else
            <span class="grid size-full place-items-center bg-gradient-to-br from-forest-600 to-forest-800 text-forest-200"><x-icon name="leaf" class="size-12" /></span>
        @endif
        @if ($post->category)
            <span class="absolute top-4 left-4 rounded-full bg-white/95 px-3 py-1 text-xs font-bold text-forest-800 shadow-sm">{{ $post->category->name }}</span>
        @endif
    </a>
    <div class="flex flex-1 flex-col p-6">
        @if ($post->published_at)
            <p class="flex items-center gap-1.5 text-xs font-semibold text-earth-600"><x-icon name="calendar" class="size-3.5" /> {{ $post->published_at->translatedFormat('d F Y') }}</p>
        @endif
        <h3 class="mt-2 text-lg leading-snug font-bold text-forest-900"><a href="{{ route('posts.show', $post) }}" class="hover:text-forest-600">{{ $post->title }}</a></h3>
        @if ($post->summary)
            <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-earth-700">{{ $post->summary }}</p>
        @endif
        <a href="{{ route('posts.show', $post) }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-bold text-forest-700 hover:text-forest-900">Baca selengkapnya <x-icon name="arrow-right" class="size-4" /></a>
    </div>
</article>
