<x-layouts.public :title="$program->title" :description="$program->summary" :image="$program->image_url">
    <section class="relative overflow-hidden bg-forest-900 pt-32 pb-16 text-white sm:pb-20">
        @if ($program->image_url)
            <img src="{{ $program->image_url }}" alt="" class="absolute inset-0 size-full object-cover opacity-25">
        @endif
        <div class="absolute -top-24 -right-24 size-96 rounded-full bg-forest-500/20 blur-3xl"></div>
        <div class="relative mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}#program" class="inline-flex items-center gap-1.5 text-sm font-semibold text-forest-200 hover:text-white"><x-icon name="arrow-left" class="size-4" /> Semua Program</a>
            <div class="mt-6 flex items-center gap-4">
                <span class="grid size-14 place-items-center rounded-2xl bg-sun-400 text-forest-950"><x-icon :name="$program->icon ?: 'leaf'" class="size-7" /></span>
                <p class="text-sm font-bold tracking-[0.2em] text-sun-300 uppercase">Program Kerja</p>
            </div>
            <h1 class="mt-5 font-display text-4xl font-semibold sm:text-5xl">{{ $program->title }}</h1>
            @if ($program->summary)
                <p class="mt-5 max-w-3xl text-lg leading-relaxed text-forest-100">{{ $program->summary }}</p>
            @endif
        </div>
    </section>

    <section class="bg-earth-50 py-16 sm:py-20">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
            <article class="lg:col-span-2">
                @if ($program->image_url)
                    <img src="{{ $program->image_url }}" alt="{{ $program->title }}" class="mb-8 aspect-video w-full rounded-3xl object-cover shadow-sm">
                @endif
                @if ($program->content)
                    <div class="prose-content rounded-3xl bg-white p-8 text-lg shadow-xs ring-1 ring-earth-200/60 sm:p-10">{!! $program->content !!}</div>
                @endif
            </article>

            <aside class="space-y-6">
                @if ($site['whatsapp_url'] || $site['email'])
                    <div class="rounded-3xl bg-forest-900 p-6 text-white">
                        <p class="font-bold">Ingin terlibat dalam program ini?</p>
                        <p class="mt-2 text-sm text-forest-200">Jadilah relawan, mitra, atau donatur bersama kami.</p>
                        <a href="{{ $site['whatsapp_url'] ?? 'mailto:'.$site['email'] }}" @if ($site['whatsapp_url']) target="_blank" rel="noopener" @endif class="mt-5 inline-flex items-center gap-2 rounded-full bg-sun-400 px-5 py-2.5 text-sm font-bold text-forest-950 hover:bg-sun-300">
                            <x-icon :name="$site['whatsapp_url'] ? 'whatsapp' : 'mail'" class="size-4" /> Hubungi Kami
                        </a>
                    </div>
                @endif
                @if ($otherPrograms->isNotEmpty())
                    <div class="rounded-3xl bg-white p-6 shadow-xs ring-1 ring-earth-200/60">
                        <p class="font-bold text-forest-900">Program Lainnya</p>
                        <ul class="mt-4 space-y-1">
                            @foreach ($otherPrograms as $other)
                                <li>
                                    <a href="{{ route('programs.show', $other) }}" class="-mx-2 flex items-center gap-3 rounded-xl px-2 py-2 hover:bg-earth-50">
                                        <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-forest-50 text-forest-700"><x-icon :name="$other->icon ?: 'leaf'" class="size-4.5" /></span>
                                        <span class="text-sm font-semibold text-forest-900">{{ $other->title }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </section>
</x-layouts.public>
