@props(['post'])

<article class="group relative flex flex-col overflow-hidden rounded-3xl bg-white ring-1 ring-earth-200/70 transition duration-300 hover:-translate-y-1.5 hover:shadow-[0_30px_50px_-28px_rgba(26,56,36,0.4)] hover:ring-sun-400/50">
    <div class="absolute inset-x-0 top-0 z-10 h-0.5 origin-left scale-x-0 bg-gradient-to-r from-sun-400 to-sun-300 transition duration-500 group-hover:scale-x-100"></div>
    <a href="{{ route('posts.show', $post) }}" class="relative block aspect-[16/10] overflow-hidden bg-forest-100">
        @if ($post->cover_image_url)
            <img src="{{ $post->cover_image_url }}" alt="{{ $post->title }}" class="size-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
        @else
            <span class="grid size-full place-items-center bg-gradient-to-br from-forest-600 to-forest-800 text-forest-200"><x-icon name="leaf" class="size-12" /></span>
        @endif
        @if ($post->category)
            <span class="absolute top-4 left-4 rounded-full bg-forest-900/85 px-3.5 py-1 text-[11px] font-bold tracking-[0.15em] text-sun-300 uppercase backdrop-blur">{{ $post->category->name }}</span>
        @endif
    </a>
    <div class="flex flex-1 flex-col p-6 sm:p-7">
        @if ($post->published_at)
            <p class="flex items-center gap-1.5 text-xs font-semibold tracking-wide text-sun-600"><x-icon name="calendar" class="size-3.5" /> {{ $post->published_at->translatedFormat('d F Y') }}</p>
        @endif
        <h3 class="mt-3 font-display text-xl leading-snug font-semibold text-forest-950"><a href="{{ route('posts.show', $post) }}" class="hover:text-forest-600">{{ $post->title }}</a></h3>
        @if ($post->summary)
            <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-earth-700">{{ $post->summary }}</p>
        @endif
        <a href="{{ route('posts.show', $post) }}" class="mt-5 inline-flex items-center gap-1.5 self-start border-b border-sun-400/60 pb-0.5 text-sm font-bold text-forest-800 hover:border-sun-500 hover:text-forest-950">Baca selengkapnya <x-icon name="arrow-right" class="size-4" /></a>
    </div>
</article>
